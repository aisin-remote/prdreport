<?php

if ($action == "api_get_mach") {
  $mach_id = $_REQUEST["mach_id"];
  $return = array();
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $sql = "select a.* from emte.m_mach a "
          . "WHERE a.mach_id = '$mach_id' ";
  $stmt = $conn->prepare($sql);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $return = $row;
    }
  }
  $stmt = null;
  $conn = null;
  echo json_encode($return);
}

if ($action == "api_get_mspart") {
  $class = new Sparepart();
  $part_id = $_REQUEST["part_id"];
  $data = $class->getMasterById($part_id);
  echo json_encode($data);
}

if ($action == "api_getmachbyline") {
  $class = new OrderRepair();
  $line_name = $_REQUEST["line_name"];
  $data = $class->getMasterMesinByLine($line_name);
  echo json_encode($data);
}
?>