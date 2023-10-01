<?php 
if($action == "api_dash_stck") {
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $sql = "select count(a.*) as qty, a.matnr, b.name1 from t_io_ldlist_dtl a  
          inner join m_io_mara b on b.matnr = a.matnr 
          where a.dstat is null group by a.matnr, b.name1";
  $stmt = $conn->prepare($sql);
  $data = [];
  if ($stmt->execute() or die($sql)) {
    $i = 0;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $data[$i]["x"] = $row["matnr"];
      $data[$i]["y"] = floatval($row["qty"]);
      $i++;
    }
  }
  echo json_encode($data);
}
?>