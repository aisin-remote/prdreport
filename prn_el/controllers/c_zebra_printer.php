<?php

if ($action == "zebra_network_printer") {
  $template["group"] = "Master Data";
  $template["menu"] = "Zebra Network Printer";
  $data["list"];
  $class = new ZebraNetworkPrinter();
  if (isset($_GET["id"])) {
    $id = $_GET["id"];
    if (isset($_POST["save"])) {
      $param = $_POST;
      $param["crt_by"] = $_SESSION[LOGIN_SESSION];
      $param["chg_by"] = $_SESSION[LOGIN_SESSION];
      $param["ll"] = round(($param["printer_dpi"] / 25.4 ) * $param["label_height"]);
      $param["pw"] = round(($param["printer_dpi"] / 25.4 ) * $param["label_width"]);
      $save = array();
      if ($id == "0") {
        $save = $class->insert($param);
      } else {
        $save = $class->update($param);
      }
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Saved");
      } else {
        header("Location: ?action=" . $action . "&id=" . $id . "&error=" . $save["message"]);
      }
    } else if (isset($_GET["delete"])) {
      $save = $class->delete($id);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Deleted");
      } else {
        header("Location: ?action=" . $action . "&error = " . $save["message"]);
      }
    } else {
      if ($id == "0") {
        $data["data"] = array();
      } else {
        $data["data"] = $class->getById($id);
      }
      require( TEMPLATE_PATH . "/t_zebra_printer_edit.php" );
    }
  } else {
    $data["list"] = $class->getList();
    require( TEMPLATE_PATH . "/t_zebra_printer_list.php" );
  }
}
?>