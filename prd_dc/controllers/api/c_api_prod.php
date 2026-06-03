<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

if ($action == "api_update_prod_qty") {
  $return = array();
  $cProd = new Production();
  $cDies = new Dies();
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $log = new Log();
  $json_data = file_get_contents('php://input');
  $data = json_decode($json_data, true);
  $log->insertInboundLog("public", ["endpoint" => "api_update_prod_qty", "payload" => $json_data]);
  $line_id = $data["line_id"];
  $prd_dt = $data["prd_dt"];
  $shift = $data["shift"];
  $prd_seq = $data["prd_seq"];
  $scn_ok = $data["qty_ok"];
  $scn_ng = $data["qty_ng"];
  $ng_type = $data["ng_type"];
  $ng_loc_x = $data["ng_loc_x"];
  $ng_loc_y = $data["ng_loc_y"];
  $partno = $data["partno"];
  $lotno = $data["lotno"];
  //get line id based on line name
  $sql = "SELECT line_id FROM m_prd_line WHERE name1=:line_id AND line_ty = 'DM'";
  $stmt = $conn->prepare($sql);
  $stmt->bindValue(":line_id", $line_id, PDO::PARAM_STR);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $line_id = $row["line_id"];
    }
  } else {
    $error = $stmt->errorInfo();
    $return["status"] = false;
    $return["message"] = trim(str_replace("\n", " ", $error[2]));
    error_log($error[2] . " SQL = " . $sql);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($return);
    exit();
  }
  $stmt = null;

  $input_prod_qty_param = $cProd->getInputProductionParameter($line_id);

  if ($input_prod_qty_param == "0") {
    $sql = "UPDATE t_prd_daily_i 
          SET scn_qty_ok = :scn_ok, 
          scn_qty_ng = :scn_ng,
          prd_qty = :prd_qty 
          WHERE line_id = :line_id 
          AND prd_dt = :prd_dt 
          AND shift = :shift 
          AND prd_seq = :prd_seq";
  } else {
    $sql = "UPDATE t_prd_daily_i 
          SET scn_qty_ok = :scn_ok, 
          scn_qty_ng = :scn_ng 
          WHERE line_id = :line_id 
          AND prd_dt = :prd_dt 
          AND shift = :shift 
          AND prd_seq = :prd_seq";
  }

  $stmt = $conn->prepare($sql);
  $stmt->bindValue(":scn_ok", $scn_ok, PDO::PARAM_STR);
  if ($input_prod_qty_param == "0") {
    $stmt->bindValue(":prd_qty", $scn_ok, PDO::PARAM_STR);
  }
  $stmt->bindValue(":scn_ng", $scn_ng, PDO::PARAM_STR);
  $stmt->bindValue(":line_id", $line_id, PDO::PARAM_STR);
  $stmt->bindValue(":prd_dt", $prd_dt, PDO::PARAM_STR);
  $stmt->bindValue(":shift", $shift, PDO::PARAM_STR);
  $stmt->bindValue(":prd_seq", $prd_seq, PDO::PARAM_STR);
  if ($stmt->execute()) {
    $return["status"] = true;
    $return["message"] = "Production quantity updated successfully.";
    $prev_data = $cProd->getItemById($line_id, str_replace("-", "", $prd_dt), $shift, $prd_seq);
    $prev_dies_id = $prev_data["dies_id"];
    $prev_prd_qty = $prev_data["prd_qty"];
    $prev_ng_qty = $prev_data["scn_qty_ng"];
    if ($input_prod_qty_param == "0") {
      $cDies->updateStroke($prev_dies_id, $prev_dies_id, $prev_prd_qty, $scn_ok);
    }
    $param_ng = [];
    if ($scn_ng > 0 && !empty($ng_type)) {
      $param_ng = [
        "line_id" => $line_id,
        "prd_dt" => $prd_dt,
        "shift" => $shift,
        "prd_seq" => $prd_seq,
        "ng_qty" => $scn_ng,
        "ng_type" => $ng_type,
        "loc_x" => $ng_loc_x,
        "loc_y" => $ng_loc_y,
        "partno" => $partno,
        "lotno" => $lotno
      ];
      $ins_ng = $cProd->insertNG($param_ng);
      if ($ins_ng["status"]) {
        $cDies->updateStroke($prev_dies_id, $prev_dies_id, $prev_ng_qty, $scn_ng);
      }
    } else {
      $return["message"] .= " No NG data inserted. Qty NG is 0 or NG Type is empty.";
    }
  } else {
    $error = $stmt->errorInfo();
    $return["status"] = false;
    $return["message"] = trim(str_replace("\n", " ", $error[2]));
    error_log($error[2] . " SQL = " . $sql);
  }
  $stmt = null;
  $conn = null;

  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($return);
}

if ($action == "api_get_prod_detail") {
  $return = array();
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $line_id = $_REQUEST["line_id"];
  $prd_dt = $_REQUEST["prd_dt"];
  $shift = $_REQUEST["shift"];

  $sql = "SELECT * FROM t_prd_daily_h WHERE line_id=(SELECT line_id FROM m_prd_line WHERE name1=:line_id AND line_ty = 'DM') AND prd_dt=:prd_dt AND shift=:shift";
  $stmt = $conn->prepare($sql);
  $stmt->bindValue(":line_id", $line_id, PDO::PARAM_STR);
  $stmt->bindValue(":prd_dt", $prd_dt, PDO::PARAM_STR);
  $stmt->bindValue(":shift", $shift, PDO::PARAM_STR);
  if ($stmt->execute()) {
    $return["status"] = true;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $return["data_header"] = $row;
    }

    //get data prod detail from t_prd_daily_i
    $sql = "SELECT * FROM t_prd_daily_i WHERE line_id=:line_id AND prd_dt=:prd_dt AND shift=:shift";
    $stmt2 = $conn->prepare($sql);
    $stmt2->bindValue(":line_id", $return["data_header"]["line_id"], PDO::PARAM_STR);
    $stmt2->bindValue(":prd_dt", $prd_dt, PDO::PARAM_STR);
    $stmt2->bindValue(":shift", $shift, PDO::PARAM_STR);
    if ($stmt2->execute()) {
      while ($row = $stmt2->fetch(PDO::FETCH_ASSOC)) {
        $data_detail[] = $row;
      }
      $return["data_detail"] = $data_detail;

      //get data ng detail from t_prd_daily_ng
      $sql = "SELECT * FROM t_prd_daily_ng WHERE line_id=:line_id AND prd_dt=:prd_dt AND shift=:shift";
      $stmt3 = $conn->prepare($sql);
      $stmt3->bindValue(":line_id", $return["data_header"]["line_id"], PDO::PARAM_STR);
      $stmt3->bindValue(":prd_dt", $prd_dt, PDO::PARAM_STR);
      $stmt3->bindValue(":shift", $shift, PDO::PARAM_STR);
      if ($stmt3->execute()) {
        while ($row = $stmt3->fetch(PDO::FETCH_ASSOC)) {
          $data_ng[] = $row;
        }
        $return["data_ng"] = $data_ng;
      } else {
        $error = $stmt3->errorInfo();
        $return["status"] = false;
        $return["message"] = trim(str_replace("\n", " ", $error[2]));
        error_log($error[2]);
      }
    } else {
      $error = $stmt2->errorInfo();
      $return["status"] = false;
      $return["message"] = trim(str_replace("\n", " ", $error[2]));
      error_log($error[2]);
    }
  } else {
    $error = $stmt->errorInfo();
    $return["status"] = false;
    $return["message"] = trim(str_replace("\n", " ", $error[2]));
    error_log($error[2]);
  }
  $stmt = null;
  $stmt2 = null;
  $stmt3 = null;
  $conn = null;

  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($return);
}

if ($action == "api_get_master_shift") {
  $return = array();
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);

  $sql = "SELECT seq as shift_id, pval1 as name1 FROM m_param WHERE pid = 'SHIFT' order by seq::int ASC";
  $stmt = $conn->prepare($sql);
  if ($stmt->execute()) {
    $return["status"] = true;
    $return["data"] = $stmt->fetchAll(PDO::FETCH_ASSOC);
  } else {
    $error = $stmt->errorInfo();
    $return["status"] = false;
    $return["message"] = trim(str_replace("\n", " ", $error[2]));
    error_log($error[2]);
  }
  $stmt = null;
  $conn = null;

  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($return);
}

if ($action == "api_get_master_ng") {
  $cProd = new Production();
  $data = $cProd->getNGType();
  if (!empty($data)) {
    $return["status"] = true;
    $return["data"] = $data;
  } else {
    $return["status"] = false;
    $return["message"] = "No NG Type Data Found";
  }
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($return);
}
