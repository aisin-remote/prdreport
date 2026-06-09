<?php

if ($action == "rep_class_mte") {
  $template["group"] = "Report";
  $template["menu"] = "Report Klasifikasi Maintenance";
  $class = new Report();

  $month = date("m-Y");
  if (isset($_GET["date"])) {
    $month = $_GET["date"];
  }

  $data["list"] = $class->getClassMte($month);
  require(TEMPLATE_PATH . "/t_rep_class_mte.php");
}
if ($action == "rep_class_mte_dtl") {
  $template["group"] = "Report";
  $template["menu"] = "Report Klasifikasi Maintenance Detail";
  $class = new Report();

  $month = date("m-Y");
  if (isset($_GET["date"])) {
    $month = $_GET["date"];
  }

  $data["list"] = $class->getClassMteDtl($month);
  require(TEMPLATE_PATH . "/t_rep_class_mte_dtl.php");
}
?>