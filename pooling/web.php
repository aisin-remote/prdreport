<?php

if (!isset($_SESSION[LOGIN_SESSION])) {
  $action = "login";
} else {
  $user = new User();
  $_SESSION["USERMENU"] = $user->getMenuByUser($_SESSION[LOGIN_SESSION]);
  $_SESSION["MENUGROUP"] = $user->getMenuGroupByUser($_SESSION[LOGIN_SESSION]);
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
  $free_from_auth = [];
  $free_from_auth[] = "logout";
  $free_from_auth[] = "home";
  $free_from_auth[] = "home_realtime";
  $free_from_auth[] = "profile";
  $free_from_auth[] = "login";
  $free_from_auth[] = "dashboard_stock";
  
  foreach($free_from_auth as $ffa) {
    if($action == $ffa) {
      $cek_auth = true;
      break;
    }
  }
  /*if ($action == "logout" || $action == "home" || $action == "home_realtime" || $action == "profile" || $action == "login" || $action == "dashboard_stock") {
    $cek_auth = true;
  }*/
  if ($cek_auth == false) {
    $error = "You don't have Authorization to view $action Page, please call System Administrator";
    require( TEMPLATE_PATH . "/t_error.php" );
    die();
  }
  //check license
  $class_license = new License();
  $cek_license = $class_license->isSoftwareActivated();
}

foreach (glob(CONTROLLER_PATH . "/*.php") as $filename) {
  include $filename;
}

?>