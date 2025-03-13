<?php

if (!isset($_SESSION[LOGIN_SESSION])) {
  $action = "login";
} else {
  $user = new User();
  $_SESSION["USERMENU"] = $user->getMenuByUser($_SESSION[LOGIN_SESSION]);
  $_SESSION["MENUGROUP"] = $user->getMenuGroupByUser($_SESSION[LOGIN_SESSION]);
  $_SESSION["ROLES"] = $user->getUserRole($_SESSION[LOGIN_SESSION]);
  //$_SESSION["LIFNR"] = $user->getVendorID($_SESSION[LOGIN_SESSION]);
  /* cek auth */
  $cek_auth = false;
  foreach ($_SESSION["USERMENU"] as $menu) {
    if (strtoupper($menu["menuid"]) == strtoupper($action)) {
      $cek_auth = true;
      $menu_group = $menu["groupid"];
      break;
    }
  }
  if ($action == "logout" || $action == "home" || $action == "home2" || $action == "profile" || $action == "login") {
    $cek_auth = true;
  }
  if ($cek_auth == false) {
    $error = "You don't have Authorization to view $action Page, please call System Administrator";
    require(TEMPLATE_PATH . "/t_error.php");
    die();
  }
  //check license
  $class_license = new License();
  $cek_license = $class_license->isSoftwareActivated();
  //cek berapa item yang belum di sign
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $sql = "select count(*) as cnt from emte.t_rpr_act where cek_prd_ttd is null;";
  $badge_prd = 0;
  $stmt = $conn->prepare($sql);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $badge_prd = $row["cnt"];
    }
  }
  $sql = "select count(*) as cnt from emte.t_rpr_act where cek_qas_ttd is null;";
  $badge_qas = 0;
  $stmt = $conn->prepare($sql);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $badge_qas = $row["cnt"];
    }
  }
  $sql = "select count(*) as cnt from emte.t_rpr_act where cek_mte_ttd is null;";
  $badge_mte = 0;
  $stmt = $conn->prepare($sql);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $badge_mte = $row["cnt"];
    }
  }

  $sql = "select count(*) as cnt from emte.t_rpr_act where emp_jp_ttd is null;";
  $badge_jp = 0;
  $stmt = $conn->prepare($sql);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $badge_jp = $row["cnt"];
    }
  }
}

foreach (glob(CONTROLLER_PATH . "/*.php") as $filename) {
  include $filename;
}
?>