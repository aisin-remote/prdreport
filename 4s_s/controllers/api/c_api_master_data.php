<?php
if ($action == "api_get_map") {
    $loc = new Location();

    $return = $loc->getList();

    echo json_encode($return);
}
if ($action == "api_insert_map") {
    $param = $_REQUEST;
    $loc = new Location();

    $return = $loc->insert($param);

    echo json_encode($return);
}
?>