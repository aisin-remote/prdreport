<?php

if ($action == "api_dashboard_pooling") {
  $return = [];
  $cLdList = new LoadingList();
  $conn_sql_srv = new PDO(SQLSRV_DSN, SQLSRV_USERNAME, SQLSRV_PASSWORD);
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $sql = "SELECT pval1, pval3 FROM m_param WHERE pid = 'PL_LEADTIME' and seq = '1'";
  $stmt = $conn->prepare($sql);
  $lead_time = 1;
  if ($stmt->execute() or die($sql)) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $lead_time = floatval($row["pval1"]);
    }
  }
  $return["lead_time"] = $lead_time;
  $tanggal = date("Y-m-d");
  $today = date("Ymd");
  $next_day = date("Ymd", strtotime(date("Y-m-d") . " +1 day"));
  if (isset($_REQUEST["tanggal"])) {
    $tanggal = $_REQUEST["tanggal"];
    $today = date("Ymd", strtotime(date($_REQUEST["tanggal"])));
    $next_day = date("Ymd", strtotime(date($_REQUEST["tanggal"]) . " +1 day"));
  }

  $shift = "1";

  $current_time = floatval(date("Hi"));
  if ($current_time >= 600 && $current_time <= 1359) {
    $shift = "1";
  } else if ($current_time >= 1400 && $current_time <= 2159) {
    $shift = "2";
  } else {
    $shift = "3";
  }

  if (isset($_REQUEST["shift"])) {
    $shift = $_REQUEST["shift"];
  }

  $time_start = "060000";
  $time_end = "145900";
  if ($shift == "1") {
    $next_day = $today;
    $time_start = "060000";
    $time_end = "135959";
  } else if ($shift == "2") {
    $next_day = $today;
    $time_start = "140000";
    $time_end = "215959";
  } else {
    $time_start = "220000";
    $time_end = "055959";
  }
  //$today = "20230127"; //buat testing doang
  $sql = "SELECT DISTINCT "
          . "chr_cod_sykmno AS ldnum, "
          . "CHR_NGP_NOUNYU AS shipping_date, "
          . "chr_tim_syukka AS shipping_time, "
          . "CHR_COD_TOKISAKI AS customer_code, "
          . "CHR_MEI_NOUNYU AS customer_name, "
          . "CHR_COD_UKEIRE AS recv_area, "
          . "chr_ngp_syukka+''+chr_tim_syukka AS dt_time, "
          . "int_nub_noubin AS cycle "
          . "FROM tt_gig_sykmeisai "
          . "WHERE CHR_NGP_NOUNYU+''+chr_tim_syukka BETWEEN '" . $today . $time_start . "' AND '" . $next_day . $time_end . "' "
          . "AND CHR_COD_TOKISAKI IN ('7A00016','7A00034','7A00003','7A00031','7A00035') "
          . "AND CHR_COD_UKEIRE IN ('NR-K','M2TM','NR','EXP','6I','STR','5B51') "
          . "AND chr_cod_sykmno LIKE 'E%' "
          . "ORDER BY customer_name asc, recv_area asc, cycle asc, dt_time asc";
  $stmt = $conn_sql_srv->prepare($sql);
  //$return["sql"] = $sql;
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
  $is_abnormal = 0;
  $abnormal_data = [];
  if ($stmt->execute() or die($sql)) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      //cek apakah loading list sudah pernah ada
      $str_dat = substr($row["shipping_date"], 0, 4) . "-"
              . substr($row["shipping_date"], 4, 2) . "-"
              . substr($row["shipping_date"], 6, 2) . " "
              . substr($row["shipping_time"], 0, 2) . ":"
              . substr($row["shipping_time"], 2, 2) . ":"
              . substr($row["shipping_time"], 4, 2) . "";
      $js_time1 = ((strtotime($str_dat) - (60 * 30)) * $js_ms);
      $js_time2 = strtotime($str_dat) * $js_ms;

      $color = "#cfcfcf";
      $cek_ldlist = $cLdList->getHeaderById($row["ldnum"]);
      if (!empty($cek_ldlist)) {
        $color = "#b5b5b5";
        //jika loading list complete, warna hijau, tapi jika delay delivery warna merah
        if ($cek_ldlist["stats"] == "C") {
          $color = "#00E396";
          if ($cek_ldlist["dstat"] != "D" && ( $js_time2 < $jam_now )) {
            $color = "#FF4560";
            $data_abnormal[$i]["ldnum"] = $row["ldnum"];
            $data_abnormal[$i]["cycle"] = $row["cycle"];
            $data_abnormal[$i]["sts"] = "1";
            $data_abnormal[$i]["dtime"] = date("Y-m-d H:i", strtotime($str_dat));
            $data_abnormal[$i]["customer"] = $row["customer_name"];
            $data_abnormal[$i]["recv_area"] = $row["recv_area"];
            $data_abnormal[$i]["status"] = "Delay Pickup";
          }
        }

        //jika jam ldlist > jam sekarang dan > lead time dan status loading list masih N maka abu2
        if ($cek_ldlist["stats"] == "N" && $jam_now < $js_time2 && $js_time2 > $jam_3p) {
          $color = "#b5b5b5";
          /* $data_abnormal[$i]["ldnum"] = $row["ldnum"];
            $data_abnormal[$i]["cycle"] = $row["cycle"];
            $data_abnormal[$i]["sts"] = "2";
            $data_abnormal[$i]["dtime"] = date("Y-m-d H:i",strtotime($str_dat));
            $data_abnormal[$i]["customer"] = $row["customer_name"];
            $data_abnormal[$i]["recv_area"] = $row["recv_area"];
            $data_abnormal[$i]["status"] = "Delay Pulling";
           *
           */
        }

        //jika loading list masih N dan tanggal jam loading list lebih dari jam sekarang maka merah
        if ($cek_ldlist["stats"] == "N" && $jam_now > $js_time2) {
          $color = "#FF4560";
          $data_abnormal[$i]["ldnum"] = $row["ldnum"];
          $data_abnormal[$i]["cycle"] = $row["cycle"];
          $data_abnormal[$i]["sts"] = "2";
          $data_abnormal[$i]["dtime"] = date("Y-m-d H:i", strtotime($str_dat));
          $data_abnormal[$i]["customer"] = $row["customer_name"];
          $data_abnormal[$i]["recv_area"] = $row["recv_area"];
          $data_abnormal[$i]["status"] = "Delay Pickup";
        }

        //jika jam diantara jam sekarang dan lead time dan status loading list masih N maka kuning
        if ($cek_ldlist["stats"] == "N" && $jam_now < $js_time2 && $js_time2 < $jam_3p) {
          $color = "#FEB019";
          $data_abnormal[$i]["ldnum"] = $row["ldnum"];
          $data_abnormal[$i]["cycle"] = $row["cycle"];
          $data_abnormal[$i]["sts"] = "2";
          $data_abnormal[$i]["dtime"] = date("Y-m-d H:i", strtotime($str_dat));
          $data_abnormal[$i]["customer"] = $row["customer_name"];
          $data_abnormal[$i]["recv_area"] = $row["recv_area"];
          $data_abnormal[$i]["status"] = "Delay Pulling";
        }
        //jika sudah delivery biru
        if ($cek_ldlist["dstat"] == "D") {
          $color = "#03adfc";
          /* $data_abnormal[$i]["ldnum"] = $row["ldnum"];
            $data_abnormal[$i]["cycle"] = $row["cycle"];
            $data_abnormal[$i]["sts"] = "0";
            $data_abnormal[$i]["dtime"] = date("Y-m-d H:i",strtotime($str_dat));
            $data_abnormal[$i]["customer"] = $row["customer_name"];
            $data_abnormal[$i]["recv_area"] = $row["recv_area"];
            $data_abnormal[$i]["status"] = "Normal";
           *
           */
        }
      } else {
        //jika belum di scan
        //jika jam sekarang lebih besar dari jam loading list maka merah
        // if ($jam_now > $js_time2) {
          $color = "#C300FF";
        //   $data_abnormal[$i]["ldnum"] = $row["ldnum"];
        //   $data_abnormal[$i]["cycle"] = $row["cycle"];
        //   $data_abnormal[$i]["sts"] = "2";
        //   $data_abnormal[$i]["dtime"] = date("Y-m-d H:i", strtotime($str_dat));
        //   $data_abnormal[$i]["customer"] = $row["customer_name"];
        //   $data_abnormal[$i]["recv_area"] = $row["recv_area"];
        //   $data_abnormal[$i]["status"] = "Delay Pulling";
        //   $is_abnormal = 1;
        //   $abnormal_data["ldnum"] = $row["ldnum"];
        //   $abnormal_data["cycle"] = $row["cycle"];
        //   $abnormal_data["customer"] = $row["customer_name"];
        //   $abnormal_data["status"] = "Delay Pulling";
        // }

        //jika jam diantara jam sekarang dan lead time maka kuning
        // if ($js_time2 > $jam_now && $js_time1 < $jam_3p) {
        //   $color = "#FEB019";
        //   $data_abnormal[$i]["ldnum"] = $row["ldnum"];
        //   $data_abnormal[$i]["cycle"] = $row["cycle"];
        //   $data_abnormal[$i]["sts"] = "2";
        //   $data_abnormal[$i]["dtime"] = date("Y-m-d H:i", strtotime($str_dat));
        //   $data_abnormal[$i]["customer"] = $row["customer_name"];
        //   $data_abnormal[$i]["recv_area"] = $row["recv_area"];
        //   $data_abnormal[$i]["status"] = "Delay Pulling";
        // }

        //jika jam ldlist > jam sekarang dan > lead time maka abu2
        // if ($js_time2 > $jam_now && $js_time2 > $jam_3p) {
        //   $color = "#b5b5b5";
          /* $data_abnormal[$i]["ldnum"] = $row["ldnum"];
            $data_abnormal[$i]["cycle"] = $row["cycle"];
            $data_abnormal[$i]["sts"] = "2";
            $data_abnormal[$i]["dtime"] = date("Y-m-d H:i",strtotime($str_dat));
            $data_abnormal[$i]["customer"] = $row["customer_name"];
            $data_abnormal[$i]["recv_area"] = $row["recv_area"];
            $data_abnormal[$i]["status"] = "Delay Pulling";
           *
           */
        // }
      }
      $formatted_cust_name = str_replace(".", "", $row["customer_name"]);
      $formatted_cust_name = str_replace("PT", "", $formatted_cust_name);
      $formatted_cust_name = trim($formatted_cust_name);
      $arr_cust_name = explode(" ", $formatted_cust_name);
      $trimmed_cust_name = $arr_cust_name[0];
      if ($i == 0) {
        $cust_name = $row["customer_name"] . " - " . $row["recv_area"];
        $js_time1_temp = $js_time1;
        $js_time2_temp = $js_time2;

        $data = [];
        $data[0]["x"] = $trimmed_cust_name . " - " . $row["recv_area"];
        $data[0]["y"] = [$js_time1, $js_time2];
        $data[0]["fillColor"] = $color;
        $data_main[$x]["name"] = "C" . $row["cycle"];
        $data_main[$x]["data"] = $data;
      } else {
        if ($cust_name == ($row["customer_name"] . " - " . $row["recv_area"]) && $js_time1_temp == $js_time1 && $js_time2_temp == $js_time2) {
          $data_main[$x]["name"] = "C" . $row["cycle"];
          if ($data_main[$x]["data"]["fillColor"] == "#FF4560") {
            //jika sudah merah maka biarkan
          } else if ($data_main[$x]["data"]["fillColor"] == "#FEB019") {
            //jika kuning
            if ($color == "#FF4560") {
              //jika ada warna merah maka replace dengan yang merah
              $data_main[$x]["data"]["fillColor"] = $color;
            }
          } else if ($data_main[$x]["data"]["fillColor"] == "#00E396") {
            //jika hijau
            if ($color == "#FF4560" || $color == "#FEB019") {
              //jika ada warna merah atau kuning maka replace
              $data_main[$x]["data"]["fillColor"] = $color;
            }
          } else if ($data_main[$x]["data"]["fillColor"] == "#03adfc") {
            //jika biru
            if ($color == "#FF4560" || $color == "#FEB019" || $color == "#00E396") {
              //jika ada warna merah, kuning, hijau maka replace
              $data_main[$x]["data"]["fillColor"] = $color;
            }
          }
        } else {
          $cust_name = $row["customer_name"] . " - " . $row["recv_area"];
          $js_time1_temp = $js_time1;
          $js_time2_temp = $js_time2;
          $x++;
          $data = [];
          $data[0]["x"] = $trimmed_cust_name . " - " . $row["recv_area"];
          $data[0]["y"] = [$js_time1, $js_time2];
          $data[0]["fillColor"] = $color;
          $data_main[$x]["name"] = "C" . $row["cycle"];
          $data_main[$x]["data"] = $data;
        }
      }
      $i++;
    }
  }
  //hardcode sementara
  if ($x == 0) {

  } else {
    $x++;
  }
  $str_dat = date("Y-m-d 09:30:00");
  $js_time1 = (strtotime($str_dat) - (60 * 30)) * $js_ms;
  $js_time2 = strtotime($str_dat) * $js_ms;
  $data = [];
  $data[0]["x"] = "PROJECT SIM";
  $data[0]["y"] = [$js_time1, $js_time2];
  $data[0]["fillColor"] = "#03adfc";
  $data_main[$x]["name"] = "C1";
  $data_main[$x]["data"] = $data;
  $return["data_chart"] = $data_main;
  $return["data_abnormal"] = $data_abnormal;
  $return["server_date"] = date("d-m-Y H:i");
  $return["is_abnormal"] = $is_abnormal;
  $return["abnormal_popup"] = $abnormal_data;

  echo json_encode($return);
}

if ($action == "api_dashboard_realtime") {
  $return = [];
  $cLdList = new LoadingList();
  $conn_sql_srv = new PDO(SQLSRV_DSN, SQLSRV_USERNAME, SQLSRV_PASSWORD);
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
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
  $return["lead_time"] = $lead_time;
  $today = date("Y-m-d");
  //$today = "2023-08-10";
  $date_start = date("YmdHis", strtotime(date($today . " H:i:s")) - (3600 * $pl_jam));
  $date_end = date("YmdHis", strtotime(date($today . " H:i:s")) + (3600 * $pl_jam));
  // $sql = "SELECT DISTINCT
  //           chr_cod_sykmno AS ldnum,
  //           chr_ngp_syukka AS shipping_date,
  //           chr_tim_syukka AS shipping_time,
  //           CHR_COD_TOKISAKI AS customer_code,
  //           CHR_MEI_NOUNYU AS customer_name
  //           FROM tt_gig_sykmeisai
  //           WHERE chr_ngp_syukka = '" . $today . "'
  //           ORDER BY shipping_time asc ";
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
          . "AND CHR_COD_UKEIRE IN ('NR-K','M2TM','NR','EXP','6I','STR','5B51') "
          . "AND chr_cod_sykmno LIKE 'E%' "
          . "ORDER BY customer_name asc, recv_area ASC, cycle asc, dt_time asc";
  $stmt = $conn_sql_srv->prepare($sql);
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
  $is_abnormal = 0;
  $abnormal_data = [];
  if ($stmt->execute() or die($sql)) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      //cek apakah loading list sudah pernah ada
      $str_dat = substr($row["shipping_date"], 0, 4) . "-"
              . substr($row["shipping_date"], 4, 2) . "-"
              . substr($row["shipping_date"], 6, 2) . " "
              . substr($row["shipping_time"], 0, 2) . ":"
              . substr($row["shipping_time"], 2, 2) . ":"
              . substr($row["shipping_time"], 4, 2) . "";
      $js_time1 = ((strtotime($str_dat) - (60 * 30)) * $js_ms);
      $js_time2 = strtotime($str_dat) * $js_ms;

      $color = "#cfcfcf";
      $cek_ldlist = $cLdList->getHeaderById($row["ldnum"]);
      if (!empty($cek_ldlist)) {
        $color = "#b5b5b5";
        //jika loading list complete, warna hijau, tapi jika delay delivery warna merah
        if ($cek_ldlist["stats"] == "C") {
          $color = "#00E396";
          if ($cek_ldlist["dstat"] != "D" && ( $js_time2 < $jam_now)) {
            $color = "#FF4560";
            $data_abnormal[$i]["ldnum"] = $row["ldnum"];
            $data_abnormal[$i]["cycle"] = $row["cycle"];
            $data_abnormal[$i]["sts"] = "1";
            $data_abnormal[$i]["dtime"] = date("Y-m-d H:i", strtotime($str_dat));
            $data_abnormal[$i]["customer"] = $row["customer_name"];
            $data_abnormal[$i]["recv_area"] = $row["recv_area"];
            $data_abnormal[$i]["status"] = "Delay Delivery";
          }
        }

        //jika loading list masih N dan tanggal jam loading list lebih dari jam sekarang maka merah
        if ($cek_ldlist["stats"] == "N" && $jam_now > $js_time2) {
          $color = "#FF4560";
          $data_abnormal[$i]["ldnum"] = $row["ldnum"];
          $data_abnormal[$i]["cycle"] = $row["cycle"];
          $data_abnormal[$i]["sts"] = "2";
          $data_abnormal[$i]["dtime"] = date("Y-m-d H:i", strtotime($str_dat));
          $data_abnormal[$i]["customer"] = $row["customer_name"];
          $data_abnormal[$i]["recv_area"] = $row["recv_area"];
          $data_abnormal[$i]["status"] = "Delay Pulling";
        }

        //jika jam diantara jam sekarang dan lead time dan status loading list masih N maka kuning
        if ($cek_ldlist["stats"] == "N" && $jam_now < $js_time2 && $js_time2 < $jam_3p) {
          $color = "#FEB019";
          $data_abnormal[$i]["ldnum"] = $row["ldnum"];
          $data_abnormal[$i]["cycle"] = $row["cycle"];
          $data_abnormal[$i]["sts"] = "2";
          $data_abnormal[$i]["dtime"] = date("Y-m-d H:i", strtotime($str_dat));
          $data_abnormal[$i]["customer"] = $row["customer_name"];
          $data_abnormal[$i]["recv_area"] = $row["recv_area"];
          $data_abnormal[$i]["status"] = "Delay Pulling";
        }

        //jika jam ldlist > jam sekarang dan > lead time dan status loading list masih N maka abu2
        if ($cek_ldlist["stats"] == "N" && $jam_now < $js_time2 && $js_time2 > $jam_3p) {
          $color = "#b5b5b5";
        }
        //jika sudah delivery biru
        if ($cek_ldlist["dstat"] == "D") {
          $color = "#03adfc";
        }
      } else {
        //jika belum di scan
        //jika jam sekarang lebih besar dari jam loading list maka merah
        if ($jam_now > $js_time2) {
          $color = "#FF4560";
          $data_abnormal[$i]["ldnum"] = $row["ldnum"];
          $data_abnormal[$i]["cycle"] = $row["cycle"];
          $data_abnormal[$i]["sts"] = "2";
          $data_abnormal[$i]["dtime"] = date("Y-m-d H:i", strtotime($str_dat));
          $data_abnormal[$i]["customer"] = $row["customer_name"];
          $data_abnormal[$i]["recv_area"] = $row["recv_area"];
          $data_abnormal[$i]["status"] = "Delay Pulling";
          $is_abnormal = 1;
          $abnormal_data["ldnum"] = $row["ldnum"];
          $abnormal_data["cycle"] = $row["cycle"];
          $abnormal_data["customer"] = $row["customer_name"];
          $abnormal_data["status"] = "Delay Pulling";
        }

        //jika jam diantara jam sekarang dan lead time maka kuning
        if ($js_time2 > $jam_now && $js_time1 < $jam_3p) {
          $color = "#FEB019";
          $data_abnormal[$i]["ldnum"] = $row["ldnum"];
          $data_abnormal[$i]["cycle"] = $row["cycle"];
          $data_abnormal[$i]["sts"] = "2";
          $data_abnormal[$i]["dtime"] = date("Y-m-d H:i", strtotime($str_dat));
          $data_abnormal[$i]["customer"] = $row["customer_name"];
          $data_abnormal[$i]["recv_area"] = $row["recv_area"];
          $data_abnormal[$i]["status"] = "Delay Pulling";
        }

        //jika jam ldlist > jam sekarang dan > lead time maka abu2
        if ($js_time2 > $jam_now && $js_time2 > $jam_3p) {
          $color = "#b5b5b5";
        }
      }
      // $data_main[$i]["x"] = $row["customer_name"];
      // $data_main[$i]["y"] = [$js_time1,$js_time2];
      // $data_main[$i]["fillColor"] = $color;
      // $i++;
      $formatted_cust_name = str_replace(".", "", $row["customer_name"]);
      $formatted_cust_name = str_replace("PT", "", $formatted_cust_name);
      $formatted_cust_name = trim($formatted_cust_name);
      $arr_cust_name = explode(" ", $formatted_cust_name);
      $trimmed_cust_name = $arr_cust_name[0];
      if ($i == 0) {

        $cust_name = $row["customer_name"] . " - " . $row["recv_area"];
        $js_time1_temp = $js_time1;
        $js_time2_temp = $js_time2;

        $data = [];
        $data[0]["x"] = $trimmed_cust_name . " - " . $row["recv_area"];
        $data[0]["y"] = [$js_time1, $js_time2];
        $data[0]["fillColor"] = $color;
        $data_main[$x]["name"] = "C" . $row["cycle"];
        $data_main[$x]["data"] = $data;
      } else {
        if ($cust_name == ($row["customer_name"] . " - " . $row["recv_area"]) && $js_time1_temp == $js_time1 && $js_time2_temp == $js_time2) {
          $data_main[$x]["name"] = "C" . $row["cycle"];
          if ($data_main[$x]["data"]["fillColor"] == "#FF4560") {
            //jika sudah merah maka biarkan
          } else if ($data_main[$x]["data"]["fillColor"] == "#FEB019") {
            //jika kuning
            if ($color == "#FF4560") {
              //jika ada warna merah maka replace dengan yang merah
              $data_main[$x]["data"]["fillColor"] = $color;
            }
          } else if ($data_main[$x]["data"]["fillColor"] == "#00E396") {
            //jika hijau
            if ($color == "#FF4560" || $color == "#FEB019") {
              //jika ada warna merah atau kuning maka replace
              $data_main[$x]["data"]["fillColor"] = $color;
            }
          } else if ($data_main[$x]["data"]["fillColor"] == "#03adfc") {
            //jika biru
            if ($color == "#FF4560" || $color == "#FEB019" || $color == "#00E396") {
              //jika ada warna merah, kuning, hijau maka replace
              $data_main[$x]["data"]["fillColor"] = $color;
            }
          }
        } else {
          $cust_name = $row["customer_name"] . " - " . $row["recv_area"];
          $js_time1_temp = $js_time1;
          $js_time2_temp = $js_time2;
          $x++;
          $data = [];
          $data[0]["x"] = $trimmed_cust_name . " - " . $row["recv_area"];
          $data[0]["y"] = [$js_time1, $js_time2];
          $data[0]["fillColor"] = $color;
          $data_main[$x]["name"] = "C" . $row["cycle"];
          $data_main[$x]["data"] = $data;
        }
      }
      $i++;
    }
  }
  if ($x == 0) {

  } else {
    $x++;
  }

  $str_dat = date("Y-m-d 09:30:00");
  $js_time1 = (strtotime($str_dat) - (60 * 30)) * $js_ms;
  $js_time2 = strtotime($str_dat) * $js_ms;
  $data = [];
  $data[0]["x"] = "PROJECT SIM";
  $data[0]["y"] = [$js_time1, $js_time2];
  $data[0]["fillColor"] = "#03adfc";
  $data_main[$x]["name"] = "C1";
  $data_main[$x]["data"] = $data;
  $return["data_chart"] = $data_main;
  $return["data_abnormal"] = $data_abnormal;
  $return["server_date"] = date("d-m-Y H:i");
  //for testing only
//  $is_abnormal = 1;
//  $abnormal_data["ldnum"] = "123TEST";
//  $abnormal_data["cycle"] = "1";
//  $abnormal_data["customer"] = "Toyota Engine Plant 3";
//  $abnormal_data["status"] = "Delay Pulling";
  $return["is_abnormal"] = $is_abnormal;
  $return["abnormal_popup"] = $abnormal_data;
  echo json_encode($return);
  die();
}
?>