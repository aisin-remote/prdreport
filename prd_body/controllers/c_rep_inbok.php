<?php
if ($action == "rep_inb_ok") {
    $template["group"] = "Report";
    $template["menu"] = "Inbound OK";
    $report = new Reporting();
  
    $date_from = date('Y-m-d');
    if (!empty($_GET["date_from"])) {
      $date_from = $_GET["date_from"];
    }
  
    $date_to = date('Y-m-d');
    if (!empty($_GET["date_to"])) {
      $date_to = $_GET["date_to"];
    }
    
    $data["list"] = $report->getListInbOK($date_from, $date_to);
    // print_r($report_detail);
    // die();
    require(TEMPLATE_PATH . "/t_rep_inb_ok.php");
  }