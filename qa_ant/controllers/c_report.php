<?php
if ($action == "report") {
    $template["group"] = "Report";
    $template["menu"] = "Checksheet";
    $report = new Report();
    $check = new Checksheet();

    $date_from = date('Ymd');
    if (!empty($_GET["date_from"])) {
        $date_from = $_GET["date_from"];
    }

    $date_to = date('Ymd');
    if (!empty($_GET["date_to"])) {
        $date_to = $_GET["date_to"];
    }

    $shift = "*";
    if (!empty($_GET["shift"])) {
        $shift = $_GET["shift"];
    }

    $type = "*";
    if (!empty($_GET["type"])) {
        $type = $_GET["type"];
    }

    if (isset($_GET["date"])) {
        $template["menu"] = "Checksheet Detail";
        $data["list"] = $report->getListDtl($_GET["date"], $date_to, $_GET["shift"], $_GET["type"]);
        $data_type = $check->getTypeList();
        $data_shift = $check->getShiftList();
        require(TEMPLATE_PATH . "/t_report_detail.php");
    } else {
        $data["list"] = $report->getList($date_from, $date_to, $shift, $type);
        $data_type = $check->getTypeList();
        $data_shift = $check->getShiftList();
        require(TEMPLATE_PATH . "/t_report_list.php");
    }
}
?>