<?php
class Plants
{
  public function getList()
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select * from tag.m_plant";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return[] = $row;
      }
    }
    $conn = null;
    $stmt = null;
    return $return;
  }
  public function getListA()
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select * from tag.m_plant where stats = '1'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return[] = $row;
      }
    }
    $conn = null;
    $stmt = null;
    return $return;
  }
  public function getList2($plant)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select * from tag.m_plant where 1=1 ";
    if (!empty($plant)) {
      $sql .= " and plant_id IN ('" . $plant . "') ";
    }
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return[] = $row;
      }
    }
    $conn = null;
    $stmt = null;
    return $return;
  }

  public function getById($id)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select * from tag.m_plant where plant_id = '$id' ";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return = $row;
      }
    }
    $conn = null;
    $stmt = null;
    return $return;
  }

  public function insert($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "insert into tag.m_plant (plant_id,desc1,img,stats,suffix1) values ('" . $param["plant_id"] . "', '" . $param["desc"] . "', '" . $param["image"] . "', '" . $param["stats"] . "', '" . $param["suffix"] . "')";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      $return["status"] = true;
    } else {
      $return["status"] = false;
      $return["message"] = $stmt->errorInfo();
    }
    $conn = null;
    $stmt = null;
    return $return;
  }
  public function update($param, $id)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "update tag.m_plant set plant_id = '" . $param["plant_id"] . "', desc1 = '" . $param["desc"] . "', img = '" . $param["image"] . "', stats = '" . $param["stats"] . "', suffix1 = '" . $param["suffix"] . "' where plant_id = '$id'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      $return["status"] = true;
    } else {
      $return["status"] = false;
      $return["message"] = $stmt->errorInfo();
    }
    $conn = null;
    $stmt = null;
    return $return;
  }
  public function delete($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "delete from tag.m_plant where plant_id = '$param'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      $return["status"] = true;
    } else {
      $return["status"] = false;
      $return["message"] = $stmt->errorInfo();
    }
    $conn = null;
    $stmt = null;
    return $return;
  }
}
?>