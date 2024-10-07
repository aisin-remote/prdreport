<?php
if ($action == "t_exp") {
    $template["group"] = "Transaction";
    $template["menu"] = "LOT";
    $lot = new Lot();
    $cMara = new Material();

    if (isset($_GET["id"])) {
        $id = $_GET["id"];
        $matnr = $_GET["matnr"];
        if (isset($_POST["save"])) {
            $param = $_POST;
            if ($id == "0") {
                $param["status"] = "N";
                $save = $lot->insert($param);
            } else {
                $save = $lot->update($param);
            }
            if ($save["status"] == true) {
                header("Location: ?action=" . $action . "&success=Data Saved!");
            } else {
                header("Location: ?action=" . $action . "&id=$id&error=" . $save["message"]);
            }
        }
        $data["data"] = $lot->getById($id, $matnr);
        $data["materials"] = $cMara->getList();
        require(TEMPLATE_PATH . "/t_lot_edit.php");
    } else {
        if (isset($_GET["delete"])) {
            $id = $_GET["delete"];
            $matnr = $_GET["matnr"];
            $delete = $lot->delete($id, $matnr);
            if ($delete["status"] == true) {
                header("Location: ?action=" . $action . "&success=Data Deleted!");
            } else {
                header("Location: ?action=" . $action . "&error=" . $delete["message"]);
            }
        }
        $data["list"] = $lot->getList();
        require(TEMPLATE_PATH . "/t_lot_list.php");
    }
}