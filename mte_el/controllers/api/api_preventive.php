<?php

if ($action == "api_preventive") {
  $return = array();

  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);

//  $headers = [];
//  if (function_exists("apache_request_headers")) {
//    $headers = apache_request_headers();
//    $token = $headers["access-token"];
//
//    if (empty($token)) {
//      $return["status"] = false;
//      $return["message"] = "Authorization Failed";
//      echo json_encode($return);
//      die();
//    }
//
//
//    //cek authorization
//    $sql = "SELECT usrid FROM m_user WHERE UPPER(access_token) = '" . strtoupper($token) . "'";
//    $stmt = $conn->prepare($sql);
//    $userid = "";
//    if ($stmt->execute()) {
//      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
//        $userid = $row["usrid"];
//      }
//    }
//
//    if (empty($userid)) {
//      $return["status"] = false;
//      $return["message"] = "Authorization Failed - Wrong Access Token";
//      echo json_encode($return);
//      die();
//    }
//  }

  $prev_id = $_REQUEST["preventive_id"];
  $date1 = $_REQUEST["date_time"];
  $line_code = $_REQUEST["line_code"];
  $mach_name = $_REQUEST["machine"];
  $est_time = $_REQUEST["est_time"];
  if (empty($est_time)) {
    $est_time = "0";
  }
  if (empty($prev_id)) {
    $return["status"] = false;
    $return["message"] = "Error - Preventive ID Empty";
    echo json_encode($return);
    die();
  }

  if (empty($date1)) {
    $return["status"] = false;
    $return["message"] = "Error - Date Empty";
    echo json_encode($return);
    die();
  }

  if (empty($line_code)) {
    $return["status"] = false;
    $return["message"] = "Error - Line Code Empty";
    echo json_encode($return);
    die();
  }

  $sql = "INSERT INTO emte.t_prev (prev_id,date1,line_code,mach_name,est_time) VALUES (:prev_id, :date1, :line_code, :mach_name, :est_time)";
  $stmt = $conn->prepare($sql);

  $stmt->bindValue(":prev_id", $prev_id, PDO::PARAM_STR);
  $stmt->bindValue(":date1", $date1, PDO::PARAM_STR);
  $stmt->bindValue(":line_code", $line_code, PDO::PARAM_STR);
  $stmt->bindValue(":mach_name", $mach_name, PDO::PARAM_STR);
  $stmt->bindValue(":est_time", $est_time, PDO::PARAM_STR);
  if ($stmt->execute()) {
    $return["status"] = true;
    $return["message"] = "Data Saved";
  } else {
    $return["status"] = false;
    $error = $stmt->errorInfo();
    $return["message"] = trim(str_replace("\n", " ", $error[2]));
  }

  echo json_encode($return);
  die();
}
?>