<?php

set_time_limit(0);
include ( dirname(__FILE__, 3) . "/db.php");
include ( dirname(__FILE__, 2) . "/config.php");
include ( dirname(__FILE__, 2) . "/classes/LoadingList.php");
include ( dirname(__FILE__, 2) . "/classes/Whatsapp.php");
include ( dirname(__FILE__, 2) . "/classes/ErrorLog.php");

$conn_sql_srv = new PDO(SQLSRV_DSN, SQLSRV_USERNAME, SQLSRV_PASSWORD);
$conn_sql_srv->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//select untuk summary
$summ_message = "----  *PULLING SYSTEM MONITORING ALERT*  ----" . PHP_EOL .
        "DATE           : " . date("d-m-Y") . PHP_EOL .
        "DELAY         : {{TOTAL}}" . PHP_EOL .
        "SOLVED  : {{DELIVERED}}" . PHP_EOL .
        "NOT SOLVED  : {{DELAY}}" . PHP_EOL .
        "" . PHP_EOL .
        "-----------------------------------------------";

$sql = "select ldnum,
        (CASE WHEN stats IN ('P','D') THEN 1 ELSE 0 END) AS delay,
        (CASE WHEN stats = 'C' THEN 1 ELSE 0 END) AS delivered from t_io_ldlist_notif
        WHERE TO_CHAR(lddat,'YYYY-MM-DD') = TO_CHAR(CURRENT_TIMESTAMP,'YYYY-MM-DD')
        AND isnd2 = 'N'";

$ldnums = [];
try {
  $stmt = $conn->prepare($sql);
  $stmt->execute();
  $delay = 0;
  $delivered = 0;
  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $delay += $row["delay"];
    $delivered += $row["delivered"];
    $ldnums[] = $row["ldnum"];
  }

  $total = $delay + $delivered;

  if (!empty($wa_group) && !empty($ldnums)) {
    $the_message = str_replace(["{{TOTAL}}", "{{DELAY}}", "{{DELIVERED}}"], [$total, $delay, $delivered], $summ_message);
    foreach ($wa_group as $wgrp) {
      $send_wa = $cWa->sendViaRuangWA($wgrp, $the_message);
    }
    echo "SEND WA SUMMARY, DELAY : " . $delay . ", DELIVERED : " . $delivered . PHP_EOL;
    $conn->exec("UPDATE t_io_ldlist_notif SET isnd2 = 'X' WHERE ldnum IN ('" . implode("','", $ldnums) . "')");
  }
} catch (Exception $ex) {
  die($ex->getMessage());
}

////select untuk yang sudah delivered
//$delivered_message = "----  *DELIVERY MONITORING ALERT*  ----" . PHP_EOL .
//        "CUST          : {{LIFTX}} ({{LIFNR}})" . PHP_EOL .
//        "TGL             : {{LDDAT}}" . PHP_EOL .
//        "CYCLE         : {{CYCLE}}" . PHP_EOL .
//        "STATUS       : {{STATUS}}" . PHP_EOL .
//        "LOADING LIST   : {{LDNUM}}" . PHP_EOL .
//        "SHIPPING TIME : {{LDTIM}}" . PHP_EOL .
//        "" . PHP_EOL .
//        "-----------------------------------------------";
//$sql = "SELECT liftx, lifnr, TO_CHAR(lddat,'DD-MM-YYYY') as lddat,
//        cycle1, stats, ldnum,
//        TO_CHAR(lddat,'HH24:MI') as ldtim
//        FROM t_io_ldlist_notif WHERE isnd3 = 'N' AND stats = 'C'";
//
//$ldnums = [];
//try {
//  $stmt = $conn->prepare($sql);
//  $stmt->execute();
//  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
//    $msg = [];
//    $msg[] = $row["liftx"];
//    $msg[] = $row["lifnr"];
//    $msg[] = $row["lddat"];
//    $msg[] = $row["cycle1"];
//    $msg[] = "Delivered";
//    $msg[] = $row["ldnum"];
//    $msg[] = $row["ldtim"];
//    $the_message = str_replace(["{{LIFTX}}", "{{LIFNR}}", "{{LDDAT}}", "{{CYCLE}}", "{{STATUS}}", "{{LDNUM}}", "{{LDTIM}}"],
//            $msg,
//            $delivered_message);
//    if (!empty($wa_group)) {
//      foreach ($wa_group as $wgrp) {
//        $send_wa = $cWa->sendViaRuangWA($wgrp, $the_message);
//      }
//      echo "SEND WA LDNUM DELIVERED : " . $row["ldnum"] . PHP_EOL;
//      $ldnums[] = $row["ldnum"];
//    }
//  }
//
//  if (!empty($ldnums)) {
//    $conn->exec("UPDATE t_io_ldlist_notif SET isnd3 = 'X' WHERE ldnum IN ('" . implode("','", $ldnums) . "')");
//  }
//} catch (Exception $ex) {
//  die($ex->getMessage());
//}
?>