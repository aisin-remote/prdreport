<?php

if ($action == "api_save_ldlist_rfid") {
  $return = [];
  $class = new LoadingList();
  $cMat = new Material();
  $cAvic = new Avicenna();
  $cRfid = new KanbanRFID();

  $ldnum = $_REQUEST["ldnum"];
  $rfids = $_REQUEST["rfids"];
  $pallet = $_REQUEST["pallet"];
  $crtby = $_REQUEST["crtby"];
  $arr_rfid = explode(";\n", $rfids);
  if (empty($arr_rfid)) {
    $return["status"] = false;
    $return["message"] = "RFID data empty!";
    echo json_encode($return);
    die();
  }

  //cek apakah loading list sudah penuh semua
  $data_header = $class->getHeaderById($ldnum);
  $return["menge"] = floatval($data_header["menge"]);
  $return["wmeng"] = floatval($data_header["wmeng"]);
  if (floatval($data_header["wmeng"]) >= floatval($data_header["menge"])) {
    $data_itm = $class->getItemById($ldnum);
    $return["itm"] = $data_itm;
    $class->updateStatus($data_kanban["ldnum"], "C");
    $return["status"] = false;
    $return["message"] = "Loading List Sudah Terpenuhi";
    echo json_encode($return);
    die();
  }

  $ln_no = 0;
  foreach ($arr_rfid as $rf) {
    $ln_no++;
    //cek apakah ada RFID yang kosong/tidak valid
    if (empty($rf)) {
      $return["status"] = false;
      $return["message"] = "RFID data empty, line number [$ln_no]!";
      echo json_encode($return);
      die();
    }
    //cek apakah kode RFID sudah pernah di scan
    $is_scanned = $class->isKanbanRFIDScanned($ldnum, kanban_e: $rf);
    if ($is_scanned > 0) {
      $return["status"] = false;
      $return["message"] = "Kanban RFID tag [$rf] sudah pernah di scan!";
      echo json_encode($return);
      die();
    }

    //cek apakah loading list item sudah penuh
    $data_rfid = $cRfid->getById($rf);
    if (empty($data_rfid)) {
      $return["status"] = false;
      $return["message"] = "Kanban RFID tag [$rf] belum terdaftar!";
      echo json_encode($return);
      die();
    }
    $data_itm = $class->getItemByMatnr($ldnum, $data_rfid["matnr"]);

    if (floatval($data_itm[0]["wmeng"]) >= floatval($data_itm[0]["menge"])) {
      $return["itm"] = $data_itm;
      $return["status"] = false;
      $return["message"] = "Loading List [" . $data_itm[0]["ldnum"] . "], Item No [" . $data_itm[0]["ldseq"] . "], Part Number [" . $data_rfid["matnr"] . "]<BR>Quantity sudah terpenuhi!";
      echo json_encode($return);
      die();
    }
  }

  //lanjut insert avicenna
  /* $interlock = $cAvic->getInterlockAvicenna();
    if ($interlock == "1") {
    foreach ($arr_rfid as $rf) {
    $param_avc = [];
    $param_avc["kanban_serial"] = substr($rf, -4);
    $param_avc["back_number"] = substr($rf, 11, 4);
    $param_avc["cycle"] = $data_header["cycle1"];
    $param_avc["customer"] = $data_header["lifnr"];
    $param_avc["npk"] = $crtby;
    //$param_avc["access_token"] = $cAvic->getAuthToken($crtby);
    $cAvic->insertAvicenna2($param_avc);

    //$cAvic->hitApiRts("PULL", $param_avc["back_number"], $data_itm[0]["perpack"], $crtby);
    }
    } */

  //insert detail
  $seq = 0;
  $param_dtl = [];
  foreach ($arr_rfid as $rf) {
    $data_rfid = $cRfid->getById($rf);
    $data_itm = $class->getItemByMatnr($ldnum, $data_rfid["matnr"]);
    $param_dtl[$seq]["ldseq"] = $data_itm[0]['ldseq'];
    $param_dtl[$seq]["kanban_i"] = $rf;
    $param_dtl[$seq]["kanban_e"] = $rf;
    $param_dtl[$seq]["matnr"] = $data_rfid["matnr"];
    $param_dtl[$seq]["matn1"] = $data_rfid["matn1"];
    $param_dtl[$seq]["crt_by"] = $crtby;
    $param_dtl[$seq]["pallet_id"] = $pallet;
    $param_dtl[$seq]["cycle1"] = $data_header["cycle1"];
    $param_dtl[$seq]["kanban_i_srl"] = substr($rf, -4);
    $param_dtl[$seq]["is_rfid"] = "X";
    $seq++;
  }

  $insert_detail = $class->insertDetail2($ldnum, $param_dtl);
  if ($insert_detail["status"] == true) {
    //lanjut
  } else {
    $return = $insert_detail;
    echo json_encode($return);
    die();
  }

  foreach ($arr_rfid as $rf) {
    $bellaApi["dn_number"] = $data_header["pdsno"];
    $bellaApi["back_no"] = substr($rf, 11, 4);
    $bellaApi["direct_pulling_qty"] = 1;
    $bellaApi["stock_chute_qty"] = 0;
    $bella = $cAvic->insertBella($bellaApi);
    // $arr_bella = json_decode($bella, 1);
    // if (json_last_error() === JSON_ERROR_NONE) {
    //   // JSON is valid
    //   if ($arr_bella["code"] == "0") {
    //     $return["status"] = false;
    //     $return["message"] = "Something went wrong!";
    //     echo json_encode($return);
    //     die();
    //   }
    // } else {
    //   $return["status"] = false;
    //   $return["message"] = $bella;
    //   echo json_encode($return);
    //   die();
    // }
  }

  //cek apakah semua qty sudah terpenuhi
  $data_header = $class->getHeaderById($ldnum);
  if (floatval($data_header["wmeng"]) >= floatval($data_header["menge"])) {
    $class->updateStatus($data_kanban["ldnum"], "C");
  }
  $data_itm = $class->getItemById($data_kanban["ldnum"]);
  $return["status"] = true;
  $return["menge"] = floatval($data_header["menge"]);
  $return["wmeng"] = floatval($data_header["wmeng"]);
  $return["message"] = "Data Save OK [Server]";
  $return["itm"] = $data_itm;
  echo json_encode($return);
  die();
}
?>