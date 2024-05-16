<?php

if ($action == "api_get_material") {
  $matnr = trim($_REQUEST["matnr"]);
  $class = new Material();
  $data = $class->getById($matnr);

  echo json_encode($data);
}

if ($action == "api_check_rfid_kanban") {

  $rfid = trim($_REQUEST["rfid"]);
  $cRfid = new KanbanRFID();
  $class = new LoadingList();

  if (isset($_REQUEST["type"]) && isset($_REQUEST["ldnum"])) {
    $type = $_REQUEST["type"];
    $ldnum = trim($_REQUEST["ldnum"]);

    $data["is_scanned"] = false;
    if ($type == "S") {
      $data = $cRfid->getById($rfid);
      //cek apakah rfid sudah pernah di scan di loading list yang sama
      $is_scanned = $class->isKanbanRFIDScanned($ldnum, $rfid);
      if ($is_scanned > 0) {
        $data["is_scanned"] = true;
      }
    } else {
      $data_ldlist_i = $class->getItemById($ldnum);
      $arr_rfid = explode(";", $rfid);
      //cek apakah rfid sudah pernah di scan di loading list yang sama
      foreach ($arr_rfid as $row) {
        $is_scanned = $class->isKanbanRFIDScanned($ldnum, $row);
        if ($is_scanned > 0) {
          $data["is_scanned"] = true;
          $rfid_tidak_sesuai = $row;
          break;
        }
      }

      //cek apakah kode RFID sesuai dengan loading list
      if ($data["is_scanned"] == false) {
        $rfid_tidak_sesuai = "";
        $matnr_tidak_sesuai = "";
        $sesuai = false;
        foreach ($arr_rfid as $row) {
          $data_rfid = $cRfid->getById($row);
          if (empty($data_rfid)) {
            $return["status"] = false;
            $return["message"] = "RFID [$row] tidak terdaftar";
            echo json_encode($return);
            die();
          }
          foreach ($data_ldlist_i as $ldi) {
            $sesuai = false;
            if ($ldi["matnr"] == $data_rfid["matnr"]) {
              $sesuai = true;
              break;
            }
          }
          if ($sesuai == false) {
            $rfid_tidak_sesuai = $row;
            $matnr_tidak_sesuai = $data_rfid["matnr"];
            break;
          }
        }
      } else {
        $return["status"] = false;
        $return["message"] = "TAG RFID [$rfid_tidak_sesuai], Sudah Pernah di Scan!";
        echo json_encode($return);
        die();
      }

      if ($sesuai == true) {
        $return["status"] = true;
        echo json_encode($return);
        die();
      } else {
        $return["status"] = false;
        $return["message"] = "TAG RFID [$rfid_tidak_sesuai], Part Number [$matnr_tidak_sesuai] tidak cocok dengan loading list";
        echo json_encode($return);
        die();
      }
    }
  } else {
    $data = $cRfid->getById($rfid);
  }

  echo json_encode($data);
}
?>