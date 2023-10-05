<?php
if ($action == "api_get_summary") {
    $param = $_REQUEST;
    $class = new Summary();

    $start_date = date("Y-m-01", strtotime($param["month"]));
    $end_date = date("Y-m-t", strtotime($param["month"]));

    $data["list"] = $class->getSummary($start_date, $end_date);
    $data["shift"] = $class->getShift($start_date, $end_date);

    $return["data"] = array(
        "list" => $data["list"],
        "shift" => $data["shift"],
    );

    echo json_encode($return);
}
?>