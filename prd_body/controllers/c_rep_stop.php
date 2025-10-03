<?php
if ($action == "rep_inb_stop") {
  $template["group"] = "Report";
  $template["menu"] = "Production Stop";
  $report = new Reporting();

  $date_from = date('Y-m-d');
  if (!empty($_GET["date_from"])) {
    $date_from = $_GET["date_from"];
  }

  $date_to = date('Y-m-d');
  if (!empty($_GET["date_to"])) {
    $date_to = $_GET["date_to"];
  }

  if (isset($_GET["edit"])) {
    $param = $_POST;
    $save = $report->updateStopDesc($param);
    if ($save["status"] == true) {
      header("Location: ?action=" . $action . "&date_from=$date_from&date_to=$date_to&success=Data berhasil disimpan");
    } else {
      header("Location: ?action=" . $action . "&date_from=$date_from&date_to=$date_to&error=" . $save["message"]);
    }
  }
  
  $data["list"] = $report->getListInbStop($date_from, $date_to);
  // print_r($report_detail);
  // die();
  require(TEMPLATE_PATH . "/t_rep_inb_stop.php");
}
if ($action == "rep_log_stop") {
  $template["group"] = "Report";
  $template["menu"] = "Log Edit Stop";
  $report = new Reporting();

  $date_from = date('Y-m-d');
  if (!empty($_GET["date_from"])) {
    $date_from = $_GET["date_from"];
  }

  $date_to = date('Y-m-d');
  if (!empty($_GET["date_to"])) {
    $date_to = $_GET["date_to"];
  }
  
  $data["list"] = $report->getListLogStop($date_from, $date_to);
  // print_r($report_detail);
  // die();
  require(TEMPLATE_PATH . "/t_rep_log_stop.php");
}