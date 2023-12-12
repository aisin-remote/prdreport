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
    if (empty($act_id)) {
      $act_id = 0;
    }
    if (isset($_POST["save"])) {
      //saat save
      $param = $_POST;
      $param["req_id"] = $id;
      $rclas = $_POST["rclas"];
      $act_rclas = [];
      if (!empty($rclas)) {
        foreach ($rclas as $row => $value) {
          $act_rclas[] = $row;
        }
      }
      $param["act_class"] = $act_rclas;
      //sparepart
      $part_id = $_POST["part_id"];
      $name1 = $_POST["name1"];
      $new = $_POST["new"];
      $old = $_POST["old"];
      $qty = $_POST["part_qty"];
      $price = $_POST["part_price"];
      $act_spart = [];
      if (!empty($part_id)) {
        foreach ($part_id as $row => $value) {
          $act_spart[$row]["part_id"] = $value;
          foreach ($name1 as $row2 => $value2) {
            if ($row2 == $value) {
              $act_spart[$row]["name1"] = $value2;
              break;
            }
          }
          foreach ($old as $row2 => $value2) {
            if ($row2 == $value) {
              $act_spart[$row]["ty_old"] = $value2;
              break;
            }
          }
          foreach ($new as $row2 => $value2) {
            if ($row2 == $value) {
              $act_spart[$row]["ty_new"] = $value2;
              break;
            }
          }
          foreach ($qty as $row2 => $value2) {
            if ($row2 == $value) {
              $act_spart[$row]["qty"] = $value2;
              break;
            }
          }
          foreach ($price as $row2 => $value2) {
            if ($row2 == $value) {
              $act_spart[$row]["price"] = $value2;
              break;
            }
          }
        }
      }
      $param["act_spart"] = $act_spart;
      $save = [];
      if ($param["act_id"] > 0) {
        $save = $class->updateActivity($param);
      } else {
        $save = $class->insertActivity($param);
      }
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Saved");
      } else {
        header("Location: ?action=" . $action . "&id=" . $id . "&error=" . $save["message"]);
      }
    } else {
      if ($act_id > 0) {
        //sudah ada data
        $data = $class->getActivityById($act_id);
      } else {
        //baru
      }
      $list_stop6 = $class->getMasterStop6();
      $list_type1 = $class->getMasterType();
      $list_sctn1 = $class->getMasterSection();
      $list_time1 = $class->getMasterTime1();
//      $list_jp = $cManPower->getJP();
//      $list_mp = $cManPower->getMP();
//      $list_ld = $cManPower->getLD();
      $list_dept = $class->getMasterDept1();
      $list_stats = $class->getMasterStatusRequest();
      $list_class = $class->getMasterActivityClass();
      $list_hndty = $class->getMasterHandlingType();
      $list_respn = $class->getMasterResponsible();
      $list_kprev = $class->getMasterKorelasiPreventive();
      $list_mspart = $cSPart->getMasterList();
      $list_dcause = $class->getMasterDominantCause();
      $data["req"] = $class->getRequestById($id);
      $list_mach = $class->getMasterMesin();
      require(TEMPLATE_PATH . "/t_rpr_act_edit.php");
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
    require(TEMPLATE_PATH . "/t_rpr_act_list.php");
  }
}
?>