<?php
class Mach
{
  public function getList()
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.*,b.* from tag.m_loc a
    left join tag.m_plant b on b.plant_id = a.plant";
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
  public function getLine($plant)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select distinct(line1) from tag.m_loc where plant = '$plant'";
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
  public function getLoc($plant, $line)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select * from tag.m_loc where plant = '$plant' and line1 = '$line'";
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
  public function getById($id,$id1,$id2)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select * from tag.m_loc
    where plant = '$id' and line1 = '$id1' and loc = '$id2'";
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
    $sql = "insert into tag.m_loc (plant,line1,loc) values ('" . $param["plant"] . "', '" . $param["line1"] . "', '" . $param["loc"] . "')";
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
  public function update($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "update tag.m_loc set plant = '" . $param["plant"] . "', line1 = '" . $param["line1"] . "', loc = '" . $param["loc"] . "' 
    where plant = '" . $param["id"] . "' and line1 = '" . $param["id1"] . "' and loc = '" . $param["id2"] . "' ";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      $return["status"] = true;
    } else {
      $return["status"] = false;
      $return["message"] = $stmt->errorInfo()[2];
    }
    $conn = null;
    $stmt = null;
    return $return;
  }
  public function delete($plant,$line,$loc) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "delete from tag.m_loc where plant = '$plant' and line1 = '$line' and loc = '$loc' ";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      $return["status"] = true;
    } else {
      $return["status"] = false;
      $return["message"] = $stmt->errorInfo()[2];
    }
    $conn = null;
    $stmt = null;
    return $return;
  }
}
?>