<?php
if ($action == "api_list_finding") {
    $rep = new Report();

    $date_from = "*";
    // $date_from = date('Ym') . "01";
    if (!empty($_GET["date_from"])) {
        $date_from = $_GET["date_from"];
    }

    $date_to = "*";
    // $date_to = date('Ym') . "31";
    if (!empty($_GET["date_to"])) {
        $date_to = $_GET["date_to"];
    }

    $plant = "*";
    if (!empty($_GET["plant"])) {
        $plant = $_GET["plant"];
    }

    $line = "*";
    if (!empty($_GET["line"])) {
        $line = $_GET["line"];
    }

    $data["biru"] = $rep->reportList($date_from, $date_to, $plant, $line, 'biru');
    $data["merah"] = $rep->reportList($date_from, $date_to, $plant, $line, 'merah');
    require(TEMPLATE_PATH . "/t_list_find.php");
}
?>