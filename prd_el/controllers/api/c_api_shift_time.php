<?php

if ($action == "api_get_shift_time") {
  $shift = $_REQUEST["shift"];

  $class = new ContentStopShift();
  $data_model = $class->getListTime($shift);
  echo json_encode($data_model);
}

if ($action == "api_get_shift") {
  $param = new Param();

  $shiftlist = $param->getListShift();
  echo json_encode($shiftlist);
}

if ($action == "api_del_shift_time") {
  $return = [];
  $shift_id = $_REQUEST["shift_id"];
  $time_id = $_REQUEST["time_id"];
  $srna_id = $_REQUEST["srna_id"];
  $app_id = $_REQUEST["app_id"];

  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);

  $sql = "DELETE FROM m_prd_shift_stop WHERE shift_id = '$shift_id' AND time_id = '$time_id' AND srna_id = '$srna_id' AND app_id = '$app_id'";

  $stmt = $conn->prepare($sql);

  if ($stmt->execute()) {
    $return["status"] = true;
    $return["message"] = "Data deleted";
  } else {
    $return["status"] = false;
    $return["message"] = "Failed to delete data";
  }

  echo json_encode($return);
}
