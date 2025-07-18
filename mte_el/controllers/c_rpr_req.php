<?php

if ($action == "t_rpr_req") {
  $template["group"] = "Transaction";
  $template["menu"] = "Order Repair Request";
  $class = new OrderRepair();
  $cManPower = new ManPower();
  $whatsapp = new Whatsapp();
  $cNumber = new BroadcastNumber();
  $data = [];
  $frm_no = $class->getStaticDocumentNumber();
  $cUser = new User();
  $user_section = $cUser->getUserSection($_SESSION[LOGIN_SESSION]);
  if (empty($user_section)) {
    $user_section[0] = "~";
  }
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
        if ($id == "0") {
          //mulai kirim whatsapp
          $confirm_link = (empty($_SERVER['HTTPS']) ? 'http' : 'https') . "://$_SERVER[HTTP_HOST]/mte_el/?action=$action&id=" . $save["id"] . "&confirm=true";
          $message = "*PT. Aisin Indonesia Automotive*" . PHP_EOL
                  . "Order Repair Request Telah dibuat" . PHP_EOL
                  . "PIC Departemen : " . $param["emp_dept"] . PHP_EOL
                  . "Waktu Terjadinya Kerusakan : " . $param["prob_dt"] . PHP_EOL
                  . "Waktu Request Repair : " . $param["req_dt"] . PHP_EOL
                  . "Content Request : " . $param["req_content"] . PHP_EOL
                  . "Mesin : " . $param["mach_id"] . PHP_EOL
                  . "Type Mold : " . $param["mold_tx"] . PHP_EOL
                  . "Nama Mesin : " . $param["mach_name"] . PHP_EOL
                  . "Maker : " . $param["mach_vndr"] . PHP_EOL
                  . "Line Code : " . $param["line_code"] . PHP_EOL;
          $get_number = $cNumber->getNumberByMenuAndSection($action, $param["sctn1"]);
          if (!empty($get_number)) {
            foreach ($get_number as $row) {
              $wa_no = preg_replace('/^0/', '+62', $row["phone_no"]);
              $send_wa = $whatsapp->sendViaRuangWA($wa_no, $message);
              sleep(3);
            }
          }
        }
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
      $list_line = $class->getMasterLine();

      $data["data"] = $class->getRequestById($id);
      if (!empty($data["data"]["line_code"])) {
        $list_mach = $class->getMasterMesinByLine($data["data"]["line_code"]);
      } else {
        $list_mach = $class->getMasterMesinByLine($list_line[0]["line_name"]);
      }
      require(TEMPLATE_PATH . "/t_rpr_req_edit.php");
    }
  } else {

    $date_from = date("Ymd", strtotime(date("Y-m-d") . " -30 day"));
    if (!empty($_GET["date_from"]) || isset($_SESSION[$action . "_date_from"])) {
      $_SESSION[$action . "_date_from"] = (!empty($_GET["date_from"])) ? $_GET["date_from"] : $_SESSION[$action . "_date_from"];
      $date_from = $_SESSION[$action . "_date_from"];
    }
    $date_to = date("Ymd");
    if (!empty($_GET["date_to"]) || isset($_SESSION[$action . "_date_to"])) {
      $_SESSION[$action . "_date_to"] = (!empty($_GET["date_to"])) ? $_GET["date_to"] : $_SESSION[$action . "_date_to"];
      $date_to = $_SESSION[$action . "_date_to"];
    }
    $stats = null;
    if (!empty($_GET["stats"]) || isset($_SESSION[$action . "_stats"])) {
      $_SESSION[$action . "_stats"] = (!empty($_GET["stats"])) ? $_GET["stats"] : $_SESSION[$action . "_stats"];
      $stats = $_SESSION[$action . "_stats"];
    }
    $type1 = null;
    if (!empty($_GET["type1"]) || isset($_SESSION[$action . "_type1"])) {
      $_SESSION[$action . "_type1"] = (!empty($_GET["type1"])) ? $_GET["type1"] : $_SESSION[$action . "_type1"];
      $type1 = $_SESSION[$action . "_type1"];
    }
    $sctn1 = null;
    if (!empty($_GET["sctn1"]) || isset($_SESSION[$action . "_sctn1"])) {
      $_SESSION[$action . "_sctn1"] = (!empty($_GET["sctn1"])) ? $_GET["sctn1"] : $_SESSION[$action . "_sctn1"];
      $sctn1 = $_SESSION[$action . "_sctn1"];
    }
    $list_type1 = $class->getMasterType();
    $list_stats = $class->getMasterStatusRequest();
    $list_sctn1 = $class->getMasterSection();
    $data["list"] = $class->getRequestList($date_from, $date_to, $stats, $type1, $sctn1, $user_section);
    require(TEMPLATE_PATH . "/t_rpr_req_list.php");
  }
}
?>