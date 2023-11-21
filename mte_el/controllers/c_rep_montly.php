<?php

if ($action == "rep_monthly") {
  $template["group"] = "Report";
  $template["menu"] = "Monthly Problem";
  $class = new Report();

  $month = date("m-Y");
  if (isset($_GET["date"])) {
    $month = $_GET["date"];
  }

  $data["list"] = $class->getMonthlyProblemList($month);
  require(TEMPLATE_PATH . "/t_rep_monthly.php");
}
?>