<?php

class Report
{

  //put your code here
  public function getOrderRepairReport()
  {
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

  public function getMonthlyProblemList($month)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.*, b.*, c.name1 as type_name, d.name1 as sctn_name, e.name1 as dept_name, f.name1 as time_name, g.name1 as stop_name, STRING_AGG(i.name1, ', ') as rclas_list, STRING_AGG(j.name1, ', ') as line_list, STRING_AGG(k.name1, ', ') as pic_list, l.name1 as handle_name, m.name1 as resp_name, n.name1 as kprev_name, TO_CHAR(b.dt_recv, 'DD-MM-YYYY HH24:MI:SS') as dt_recv, TO_CHAR(b.dt_rprs, 'HH24:MI') as dt_rprs, TO_CHAR(b.dt_rprf, 'HH24:MI') as dt_rprf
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
    WHERE TO_CHAR(a.crt_dy, 'MM-YYYY') = '$month' 
    GROUP BY a.req_id, b.act_id, c.name1, d.name1, e.name1, f.name1, g.name1, l.name1, m.name1, n.name1
    ORDER BY a.crt_dy ASC ";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        //Format tanggal dan minggu
        $row["details_dt"] = date("d F Y", strtotime($row["prob_dt"]));
        $row["numbers_dt"] = date("d", strtotime($row["prob_dt"]));
        $row["numbers_week"] = ceil(date("j", strtotime($row["prob_dt"])) / 7);

        //Hitung diff menit & jam
        $start_time = $row["dt_rprs"];
        $end_time = $row["dt_rprf"];

        list($start_minutes, $start_seconds) = explode(":", $start_time);
        list($end_minutes, $end_seconds) = explode(":", $end_time);

        $start_total_seconds = (intval($start_minutes) * 60) + $start_seconds;
        $end_total_seconds = (intval($end_minutes) * 60) + $end_seconds;
        $time_difference = $end_total_seconds - $start_total_seconds;

        $minutes = floor($time_difference / 60);
        $seconds = $time_difference % 60;

        $result_time = sprintf("%02d:%02d", $minutes, $seconds);

        $row["diff_minutes"] = $time_difference;
        $row["diff_format"] = $result_time;

        $return[] = $row;
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }
}

?>