<?php

set_time_limit(0);
include ( dirname(__FILE__, 3) . "/db.php");
include ( dirname(__FILE__, 2) . "/config.php");
include ( dirname(__FILE__, 2) . "/classes/LoadingList.php");
include ( dirname(__FILE__, 2) . "/classes/Whatsapp.php");
include ( dirname(__FILE__, 2) . "/classes/ErrorLog.php");

$cLdList = new LoadingList();
$cWa = new Whatsapp();
$conn_sql_srv = new PDO(SQLSRV_DSN, SQLSRV_USERNAME, SQLSRV_PASSWORD);
$conn_sql_srv->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//get whatsapp group number
$sql = "SELECT pval1 FROM m_param where pid = 'PULWAGRP' ORDER BY seq ASC";
$stmt = $conn->prepare($sql);
$wa_group = [];
if ($stmt->execute() or die($sql)) {
  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $wa_group[] = $row["pval1"];
  }
}

$sql = "SELECT pval1, pval3 FROM m_param WHERE pid = 'PL_LEADTIME' and seq = '1'";
$stmt = $conn->prepare($sql);
$lead_time = 1;
$pl_jam = 1;
if ($stmt->execute() or die($sql)) {
  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $lead_time = floatval($row["pval1"]);
    $pl_jam = floatval($row["pval3"]);
  }
}

$today = date("Y-m-d");
//$today = "2023-08-10";
$date_start = date("YmdHis", strtotime(date($today . " H:i:s")) - (3600 * $pl_jam));
$date_end = date("YmdHis", strtotime(date($today . " H:i:s")));
$sql = "SELECT DISTINCT "
        . "chr_cod_sykmno AS ldnum, "
        . "chr_ngp_syukka AS shipping_date, "
        . "chr_tim_syukka AS shipping_time, "
        . "CHR_COD_TOKISAKI AS customer_code, "
        . "CHR_MEI_NOUNYU AS customer_name, "
        . "CHR_COD_UKEIRE AS recv_area, "
        . "chr_ngp_syukka+''+chr_tim_syukka AS dt_time, "
        . "int_nub_noubin AS cycle "
        . "FROM tt_gig_sykmeisai "
        . "WHERE chr_ngp_syukka+''+chr_tim_syukka BETWEEN '$date_start' AND '$date_end' "
        . "AND CHR_COD_TOKISAKI IN ('7A00016','7A00034','7A00003','7A00031','7A00035') "
        . "AND CHR_COD_UKEIRE IN ('NR-K','NR','EXP','6I','1L','AA','5B51') "
        . "ORDER BY customer_name asc, recv_area ASC, cycle asc, dt_time asc";
$stmt = $conn_sql_srv->prepare($sql);
//echo $sql . "\n";
$data_main = [];
$i = 0;
$js_ms = 1000;
$jam_now = (strtotime(date("Y-m-d H:i")) * $js_ms);
//jam lead time dalam javascript
$jam_3p = ((strtotime(date("Y-m-d H:i")) + (60 * $lead_time)) * $js_ms);
$jam_3m = ((strtotime(date("Y-m-d H:i")) - (60 * $lead_time)) * $js_ms);
$data_abnormal = [];

$cust_name = "";
$js_time1_temp = "";
$js_time2_temp = "";
$x = 0;
$data_abnormal = [];
if ($stmt->execute() or die($sql)) {
  $i = 0;
  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $str_dat = substr($row["shipping_date"], 0, 4) . "-"
            . substr($row["shipping_date"], 4, 2) . "-"
            . substr($row["shipping_date"], 6, 2) . " "
            . substr($row["shipping_time"], 0, 2) . ":"
            . substr($row["shipping_time"], 2, 2) . ":"
            . substr($row["shipping_time"], 4, 2) . "";
    $js_time1 = ((strtotime($str_dat) - (60 * 30)) * $js_ms);
    $js_time2 = strtotime($str_dat) * $js_ms;

    $cek_ldlist = $cLdList->getHeaderById($row["ldnum"]);
    if (!empty($cek_ldlist)) {
      if ($cek_ldlist["stats"] == "C") {
        $color = "#00E396";
        //delay delivery
        if ($cek_ldlist["dstat"] != "D" && ( $js_time2 < $jam_now )) {
          $data_abnormal[$i]["ldnum"] = $row["ldnum"];
          $data_abnormal[$i]["stats"] = "D";
          $data_abnormal[$i]["lddat"] = date("Y-m-d H:i", strtotime($str_dat));
          $data_abnormal[$i]["cycle1"] = $row["cycle"];
          $data_abnormal[$i]["lifnr"] = $row["customer_code"];
          $data_abnormal[$i]["liftx"] = $row["customer_name"];
        }

        //delay pulling, merah
        if ($cek_ldlist["stats"] == "N" && $jam_now > $js_time2) {
          $data_abnormal[$i]["ldnum"] = $row["ldnum"];
          $data_abnormal[$i]["stats"] = "P";
          $data_abnormal[$i]["lddat"] = date("Y-m-d H:i", strtotime($str_dat));
          $data_abnormal[$i]["cycle1"] = $row["cycle"];
          $data_abnormal[$i]["lifnr"] = $row["customer_code"];
          $data_abnormal[$i]["liftx"] = $row["customer_name"];
        }

        //delay pulling, kuning
        if ($cek_ldlist["stats"] == "N" && $jam_now < $js_time2 && $js_time2 < $jam_3p) {
          $data_abnormal[$i]["ldnum"] = $row["ldnum"];
          $data_abnormal[$i]["stats"] = "P";
          $data_abnormal[$i]["lddat"] = date("Y-m-d H:i", strtotime($str_dat));
          $data_abnormal[$i]["cycle1"] = $row["cycle"];
          $data_abnormal[$i]["lifnr"] = $row["customer_code"];
          $data_abnormal[$i]["liftx"] = $row["customer_name"];
        }
        //close
        if ($cek_ldlist["dstat"] == "D") {
          $data_abnormal[$i]["ldnum"] = $row["ldnum"];
          $data_abnormal[$i]["stats"] = "C";
          $data_abnormal[$i]["lddat"] = date("Y-m-d H:i", strtotime($str_dat));
          $data_abnormal[$i]["cycle1"] = $row["cycle"];
          $data_abnormal[$i]["lifnr"] = $row["customer_code"];
          $data_abnormal[$i]["liftx"] = $row["customer_name"];
        }
      }
    } else {
      //delay pulling
      if ($jam_now > $js_time2) {
        $data_abnormal[$i]["ldnum"] = $row["ldnum"];
        $data_abnormal[$i]["stats"] = "P";
        $data_abnormal[$i]["lddat"] = date("Y-m-d H:i", strtotime($str_dat));
        $data_abnormal[$i]["cycle1"] = $row["cycle"];
        $data_abnormal[$i]["lifnr"] = $row["customer_code"];
        $data_abnormal[$i]["liftx"] = $row["customer_name"];
      }

      //jika jam diantara jam sekarang dan lead time maka kuning
      if ($js_time2 > $jam_now && $js_time1 < $jam_3p) {
        $data_abnormal[$i]["ldnum"] = $row["ldnum"];
        $data_abnormal[$i]["stats"] = "P";
        $data_abnormal[$i]["lddat"] = date("Y-m-d H:i", strtotime($str_dat));
        $data_abnormal[$i]["cycle1"] = $row["cycle"];
        $data_abnormal[$i]["lifnr"] = $row["customer_code"];
        $data_abnormal[$i]["liftx"] = $row["customer_name"];
      }
    }
    $i++;
  }
}

$sql_insert_notif = "INSERT INTO t_io_ldlist_notif (ldnum,stats,lddat,cycle1,lifnr,liftx) "
        . "VALUES (:ldnum,:stats,:lddat,:cycle1,:lifnr,:liftx)"
        . " ON CONFLICT (ldnum) "
        . "DO UPDATE SET stats = EXCLUDED.stats ";
try {
  $stmt = $conn->prepare($sql_insert_notif);
  if (!empty($data_abnormal)) {
    foreach ($data_abnormal as $row) {
      echo "INSERT LDNUM : {$row["ldnum"]} \n";
      $stmt->bindValue(":ldnum", $row["ldnum"]);
      $stmt->bindValue(":stats", $row["stats"]);
      $stmt->bindValue(":lddat", $row["lddat"]);
      $stmt->bindValue(":cycle1", $row["cycle1"]);
      $stmt->bindValue(":lifnr", $row["lifnr"]);
      $stmt->bindValue(":liftx", $row["liftx"]);
      $stmt->execute();
    }
  }
} catch (Exception $e) {
  die($e->getMessage());
}

//mulai select untuk notifkasi loading list 1 1
$single_message = "----  *DELIVERY MONITORING ALERT*  ----" . PHP_EOL .
        "CUST          : {{LIFTX}} ({{LIFNR}})" . PHP_EOL .
        "TGL             : {{LDDAT}}" . PHP_EOL .
        "CYCLE         : {{CYCLE}}" . PHP_EOL .
        "STATUS       : {{STATUS}}" . PHP_EOL .
        "LOADING LIST   : {{LDNUM}} ({{DELAY_TIME}} min)" . PHP_EOL .
        "SHIPPING TIME : {{LDTIM}}" . PHP_EOL .
        "" . PHP_EOL .
        "-----------------------------------------------";
$sql = "SELECT liftx, lifnr, TO_CHAR(lddat,'DD-MM-YYYY') as lddat,
        cycle1, stats, ldnum,
        round((((extract(epoch FROM (TO_CHAR(CURRENT_TIMESTAMP,'YYYY-MM-DD HH24:MI:00'))::timestamp)::numeric - extract(epoch FROM lddat)::numeric)) / 60),0) as delay_time,
        TO_CHAR(lddat,'HH24:MI') as ldtim
        FROM t_io_ldlist_notif WHERE isnd1 = 'N'";
$ldnums = [];
try {
  $stmt = $conn->prepare($sql);
  $stmt->execute();
  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $msg = [];
    $msg[] = $row["liftx"];
    $msg[] = $row["lifnr"];
    $msg[] = $row["lddat"];
    $msg[] = $row["cycle1"];
    if ($row["stats"] == "D") {
      $msg[] = "Delay Delivery";
    } else if ($row["stats"] == "P") {
      $msg[] = "Delay Pulling";
    } else {
      $msg[] = "OK";
    }
    $msg[] = $row["ldnum"];
    $msg[] = $row["delay_time"];
    $msg[] = $row["ldtim"];
    $the_message = str_replace(["{{LIFTX}}", "{{LIFNR}}", "{{LDDAT}}", "{{CYCLE}}", "{{STATUS}}", "{{LDNUM}}", "{{DELAY_TIME}}", "{{LDTIM}}"],
            $msg,
            $single_message);
    if (!empty($wa_group)) {
      foreach ($wa_group as $wgrp) {
        $send_wa = $cWa->sendViaRuangWA($wgrp, $the_message);
      }

      echo "SEND WA LDNUM : " . $row["ldnum"] . PHP_EOL;
      $ldnums[] = $row["ldnum"];
    }
  }

  if (!empty($ldnums)) {
    $conn->exec("UPDATE t_io_ldlist_notif SET isnd1 = 'X' WHERE ldnum IN ('" . implode("','", $ldnums) . "')");
  }
} catch (Exception $ex) {
  die($ex->getMessage());
}

//select untuk summary
$summ_message = "----  *DELIVERY MONITORING ALERT*  ----" . PHP_EOL .
        "DATE           : " . date("d-m-Y") . PHP_EOL .
        "DELAY         : {{DELAY}}" . PHP_EOL .
        "DELIVERED  : {{DELIVERED}}" . PHP_EOL .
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

  if (!empty($wa_group) && !empty($ldnums)) {
    $the_message = str_replace(["{{DELAY}}", "{{DELIVERED}}"], [$delay, $delivered], $summ_message);
    foreach ($wa_group as $wgrp) {
      $send_wa = $cWa->sendViaRuangWA($wgrp, $the_message);
    }
    echo "SEND WA SUMMARY, DELAY : " . $delay . ", DELIVERED : " . $delivered . PHP_EOL;
    $conn->exec("UPDATE t_io_ldlist_notif SET isnd2 = 'X' WHERE ldnum IN ('" . implode("','", $ldnums) . "')");
  }
} catch (Exception $ex) {
  die($ex->getMessage());
}

//select untuk yang sudah delivered
$delivered_message = "----  *DELIVERY MONITORING ALERT*  ----" . PHP_EOL .
        "CUST          : {{LIFTX}} ({{LIFNR}})" . PHP_EOL .
        "TGL             : {{LDDAT}}" . PHP_EOL .
        "CYCLE         : {{CYCLE}}" . PHP_EOL .
        "STATUS       : {{STATUS}}" . PHP_EOL .
        "LOADING LIST   : {{LDNUM}}" . PHP_EOL .
        "SHIPPING TIME : {{LDTIM}}" . PHP_EOL .
        "" . PHP_EOL .
        "-----------------------------------------------";
$sql = "SELECT liftx, lifnr, TO_CHAR(lddat,'DD-MM-YYYY') as lddat,
        cycle1, stats, ldnum,
        TO_CHAR(lddat,'HH24:MI') as ldtim
        FROM t_io_ldlist_notif WHERE isnd3 = 'N' AND stats = 'C'";

$ldnums = [];
try {
  $stmt = $conn->prepare($sql);
  $stmt->execute();
  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $msg = [];
    $msg[] = $row["liftx"];
    $msg[] = $row["lifnr"];
    $msg[] = $row["lddat"];
    $msg[] = $row["cycle1"];
    $msg[] = "Delivered";
    $msg[] = $row["ldnum"];
    $msg[] = $row["ldtim"];
    $the_message = str_replace(["{{LIFTX}}", "{{LIFNR}}", "{{LDDAT}}", "{{CYCLE}}", "{{STATUS}}", "{{LDNUM}}", "{{LDTIM}}"],
            $msg,
            $delivered_message);
    if (!empty($wa_group)) {
      foreach ($wa_group as $wgrp) {
        $send_wa = $cWa->sendViaRuangWA($wgrp, $the_message);
      }
      echo "SEND WA LDNUM DELIVERED : " . $row["ldnum"] . PHP_EOL;
      $ldnums[] = $row["ldnum"];
    }
  }

  if (!empty($ldnums)) {
    $conn->exec("UPDATE t_io_ldlist_notif SET isnd3 = 'X' WHERE ldnum IN ('" . implode("','", $ldnums) . "')");
  }
} catch (Exception $ex) {
  die($ex->getMessage());
}
?>