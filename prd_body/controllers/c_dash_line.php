<?php
if ($action == "dash_line") {
    $template["group"] = "";
    $template["menu"] = "Dashboard Line";
    $line = new Line();
    $class = new Production();

    $data["line"] = $line->getListLine();
    // $data["list"] = $class->getList();
    require(TEMPLATE_PATH . "/t_dash_line2.php");
}