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
      $list_stats = $class->getMasterStatus();
      $data["data"] = $class->getRequestById($id);
      require(TEMPLATE_PATH . "/t_rpr_req_edit.php");
    }
  } else {
    $date_from = null;
    if (!empty($_GET["date_from"])) {
      $date_from = $_GET["date_from"];
    }
    $date_to = null;
    if (!empty($_GET["date_to"])) {
      $date_to = $_GET["date_to"];
    }
    $stats = null;
    if (!empty($_GET["stats"])) {
      $stats = $_GET["stats"];
    }
    $list_type1 = $class->getMasterType();
    $list_stats = $class->getMasterStatus();
    $data["list"] = $class->getRequestList($date_from, $date_to, $stats);
    require(TEMPLATE_PATH . "/t_rpr_req_list.php");
  }
}
?>