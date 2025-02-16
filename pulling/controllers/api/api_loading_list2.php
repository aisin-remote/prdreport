<?php

if ($action == "api_save_ldlist_dn") {
  //data yang di perlukan
  /*
   * dnnum
   * int_matnr
   * ext_matnr
   * qrcode
   * pallet_id
   * crt_by
   */
  try {
    $return = [];
    $class = new LoadingList();
    $cAvic = new Avicenna();
    $c_mara = new Material();
    $c_cust = new Customer();
    $c_rfid = new KanbanRFID();
    $c_barc = new KanbanBarcode();
    if (empty($_REQUEST["dnnum"])) {
      $return["status"] = false;
      $return["message"] = "DN Number Kosong";
      echo json_encode($return);
      die();
    }

    if (empty($_REQUEST["int_matnr"])) {
      $return["status"] = false;
      $return["message"] = "Internal Material Number Kosong";
      echo json_encode($return);
      die();
    }

    if (empty($_REQUEST["ext_matnr"])) {
      $return["status"] = false;
      $return["message"] = "External Material Number Kosong";
      echo json_encode($return);
      die();
    }

    if (empty($_REQUEST["qrcode"])) {
      $return["status"] = false;
      $return["message"] = "QR-Code Kanban Kosong";
      echo json_encode($return);
      die();
    }

    if (empty($_REQUEST["crt_by"])) {
      $return["status"] = false;
      $return["message"] = "Created By Kosong";
      echo json_encode($return);
      die();
    }

    $dnnum = $_REQUEST["dnnum"];
    $int_matnr = $_REQUEST["int_matnr"];
    $ext_matnr = $_REQUEST["ext_matnr"];
    $qrcode = $_REQUEST["qrcode"];
    $crt_by = $_REQUEST["crt_by"];
    $pallet_id = $_REQUEST["pallet_id"];
    //cek apakah Loading List sudah ada
    //cek dulu apakah loading list sudah pernah ada di system
    $cek_ld = $class->isExistDN($dnnum);
    if ($cek_ld > 0) {
      //getData yang diperlukan oleh handheld
      //matnr, matn1, target_qty(menge), current_qty(wmeng), kode customer, nama customer, semua nomor rfid by matnr
      $data_hdr = $class->getHeaderByDN($dnnum);
      $data_itm = $class->getItemById($data_hdr["ldnum"]);
      $matnr = [];
      foreach ($data_itm as $itm) {
        $matnr[] = trim($itm["matnr"]);
        //update customer part no
        $c_mara->updateCustomerPartNo($itm["matnr"], $itm["matn1"], $crt_by);
      }
      $filtered_matnr = array_unique($matnr);
      $return["status"] = true;
      $return["data_hdr"] = $data_hdr;
      $return["data_itm"] = $data_itm;
    } else {
      $data = $class->getLoadingListFromERPbyDN($dnnum);
      if (!empty($data)) {
        //cek customer apakah sudah ada
        $cek_cust = $c_cust->isExist($data[0]["customer_code"]);
        if ($cek_cust > 0) {

        } else {
          //insert customer
          $param_cust = [];
          $param_cust["lifnr"] = trim($data[0]["customer_code"]);
          $param_cust["name1"] = trim($data[0]["customer_name"]);
          $param_cust["crt_by"] = $crt_by;
          $c_cust->insert($param_cust);
        }
        //cek material apakah sudah ada
        foreach ($data as $row) {
          $cek_mat = $c_mara->isExist($row["i_matnr"]);
          $param_mat = [];
          $param_mat["matnr"] = trim($row["i_matnr"]);
          $param_mat["matn1"] = trim($row["c_matnr"]);
          $param_mat["name1"] = trim($row["maktx"]);
          $param_mat["crt_by"] = $crt_by;
          $param_mat["chg_by"] = $crt_by;
          $param_mat["back_no"] = trim($row["back_no"]);
          if ($cek_mat == 0) {
            $c_mara->insert($param_mat);
          } else {
            //jika sudah ada update data
            $c_mara->update($param_mat);
          }
        }

        //insert loading list header and item
        $param_hdr = [];
        $param_hdr["ldnum"] = trim($data[0]["ldnum"]);
        $param_hdr["lifnr"] = trim($data[0]["customer_code"]);
        $param_hdr["lddat"] = trim($data[0]["shipping_date"] . " " . $data[0]["shipping_time"]);
        $param_hdr["werks"] = trim($data[0]["plant"]);
        $param_hdr["rcvar"] = trim($data[0]["recvar"]);
        $param_hdr["crt_by"] = $crt_by;
        $param_hdr["cycle1"] = trim($data[0]["cycle"]);
        $param_hdr["pdsno"] = trim($data[0]["pds_number"]);
        $param_hdr["contract"] = trim($data[0]["contract"]);
        $class->insertHeader($param_hdr);

        $param_itm = [];
        $i = 0;
        foreach ($data as $ld) {
          $param_itm[$i]["matnr"] = trim($ld["i_matnr"]);
          $param_itm[$i]["matn1"] = trim($ld["c_matnr"]);
          $param_itm[$i]["menge"] = trim($ld["kanban_qty"]);
          $param_itm[$i]["perpack"] = trim($ld["perpack_qty"]);
          $param_itm[$i]["totqty"] = trim($ld["total_qty"]);
          $param_itm[$i]["back_no"] = trim($ld["back_no"]);
          $i++;
        }
        $class->insertItem($data[0]["ldnum"], $param_itm);

        //terakhir baru getData yang diperlukan oleh handheld
        //matnr, matn1, target_qty(menge), current_qty(wmeng), kode customer, nama customer, semua nomor rfid by matnr
        $data_hdr = $class->getHeaderByDN($dnnum);
        $data_itm = $class->getItemById($data_hdr["ldnum"]);
        $matnr = [];
        foreach ($data_itm as $itm) {
          $matnr[] = trim($itm["matnr"]);
        }
        $filtered_matnr = array_unique($matnr);
        $return["status"] = true;
        $return["data_hdr"] = $data_hdr;
        $return["data_itm"] = $data_itm;
      } else {
        $return["status"] = false;
        $return["message"] = "Loading List dengan DN [$dnnum] tidak ditemukan!";
        echo json_encode($return);
        die();
      }
    }

    //cek apakah loading list sudah penuh semua
    $data_header = $data_hdr;
    $return["menge"] = floatval($data_header["menge"]);
    $return["wmeng"] = floatval($data_header["wmeng"]);
    if (floatval($data_header["wmeng"]) >= floatval($data_header["menge"])) {
      $data_itm = $class->getItemById($data_kanban["ldnum"]);
      $return["itm"] = $data_itm;
      $class->updateStatus($data_kanban["ldnum"], "C");
      $return["status"] = false;
      $return["message"] = "Loading List Sudah Terpenuhi";
      echo json_encode($return);
      die();
    }

    //cek dulu apakah di loading_list_dtl sudah penuh?
    $loading_list = $class->getItemByMatnr($data_hdr["ldnum"], $int_matnr);
    if (floatval($loading_list[0]["wmeng"]) >= floatval($loading_list[0]["menge"])) {
      $data_itm = $class->getItemById($data_kanban["ldnum"]);
      $return["itm"] = $data_itm;
      $return["status"] = false;
      $return["message"] = "Loading List [" . $data_kanban["ldnum"] . "], Item No [" . $data_kanban["ldseq"] . "], Part Number [" . $loading_list[0]["matnr"] . "]<BR>Quantity sudah terpenuhi!";
      echo json_encode($return);
      die();
    }
    //insert avicenna
    $interlock = $cAvic->getInterlockAvicenna();
    $str_kanban = $qrcode;
    $str_kanban = str_replace(";", " ", $str_kanban);
    $str_kanban = str_replace(".", "", $str_kanban);
    $data_kanban_i = $cAvic->explodeKanbanInternal($str_kanban);

    if ($interlock == "1") {
      $param_avc["kanban_serial"] = substr($data_kanban_i[10], -4);
      $param_avc["back_number"] = $data_kanban_i[9];
      $param_avc["cycle"] = $data_header["cycle1"];
      $param_avc["customer"] = $data_header["lifnr"];
      $param_avc["npk"] = $crt_by;
      //$param_avc["access_token"] = $cAvic->getAuthToken($data_kanban["crt_by"]);
      $cAvic->insertAvicenna2($param_avc);

      //$cAvic->hitApiRts("PULL", $param_avc["back_number"], $loading_list[0]["perpack"], $data_kanban["crt_by"]);
    }
    //end of insert avicenna
    //insert detail
    $param_dtl = [];
    $param_dtl[0]["kanban_i"] = $qrcode;
    $param_dtl[0]["kanban_e"] = $qrcode;
    $param_dtl[0]["matnr"] = $int_matnr;
    $param_dtl[0]["matn1"] = $ext_matnr;
    $param_dtl[0]["crt_by"] = $crt_by;
    $param_dtl[0]["pallet_id"] = $pallet_id;
    $param_dtl[0]["cycle1"] = $data_header["cycle1"];
    $param_dtl[0]["kanban_i_srl"] = $data_kanban_i[10];
    $param_dtl[0]["is_rfid"] = "";

    $is_exist = $class->isDetailExist($data_hdr["ldnum"], $loading_list[0]["ldseq"], $qrcode);

    if ($is_exist["cnt"] > 0) {
      //cek dulu apakah sudah lebih dari x - jam
      $int_kanban_i = $cAvic->getInterlockKanbanI() * 60;
      if ($int_kanban_i > 0) {
        $sekarang = strtotime(date("Y-m-d H:i:s"));
        $last_kanban_i = strtotime($is_exist["crt_dt"]);
        $selisih = $sekarang - $last_kanban_i;
        if ($selisih <= $int_kanban_i) {
          $data_itm = $class->getItemById($data_hdr["ldnum"]);
          $return["itm"] = $data_itm;
          $return["status"] = false;
          $return["message"] = "Kanban Internal Sudah Pernah Di Scan!";
          echo json_encode($return);
          die();
        }
      } else {
        $data_itm = $class->getItemById($data_hdr["ldnum"]);
        $return["itm"] = $data_itm;
        $return["status"] = false;
        $return["message"] = "Kanban Internal Sudah Pernah Di Scan!";
        echo json_encode($return);
        die();
      }
    }

    $insert_detail = $class->insertDetail($data_hdr["ldnum"], $loading_list[0]["ldseq"], $param_dtl);

    if ($insert_detail["status"] == true) {
      //lanjut
    } else {
      $return = $insert_detail;
      echo json_encode($return);
      die();
    }
    $data_header = $class->getHeaderById($data_hdr["ldnum"]);
    if (floatval($data_header["wmeng"]) >= floatval($data_header["menge"])) {
      $class->updateStatus($data_kanban["ldnum"], "C");
    }

    //setelah semua OK kembalikan return true dan quantity total

    $data_itm = $class->getItemById($data_hdr["ldnum"]);
    $return["status"] = true;
    $return["menge"] = floatval($data_header["menge"]);
    $return["wmeng"] = floatval($data_header["wmeng"]);
    $return["message"] = "Data Save OK [Server]";
    $return["itm"] = $data_itm;
    echo json_encode($return);
  } catch (Exception $ex) {
    $return["status"] = false;
    $return["message"] = $ex->getMessage();
    echo json_encode($return);
  }
  die();
}
?>