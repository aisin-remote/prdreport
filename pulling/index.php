<?php

set_time_limit(0);
session_start();

set_exception_handler('handleException');
$mode = "WEB";
require( "config.php" );
$media = isset($_GET["media"]) ? $_GET["media"] : "display";

/*
 *
  $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
  $arr_path = explode("/",$path);
  $action = strtolower($arr_path[(count($arr_path)-1)]);

  if(empty($action)) {
  $action =  $arr_path[(count($arr_path)-2)];
  }
  if($action == APP_DIR) {
  $action = "home";
  }
 *
 */

$action = isset($_GET["action"]) ? strtolower($_GET["action"]) : "home";
$cls_menu = new Menu();
$api_list = $cls_menu->getListApi();
$in_api = array_search($action, $api_list, true);
$_SESSION["mode"] = "WEB";
if ($in_api === false) {
  $_SESSION["mode"] = "WEB";
  include "web.php";
} else {
  $_SESSION["mode"] = "API";
  $mode = "API";
  include "api.php";
}

function handleException($exception) {
  $data["error"] = $exception->getMessage();
  $cLog = new ErrorLog();
  $cLog->insertErrorQueryLog("Syntax Error", $exception->getMessage());
//  if ($_SESSION["mode"] == "API" || $mode == "API") {
  $err_data["status"] = false;
  $err_data["message"] = $exception->getMessage();
  echo json_encode($err_data);
//  } else {
//    require( TEMPLATE_PATH . "/t_error.php" );
//  }
//  error_log($exception->getMessage());
}

?>