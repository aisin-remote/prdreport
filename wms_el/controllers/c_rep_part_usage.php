<?php

if ($action == "rep_part_usage") {
  $template["group"] = "Report";
  $template["menu"] = "Report Part Usage";
  $class = new PartUsage();

  $date_from = date("Ymd") . "000000";
  if (isset($_GET["date_from"])) {
    $date_from = date('YmdHis', strtotime($_GET["date_from"]));
  }
  $date_to = date("Ymd") . "235959";
  if (isset($_GET["date_to"])) {
    $date_to = date('YmdHis', strtotime($_GET["date_to"]));
  }
  
  $data["list"] = $class->getList($date_from, $date_to);
  require( TEMPLATE_PATH . "/t_rep_part_usage.php" );
}
?>