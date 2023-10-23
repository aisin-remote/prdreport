<?php
if ($action == "t_rpr_act") {
  $template["group"] = "Transaction";
  $template["menu"] = "Order Repair Activity";
  $class = new OrderRepair();
  $cManPower = new ManPower();
  $cSPart = new Sparepart();
  if (isset($_GET["id"])) {
    $id = $_GET["id"];
    //cek if activity already created
    $act_id = $class->isActivityExistByRequest($id);

    if (isset($_POST["save"])) {
      //saat save
    } else {
      if ($act_id > 0) {
        //sudah ada data
        $data["data"] = $class->getActivityById($act_id);
      } else {
        //baru
      }
      $list_stop6 = $class->getMasterStop6();
      $list_mach = $class->getMasterMesin();
      $list_type1 = $class->getMasterType();
      $list_sctn1 = $class->getMasterSection();
      $list_time1 = $class->getMasterTime1();
      $list_jp = $cManPower->getJP();
      $list_mp = $cManPower->getMP();
      $list_ld = $cManPower->getLD();
      $list_dept = $class->getMasterDept1();
      $list_stats = $class->getMasterStatusRequest();
      $list_class = $class->getMasterActivityClass();
      $list_hndty = $class->getMasterHandlingType();
      $list_respn = $class->getMasterResponsible();
      $list_kprev = $class->getMasterKorelasiPreventive();
      $list_mspart = $cSPart->getMasterList();
      $data["req"] = $class->getRequestById($id);
      require(TEMPLATE_PATH . "/t_rpr_act_edit.php");
    }
  } else {
    $date_from = date("Ymd", strtotime(date("Y-m-d") . " -7 day"));
    if (!empty($_GET["date_from"])) {
      $date_from = $_GET["date_from"];
    }
    $date_to = date("Ymd");
    if (!empty($_GET["date_to"])) {
      $date_to = $_GET["date_to"];
    }
    $stats = "N";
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
    require(TEMPLATE_PATH . "/t_rpr_act_list.php");
  }
}
?>