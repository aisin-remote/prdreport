<?php

if ($action == "api_insert_inbound") {
  $class = new Production();
  $logger = new Logger();
  $param = $_REQUEST;
  if (empty($param["data"])) {
    $raw = file_get_contents("php://input");
    $paramJson = json_decode($raw, true);

    foreach ($paramJson["data"] as $key => $value) {
      $checkLine = $class->checkLine($value["line_id"]);
      if (!empty($checkLine["matnr_dash"])) {
        if ($checkLine["allow_change_product"] == "N") {
          if ($checkLine["matnr_dash"] != $value["matnr"]) {
            $save["status"] = false;
            $save["message"] = "Material tidak sesuai dengan material yang sedang berjalan!";
            $param["endpoint"] = $action;
            $param["body"] = json_encode($paramJson);
            $param["response"] = json_encode($save["message"]);
            $param["status"] = "N";
            $logger->insert($param);
            echo json_encode($save);
            die();
          }
        }
      }
    }
    $save = $class->insertInbound($paramJson);
    $logParam = $paramJson;
  } else {
    foreach ($param["data"] as $key => $value) {
      $checkLine = $class->checkLine($value["line_id"]);
      if (!empty($checkLine["matnr_dash"])) {
        if ($checkLine["allow_change_product"] == "N") {
          if ($checkLine["matnr_dash"] != $value["matnr"]) {
            $save["status"] = false;
            $save["message"] = "Material tidak sesuai dengan material yang sedang berjalan!";
            $param["endpoint"] = $action;
            $param["body"] = json_encode($param);
            $param["response"] = json_encode($save["message"]);
            $param["status"] = "N";
            $logger->insert($param);
            echo json_encode($save);
            die();
          }
        }
      }
    }
    $save = $class->insertInbound($param);
    $logParam = $param;
  }

  $param["endpoint"] = $action;
  $param["body"] = json_encode($logParam);
  $param["response"] = json_encode($save["message"]);
  if ($save["status"] == true) {
    $param["status"] = "Y";
    $logger->insert($param);
  } else {
    $param["status"] = "N";
    $logger->insert($param);
  }

  echo json_encode($save);
}
if ($action == "api_stop_inbound") {
  $class = new Production();
  $logger = new Logger();
  $param = $_REQUEST;
  if (empty($param["line_id"])) {
    $raw = file_get_contents("php://input");
    $paramJson = json_decode($raw, true);

    $save = $class->stopInbound($paramJson);
    $logParam = $paramJson;
  } else {
    $save = $class->stopInbound($param);
    $logParam = $param;
  }

  $param["endpoint"] = $action;
  $param["body"] = json_encode($logParam);
  $param["response"] = json_encode($save["message"]);
  if ($save["status"] == true) {
    $param["status"] = "Y";
    $logger->insert($param);
  } else {
    $param["status"] = "N";
    $logger->insert($param);
  }

  echo json_encode($save);
}
if ($action == "api_list_stop") {
  $class = new Stop();
  $param = $_REQUEST;

  $save = $class->getByLine($param["line"],$param["category"]);
  $data["status"] = true;
  $data["data"] = $save;
  echo json_encode($data);
}
if ($action == "api_list_ng") {
  $class = new Production();

  $save = $class->getNGType();
  $data["status"] = true;
  $data["data"] = $save;
  echo json_encode($data);
}
if ($action == "api_start") {
  $class = new Production();
  $logger = new Logger();
  $stop = new Stop();
  $param = $_REQUEST;
  if (empty($param["data"])) {
    $raw = file_get_contents("php://input");
    $paramJson = json_decode($raw, true);

    foreach ($paramJson["data"] as $key => $value) {
      $checkLine = $class->checkLine($value["line_id"]);
      $checkStop = $stop->getStopSwitchLine($value["line_id"], $value["prd_dt"], $value["matnr"]);
      if (!empty($checkLine["matnr_dash"])) {
        if ($checkLine["matnr_dash"] != $value["matnr"]) {
          $save["status"] = false;
          $save["message"] = "Material tidak sesuai dengan material yang sedang berjalan!";
          $param["endpoint"] = $action;
          $param["body"] = json_encode($paramJson);
          $param["response"] = json_encode($save["message"]);
          $param["status"] = "N";
          $logger->insert($param);
          echo json_encode($save);
          die();
        }
      }
      if (!empty($checkStop)) {
        $param["line_id"] = $value["line_id"];
        $param["prd_dt"] = $value["prd_dt"];
        $param["matnr"] = $value["matnr"];
        $stop->updateEndStop($param);
      }
    }
    $save = $class->insertStartPrd($paramJson);
    $logParam = $paramJson;
  } else {
    foreach ($param["data"] as $key => $value) {
      $checkLine = $class->checkLine($value["line_id"]);
      $checkStop = $stop->getStopSwitchLine($value["line_id"], $value["prd_dt"], $value["matnr"]);
      if (!empty($checkLine["matnr_dash"])) {
        if ($checkLine["matnr_dash"] != $value["matnr"]) {
          $save["status"] = false;
          $save["message"] = "Material tidak sesuai dengan material yang sedang berjalan!";
          $param["endpoint"] = $action;
          $param["body"] = json_encode($param);
          $param["response"] = json_encode($save["message"]);
          $param["status"] = "N";
          $logger->insert($param);
          echo json_encode($save);
          die();
        }
      }
      if (!empty($checkStop)) {
        $param["line_id"] = $value["line_id"];
        $param["prd_dt"] = $value["prd_dt"];
        $param["matnr"] = $value["matnr"];
        $stop->updateEndStop($param);
      }
    }
    $save = $class->insertStartPrd($param);
    $logParam = $param;
  }

  $param["endpoint"] = $action;
  $param["body"] = json_encode($logParam);
  $param["response"] = json_encode($save["message"]);
  if ($save["status"] == true) {
    $param["status"] = "Y";
    $logger->insert($param);
  } else {
    $param["status"] = "N";
    $logger->insert($param);
  }

  echo json_encode($save);
}
if ($action == "api_insert_inb_stop") {
  $class = new Production();
  $logger = new Logger();
  $ln = new Line();
  $param = $_REQUEST;
  if (empty($param["data"])) {
    $raw = file_get_contents("php://input");
    $paramJson = json_decode($raw, true);
    foreach ($paramJson["data"] as $key => $value) {
      $checkLine = $class->checkLine($value["line_id"]);
      if (!empty($checkLine["matnr_dash"])) {
        if ($checkLine["allow_change_product"] == "N") {
        if ($checkLine["matnr_dash"] != $value["matnr"]) {
          $save["status"] = false;
          $save["message"] = "Material tidak sesuai dengan material yang sedang berjalan!";
          $param["endpoint"] = $action;
          $param["body"] = json_encode($paramJson);
          $param["response"] = json_encode($save["message"]);
          $param["status"] = "N";
          $logger->insert($param);
          echo json_encode($save);
          die();
        }
        }
      }
    }
    $save = $class->insertInbStop($paramJson);
    if ($save["status"] == true && $paramJson["data"][0]["srna_id"] == "SWITCH") {
      $param["lineid"] = $paramJson["data"][0]["line_id"];
      $param["line_st"] = 2;
      $ln->updateStats($param);
    }
    $logParam = $paramJson;
  } else {
    foreach ($param["data"] as $key => $value) {
      $checkLine = $class->checkLine($value["line_id"]);
      if (!empty($checkLine["matnr_dash"])) {
        if ($checkLine["allow_change_product"] == "N") {
        if ($checkLine["matnr_dash"] != $value["matnr"]) {
          $save["status"] = false;
          $save["message"] = "Material tidak sesuai dengan material yang sedang berjalan!";
          $param["endpoint"] = $action;
          $param["body"] = json_encode($param);
          $param["response"] = json_encode($save["message"]);
          $param["status"] = "N";
          $logger->insert($param);
          echo json_encode($save);
          die();
        }
        }
      }
    }
    $save = $class->insertInbStop($param);
    if ($save["status"] == true && $param["data"][0]["srna_id"] == "SWITCH") {
      $param["lineid"] = $param["data"][0]["line_id"];
      $param["line_st"] = 2;
      $ln->updateStats($param);
    }
    $logParam = $param;
  }

  $param["endpoint"] = $action;
  $param["body"] = json_encode($logParam);
  $param["response"] = json_encode($save["message"]);
  if ($save["status"] == true) {
    $param["status"] = "Y";
    $logger->insert($param);
  } else {
    $param["status"] = "N";
    $logger->insert($param);
  }

  echo json_encode($save);
}
if ($action == "api_insert_inb_ng") {
  $class = new Production();
  $logger = new Logger();
  $param = $_REQUEST;
  if (empty($param["data"])) {
    $raw = file_get_contents("php://input");
    $paramJson = json_decode($raw, true);
    foreach ($paramJson["data"] as $key => $value) {
      $checkLine = $class->checkLine($value["line_id"]);
      if (!empty($checkLine["matnr_dash"])) {
        if ($checkLine["allow_change_product"] == "N") {
        if ($checkLine["matnr_dash"] != $value["matnr"]) {
          $save["status"] = false;
          $save["message"] = "Material tidak sesuai dengan material yang sedang berjalan!";
          $param["endpoint"] = $action;
          $param["body"] = json_encode($paramJson);
          $param["response"] = json_encode($save["message"]);
          $param["status"] = "N";
          $logger->insert($param);
          echo json_encode($save);
          die();
        }
        }
      }
    }
    $save = $class->insertInbNG($paramJson);
    $logParam = $paramJson;
  } else {
    foreach ($param["data"] as $key => $value) {
      $checkLine = $class->checkLine($value["line_id"]);
      if (!empty($checkLine["matnr_dash"])) {
        if ($checkLine["allow_change_product"] == "N") {
        if ($checkLine["matnr_dash"] != $value["matnr"]) {
          $save["status"] = false;
          $save["message"] = "Material tidak sesuai dengan material yang sedang berjalan!";
          $param["endpoint"] = $action;
          $param["body"] = json_encode($param);
          $param["response"] = json_encode($save["message"]);
          $param["status"] = "N";
          $logger->insert($param);
          echo json_encode($save);
          die();
        }
        }
      }
    }
    $save = $class->insertInbNG($param);
    $logParam = $param;
  }

  $param["endpoint"] = $action;
  $param["body"] = json_encode($logParam);
  $param["response"] = json_encode($save["message"]);
  if ($save["status"] == true) {
    $param["status"] = "Y";
    $logger->insert($param);
  } else {
    $param["status"] = "N";
    $logger->insert($param);
  }

  echo json_encode($save);
}
if ($action == "api_insert_daily_stop") {
  $class = new Production();
  $stop = new Stop();
  $param = $_REQUEST;
  if (empty($param["qty_stc"])) {
    $param["qty_stc"] = "0";
  }
  $save = array();
  //recalculate stop_time agar jika ada salah parameter dari post js bisa dibetulkan di sini
  $start_time = strtotime($param["prd_dt"] . " " . $param["start_time"] . ":00");
  $end_time = strtotime($param["prd_dt"] . " " . $param["end_time"] . ":00");
  if ($param["end_time"] == "00:00") {
    $end_time = strtotime($param["prd_dt"] . " " . $param["end_time"] . ":00" . " +1 day");
  }
  $menit = round(abs($end_time - $start_time) / 60, 2);
  $param["stop_time"] = $menit;
  //end of recalculate stop_time
  if (!empty($param["line_id"])) {
    //cek dulu tipe stop apakah planned atau unplanned,
    //jika planned maka recalculate production time dan planned qty
    $cek_data = $stop->getById($param["stop_id"]);
    if ($cek_data["type2"] == "P") {
      $fdate = str_replace("-", "", $param["prd_dt"]);
      $daily_i = $class->getItemById($param["line_id"], $fdate, $param["shift"], $param["prd_seq"]);
      $cctime = $daily_i["cctime"];
      $prd_time = floatval($daily_i["prd_time"]);
      $prd_time -= floatval($param["stop_time"]);
      $target_per_jam = ($prd_time * 60) / floatval($cctime);
      $pln_qty = round($target_per_jam, 0, PHP_ROUND_HALF_UP);
      $save = $class->updateTargetDailyI($param["line_id"], $param["prd_dt"], $param["shift"], $param["prd_seq"], $prd_time, $pln_qty);
      if ($save["status"] == true) {
        $save = $class->insertStop($param);
      } else {
        echo json_encode($save);
        die();
      }
    } else {
      $save = $class->insertStop($param);
      if ($save["status"] == true) {
        $cek_data = $stop->getById($param["stop_id"]);
        if ($cek_data["type3"] == "MESIN" || $cek_data["type4"] == "DANDORI") {
          $dies_id = $stop->getDiesId($param);
          $current_stroke = $stop->getCurrentStroke($dies_id["dies_id"]);
          $update = $stop->updateLastProblemStroke($dies_id["dies_id"], $current_stroke["stk2k"]);
        }
      }
    }
  }
  echo json_encode($save);
}

if ($action == "api_delete_daily_stop") {
  $del = array();
  $class = new Production();
  $line_id = $_REQUEST["line_id"];
  $prd_dt = $_REQUEST["prd_dt"];
  $shift = $_REQUEST["shift"];
  $prd_seq = $_REQUEST["prd_seq"];
  $stop_seq = $_REQUEST["stop_seq"];
  //cek dulu sebelum delete type planned atau unplanned
  //jika tipe planned maka re-calculate production time dan planning Qty
  $cek_data = $class->getPrdStop($line_id, $prd_dt, $shift, $prd_seq, $stop_seq);
  if ($cek_data["type2"] == "P") {
    //e-calculate production time dan planning Qty
    $fdate = str_replace("-", "", $prd_dt);
    $daily_i = $class->getItemById($line_id, $fdate, $shift, $prd_seq);
    $cctime = $daily_i["cctime"];
    $prd_time = floatval($daily_i["prd_time"]);
    $prd_time += floatval($cek_data["stop_time"]);
    $target_per_jam = ($prd_time * 60) / floatval($cctime);
    $pln_qty = round($target_per_jam, 0, PHP_ROUND_HALF_UP);
    $del = $class->updateTargetDailyI($line_id, $prd_dt, $shift, $prd_seq, $prd_time, $pln_qty);
    if ($del["status"] == true) {
      $del = $class->deleteStop($line_id, $prd_dt, $shift, $prd_seq, $stop_seq);
      $del = $class->deleteExeStop($line_id, $prd_dt, $shift, $prd_seq, $stop_seq);
    } else {
      echo json_encode($del);
      die();
    }
  } else {
    $del = $class->deleteStop($line_id, $prd_dt, $shift, $prd_seq, $stop_seq);
    $del = $class->deleteExeStop($line_id, $prd_dt, $shift, $prd_seq, $stop_seq);
  }

  echo json_encode($del);
}

if ($action == "api_insert_daily_ng") {
  $class = new Production();
  $dies = new Dies();
  $param = $_REQUEST;
  if (empty($param["ng_qty"])) {
    $param["ng_qty"] = 0;
  }
  $prev_data = $class->getItemById($param["line_id"], str_replace("-", "", $param["prd_dt"]), $param["shift"], $param["prd_seq"]);
  $prev_dies_id = $prev_data["dies_id"];
  //var_dump($prev_data); die();
  $save = array();
  if (!empty($param["line_id"])) {
    $save = $class->insertNG($param);
    if ($save == true) {
      $dies->updateStroke($prev_dies_id, $prev_dies_id, 0, $param["ng_qty"]);
    }
  }
  echo json_encode($save);
}

if ($action == "api_delete_daily_ng") {
  $class = new Production();
  $dies = new Dies();
  $line_id = $_REQUEST["line_id"];
  $prd_dt = $_REQUEST["prd_dt"];
  $shift = $_REQUEST["shift"];
  $prd_seq = $_REQUEST["prd_seq"];
  $ng_seq = $_REQUEST["ng_seq"];

  $get_prev_ng = $class->getNGByID($line_id, $prd_dt, $shift, $prd_seq, $ng_seq);
  //var_dump($get_prev_ng);die();
  $del = array();
  $del = $class->deleteNG($line_id, $prd_dt, $shift, $prd_seq, $ng_seq);
  if ($del["status"] == true) {
    $dies->updateStroke($get_prev_ng["dies_id"], $get_prev_ng["dies_id"], $get_prev_ng["ng_qty"], 0);
  }
  echo json_encode($del);
}

if ($action == "api_get_time_stop") {
  $shift = $_REQUEST["shift"];
  $srna_id = $_REQUEST["srna_id"];
  $time_id = $_REQUEST["time_id"];
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $sql = "select * from m_prd_shift_stop where srna_id = '$srna_id' and shift_id = '$shift' AND time_id = '$time_id' LIMIT 1";
  $stmt = $conn->prepare($sql);
  $return = [];
  $data_stop = [];
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $data_stop = $row;
    }
  }
  if (!empty($data_stop)) {
    $return["status"] = true;
    $return["data"] = $data_stop;
  } else {
    $return["status"] = false;
    $return["message"] = "No data Found";
  }
  $stmt = null;
  $conn = null;
  echo json_encode($return);
}

if ($action == "api_approve_daily_i") {
  $return = [];
  $line_id = $_REQUEST["line_id"];
  $prd_dt = $_REQUEST["prd_dt"];
  $shift = $_REQUEST["shift"];
  $prd_seq = $_REQUEST["prd_seq"];
  $apr_by = $_SESSION[LOGIN_SESSION];
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $query = "UPDATE t_prd_daily_i SET stats = 'A', apr_by = '$apr_by', apr_dt = CURRENT_TIMESTAMP WHERE line_id = '$line_id' AND prd_dt = '$prd_dt' AND shift = '$shift' AND prd_seq = '$prd_seq'";
  $stmt = $conn->prepare($query);
  if ($stmt->execute()) {
    $return["status"] = true;
  } else {
    $return["status"] = false;
    $error = $stmt->errorInfo();
    $return["message"] = trim(str_replace("\n", " ", $error[2]));
  }
  $stmt = null;
  $conn = null;
  echo json_encode($return);
}

if ($action == "api_get_qty") {
  $return = array();
  $prd_dt = $_REQUEST["date"];
  // echo $prd_dt;
  // die();
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $query = "select a.prd_dt, a.line_id, b.name1 as line_name, "
    . "AVG(a.cctime) as cctime, sum(a.prd_time) as prd_time, sum(a.pln_qty) as pln_qty, sum(a.prd_qty) as ok_qty, "
    . "(select sum(ng_qty) as ng_qty FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND line_id = a.line_id) "
    . "from t_prd_daily_i a "
    . "inner join m_prd_line b ON b.line_id = a.line_id and b.line_ty = 'DM' "
    . "inner join t_prd_daily_h c on c.prd_dt = a.prd_dt and c.line_id = a.line_id and c.shift = a.shift "
    . "where 1=1 and TO_CHAR(a.prd_dt, 'YYYY-MM-DD') = '$prd_dt' "
    . "group by 1,2,3 UNION  "
    . "select a.prd_dt, a.line_id, b.name1 as line_name,  "
    . "AVG(a.cctime) as cctime, sum(a.prd_time) as prd_time, sum(a.pln_qty) as pln_qty, sum(a.prd_qty) as ok_qty, "
    . "(select sum(ng_qty) as ng_qty FROM mach.t_prd_daily_ng WHERE prd_dt = a.prd_dt AND line_id = a.line_id) "
    . "from mach.t_prd_daily_i a "
    . "inner join mach.m_prd_line b ON b.line_id = a.line_id and b.line_ty = 'MCH' "
    . "inner join mach.t_prd_daily_h c on c.prd_dt = a.prd_dt and c.line_id = a.line_id and c.shift = a.shift "
    . "where 1=1 and TO_CHAR(a.prd_dt, 'YYYY-MM-DD') = '$prd_dt' "
    . "group by 1,2,3";
  $stmt = $conn->prepare($query);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $data[] = $row;
    }
    if (!empty($data)) {
      $return["status"] = true;
      $return["data"] = $data;
    } else {
      $return["status"] = false;
      $return["message"] = "No data Found";
    }
  } else {
    $return["status"] = false;
    $error = $stmt->errorInfo();
    $return["message"] = trim(str_replace("\n", " ", $error[2]));
  }
  $stmt = null;
  $conn = null;
  echo json_encode($return);
}
if ($action == "api_get_qty2") {
  $return = array();
  $prd_dt = $_REQUEST["date"];
  $line_name = $_REQUEST["line"];
  // echo $prd_dt;
  // die();
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $query = "select a.prd_dt, a.line_id, b.name1 as line_name, round((sum(a.prd_qty) * AVG(a.cctime) / 60 / sum(a.prd_time) * 100)::numeric, 2) as eff,
  AVG(a.cctime) as cctime, sum(a.prd_time) as prd_time, sum(a.pln_qty) as pln_qty, sum(a.prd_qty) as ok_qty,
  (select sum(ng_qty) as ng_qty FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND line_id = a.line_id),
  (select coalesce(sum(ng_qty),0) as ng_ril FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND line_id = a.line_id AND ng_type LIKE 'RIL%'),
  (select coalesce(sum(ng_qty),0) as ng_rol FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND line_id = a.line_id AND ng_type LIKE 'ROL%')
  from t_prd_daily_i a
  inner join m_prd_line b ON b.line_id = a.line_id and b.line_ty = 'DM'
  inner join t_prd_daily_h c on c.prd_dt = a.prd_dt and c.line_id = a.line_id and c.shift = a.shift
  where 1=1 and TO_CHAR(a.prd_dt, 'YYYY-MM-DD') = '$prd_dt' and b.name1 = '$line_name'
  group by 1,2,3 UNION
  select a.prd_dt, a.line_id, b.name1 as line_name, round((sum(a.prd_qty) * AVG(a.cctime) / 60 / sum(a.prd_time) * 100)::numeric, 2) as eff,
  AVG(a.cctime) as cctime, sum(a.prd_time) as prd_time, sum(a.pln_qty) as pln_qty, sum(a.prd_qty) as ok_qty,
  (select sum(ng_qty) as ng_qty FROM mach.t_prd_daily_ng WHERE prd_dt = a.prd_dt AND line_id = a.line_id),
  (select coalesce(sum(ng_qty),0) as ng_ril FROM mach.t_prd_daily_ng WHERE prd_dt = a.prd_dt AND line_id = a.line_id AND ng_type LIKE 'RIL%'),
  (select coalesce(sum(ng_qty),0) as ng_rol FROM mach.t_prd_daily_ng WHERE prd_dt = a.prd_dt AND line_id = a.line_id AND ng_type LIKE 'ROL%')
  from mach.t_prd_daily_i a
  inner join mach.m_prd_line b ON b.line_id = a.line_id and b.line_ty = 'MCH'
  inner join mach.t_prd_daily_h c on c.prd_dt = a.prd_dt and c.line_id = a.line_id and c.shift = a.shift
  where 1=1 and TO_CHAR(a.prd_dt, 'YYYY-MM-DD') = '$prd_dt' and b.name1 = '$line_name'
  group by 1,2,3";
  $stmt = $conn->prepare($query);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $prd_qty = floatval($row["prd_qty"]);
      $ng_qty = floatval($row["ng_qty"]);
      $cctime = floatval($row["cctime"]);
      $prd_time = floatval($row["prd_time"]);
      $ril = $row["ng_ril"];
      $rol = $row["ng_rol"];

      $persen_ril = $ril * $cctime / 60 / $row["prd_time"] * 100;
      $roundril = round($persen_ril, 2);
      $persen_rol = $rol * $cctime / 60 / $row["prd_time"] * 100;
      $roundrol = round($persen_rol, 2);

      $row["ril%"] = $roundril;
      $row["rol%"] = $roundrol;
      $data[] = $row;
    }
    if (!empty($data)) {
      $return["status"] = true;
      $return["data"] = $data;
    } else {
      $return["status"] = false;
      $return["message"] = "No data Found";
    }
  } else {
    $return["status"] = false;
    $error = $stmt->errorInfo();
    $return["message"] = trim(str_replace("\n", " ", $error[2]));
  }
  $stmt = null;
  $conn = null;
  echo json_encode($return);
}

if ($action == "api_get_qty_dies") {
  $return = array();
  $prd_dt = $_REQUEST["date"];
  // echo $prd_dt;
  // die();
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $query = "SELECT prd_dt, line_id, line_name, dies_id, dies_name, AVG(cctime) as cctime,
          SUM(prd_time) as prd_time, SUM(pln_qty) as pln_qty, SUM(ok_qty) as ok_qty, SUM(wip) as wip, SUM(ng_qty) as ng_qty FROM (
          select a.prd_dt, a.prd_seq, a.shift, a.line_id, b.name1 as line_name, a.dies_id, d.name1 as dies_name,
          AVG(a.cctime) as cctime, sum(a.prd_time) as prd_time, sum(a.pln_qty) as pln_qty, sum(a.prd_qty) as ok_qty,
          SUM(a.wip) as wip,
          (select sum(ng_qty) as ng_qty FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND line_id = a.line_id AND shift = a.shift AND prd_seq = a.prd_seq)
          from t_prd_daily_i a
          inner join m_prd_line b ON b.line_id = a.line_id and b.line_ty = 'DM'
          inner join t_prd_daily_h c on c.prd_dt = a.prd_dt and c.line_id = a.line_id and c.shift = a.shift
          inner join m_dm_dies_asset d ON d.dies_id::varchar = a.dies_id
          where 1=1 and TO_CHAR(a.prd_dt, 'YYYY-MM-DD') = '$prd_dt'
          group by 1,2,3,4,5,6,7) t
          group by 1,2,3,4,5";
  $stmt = $conn->prepare($query);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $data[] = $row;
    }
    if (!empty($data)) {
      $return["status"] = true;
      $return["data"] = $data;
    } else {
      $return["status"] = false;
      $return["message"] = "No data Found";
    }
  } else {
    $return["status"] = false;
    $error = $stmt->errorInfo();
    $return["message"] = trim(str_replace("\n", " ", $error[2]));
  }
  $stmt = null;
  $conn = null;
  echo json_encode($return);
}

if ($action == "api_get_qty3") {
  $return = array();
  $prd_dt = $_REQUEST["date"];
  $hour = $_REQUEST["hour"];
  // echo $prd_dt;
  // die();
  if (!empty($hour)) {
    $select = "coalesce(a.time_start, '$hour:00'), ";
    $group = ",a.time_start ";
    $query1 .= " and time_start like '$hour%' ";
  }
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $query = "SELECT 
    b.line_id,
    b.name1 AS line,
    coalesce(a.prd_dt, '$prd_dt') AS date,
    $select
    COALESCE(AVG(a.cctime), 0) AS cycle_time,
    COALESCE(SUM(a.prd_time), 0) AS nett_operation,
    COALESCE(SUM(a.pln_qty), (SELECT coalesce(SUM(pln_qty),0) FROM t_prd_daily_i where prd_dt = '" . date('Y-m-d', strtotime($prd_dt . '-1 day')) . "' $query1 and line_id = b.line_id)) AS planning_quantity,
    COALESCE(SUM(a.prd_qty), 0) AS total_product_ok,
    COALESCE((
        SELECT SUM(ng_qty)
        FROM t_prd_daily_ng 
        WHERE prd_dt = a.prd_dt AND line_id = b.line_id
    ), 0) AS ng_qty,
    COALESCE((
        SELECT SUM(x.ng_qty)
        FROM t_prd_daily_ng x
        LEFT JOIN m_prd_ng_type y 
        ON y.ng_type_id = x.ng_type AND y.app_id = 'AISIN_PRD'
        WHERE x.prd_dt = a.prd_dt AND x.line_id = b.line_id AND y.ng_type_grp = 'RIL'
    ), 0) AS ril,
    COALESCE((
        SELECT SUM(stop_time)
        FROM t_prd_daily_stop s1
        LEFT JOIN m_prd_stop_reason_action b1 
        ON b1.srna_id = s1.stop_id AND b1.app_id = 'AISIN_PRD'
        WHERE s1.prd_dt = a.prd_dt AND s1.line_id = b.line_id AND b1.type2 = 'P'
    ), 0) AS planned_loss_time,
    COALESCE((
        SELECT SUM(stop_time)
        FROM t_prd_daily_stop s2
        LEFT JOIN m_prd_stop_reason_action b2 
        ON b2.srna_id = s2.stop_id AND b2.app_id = 'AISIN_PRD'
        WHERE s2.prd_dt = a.prd_dt AND s2.line_id = b.line_id AND b2.type2 = 'U'
    ), 0) AS unplanned_loss_time
    FROM m_prd_line b
    LEFT JOIN t_prd_daily_i a 
    ON b.line_id = a.line_id 
    AND TO_CHAR(a.real_dt, 'YYYY-MM-DD') = '$prd_dt'";
  if (!empty($hour)) {
    $query .= " and a.time_start like '$hour%' ";
  }
  $query .= "LEFT JOIN t_prd_daily_h c 
    ON c.prd_dt = a.prd_dt 
    AND c.line_id = a.line_id 
    AND c.shift = a.shift
    WHERE b.line_ty = 'DM'
    GROUP BY b.line_id, b.name1, a.prd_dt $group UNION ";
  $query .= "SELECT 
    b.line_id,
    b.name1 AS line,
    coalesce(a.prd_dt, '$prd_dt') AS date,
    $select
    COALESCE(AVG(a.cctime), 0) AS cycle_time,
    COALESCE(SUM(a.prd_time), 0) AS nett_operation,
    COALESCE(SUM(a.pln_qty), (SELECT coalesce(SUM(pln_qty),0) FROM t_prd_daily_i where prd_dt = '" . date('Y-m-d', strtotime($prd_dt . '-1 day')) . "' $query1 and line_id = b.line_id)) AS planning_quantity,
    COALESCE(SUM(a.prd_qty), 0) AS total_product_ok,
    COALESCE((
        SELECT SUM(ng_qty)
        FROM t_prd_daily_ng 
        WHERE prd_dt = a.prd_dt AND line_id = b.line_id
    ), 0) AS ng_qty,
    COALESCE((
        SELECT SUM(x.ng_qty)
        FROM t_prd_daily_ng x
        LEFT JOIN m_prd_ng_type y 
        ON y.ng_type_id = x.ng_type AND y.app_id = 'AISIN_ADN'
        WHERE x.prd_dt = a.prd_dt AND x.line_id = b.line_id AND y.ng_type_grp = 'RIL'
    ), 0) AS ril,
    COALESCE((
        SELECT SUM(stop_time)
        FROM t_prd_daily_stop s1
        LEFT JOIN m_prd_stop_reason_action b1 
        ON b1.srna_id = s1.stop_id AND b1.app_id = 'AISIN_ADN'
        WHERE s1.prd_dt = a.prd_dt AND s1.line_id = b.line_id AND b1.type2 = 'P'
    ), 0) AS planned_loss_time,
    COALESCE((
        SELECT SUM(stop_time)
        FROM t_prd_daily_stop s2
        LEFT JOIN m_prd_stop_reason_action b2 
        ON b2.srna_id = s2.stop_id AND b2.app_id = 'AISIN_ADN'
        WHERE s2.prd_dt = a.prd_dt AND s2.line_id = b.line_id AND b2.type2 = 'U'
    ), 0) AS unplanned_loss_time
    FROM m_prd_line b
    LEFT JOIN t_prd_daily_i a 
    ON b.line_id = a.line_id 
    AND TO_CHAR(a.real_dt, 'YYYY-MM-DD') = '$prd_dt'";
  if (!empty($hour)) {
    $query .= " and a.time_start like '$hour%' ";
  }
  $query .= "LEFT JOIN t_prd_daily_h c 
    ON c.prd_dt = a.prd_dt 
    AND c.line_id = a.line_id 
    AND c.shift = a.shift
    WHERE b.line_ty = 'ECU'
    GROUP BY b.line_id, b.name1, a.prd_dt $group UNION ";
  $query .= "SELECT 
    b.line_id,
    b.name1 AS line,
    coalesce(a.prd_dt, '$prd_dt') AS date,
    $select
    COALESCE(AVG(a.cctime), 0) AS cycle_time,
    COALESCE(SUM(a.prd_time), 0) AS nett_operation,
    COALESCE(SUM(a.pln_qty), (SELECT coalesce(SUM(pln_qty),0) FROM mach.t_prd_daily_i where prd_dt = '" . date('Y-m-d', strtotime($prd_dt . '-1 day')) . "' $query1 and line_id = b.line_id)) AS planning_quantity,
    COALESCE(SUM(a.prd_qty), 0) AS total_product_ok,
    COALESCE((
        SELECT SUM(ng_qty)
        FROM mach.t_prd_daily_ng 
        WHERE prd_dt = a.prd_dt AND line_id = b.line_id
    ), 0) AS ng_qty,
    COALESCE((
        SELECT SUM(x.ng_qty)
        FROM mach.t_prd_daily_ng x
        LEFT JOIN mach.m_prd_ng_type y 
        ON y.ng_type_id = x.ng_type AND y.app_id = 'AISIN_MACH'
        WHERE x.prd_dt = a.prd_dt AND x.line_id = b.line_id AND y.ng_type_grp = 'RIL'
    ), 0) AS ril,
    COALESCE((
        SELECT SUM(stop_time)
        FROM mach.t_prd_daily_stop s1
        LEFT JOIN mach.m_prd_stop_reason_action b1 
        ON b1.srna_id = s1.stop_id AND b1.app_id = 'AISIN_MACH'
        WHERE s1.prd_dt = a.prd_dt AND s1.line_id = b.line_id AND b1.type2 = 'P'
    ), 0) AS planned_loss_time,
    COALESCE((
        SELECT SUM(stop_time)
        FROM mach.t_prd_daily_stop s2
        LEFT JOIN mach.m_prd_stop_reason_action b2 
        ON b2.srna_id = s2.stop_id AND b2.app_id = 'AISIN_MACH'
        WHERE s2.prd_dt = a.prd_dt AND s2.line_id = b.line_id AND b2.type2 = 'U'
    ), 0) AS unplanned_loss_time
    FROM mach.m_prd_line b
    LEFT JOIN mach.t_prd_daily_i a 
    ON b.line_id = a.line_id 
    AND TO_CHAR(a.real_dt, 'YYYY-MM-DD') = '$prd_dt'";
  if (!empty($hour)) {
    $query .= " and a.time_start like '$hour%' ";
  }
  $query .= "LEFT JOIN mach.t_prd_daily_h c 
    ON c.prd_dt = a.prd_dt 
    AND c.line_id = a.line_id 
    AND c.shift = a.shift
    WHERE b.line_ty = 'MCH'
    GROUP BY b.line_id, b.name1, a.prd_dt $group ";
  $stmt = $conn->prepare($query);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      if ($row["total_product_ok"] == 0 || $row["cycle_time"] == 0 || $row["nett_operation"] == 0) {
        $row["efficiency"] = 0;
      } else {
        $row["efficiency"] = round((($row["total_product_ok"] * ($row["cycle_time"] / 60)) / $row["nett_operation"]) * 100, 2);
      }
      $data[] = $row;
    }
    if (!empty($data)) {
      $return["status"] = "success";
      $return["code"] = 200;
      $return["message"] = "OK";
      $return["data"] = $data;
    } else {
      $return["status"] = "failed";
      $return["code"] = 404;
      $return["message"] = "No data Found";
      $return["data"] = [];
    }
  } else {
    $return["status"] = false;
    $error = $stmt->errorInfo();
    $return["message"] = trim(str_replace("\n", " ", $error[2]));
  }
  $stmt = null;
  $conn = null;
  echo json_encode($return);
}