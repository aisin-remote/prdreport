<?php
if ($action == "manual_input") {
  $template["group"] = "Transaction";
  $template["menu"] = "Manual Input";
  $data["list"];
  $class = new Line();
  $mara = new Material();
  $ng = new Production();
  $stop = new Stop();
  // $production = new Production();
  if (isset($_POST["save"])) {
    $param = $_POST;
    $param["crtby"] = $_SESSION[LOGIN_SESSION];
    $param["chgby"] = $_SESSION[LOGIN_SESSION];

    if ($param["type"] == "ok") {
      $param["prd_dt"] = date("Y-m-d");
      $param["menge"] = $param["qty_ok"];
      $save = $ng->insertInboundSingle($param);
    } else if ($param["type"] == "ng") {
      $param["prd_dt"] = date("Y-m-d");
      $param["menge"] = $param["qty_ng"];
      $save = $ng->insertInbNGSingle($param);
    } else if ($param["type"] == "stop") {
      $param["prd_dt"] = date("Y-m-d");
      $save = $ng->insertInbStopSingle($param);
    }
    if ($save["status"] == true) {
      header("Location: ?action=" . $action . "&success=Data%20Saved");
    } else {
      header("Location: ?action=" . $action . "&error=" . $save["message"]);
    }
  } else {
    $lines = $class->getListLine();
    $matnr = $mara->getList();
    $ngs = $ng->getNGType();
    $stops = $stop->getList();
    // $device_types = $class->getDeviceType();
    require(TEMPLATE_PATH . "/t_manual_input.php");
  }
}
