<?php

if ($action == "rep_stock_vendor") {
  $template["group"] = "Report";
  $template["menu"] = "Stock Vendor";
  $class = new StockVendor();
  $data = [];
  $vendor = null;
  if (isset($_GET["vendor"])) {
    $vendor = $_GET["vendor"];
  }

  $matnr = null;
  if (isset($_GET["matnr"])) {
    $matnr = $_GET["matnr"];
  }
  $list_vendor = $class->getVendorList();
  $list_material = $class->getMasterMaterialList();
  $data["list"] = $class->getList($vendor, $matnr);
  require( TEMPLATE_PATH . "/t_rep_stock_v.php" );
}
?>