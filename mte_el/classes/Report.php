<?php

class Report {

  //put your code here
  public function getOrderRepairReport() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.*, b.* FROM emte.t_rpr_req a "
            . "LEFT JOIN emte.t_rpr_act b ON b.req_id = a.req_id";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return[] = $row;
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function getMonthlyProblemList($month) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT t.*,
      (select string_agg(name1, ', ') from emte.t_rpr_act_spr where act_id = t.act_id) as part_name,
      (select string_agg(ty_new, ', ') from emte.t_rpr_act_spr where act_id = t.act_id) as part_stats,
      (select string_agg(qty::varchar, ', ') from emte.t_rpr_act_spr where act_id = t.act_id) as part_qty,
      (select sum(price * qty) from emte.t_rpr_act_spr where act_id = t.act_id) as part_price
      FROM (SELECT a.*,b.*,
      c.name1 as type_name,
      d.name1 as sctn_name,
      e.name1 as dept_name,
      f.name1 as time_name,
      g.name1 as stop_name,
      l.name1 as handle_name,
      m.name1 as resp_name,
      n.name1 as kprev_name,
      TO_CHAR(b.dt_recv, 'DD-MM-YYYY HH24:MI:SS') as dt_recv,
      b.dt_rprs,
      TO_CHAR(b.dt_rprs, 'HH24:MI') as tm_rprs,
      b.dt_rprf,
      TO_CHAR(b.dt_rprf, 'HH24:MI') as tm_rprf,
      o.name1 as dom_name,
      STRING_AGG(i.name1, ', ') as rclas_list,
      STRING_AGG(j.name1, ', ') as line_list,
      STRING_AGG(k.name1, ', ') as pic_list
      FROM emte.t_rpr_req a
      LEFT JOIN emte.t_rpr_act b ON a.req_id = b.req_id
      LEFT JOIN emte.m_type1 c ON a.type1 = c.type1 AND c.colgrp = 'req_type1'
      LEFT JOIN emte.m_type1 d ON a.sctn1 = d.type1 AND d.colgrp = 'req_sctn1'
      LEFT JOIN emte.m_dept1 e ON a.dept1 = e.dept1
      LEFT JOIN emte.m_type1 f ON a.time1 = f.type1 AND f.colgrp = 'req_time1'
      LEFT JOIN emte.m_type1 g ON b.stop6 = g.type1 AND g.colgrp = 'act_stop6'
      LEFT JOIN emte.t_rpr_act_cls h ON b.act_id = h.act_id
      LEFT JOIN emte.m_rclas i ON h.rclas = i.rclas AND i.cgrup IN ('PLAN','ACTUAL','OTH')
      LEFT JOIN emte.m_rclas j ON h.rclas = j.rclas AND j.cgrup IN ('LINE')
      LEFT JOIN emte.m_rclas k ON h.rclas = k.rclas AND k.cgrup IN ('PIC REPAIR')
      LEFT JOIN emte.m_type1 l ON b.hndl_typ = l.type1 AND l.colgrp = 'act_hndty'
      LEFT JOIN emte.m_type1 m ON b.respn = m.type1 AND m.colgrp = 'act_resp'
      LEFT JOIN emte.m_type1 n ON b.kprev = n.type1 AND n.colgrp = 'act_koprv'
      LEFT JOIN emte.m_type1 o ON b.dom_cause = o.type1 AND o.colgrp = 'act_dcaus'
      WHERE TO_CHAR(a.crt_dt, 'MM-YYYY') = '$month'
      GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,
      21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,
      41,42,43,44,45,46,47,48,49,50,51,52,53,54,55,56,57,58,59,60,
      61,62,63,64,65,66,67,68,69,70,71,72,73,74,75,76,77,78,79,80,
      81,82,83,84,85,86,87,88,89,90,91,92,93,94
      ORDER BY a.crt_dt ASC) t";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        //Format tanggal dan minggu
        $row["details_dt"] = date("d F Y", strtotime($row["prob_dt"]));
        $row["numbers_dt"] = date("d", strtotime($row["prob_dt"]));
        $row["numbers_week"] = ceil(date("j", strtotime($row["prob_dt"])) / 7);

        //Hitung diff menit & jam
        $start_time = strtotime($row["dt_rprs"]);
        $end_time = strtotime($row["dt_rprf"]);

//        list($start_minutes, $start_seconds) = explode(":", $start_time);
//        list($end_minutes, $end_seconds) = explode(":", $end_time);
//
//        $start_total_seconds = (intval($start_minutes) * 60) + $start_seconds;
//        $end_total_seconds = (intval($end_minutes) * 60) + $end_seconds;
//        $time_difference = $end_total_seconds - $start_total_seconds;
//
//        $minutes = floor($time_difference / 60);
//        $seconds = $time_difference % 60;
//        $result_time = sprintf("%02d:%02d", $minutes, $seconds);
        $time_difference = ($end_time - $start_time) / 60;

        $difference = $end_time - $start_time;
        $years = abs(floor($difference / 31536000));
        $days = abs(floor(($difference - ($years * 31536000)) / 86400));
        $hours = abs(floor($difference / 3600));
        $mins = abs(floor(($difference - ($years * 31536000) - ($days * 86400) - ($hours * 3600)) / 60)); #floor($difference / 60);
        $result_time = $hours . ":" . $mins;
        $row["diff_minutes"] = $time_difference;
        $row["diff_format"] = $result_time;

        //Konversi stop
        if (!empty($row["ln_stop"])) {
          $row["konv_stop"] = "Line Stop";
        } else {
          $row["konv_stop"] = "Tidak Line Stop";
        }

        //Konversi
        if ($row["ln_stop"] >= "0" && $row["ln_stop"] < "30") {
          $row["konv"] = "1";
        } elseif ($row["ln_stop"] >= "30" && $row["ln_stop"] < "60") {
          $row["konv"] = "2";
        } elseif ($row["ln_stop"] >= "60" && $row["ln_stop"] < "120") {
          $row["konv"] = "3";
        } elseif ($row["ln_stop"] >= "120") {
          $row["konv"] = "4";
        }

        //Tidak Stop
        $row["not_stop"] = intval($row["diff_minutes"]) - intval($row["ln_stop"]);

        //Total Waktu
        $row["tot_waktu"] = $row["wk1_tm"] + $row["wk2_tm"] + $row["wk3_tm"] + $row["wk4_tm"] + $row["wk5_tm"] + $row["wk6_tm"];

        //Total man hours
        $row["tot_man_h"] = ($row["wk1_tm"] * $row["wk1_mp"]) + ($row["wk2_tm"] * $row["wk2_mp"]) + ($row["wk3_tm"] * $row["wk3_mp"]) + ($row["wk4_tm"] * $row["wk4_mp"]) + ($row["wk5_tm"] * $row["wk5_mp"]) + ($row["wk6_tm"] * $row["wk6_mp"]);

        //konfirmasi setelah repair
        if (!empty($row["cf_qas"])) {
          $row["qas"] = "Need";
        } else {
          $row["qas"] = "No Need";
        }
        if (!empty($row["cf_mac"])) {
          $row["mac"] = "Need";
        } else {
          $row["mac"] = "No Need";
        }

        $return[] = $row;
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function getDailyMonitoring($month1, $scnt1) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "
      SELECT * FROM emte.v_rep_dmsl
      WHERE 1=1
    ";

    if (!empty($month1)) {
      $sql .= " AND TO_CHAR(date1, 'MM-YYYY') = '" . $month1 . "'";
    }
    if ($scnt1 != "") {
      $sql .= " AND sctn1 = '" . $scnt1 . "'";
    }
    $sql .= " ORDER BY date1 ASC";

    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return[] = $row;
      }
    }


    $stmt = null;
    $conn = null;
    return $return;
  }
  public function getClassMte($month) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    
    // Mulai menyusun query
    $sql = "
        WITH FilteredTransaksi AS (
            SELECT 
                b.rclas, 
                c.act_id, 
                c.dt_rprf, 
                c.dt_rprs
            FROM emte.t_rpr_act_cls b
            JOIN emte.t_rpr_act c ON c.act_id = b.act_id
            JOIN emte.t_rpr_req d ON d.req_id = c.req_id
            WHERE 1=1 "; 
            
    // Memasukkan filter bulan secara dinamis ke dalam data transaksi
    if (!empty($month)) {
        // Pastikan format string $month sesuai dengan 'MM-YYYY'
        $sql .= " AND TO_CHAR(d.crt_dt, 'MM-YYYY') = '" . $month . "'";
    }

    // Melanjutkan sisa query untuk menghitung durasi dan LEFT JOIN
    $sql .= "
        ),
        DataDurasi AS (
            SELECT
                a.name1,
                a.ord,
                COUNT(ft.act_id) AS freq,
                EXTRACT(EPOCH FROM SUM(ft.dt_rprf - ft.dt_rprs)) AS total_detik
            FROM emte.m_rclas a
            LEFT JOIN FilteredTransaksi ft ON ft.rclas = a.rclas
            WHERE a.cgrup = 'ACTUAL'
            GROUP BY a.name1, a.ord
        )
        SELECT
            name1,
            COALESCE(ROUND(CAST(total_detik / 3600 AS NUMERIC), 2), 0) AS total_jam,
            COALESCE(ROUND(CAST(total_detik / 60 AS NUMERIC), 0), 0) AS total_menit,
            freq,
            COALESCE(ROUND(CAST(
                (total_detik / NULLIF(SUM(total_detik) OVER(), 0)) * 100 
            AS NUMERIC), 2), 0) AS persentase
        FROM DataDurasi
        ORDER BY ord ASC;
    ";

    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $return[] = $row;
        }
    }

    $stmt = null;
    $conn = null;
    return $return;
  }
  public function getClassMteDtl($month) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    
    // Mulai menyusun query
    $sql = "
        WITH FilteredTransaksi AS (
            SELECT 
                b.rclas, 
                c.act_id,
                CASE 
                    WHEN COALESCE(SUM(c.ln_stop), 0) > 0 THEN 'Line Stop'
                    ELSE 'Tidak Line Stop'
                END AS status_ln_stop,
                c.dt_rprf, 
                c.dt_rprs
            FROM emte.t_rpr_act_cls b
            JOIN emte.t_rpr_act c ON c.act_id = b.act_id
            JOIN emte.t_rpr_req d ON d.req_id = c.req_id
            WHERE 1=1 "; 
            
    // Memasukkan filter bulan secara dinamis ke dalam data transaksi
    if (!empty($month)) {
        // Pastikan format string $month sesuai dengan 'MM-YYYY'
        $sql .= " AND TO_CHAR(d.crt_dt, 'MM-YYYY') = '" . $month . "'";
    }

    // Melanjutkan sisa query: Menutup CTE pertama, dan menyusun CROSS JOIN
    $sql .= "
            GROUP BY b.rclas, c.act_id, c.dt_rprf, c.dt_rprs
        ),
        MasterStatus AS (
            -- Membuat 2 baris statis untuk status Line Stop
            SELECT 'Line Stop' AS status_ln_stop
            UNION ALL
            SELECT 'Tidak Line Stop'
        ),
        BaseGrid AS (
            -- Menggabungkan master class dengan kedua status agar selalu muncul
            SELECT 
                a.rclas,
                a.name1,
                a.ord,
                s.status_ln_stop
            FROM emte.m_rclas a
            CROSS JOIN MasterStatus s
            WHERE a.cgrup = 'ACTUAL'
        ),
        DataDurasi AS (
            -- Melakukan LEFT JOIN antara master grid dengan transaksi
            SELECT
                bg.name1,
                bg.ord,
                bg.status_ln_stop,
                COUNT(ft.act_id) AS freq,
                EXTRACT(EPOCH FROM SUM(ft.dt_rprf - ft.dt_rprs)) AS total_detik
            FROM BaseGrid bg
            LEFT JOIN FilteredTransaksi ft 
                ON ft.rclas = bg.rclas AND ft.status_ln_stop = bg.status_ln_stop
            GROUP BY bg.name1, bg.ord, bg.status_ln_stop
        )
        -- Menampilkan hasil akhir
        SELECT
            name1,
            status_ln_stop AS ln_stop,
            COALESCE(ROUND(CAST(total_detik / 3600 AS NUMERIC), 2), 0) AS total_jam,
            COALESCE(ROUND(CAST(total_detik / 60 AS NUMERIC), 0), 0) AS total_menit,
            freq,
            COALESCE(ROUND(CAST(
                (total_detik / NULLIF(SUM(total_detik) OVER(), 0)) * 100 
            AS NUMERIC), 2), 0) AS persentase
        FROM DataDurasi
        ORDER BY ord ASC, ln_stop ASC;
    ";

    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $return[] = $row;
        }
    }

    $stmt = null;
    $conn = null;
    return $return;
  }

  public function getMasterDailyStd() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "
      SELECT stdid, stdval
      FROM emte.m_bdstd;
    ";

    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return[] = $row;
      }
    }


    $stmt = null;
    $conn = null;
    return $return;
  }
}

?>