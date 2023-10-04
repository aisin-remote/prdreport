<?php 
if($action == "api_dash_stck") {
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $sql = "select * from t_io_mchb WHERE menge > 0";
  $stmt = $conn->prepare($sql);
  $data = [];
  if ($stmt->execute() or die($sql)) {
    $i = 0;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $data[$i]["x"] = $row["matnr"];
      $data[$i]["y"] = floatval($row["menge"]);
      $i++;
    }
  }
  echo json_encode($data);
}
?>