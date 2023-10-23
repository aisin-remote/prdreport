<?php
if ($action == "api_get_mach") {
  $mach_id = $_REQUEST["mach_id"];
  $return = array();
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $sql = "select a.*, b.name1 as line_name from m_prd_mach a 
          inner join m_prd_line b ON b.line_id = a.line_id 
          WHERE a.mach_id = '$mach_id' ";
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
?>