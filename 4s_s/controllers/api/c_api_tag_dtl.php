<?php
if ($action == "api_tag_dtl") {
    $dept = new Dept();
    $tag = new Tag();
    $plant = new Plants();
    $mach = new Mach();

    $id = $_GET["id"];
    $id1 = $_GET["id1"];

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById($id1);
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    require(TEMPLATE_PATH . "/t_pub_tag_dtl.php");
}
