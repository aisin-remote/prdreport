<?php

if ($action == "rep_stock_sato") {
  $template["group"] = "Report";
  $template["menu"] = "Stock SATO";
  $class = new Sparepart();
  $data = [];
  $vendor = null;
  if (isset($_GET["vendor"])) {
    $vendor = $_GET["vendor"];
  }

  $matnr = null;
  if (isset($_GET["matnr"])) {
    $matnr = $_GET["matnr"];
  }
  $data["list"] = $class->getStockSato();
  require( TEMPLATE_PATH . "/t_rep_stock_sato.php" );
}
?>