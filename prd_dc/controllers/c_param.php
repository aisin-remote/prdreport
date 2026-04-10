<?php
if ($action == "input_prod_qty_param") {
    $template["group"] = "Settings";
    $template["menu"] = "Input Prod. Qty. Parameter";
    $class = new Param();
    if (isset($_POST["save"])) {
        $param = $_POST;
        $pval1 = $param["pval1"];
        $data = [];
        $i = 0;
        foreach ($pval1 as $seq => $value) {
            $data[$i]["seq"] = $seq;
            $data[$i]["pval2"] = $param["pval2"][$seq];
            if ($value == "on") {
                $data[$i]["pval1"] = "1";
            } else {
                $data[$i]["pval1"] = "0";
            }
            $data[$i]["usrid"] = $_SESSION[LOGIN_SESSION];
            $i++;
        }
        // echo "<pre>";
        // print_r($data);
        // echo "</pre>";
        // die();
        $save = $class->saveInputProdQtyParam($data);
        if ($save["status"] == true) {
            header("Location: ?action=" . $action . "&success=Data%20Saved");
        } else {
            header("Location: ?action=" . $action . "&error=" . $save["message"]);
        }
    }
    $list_data = $class->getListInputProdQtyParam();
    require(TEMPLATE_PATH . "/t_input_prod_qty_param.php");
}
