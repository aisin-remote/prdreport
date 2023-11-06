<?php

if ($action == "t_rpr_req") {
  $template["group"] = "Transaction";
  $template["menu"] = "Order Repair Request";
  $class = new OrderRepair();
  $cManPower = new ManPower();
  $data = [];
  if (isset($_GET["id"])) {
    $id = $_GET["id"];
    if (isset($_POST["save"])) {
      $save = [];
      $param = $_POST;
      $param["crt_by"] = $_SESSION[LOGIN_SESSION];
      if ($id == "0") {
        $save = $class->insertRequest($param);
      } else {
        $param["req_id"] = $id;
        $save = $class->updateRequest($param);
      }
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Saved");
      } else {
        header("Location: ?action=" . $action . "&id=" . $id . "&error=" . $save["message"]);
      }
    } else {
      $list_type1 = $class->getMasterType();
      $list_sctn1 = $class->getMasterSection();
      $list_time1 = $class->getMasterTime1();
      $list_jp = $cManPower->getJP();
      $list_mp = $cManPower->getMP();
      $list_ld = $cManPower->getLD();
      $list_dept = $class->getMasterDept1();
      $list_stats = $class->getMasterStatusRequest();
      $list_mach = $class->getMasterMesin();
      $data["data"] = $class->getRequestById($id);
      require(TEMPLATE_PATH . "/t_rpr_req_edit.php");
    }
  } else {

    $date_from = date("Ymd", strtotime(date("Y-m-d") . " -30 day"));
    if (!empty($_GET["date_from"])) {
      $date_from = $_GET["date_from"];
    }
    $date_to = date("Ymd");
    if (!empty($_GET["date_to"])) {
      $date_to = $_GET["date_to"];
    }
    $stats = null;
    if (!empty($_GET["stats"])) {
      $stats = $_GET["stats"];
    }
    $type1 = null;
    if (!empty($_GET["type1"])) {
      $type1 = $_GET["type1"];
    }
    $list_type1 = $class->getMasterType();
    $list_stats = $class->getMasterStatusRequest();
    $data["list"] = $class->getRequestList($date_from, $date_to, $stats, $type1);
    require(TEMPLATE_PATH . "/t_rpr_req_list.php");
  }
}
?>