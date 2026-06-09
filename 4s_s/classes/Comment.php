<?php
class Comment
{
  public function getListLdr($docno)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.*,to_char(a.crt_dt, 'DD-MM-YYYY HH24:MI') as date,b.name1
    from tag.t_comment a
    left join mach.m_user b on a.usrid = b.usrid
    where a.docno = '$docno' and a.role = 'L' ";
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
  public function getListSpv($docno)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.*,to_char(a.crt_dt, 'DD-MM-YYYY HH24:MI') as date,b.name1
    from tag.t_comment a
    left join mach.m_user b on a.usrid = b.usrid
    where a.docno = '$docno' and a.role = 'S' ";
    // die($sql);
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

  public function insertLdr($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "insert into tag.t_comment (docno,usrid,comment,crt_dt,role) values ('" . $param["docno"] . "','" . $_SESSION[LOGIN_SESSION] . "','" . $param["comment"] . "',current_timestamp, 'L') ";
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
  public function editCommentLdr($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "update tag.t_comment set comment = '".$param["comment"]."' where id = ".$param["id"]." ";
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
  public function deleteCommentLdr($id)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "delete from tag.t_comment where id = ".$id." ";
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
  public function insertSpv($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "insert into tag.t_comment (docno,usrid,comment,crt_dt,role) values ('" . $param["docno"] . "','" . $_SESSION[LOGIN_SESSION] . "','" . $param["comment"] . "',current_timestamp, 'S') ";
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
