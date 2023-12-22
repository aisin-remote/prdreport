<?php
class Tag
{
  public function generateDocNo()
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select COALESCE(MAX (docno::bigint), cast(to_char(current_timestamp, 'YYMMDD')||'0000' as bigint)) + 1 as lastid
        from tag.t_abnormal where docno like to_char(current_timestamp, 'YYMMDD')||'%'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return = $row["lastid"];
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }
  public function getListByStats($status)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.*, to_char(a.abnormal_dt, 'DD-MM-YYYY') as date1, b.desc1 as dept_name, to_char(a.plan_dt, 'DD-MM-YYYY') as date2, c.desc1
    from tag.t_abnormal a
    left join tag.m_dept b on b.dept_id = a.dept_id 
    left join tag.m_plant c on c.plant_id = a.plant
    where a.status = :status";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':status', $status);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return[] = $row;
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }
  public function insert($param)
  {
    if ($param["color"] == "biru") {
      $dept = "PRD";
    } else {
      $dept = $param["dept"];
    }
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "insert into tag.t_abnormal (docno,tag,dept_id,finder,loc_code,abnormal,abnormal_dt,abnormal_by,status,lat1,long1,img,plant) values (:docno,:tag,:dept_id,:finder,:loc_code,:abnormal,:date,:abnormal_by,:status,:lat1,:long1,:img,:plant)";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":docno", $param["docno"], PDO::PARAM_STR);
    $stmt->bindValue(":tag", $param["color"], PDO::PARAM_STR);
    $stmt->bindValue(":dept_id", $dept, PDO::PARAM_STR);
    $stmt->bindValue(":finder", $param["finder"], PDO::PARAM_STR);
    $stmt->bindValue(":loc_code", $param["loc"], PDO::PARAM_STR);
    $stmt->bindValue(":abnormal", $param["abnormal"], PDO::PARAM_STR);
    $stmt->bindValue(":date", $param["date"], PDO::PARAM_STR);
    $stmt->bindValue(":abnormal_by", $_SESSION[LOGIN_SESSION], PDO::PARAM_STR);
    $stmt->bindValue(":status", $param["status"], PDO::PARAM_STR);
    $stmt->bindValue(":lat1", $param["lat"], PDO::PARAM_STR);
    $stmt->bindValue(":long1", $param["long"], PDO::PARAM_STR);
    $stmt->bindValue(":img", $param["img"], PDO::PARAM_STR);
    $stmt->bindValue(":plant", $param["plant"], PDO::PARAM_STR);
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
    return $return;
  }

  public function update($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "update tag.t_abnormal set improve = :improve, plan_dt = :plan_dt, pic = :pic, plan_by = :plan_by, status = :status where docno = :docno ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":docno", $param["docno"], PDO::PARAM_STR);
    $stmt->bindValue(":improve", $param["improve"], PDO::PARAM_STR);
    $stmt->bindValue(":plan_dt", $param["plan_dt"], PDO::PARAM_STR);
    $stmt->bindValue(":pic", $param["pic"], PDO::PARAM_STR);
    $stmt->bindValue(":plan_by", $_SESSION[LOGIN_SESSION], PDO::PARAM_STR);
    $stmt->bindValue(":status", $param["status"], PDO::PARAM_STR);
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
    return $return;
  }

  public function updateClose($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "update tag.t_abnormal set status = :status, close_dt = :close_dt, comment1 = :comment1, close_by = :close_by where docno = :docno ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":docno", $param["docno"], PDO::PARAM_STR);
    $stmt->bindValue(":status", $param["status"], PDO::PARAM_STR);
    $stmt->bindValue(":close_dt", $param["close_dt"], PDO::PARAM_STR);
    $stmt->bindValue(":comment1", $param["comment1"], PDO::PARAM_STR);
    $stmt->bindValue(":close_by", $_SESSION[LOGIN_SESSION], PDO::PARAM_STR);
    $stmt->bindValue(":status", $param["status"], PDO::PARAM_STR);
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
    return $return;
  }

  public function approve($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    if ($param["grup"] == "a") {
      $sql = "update tag.t_abnormal set signa_dt = current_timestamp, signa_by = '" . $_SESSION[LOGIN_SESSION] . "' where docno = '" . $param["docno"] . "' ";
    } else if ($param["grup"] == "b") {
      $sql = "update tag.t_abnormal set signb_dt = current_timestamp, signb_by = '" . $_SESSION[LOGIN_SESSION] . "' where docno = '" . $param["docno"] . "' ";
    } else {
      $sql = "update tag.t_abnormal set signc_dt = current_timestamp, signc_by = '" . $_SESSION[LOGIN_SESSION] . "' where docno = '" . $param["docno"] . "' ";
    }
    $stmt = $conn->prepare($sql);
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
    return $return;
  }
}
?>