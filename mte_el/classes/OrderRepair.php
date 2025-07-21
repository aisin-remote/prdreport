<?php

class OrderRepair {

//put your code here
  public function getMasterType() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT * FROM emte.m_type1 WHERE 1 = 1 AND colgrp = 'req_type1' ORDER by ord ASC";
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

  public function getMasterSection() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT * FROM emte.m_type1 WHERE 1 = 1 AND colgrp = 'req_sctn1' ORDER by ord ASC";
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

  public function getMasterTime1() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT * FROM emte.m_type1 WHERE 1 = 1 AND colgrp = 'req_time1' ORDER by ord ASC";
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

  public function getMasterDept1() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT * FROM emte.m_dept1 WHERE 1 = 1 ORDER by ord ASC";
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

  public function getMasterStop6() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT * FROM emte.m_type1 WHERE 1 = 1 AND colgrp = 'act_stop6' ORDER by ord ASC";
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

  public function getMasterResponsible() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT * FROM emte.m_type1 WHERE 1 = 1 AND colgrp = 'act_resp' ORDER by ord ASC";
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

  public function getMasterKorelasiPreventive() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT * FROM emte.m_type1 WHERE 1 = 1 AND colgrp = 'act_koprv' ORDER by ord ASC";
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

  public function getMasterHandlingType() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT * FROM emte.m_type1 WHERE 1 = 1 AND colgrp = 'act_hndty' ORDER by ord ASC";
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

  public function getMasterDominantCause() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT * FROM emte.m_type1 WHERE 1 = 1 AND colgrp = 'act_dcaus' ORDER by ord ASC";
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

  public function getMasterStatusRequest() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT * FROM emte.m_stats WHERE 1 = 1 AND \"group\" = 'REQ' ORDER by ord ASC";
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

  public function getMasterMesin() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.* FROM emte.m_mach a order by line_name asc, mach_id asc ";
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

  public function getMasterMesinByLine($line_name) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.* FROM emte.m_mach a WHERE a.line_name = '$line_name' order by line_name asc, mach_id asc ";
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

  public function getMasterLine() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select distinct a.line_name FROM emte.m_mach a order by line_name asc ";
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

  public function getMasterActivityClass() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT * FROM emte.m_rclas WHERE 1 = 1 ORDER by ord ASC";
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

  public function getRequestList($date_from = null, $date_to = null, $stats = null, $type1 = null, $sctn1 = null, $user_section = []) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.*, b.name1 as type1_tx, c.name1 as sctn1_tx, d.name1 as stats_tx, act.act_id FROM emte.t_rpr_req a "
            . " LEFT JOIN emte.m_type1 b ON b.type1 = a.type1 AND b.colgrp = 'req_type1' "
            . " LEFT JOIN emte.m_type1 c ON c.type1 = a.sctn1 AND c.colgrp = 'req_sctn1' "
            . " LEFT JOIN emte.m_stats d ON d.group = 'REQ' AND d.stats = a.stats "
            . " LEFT JOIN emte.t_rpr_act act ON act.req_id = a.req_id "
            . " WHERE 1 = 1 ";
    if (!empty($date_from) && !empty($date_to)) {
      $sql .= " AND TO_CHAR(a.prob_dt,'YYYYMMDD') between '$date_from' AND '$date_to' ";
    }

    if (!empty($stats)) {
      $sql .= " AND a.stats = '$stats' ";
    }

    if (!empty($type1)) {
      $sql .= " AND a.type1 = '$type1' ";
    }

    if (!empty($sctn1)) {
      $sql .= " AND a.sctn1 = '$sctn1' ";
    }

    if (!empty($user_section)) {
      $sql .= " AND a.sctn1 IN ('" . implode("','", $user_section) . "') ";
    }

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

  public function getRequestListWithImage($date_from = null, $date_to = null, $stats = null, $type1 = null, $sctn1 = null,
          $cek_prd_ttd = null, $cek_qas_ttd = null, $cek_mte_ttd = null, $emp_jp_ttd = null, $user_section = []) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.*, b.name1 as type1_tx, c.name1 as sctn1_tx, d.name1 as stats_tx, act.act_id, "
            . " act.cek_prd_ttd, act.cek_qas_ttd, act.cek_mte_ttd, act.cek_prd_img, act.cek_qas_img, act.cek_mte_img, "
            . " act.emp_jp_ttd, act.emp_jp_img "
            . " FROM emte.t_rpr_req a "
            . " LEFT JOIN emte.m_type1 b ON b.type1 = a.type1 AND b.colgrp = 'req_type1' "
            . " LEFT JOIN emte.m_type1 c ON c.type1 = a.sctn1 AND c.colgrp = 'req_sctn1' "
            . " LEFT JOIN emte.m_stats d ON d.group = 'REQ' AND d.stats = a.stats "
            . " LEFT JOIN emte.t_rpr_act act ON act.req_id = a.req_id "
            . " WHERE 1 = 1 ";
    if (!empty($date_from) && !empty($date_to)) {
      $sql .= " AND TO_CHAR(a.prob_dt,'YYYYMMDD') between '$date_from' AND '$date_to' ";
    }

    if (!empty($stats)) {
      $sql .= " AND a.stats = '$stats' ";
    }

    if (!empty($type1)) {
      $sql .= " AND a.type1 = '$type1' ";
    }

    if (!empty($sctn1)) {
      $sql .= " AND a.sctn1 = '$sctn1' ";
    }

    if (!empty($cek_prd_ttd)) {
      if ($cek_prd_ttd == "Y") {
        $sql .= " AND act.cek_prd_ttd is not null";
      } else {
        $sql .= " AND act.cek_prd_ttd is null";
      }
    }

    if (!empty($cek_qas_ttd)) {
      if ($cek_qas_ttd == "Y") {
        $sql .= " AND act.cek_qas_ttd is not null";
      } else {
        $sql .= " AND act.cek_qas_ttd is null";
      }
    }

    if (!empty($cek_mte_ttd)) {
      if ($cek_mte_ttd == "Y") {
        $sql .= " AND act.cek_mte_ttd is not null";
      } else {
        $sql .= " AND act.cek_mte_ttd is null";
      }
    }

    if (!empty($emp_jp_ttd)) {
      if ($emp_jp_ttd == "Y") {
        $sql .= " AND act.emp_jp_ttd is not null";
      } else {
        $sql .= " AND act.emp_jp_ttd is null";
      }
    }

    if (!empty($user_section)) {
      $sql .= " AND a.sctn1 IN ('" . implode("','", $user_section) . "') ";
    }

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

  public function insertRequest($param = []) {
    $return = array();
    if (empty($param)) {
      $return["status"] = false;
      $return["message"] = "Data Empty";
    } else {
      $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
      $sql = "INSERT INTO emte.t_rpr_req (type1, sctn1, dept1, emp_dept, prob_dt, req_dt, req_content, time1, crt_by, date1, mach_id, mold_tx, mach_name, mach_vndr, prod_tx, line_code) "
              . "values (:type1, :sctn1, :dept1, :emp_dept, :prob_dt, :req_dt, :req_content, :time1, :crt_by, :date1, :mach_id, :mold_tx, :mach_name, :mach_vndr, :prod_tx, :line_code) ";
      $stmt = $conn->prepare($sql);

      $stmt->bindValue(":type1", $param["type1"], PDO::PARAM_STR);
      $stmt->bindValue(":sctn1", $param["sctn1"], PDO::PARAM_STR);
      $stmt->bindValue(":dept1", $param["dept1"], PDO::PARAM_STR);
      $stmt->bindValue(":emp_dept", $param["emp_dept"], PDO::PARAM_STR);
      $stmt->bindValue(":prob_dt", $param["prob_dt"], PDO::PARAM_STR);
      $stmt->bindValue(":req_dt", $param["req_dt"], PDO::PARAM_STR);
      $stmt->bindValue(":req_content", $param["req_content"], PDO::PARAM_STR);
      $stmt->bindValue(":time1", $param["time1"], PDO::PARAM_STR);
      $stmt->bindValue(":crt_by", $param["crt_by"], PDO::PARAM_STR);
      $stmt->bindValue(":date1", $param["date1"], (!empty($param["date1"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":mach_id", $param["mach_id"], PDO::PARAM_STR);
      $stmt->bindValue(":mold_tx", $param["mold_tx"], PDO::PARAM_STR);
      $stmt->bindValue(":mach_name", $param["mach_name"], PDO::PARAM_STR);
      $stmt->bindValue(":mach_vndr", $param["mach_vndr"], PDO::PARAM_STR);
      $stmt->bindValue(":prod_tx", $param["prod_tx"], PDO::PARAM_STR);
      $stmt->bindValue(":line_code", $param["line_code"], PDO::PARAM_STR);
      if ($stmt->execute()) {
        $return["status"] = true;
        $return["id"] = $conn->lastInsertId();
      } else {
        $error = $stmt->errorInfo();
        $return["status"] = false;
        $return["message"] = trim(str_replace("\n", " ", $error[2]));
        error_log($error[2]);
      }
      $stmt = null;
      $conn = null;
    }
    return $return;
  }

  public function updateRequest($param = []) {
    $return = array();
    if (empty($param)) {
      $return["status"] = false;
      $return["message"] = "Data Empty";
    } else {
      $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
      $sql = "UPDATE emte.t_rpr_req SET "
              . "type1 = :type1, "
              . "sctn1 = :sctn1, "
//              . "emp_jp = :emp_jp, "
//              . "emp_mp = :emp_mp, "
              . "dept1 = :dept1, "
              . "emp_dept = :emp_dept, "
              . "prob_dt = :prob_dt, "
              . "req_dt = :req_dt, "
              . "req_content = :req_content, "
              . "time1 = :time1, "
              . "date1 = :date1, mach_id = :mach_id, mold_tx = :mold_tx, mach_name = :mach_name, mach_vndr = :mach_vndr, prod_tx = :prod_tx, line_code = :line_code "
              . "WHERE req_id = :req_id ";
      $stmt = $conn->prepare($sql);
      $stmt->bindValue(":type1", $param["type1"], PDO::PARAM_STR);
      $stmt->bindValue(":sctn1", $param["sctn1"], PDO::PARAM_STR);
      $stmt->bindValue(":dept1", $param["dept1"], PDO::PARAM_STR);
      $stmt->bindValue(":emp_dept", $param["emp_dept"], PDO::PARAM_STR);
      $stmt->bindValue(":prob_dt", $param["prob_dt"], PDO::PARAM_STR);
      $stmt->bindValue(":req_dt", $param["req_dt"], PDO::PARAM_STR);
      $stmt->bindValue(":req_content", $param["req_content"], PDO::PARAM_STR);
      $stmt->bindValue(":time1", $param["time1"], PDO::PARAM_STR);
      $stmt->bindValue(":req_id", $param["req_id"], PDO::PARAM_STR);
      $stmt->bindValue(":date1", $param["date1"], PDO::PARAM_STR);
      $stmt->bindValue(":mach_id", $param["mach_id"], PDO::PARAM_STR);
      $stmt->bindValue(":mold_tx", $param["mold_tx"], PDO::PARAM_STR);
      $stmt->bindValue(":mach_name", $param["mach_name"], PDO::PARAM_STR);
      $stmt->bindValue(":mach_vndr", $param["mach_vndr"], PDO::PARAM_STR);
      $stmt->bindValue(":prod_tx", $param["prod_tx"], PDO::PARAM_STR);
      $stmt->bindValue(":line_code", $param["line_code"], PDO::PARAM_STR);
      if ($stmt->execute()) {
        $return["status"] = true;
      } else {
        $error = $stmt->errorInfo();
        $return["status"] = false;
        $return["message"] = trim(str_replace("\n", " ", $error[2]));
        error_log($error[2]);
      }
      $stmt = null;
      $conn = null;
    }
    return $return;
  }

  public function updateRequestStatus($id, $status) {
    $return = array();
    if (empty($id) || empty($status)) {
      $return["status"] = false;
      $return["message"] = "Data Empty";
    } else {
      $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
      $sql = "UPDATE emte.t_rpr_req SET "
              . "stats = :stats "
              . "WHERE req_id = :req_id ";
      $stmt = $conn->prepare($sql);
      $stmt->bindValue(":stats", strtoupper($status), PDO::PARAM_STR);
      $stmt->bindValue(":req_id", $id, PDO::PARAM_STR);
      if ($stmt->execute()) {
        $return["status"] = true;
      } else {
        $error = $stmt->errorInfo();
        $return["status"] = false;
        $return["message"] = trim(str_replace("\n", " ", $error[2]));
        error_log($error[2]);
      }
      $stmt = null;
      $conn = null;
    }
    return $return;
  }

  public function getRequestById($id) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.*, TO_CHAR(crt_dt,'YYYY-MM-DD HH24:MI') as created_date, TO_CHAR(prob_dt,'YYYY-MM-DD HH24:MI') as prob_dtx, TO_CHAR(req_dt,'YYYY-MM-DD HH24:MI') as req_dtx, b.name1 as type1_tx, c.name1 as sctn1_tx FROM emte.t_rpr_req a "
            . " LEFT JOIN emte.m_type1 b ON b.type1 = a.type1 AND b.colgrp = 'req_type1' "
            . " LEFT JOIN emte.m_type1 c ON c.type1 = a.sctn1 AND c.colgrp = 'req_sctn1' "
            . " WHERE req_id = '$id' ";

    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return = $row;
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function isActivityExistByRequest($id) {
    $return = 0;
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT act_id FROM emte.t_rpr_act WHERE req_id = '$id'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return = intval($row["act_id"]);
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function getActivityById($id) {
    $return = [];
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT * FROM emte.t_rpr_act WHERE act_id = '$id'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return["data"] = $row;
      }
    }
    $sql = "SELECT * FROM emte.t_rpr_act_cls WHERE act_id = '$id'";
    $stmt = $conn->prepare($sql);
    $act_cls = [];
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $act_cls[] = $row;
      }
    }
    $return["act_cls"] = $act_cls;
    $sql = "SELECT a.*, b.vendor, b.type1, b.meins FROM emte.t_rpr_act_spr a LEFT JOIN emte.m_spart b ON b.part_id = a.part_id WHERE act_id = '$id'";
    $stmt = $conn->prepare($sql);
    $act_spr = [];
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $act_spr[] = $row;
      }
    }
    $return["act_spr"] = $act_spr;
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function insertActivity($param = []) {
    $return = array();
    if (empty($param)) {
      $return["status"] = false;
      $return["message"] = "Data Empty";
    } else {
      $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
      $sql = "INSERT INTO emte.t_rpr_act(
              req_id, stop6, pot_bhy, cpn_bhy, cond_act, reason_1, reason_2, hndl_typ, hndl_det,
              cf_qas, cf_mac, cf_mqa, cek_prd, cek_qas, cek_mte, dom_cause, respn, kprev, dt_recv, dt_rprs, dt_rprf,
              ln_stop, no_stop, wk1_tm, wk1_mp, wk2_tm, wk2_mp, wk3_tm, wk3_mp, wk4_tm, wk4_mp, wk5_tm, wk5_mp, wk6_tm, wk6_mp,
              knprob, prev_ir, prev_ac, prev_dt, prev_apr, prev_div, prev_sec, emp_jp, emp_mp, wait_tm,
              hndl_img, hndl_img2, hndl_img3, hndl_img4, hndl_img5, no_qas )
              VALUES (
              :req_id, :stop6, :pot_bhy, :cpn_bhy, :cond_act, :reason_1, :reason_2, :hndl_typ, :hndl_det,
              :cf_qas, :cf_mac, :cf_mqa, :cek_prd, :cek_qas, :cek_mte, :dom_cause, :respn, :kprev, :dt_recv, :dt_rprs, :dt_rprf,
              :ln_stop, :no_stop, :wk1_tm, :wk1_mp, :wk2_tm, :wk2_mp, :wk3_tm, :wk3_mp, :wk4_tm, :wk4_mp, :wk5_tm, :wk5_mp, :wk6_tm, :wk6_mp,
              :knprob, :prev_ir, :prev_ac, :prev_dt, :prev_apr, :prev_div, :prev_sec, :emp_jp, :emp_mp, :wait_tm,
              :hndl_img, :hndl_img2, :hndl_img3, :hndl_img4, :hndl_img5, :no_qas)";
      $stmt = $conn->prepare($sql);
      $stmt->bindValue(":req_id", $param["req_id"], PDO::PARAM_STR);
      $stmt->bindValue(":stop6", $param["stop6"], PDO::PARAM_STR);
      $stmt->bindValue(":pot_bhy", $param["pot_bhy"], PDO::PARAM_STR);
      $stmt->bindValue(":cpn_bhy", $param["cpn_bhy"], PDO::PARAM_STR);
      $stmt->bindValue(":cond_act", $param["cond_act"], PDO::PARAM_STR);
      $stmt->bindValue(":reason_1", $param["reason_1"], PDO::PARAM_STR);
      $stmt->bindValue(":reason_2", $param["reason_2"], PDO::PARAM_STR);
      $stmt->bindValue(":hndl_typ", $param["hndl_typ"], PDO::PARAM_STR);
      $stmt->bindValue(":hndl_det", $param["hndl_det"], PDO::PARAM_STR);
      $stmt->bindValue(":cf_qas", $param["cf_qas"], PDO::PARAM_STR);
      $stmt->bindValue(":cf_mac", $param["cf_mac"], PDO::PARAM_STR);
      $stmt->bindValue(":cf_mqa", $param["cf_mqa"], PDO::PARAM_STR);
      $stmt->bindValue(":cek_prd", $param["cek_prd"], PDO::PARAM_STR);
      $stmt->bindValue(":cek_qas", $param["cek_qas"], PDO::PARAM_STR);
      $stmt->bindValue(":cek_mte", $param["cek_mte"], PDO::PARAM_STR);
      $stmt->bindValue(":dom_cause", $param["dom_cause"], PDO::PARAM_STR);
      $stmt->bindValue(":respn", $param["respn"], PDO::PARAM_STR);
      $stmt->bindValue(":kprev", $param["kprev"], PDO::PARAM_STR);
      $stmt->bindValue(":dt_recv", $param["dt_recv"], (!empty($param["dt_recv"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":dt_rprs", $param["dt_rprs"], (!empty($param["dt_rprs"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":dt_rprf", $param["dt_rprf"], (!empty($param["dt_rprf"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":ln_stop", $param["ln_stop"], (!empty($param["ln_stop"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":no_stop", $param["no_stop"], (!empty($param["no_stop"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk1_tm", $param["wk1_tm"], (!empty($param["wk1_tm"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk1_mp", $param["wk1_mp"], (!empty($param["wk1_mp"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk2_tm", $param["wk2_tm"], (!empty($param["wk2_tm"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk2_mp", $param["wk2_mp"], (!empty($param["wk2_mp"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk3_tm", $param["wk3_tm"], (!empty($param["wk3_tm"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk3_mp", $param["wk3_mp"], (!empty($param["wk3_mp"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk4_tm", $param["wk4_tm"], (!empty($param["wk4_tm"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk4_mp", $param["wk4_mp"], (!empty($param["wk4_mp"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk5_tm", $param["wk5_tm"], (!empty($param["wk5_tm"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk5_mp", $param["wk5_mp"], (!empty($param["wk5_mp"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk6_tm", $param["wk6_tm"], (!empty($param["wk6_tm"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk6_mp", $param["wk6_mp"], (!empty($param["wk6_mp"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":knprob", $param["knprob"], PDO::PARAM_STR);
      $stmt->bindValue(":prev_ir", $param["prev_ir"], PDO::PARAM_STR);
      $stmt->bindValue(":prev_ac", $param["prev_ac"], PDO::PARAM_STR);
      $stmt->bindValue(":prev_dt", $param["prev_dt"], (!empty($param["prev_dt"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":prev_apr", $param["prev_apr"], PDO::PARAM_STR);
      $stmt->bindValue(":prev_div", $param["prev_div"], PDO::PARAM_STR);
      $stmt->bindValue(":prev_sec", $param["prev_sec"], PDO::PARAM_STR);
      $stmt->bindValue(":emp_jp", $param["emp_jp"], PDO::PARAM_STR);
      $stmt->bindValue(":emp_mp", $param["emp_mp"], PDO::PARAM_STR);
      $stmt->bindValue(":wait_tm", $param["wait_tm"], (!empty($param["wait_tm"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":hndl_img", $param["hndl_img"], PDO::PARAM_STR);
      $stmt->bindValue(":hndl_img2", $param["hndl_img2"], PDO::PARAM_STR);
      $stmt->bindValue(":hndl_img3", $param["hndl_img3"], PDO::PARAM_STR);
      $stmt->bindValue(":hndl_img4", $param["hndl_img4"], PDO::PARAM_STR);
      $stmt->bindValue(":hndl_img5", $param["hndl_img5"], PDO::PARAM_STR);
      $stmt->bindValue(":no_qas", $param["no_qas"], PDO::PARAM_STR);
      if ($stmt->execute()) {
        $return["status"] = true;
        $act_id = $conn->lastInsertId();
        $this->insertActivityClass($act_id, $param["act_class"]);
        $this->insertActivitySparePart($act_id, $param["act_spart"]);
        $this->updateRepairRequestStatus($param["req_id"], "P");
      } else {
        $error = $stmt->errorInfo();
        $return["status"] = false;
        $return["message"] = trim(str_replace("\n", " ", $error[2]));
        error_log($error[2]);
      }
      $stmt = null;
      $conn = null;
    }
    return $return;
  }

  public function updateActivity($param = []) {
    $return = array();
    if (empty($param)) {
      $return["status"] = false;
      $return["message"] = "Data Empty";
    } else {
      $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
      $sql = "UPDATE emte.t_rpr_act SET stop6 = :stop6, pot_bhy = :pot_bhy, cpn_bhy = :cpn_bhy, cond_act = :cond_act, "
              . "reason_1 = :reason_1, reason_2 = :reason_2, hndl_typ = :hndl_typ, hndl_det = :hndl_det, cf_qas = :cf_qas, "
              . "cf_mac = :cf_mac, cf_mqa = :cf_mqa, cek_prd = :cek_prd, cek_qas = :cek_qas, cek_mte = :cek_mte, dom_cause = :dom_cause, "
              . "respn = :respn, kprev = :kprev, dt_recv = :dt_recv, dt_rprs = :dt_rprs, dt_rprf = :dt_rprf, ln_stop = :ln_stop, "
              . "no_stop = :no_stop, wk1_tm = :wk1_tm, wk1_mp = :wk1_mp, wk2_tm = :wk2_tm, wk2_mp = :wk2_mp, "
              . "wk3_tm = :wk3_tm, wk3_mp = :wk3_mp, wk4_tm = :wk4_tm, wk4_mp = :wk4_mp, wk5_tm = :wk5_tm, wk5_mp = :wk5_mp, "
              . "wk6_tm = :wk6_tm, wk6_mp = :wk6_mp, knprob = :knprob, prev_ir = :prev_ir, prev_ac = :prev_ac, prev_dt = :prev_dt, "
              . "prev_apr = :prev_apr, prev_div = :prev_div, prev_sec = :prev_sec, emp_jp = :emp_jp, emp_mp = :emp_mp, wait_tm = :wait_tm,"
              . "hndl_img = :hndl_img, hndl_img2 = :hndl_img2, hndl_img3 = :hndl_img3, hndl_img4 = :hndl_img4, hndl_img5 = :hndl_img5, "
              . "no_qas = :no_qas "
              . "WHERE act_id = :act_id AND req_id = :req_id ";
      $stmt = $conn->prepare($sql);
      $stmt->bindValue(":act_id", $param["act_id"], PDO::PARAM_STR);
      $stmt->bindValue(":req_id", $param["req_id"], PDO::PARAM_STR);
      $stmt->bindValue(":stop6", $param["stop6"], PDO::PARAM_STR);
      $stmt->bindValue(":pot_bhy", $param["pot_bhy"], PDO::PARAM_STR);
      $stmt->bindValue(":cpn_bhy", $param["cpn_bhy"], PDO::PARAM_STR);
      $stmt->bindValue(":cond_act", $param["cond_act"], PDO::PARAM_STR);
      $stmt->bindValue(":reason_1", $param["reason_1"], PDO::PARAM_STR);
      $stmt->bindValue(":reason_2", $param["reason_2"], PDO::PARAM_STR);
      $stmt->bindValue(":hndl_typ", $param["hndl_typ"], PDO::PARAM_STR);
      $stmt->bindValue(":hndl_det", $param["hndl_det"], PDO::PARAM_STR);
      $stmt->bindValue(":cf_qas", $param["cf_qas"], PDO::PARAM_STR);
      $stmt->bindValue(":cf_mac", $param["cf_mac"], PDO::PARAM_STR);
      $stmt->bindValue(":cf_mqa", $param["cf_mqa"], PDO::PARAM_STR);
      $stmt->bindValue(":cek_prd", $param["cek_prd"], PDO::PARAM_STR);
      $stmt->bindValue(":cek_qas", $param["cek_qas"], PDO::PARAM_STR);
      $stmt->bindValue(":cek_mte", $param["cek_mte"], PDO::PARAM_STR);
      $stmt->bindValue(":dom_cause", $param["dom_cause"], PDO::PARAM_STR);
      $stmt->bindValue(":respn", $param["respn"], PDO::PARAM_STR);
      $stmt->bindValue(":kprev", $param["kprev"], PDO::PARAM_STR);
      $stmt->bindValue(":dt_recv", $param["dt_recv"], (!empty($param["dt_recv"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":dt_rprs", $param["dt_rprs"], (!empty($param["dt_rprs"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":dt_rprf", $param["dt_rprf"], (!empty($param["dt_rprf"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":ln_stop", $param["ln_stop"], (!empty($param["ln_stop"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":no_stop", $param["no_stop"], (!empty($param["no_stop"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk1_tm", $param["wk1_tm"], (!empty($param["wk1_tm"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk1_mp", $param["wk1_mp"], (!empty($param["wk1_mp"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk2_tm", $param["wk2_tm"], (!empty($param["wk2_tm"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk2_mp", $param["wk2_mp"], (!empty($param["wk2_mp"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk3_tm", $param["wk3_tm"], (!empty($param["wk3_tm"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk3_mp", $param["wk3_mp"], (!empty($param["wk3_mp"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk4_tm", $param["wk4_tm"], (!empty($param["wk4_tm"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk4_mp", $param["wk4_mp"], (!empty($param["wk4_mp"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk5_tm", $param["wk5_tm"], (!empty($param["wk5_tm"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk5_mp", $param["wk5_mp"], (!empty($param["wk5_mp"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk6_tm", $param["wk6_tm"], (!empty($param["wk6_tm"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":wk6_mp", $param["wk6_mp"], (!empty($param["wk6_mp"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":knprob", $param["knprob"], PDO::PARAM_STR);
      $stmt->bindValue(":prev_ir", $param["prev_ir"], PDO::PARAM_STR);
      $stmt->bindValue(":prev_ac", $param["prev_ac"], PDO::PARAM_STR);
      $stmt->bindValue(":prev_dt", $param["prev_dt"], (!empty($param["prev_dt"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":prev_apr", $param["prev_apr"], PDO::PARAM_STR);
      $stmt->bindValue(":prev_div", $param["prev_div"], PDO::PARAM_STR);
      $stmt->bindValue(":prev_sec", $param["prev_sec"], PDO::PARAM_STR);
      $stmt->bindValue(":emp_jp", $param["emp_jp"], PDO::PARAM_STR);
      $stmt->bindValue(":emp_mp", $param["emp_mp"], PDO::PARAM_STR);
      $stmt->bindValue(":wait_tm", $param["wait_tm"], (!empty($param["wait_tm"])) ? PDO::PARAM_STR : PDO::PARAM_NULL);
      $stmt->bindValue(":hndl_img", $param["hndl_img"], PDO::PARAM_STR);
      $stmt->bindValue(":hndl_img2", $param["hndl_img2"], PDO::PARAM_STR);
      $stmt->bindValue(":hndl_img3", $param["hndl_img3"], PDO::PARAM_STR);
      $stmt->bindValue(":hndl_img4", $param["hndl_img4"], PDO::PARAM_STR);
      $stmt->bindValue(":hndl_img5", $param["hndl_img5"], PDO::PARAM_STR);
      $stmt->bindValue(":no_qas", $param["no_qas"], PDO::PARAM_STR);
      if ($stmt->execute()) {
        $return["status"] = true;
        $act_id = $param["act_id"];
        $this->insertActivityClass($act_id, $param["act_class"]);
        $this->insertActivitySparePart($act_id, $param["act_spart"]);
      } else {
        $error = $stmt->errorInfo();
        $return["status"] = false;
        $return["message"] = trim(str_replace("\n", " ", $error[2]));
        error_log($error[2]);
      }
      $stmt = null;
      $conn = null;
    }
    return $return;
  }

  public function insertActivityClass($act_id, $act_class = []) {
    $return = [];
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql_del = "DELETE FROM emte.t_rpr_act_cls WHERE act_id = '$act_id'";
    $conn->exec($sql_del);
    $sql_ins = "INSERT INTO emte.t_rpr_act_cls (act_id, rclas) VALUES ";
    $data_ins = [];
    if (!empty($act_class)) {
      foreach ($act_class as $row) {
        $data_ins[] = "('$act_id', '" . $row . "')";
      }
      $sql_ins .= implode(", ", $data_ins);
      $stmt = $conn->prepare($sql_ins);
      if ($stmt->execute()) {
        $return["status"] = true;
      } else {
        $error = $stmt->errorInfo();
        $return["status"] = false;
        $return["message"] = trim(str_replace("\n", " ", $error[2]));
      }
    } else {
      $return["status"] = true;
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function insertActivitySparePart($act_id, $act_spart = []) {
    $return = [];
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql_del = "DELETE FROM emte.t_rpr_act_spr WHERE act_id = '$act_id'";
    $conn->exec($sql_del);
    $sql_ins = "INSERT INTO emte.t_rpr_act_spr (act_id, part_id, name1, ty_new, ty_old, qty, price) VALUES ";
    $data_ins = [];
    if (!empty($act_spart)) {
      foreach ($act_spart as $row) {
        $data_ins[] = "('$act_id', '" . $row["part_id"] . "', '" . $row["name1"] . "', '" . $row["ty_new"] . "', '" . $row["ty_old"] . "', '" . $row["qty"] . "', '" . $row["price"] . "')";
      }
      $sql_ins .= implode(", ", $data_ins);
      $stmt = $conn->prepare($sql_ins);
      if ($stmt->execute()) {
        $return["status"] = true;
      } else {
        $error = $stmt->errorInfo();
        $return["status"] = false;
        $return["message"] = trim(str_replace("\n", " ", $error[2]));
      }
    } else {
      $return["status"] = true;
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function updateRepairRequestStatus($req_id, $status) {
    $return = [];
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "UPDATE emte.t_rpr_req SET stats = '$status' WHERE req_id = '$req_id'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      $return["status"] = true;
    } else {
      $error = $stmt->errorInfo();
      $return["status"] = false;
      $return["message"] = trim(str_replace("\n", " ", $error[2]));
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function updateRepairActSign($id, $name, $sign, $photo, $type) {
    $type = strtolower($type);
    $col_cek = "cek_" . $type;
    $col_ttd = "cek_" . $type . "_ttd";
    $col_img = "cek_" . $type . "_img";

    if ($type == "apr_mte") {
      $col_cek = "emp_jp";
      $col_ttd = "emp_jp_ttd";
      $col_img = "emp_jp_img";
    }
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "UPDATE emte.t_rpr_act SET $col_cek = :name, $col_ttd = :sign, $col_img = :photo WHERE req_id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":name", $name, PDO::PARAM_STR);
    $stmt->bindValue(":sign", $sign, PDO::PARAM_STR);
    $stmt->bindValue(":photo", $photo, PDO::PARAM_STR);
    $stmt->bindValue(":id", $id, PDO::PARAM_STR);
    if ($stmt->execute()) {
      $return["status"] = true;
    } else {
      $error = $stmt->errorInfo();
      $return["status"] = false;
      $return["message"] = trim(str_replace("\n", " ", $error[2]));
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function delete($id) {
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT act_id FROM emte.t_rpr_act WHERE req_id = '$id'";
    $stmt = $conn->prepare($sql);
    $act_id = null;
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $act_id = $row["act_id"];
      }
    }
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, 1);
    if (!empty($act_id)) {
      $sql = "DELETE FROM emte.t_rpr_act_cls WHERE act_id = '$act_id';"
              . "DELETE FROM emte.t_rpr_act_spr WHERE act_id = '$act_id';"
              . "DELETE FROM emte.t_rpr_act WHERE act_id = '$act_id';"
              . "DELETE FROM emte.t_rpr_req WHERE req_id = '$id';";
    } else {
      //delete req only
      $sql = "DELETE FROM emte.t_rpr_req WHERE req_id = '$id'";
    }
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      $return["status"] = true;
    } else {
      $error = $stmt->errorInfo();
      $return["status"] = false;
      $return["message"] = trim(str_replace("\n", " ", $error[2]));
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function getStaticDocumentNumber() {
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT pval1 FROM m_param WHERE pid = 'MTE_EL_FRMNO' AND seq = '1'";
    $stmt = $conn->prepare($sql);
    $docno = "";
    try {
      $stmt->execute();
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $docno = $row["pval1"];
      }
    } catch (Exception $ex) {
      return $ex->getMessage();
    }
    $stmt = null;
    $conn = null;
    return $docno;
  }

  public function getMasterDailyRepStd() {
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

  public function updateMasterDailyRepStd($param = []) {
    $return = array();
    if (empty($param)) {
      $return["status"] = false;
      $return["message"] = "Empty Parameter";
    } else {
      try {
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql = "
                UPDATE emte.m_bdstd
                SET stdval = ?
                WHERE stdid = ?
              ";

        $stmt = $conn->prepare($sql);
        foreach ($param as $key => $value) {
          $stmt->execute([$value, $key]);
        }


        $stmt = null;
        $conn = null;
        $return["status"] = true;
      } catch (Exception $ex) {
        $return["status"] = false;
        $return["message"] = $ex->getMessage();
      }
    }
    return $return;
  }
}

?>