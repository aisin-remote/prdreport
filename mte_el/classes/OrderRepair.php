<?php

class OrderRepair
{
  //put your code here
  public function getMasterType()
  {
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

  public function getMasterSection()
  {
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

  public function getMasterTime1()
  {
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

  public function getMasterDept1()
  {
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

  public function getMasterStop6()
  {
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

  public function getMasterResponsible()
  {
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

  public function getMasterKorelasiPreventive()
  {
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

  public function getMasterHandlingType()
  {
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

  public function getMasterStatusRequest()
  {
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

  public function getMasterMesin()
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.*, b.name1 as line_name from m_prd_mach a 
            inner join m_prd_line b ON b.line_id = a.line_id 
            order by line_name asc, mach_id asc ";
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

  public function getMasterActivityClass()
  {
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

  public function getRequestList($date_from = null, $date_to = null, $stats = null, $type1 = null)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.*, b.name1 as type1_tx, c.name1 as sctn1_tx, d.name1 as stats_tx FROM emte.t_rpr_req a "
      . " INNER JOIN emte.m_type1 b ON b.type1 = a.type1 AND b.colgrp = 'req_type1' "
      . " INNER JOIN emte.m_type1 c ON c.type1 = a.sctn1 AND c.colgrp = 'req_sctn1' "
      . " INNER JOIN emte.m_stats d ON d.group = 'REQ' AND d.stats = a.stats "
      . " WHERE 1 = 1 ";
    if (!empty($date_from) && !empty($date_to)) {
      $sql .= " AND TO_CHAR(a.req_dt,'YYYYMMDD') between '$date_from' AND '$date_to' ";
    }

    if (!empty($stats)) {
      $sql .= " AND a.stats = '$stats' ";
    }

    if (!empty($type1)) {
      $sql .= " AND a.type1 = '$type1' ";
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

  public function insertRequest($param = [])
  {
    $return = array();
    if (empty($param)) {
      $return["status"] = false;
      $return["message"] = "Data Empty";
    } else {
      $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
      $sql = "INSERT INTO emte.t_rpr_req (type1, sctn1, emp_jp, emp_mp, dept1, emp_dept, prob_dt, req_dt, req_content, time1, crt_by) "
        . "values (:type1, :sctn1, :emp_jp, :emp_mp, :dept1, :emp_dept, :prob_dt, :req_dt, :req_content, :time1, :crt_by) ";
      $stmt = $conn->prepare($sql);

      $stmt->bindValue(":type1", $param["type1"], PDO::PARAM_STR);
      $stmt->bindValue(":sctn1", $param["sctn1"], PDO::PARAM_STR);
      $stmt->bindValue(":emp_jp", $param["emp_jp"], PDO::PARAM_STR);
      $stmt->bindValue(":emp_mp", $param["emp_mp"], PDO::PARAM_STR);
      $stmt->bindValue(":dept1", $param["dept1"], PDO::PARAM_STR);
      $stmt->bindValue(":emp_dept", $param["emp_dept"], PDO::PARAM_STR);
      $stmt->bindValue(":prob_dt", $param["prob_dt"], PDO::PARAM_STR);
      $stmt->bindValue(":req_dt", $param["req_dt"], PDO::PARAM_STR);
      $stmt->bindValue(":req_content", $param["req_content"], PDO::PARAM_STR);
      $stmt->bindValue(":time1", $param["time1"], PDO::PARAM_STR);
      $stmt->bindValue(":crt_by", $param["crt_by"], PDO::PARAM_STR);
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

  public function updateRequest($param = [])
  {
    $return = array();
    if (empty($param)) {
      $return["status"] = false;
      $return["message"] = "Data Empty";
    } else {
      $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
      $sql = "UPDATE emte.t_rpr_req SET "
        . "type1 = :type1, "
        . "sctn1 = :sctn1, "
        . "emp_jp = :emp_jp, "
        . "emp_mp = :emp_mp, "
        . "dept1 = :dept1, "
        . "emp_dept = :emp_dept, "
        . "prob_dt = :prob_dt, "
        . "req_dt = :req_dt, "
        . "req_content = :req_content, "
        . "time1 = :time1 "
        . "WHERE req_id = :req_id ";
      $stmt = $conn->prepare($sql);
      $stmt->bindValue(":type1", $param["type1"], PDO::PARAM_STR);
      $stmt->bindValue(":sctn1", $param["sctn1"], PDO::PARAM_STR);
      $stmt->bindValue(":emp_jp", $param["emp_jp"], PDO::PARAM_STR);
      $stmt->bindValue(":emp_mp", $param["emp_mp"], PDO::PARAM_STR);
      $stmt->bindValue(":dept1", $param["dept1"], PDO::PARAM_STR);
      $stmt->bindValue(":emp_dept", $param["emp_dept"], PDO::PARAM_STR);
      $stmt->bindValue(":prob_dt", $param["prob_dt"], PDO::PARAM_STR);
      $stmt->bindValue(":req_dt", $param["req_dt"], PDO::PARAM_STR);
      $stmt->bindValue(":req_content", $param["req_content"], PDO::PARAM_STR);
      $stmt->bindValue(":time1", $param["time1"], PDO::PARAM_STR);
      $stmt->bindValue(":req_id", $param["req_id"], PDO::PARAM_STR);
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

  public function updateRequestStatus($id, $status)
  {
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

  public function getRequestById($id)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.*, TO_CHAR(prob_dt,'YYYY-MM-DD HH24:MI') as prob_dtx, TO_CHAR(req_dt,'YYYY-MM-DD HH24:MI') as req_dtx, b.name1 as type1_tx, c.name1 as sctn1_tx FROM emte.t_rpr_req a "
      . " INNER JOIN emte.m_type1 b ON b.type1 = a.type1 AND b.colgrp = 'req_type1' "
      . " INNER JOIN emte.m_type1 c ON c.type1 = a.sctn1 AND c.colgrp = 'req_sctn1' "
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

  public function isActivityExistByRequest($id)
  {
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

  public function getActivityById($id)
  {
    $return = 0;
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT * FROM emte.t_rpr_act WHERE act_id = '$id'";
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
}

?>