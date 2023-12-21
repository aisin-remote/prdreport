<?php
class Location
{
  public function getList()
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select * from tag.m_loc_map ";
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
  public function insert($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "insert into tag.m_loc_map (loc_code,desc1,lat1,long1,crtdt,crtby,line_id) values (:loc_code,:desc1,:lat1,:long1,current_timestamp,:crtby,:line)";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":loc_code", $param["locid"], PDO::PARAM_STR);
    $stmt->bindValue(":desc1", $param["desc"], PDO::PARAM_STR);
    $stmt->bindValue(":lat1", $param["lat"], PDO::PARAM_STR);
    $stmt->bindValue(":long1", $param["long"], PDO::PARAM_STR);
    $stmt->bindValue(":crtby", $_SESSION[LOGIN_SESSION], PDO::PARAM_STR);
    $stmt->bindValue(":line", $param["line"], PDO::PARAM_STR);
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