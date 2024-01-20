<?php

if ($action == "api_get_printer_list") {
  $return = array();
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $sql = "SELECT * FROM eprn.m_printer";
  $stmt = $conn->prepare($sql);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $return[] = $row;
    }
  }
  echo json_encode($return);
  die();
}

if ($action == "api_print_zpl") {
  $cPrinter = new ZebraNetworkPrinter();
  $cTemplate = new ZPLTemplate();
  $printer_ip = $_REQUEST["printer_ip"];
  $tmpl_id = $_REQUEST["tmpl_id"];
  $kunnr = $_REQUEST["kunnr"];
  $matnr = $_REQUEST["matnr"];
  $kanban = $_REQUEST["kanban"];
  $device_id = $_REQUEST["device_id"];

  $get_printer = $cPrinter->getById($printer_ip);
  $get_template = $cTemplate->getById($tmpl_id);
  $zpl_data = $get_template["text1"];
  //begin manipulate zpl_template
  $arr_find = array("{{PW}}", "{{LL}}", "{{LT}}", "{{LS}}", "{{1}}", "{{2}}", "{{3}}");
  $arr_replace = array($get_printer["pw"], $get_printer["ll"], $get_printer["lt"], $get_printer["ls"], $matnr, $kunnr, $matnr);
  $zpl_data = str_replace($arr_find, $arr_replace, $zpl_data);

  $ins_log = $cPrinter->insertPrintingLog($kanban, $zpl_data, $device_id);
  if ($ins_log["status"] == false) {
    echo json_encode($ins_log);
    die();
  }
  if (!($sock = socket_create(AF_INET, SOCK_STREAM, 0))) {
    $errorcode = socket_last_error();
    $errormsg = socket_strerror($errorcode);
    $return["status"] = false;
    $return["message"] = "Couldn't create socket: [$errorcode] $errormsg";
    echo json_encode($return);
    die();
  }

  //Connect socket to remote server
  if (!socket_connect($sock, $get_printer["printer_ip"], $get_printer["printer_port"])) {
    $errorcode = socket_last_error();
    $errormsg = socket_strerror($errorcode);

    $return["status"] = false;
    $return["message"] = "Could not connect: [$errorcode] $errormsg";
    echo json_encode($return);
    die();
  }

  //Send the message to the server
  if (!socket_send($sock, $zpl_data, strlen($zpl_data), 0)) {
    $errorcode = socket_last_error();
    $errormsg = socket_strerror($errorcode);

    $return["status"] = false;
    $return["message"] = "Could not send data: [$errorcode] $errormsg";
    echo json_encode($return);
    die();
  }

  $return["status"] = true;
  $return["message"] = "Printing Success";
  echo json_encode($return);
  die();
}

if ($action == "get_zebra_label_setting") {
  $printer_ip = $_REQUEST["printer_ip"];
  $return = array();
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  //$sql = "select pid, seq, pval1 from m_param where pid in ('ZPL_LT','ZPL_LS')";
  $sql = "SELECT * FROM eprn.m_printer WHERE printer_ip = '$printer_ip'";
  $stmt = $conn->prepare($sql);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $return[] = $row;
    }
  }
  echo json_encode($return);
  die();
}

if ($action == "reset_zebra_printer") {
  $zpl_data = "^XA^HH^XZ";
  $ip_addr = $_REQUEST["ip_addr"];
  $port = $_REQUEST["port"];

  if (!($sock = socket_create(AF_INET, SOCK_STREAM, 0))) {
    $errorcode = socket_last_error();
    $errormsg = socket_strerror($errorcode);
    $return["status"] = false;
    $return["message"] = "Couldn't create socket: [$errorcode] $errormsg";
    echo json_encode($return);
    die();
  }

  //Connect socket to remote server
  if (!socket_connect($sock, $ip_addr, $port)) {
    $errorcode = socket_last_error();
    $errormsg = socket_strerror($errorcode);

    $return["status"] = false;
    $return["message"] = "Could not connect: [$errorcode] $errormsg";
    echo json_encode($return);
    die();
  }

  //Send the message to the server
  if (!socket_send($sock, $zpl_data, strlen($zpl_data), 0)) {
    $errorcode = socket_last_error();
    $errormsg = socket_strerror($errorcode);

    $return["status"] = false;
    $return["message"] = "Could not send data: [$errorcode] $errormsg";
    echo json_encode($return);
    die();
  }

  $return["status"] = true;
  $return["message"] = "Reset Success";
  echo json_encode($return);
  die();
}

if ($action == "test_zebra_printer") {
  $class = new ZebraNetworkPrinter();
  $ip_addr = $_REQUEST["ip_addr"];
  $port = $_REQUEST["port"];
  $get_printer = $class->getById($ip_addr);
  $zpl_data = "^XA" .
          "^MMT" .
          "^PW" . $get_printer["pw"] .
          "^LL" . $get_printer["ll"] .
          "^LT" . $get_printer["lt"] .
          "^LS" . $get_printer["ls"] .
          "^MD1" +
          "^FO82,25^BQN,2,10,H,7^FDQA,881201-11900^FS" +
          "^FT0,305^A0N,31,30^FB397,1,8,C^FH^CI28^FD4020^FS^CI27" +
          "^FT0,357^A0N,31,30^FB397,1,8,C^FH^CI28^FD881201-11900^FS^CI27" +
          "^PQ1,,,Y" +
          "^XZ";

  if (!($sock = socket_create(AF_INET, SOCK_STREAM, 0))) {
    $errorcode = socket_last_error();
    $errormsg = socket_strerror($errorcode);
    $return["status"] = false;
    $return["message"] = "Couldn't create socket: [$errorcode] $errormsg";
    echo json_encode($return);
    die();
  }

  //Connect socket to remote server
  if (!socket_connect($sock, $ip_addr, $port)) {
    $errorcode = socket_last_error();
    $errormsg = socket_strerror($errorcode);

    $return["status"] = false;
    $return["message"] = "Could not connect: [$errorcode] $errormsg";
    echo json_encode($return);
    die();
  }

  //Send the message to the server
  if (!socket_send($sock, $zpl_data, strlen($zpl_data), 0)) {
    $errorcode = socket_last_error();
    $errormsg = socket_strerror($errorcode);

    $return["status"] = false;
    $return["message"] = "Could not send data: [$errorcode] $errormsg";
    echo json_encode($return);
    die();
  }

  $return["status"] = true;
  $return["message"] = "Test Print Success";
  echo json_encode($return);
  die();
}
?>