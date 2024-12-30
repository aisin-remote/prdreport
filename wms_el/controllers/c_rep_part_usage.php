<?php

if ($action == "rep_part_usage") {
  $template["group"] = "Report";
  $template["menu"] = "Report Part Usage";
  $class = new Stock();
  $cPlant = new Plant();
  $cSloc = new StoreLocation();
  $cMara = new Material();

  $date_from = date("YmdHis");
  if (isset($_GET["date_from"])) {
    $date_from = date('YmdHis', strtotime($_GET["date_from"]));
  }
  $date_to = date("YmdHis");
  if (isset($_GET["date_to"])) {
    $date_to = date('YmdHis', strtotime($_GET["date_to"]));
  }
  
  $data["list"] = $class->getList($matnr, $werks, $lgort, $type, $matkl);
  require( TEMPLATE_PATH . "/t_rep_part_usage.php" );
}
?>