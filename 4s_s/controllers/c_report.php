<?php
if ($action == "r_blue") {
    $template["group"] = "Report";
    $template["menu"] = "Report TAG Biru";
    $rep = new Report();

    $date_from = date('Ym') . "01";
    if (!empty($_GET["date_from"])) {
        $date_from = $_GET["date_from"];
    }

    $date_to = date('Ym') . "31";
    if (!empty($_GET["date_to"])) {
        $date_to = $_GET["date_to"];
    }

    $data["list"] = $rep->reportList($date_from, $date_to, 'biru');
    require(TEMPLATE_PATH . "/t_rep_blue.php");
}
if ($action == "r_red") {
    $template["group"] = "Report";
    $template["menu"] = "Report TAG Merah";
    $rep = new Report();

    $date_from = date('Ym') . "01";
    if (!empty($_GET["date_from"])) {
        $date_from = $_GET["date_from"];
    }

    $date_to = date('Ym') . "31";
    if (!empty($_GET["date_to"])) {
        $date_to = $_GET["date_to"];
    }

    $data["list"] = $rep->reportList($date_from, $date_to, 'merah');
    require(TEMPLATE_PATH . "/t_rep_red.php");
}
?>