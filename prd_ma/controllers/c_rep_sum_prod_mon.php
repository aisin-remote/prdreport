<?php
if ($action == "rep_sum_prod_mon") {
    $template["group"] = "Report";
    $template["menu"] = "Monthly Production Summary";
    $rep = new Reporting();
    $dies = new Dies();

    $date_from = date('Y-m');
    if (!empty($_GET["date_from"])) {
        $date_from = $_GET["date_from"];
    }

    $date_to = date('Y-m');
    if (!empty($_GET["date_to"])) {
        $date_to = $_GET["date_to"];
    }
    $shift = $_GET["shift"];
    $line_id = $_GET["line_id"];

    $data["list"] = $rep->getListSumProdMon($date_from, $date_to,$shift,$line_id);
    $line = $dies->getLineByType();
    $shiftlist = $rep->getListShift();
    require(TEMPLATE_PATH . "/t_rep_sum_prod_mon.php");
}