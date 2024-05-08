<?php
if ($action == "api_list_finding") {
    $rep = new Report();

    // $date_from = "*";
    $date_from = date('Ymd', strtotime("-1 month"));
    if (!empty($_GET["date_from"])) {
        $date_from = $_GET["date_from"];
    }

    // $date_to = "*";
    $date_to = date('Ymd');
    if (!empty($_GET["date_to"])) {
        $date_to = $_GET["date_to"];
    }

    $data["biru"] = $rep->reportList($date_from, $date_to, $plant, 'biru', []);
    $data["merah"] = $rep->reportList($date_from, $date_to, $plant, 'merah', []);
    require(TEMPLATE_PATH . "/t_list_find.php");
}
if ($action == "api_get_finding") {
    $rep = new Report();

    // $date_from = "*";
    $date_from = date('Ymd', strtotime("-1 month"));
    if (!empty($_GET["date_from"])) {
        $date_from = $_GET["date_from"];
    }

    // $date_to = "*";
    $date_to = date('Ymd');
    if (!empty($_GET["date_to"])) {
        $date_to = $_GET["date_to"];
    }

    $data["biru"] = $rep->reportList($date_from, $date_to, $plant, 'biru', []);
    $data["merah"] = $rep->reportList($date_from, $date_to, $plant, 'merah', []);
    echo json_encode($data);
}
?>