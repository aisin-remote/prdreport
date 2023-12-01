<?php

if ($action == "rep_prev_plan") {
  $template["group"] = "Report";
  $template["menu"] = "Preventive H-3 Planning";
  $data = [];
  $date_from = date("Y-m-d");
  if (isset($_GET["date_from"])) {
    $date_from = $_GET["date_from"];
  }

  $date_to = date("Y-m-d", strtotime(date("Y-m-d") . " +3 day"));
  if (isset($_GET["date_to"])) {
    $date_to = $_GET["date_to"];
  }
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $sql = "SELECT *, TO_CHAR(date1, 'DD-MM-YYYY') as tanggal, TO_CHAR(date1, 'HH24:MI') as jam, TO_CHAR(date2, 'DD-MM-YYYY') as tanggal2, TO_CHAR(date2, 'HH24:MI') as jam2 FROM emte.t_prev WHERE 1=1 ";
  if (!empty($date_from) && !empty($date_to)) {
    $sql .= " AND TO_CHAR(date1,'YYYY-MM-DD') between '$date_from' AND '$date_to'";
  }
  $stmt = $conn->prepare($sql);
  $list = [];
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      if ($row["stats"] == "N") {
        $row["status"] = "Requested";
      } else if ($row["stats"] == "A") {
        $row["status"] = "Accepted";
      } else if ($row["stats"] == "R") {
        $row["status"] = "Rescheduled";
      } else if ($row["stats"] == "C") {
        $row["status"] = "Confirmed";
      }
      $list[] = $row;
    }
  }
  $data["list"] = $list;
  require( TEMPLATE_PATH . "/t_rep_prev_plan.php" );
}
?>