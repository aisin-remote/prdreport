<?php

class BroadcastNumber {

  //put your code here
  //put your code here
  public function getList() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.phone_no, a.name1, STRING_AGG(DISTINCT(a.sctn1),', ') as sctn1 FROM emte.m_bcwno a
            group by a.phone_no, a.name1";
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

  public function getById($id) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.* FROM emte.m_bcwno a WHERE a.phone_no = :id LIMIT 1 ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":id", $id, PDO::PARAM_STR);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return = $row;
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function getSectionList($id) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select distinct(sctn1) as sctn1 FROM emte.m_bcwno a WHERE a.phone_no = :id ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":id", $id, PDO::PARAM_STR);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return[] = $row["sctn1"];
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function insert($param = []) {
    $return = array();
    if (empty($param)) {
      $return["status"] = false;
      $return["message"] = "Data Empty";
    } else {
      try {
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "INSERT INTO emte.m_bcwno(phone_no, menu_id, name1, sctn1) VALUES (:phone_no, :menu_id, :name1, :sctn1) ON CONFLICT DO NOTHING";
        $stmt = $conn->prepare($sql);

        $stmt->bindValue(":phone_no", strtoupper($param["phone_no"]), PDO::PARAM_STR);
        $stmt->bindValue(":menu_id", $param["menu_id"], PDO::PARAM_STR);
        $stmt->bindValue(":name1", $param["name1"], PDO::PARAM_STR);
        $stmt->bindValue(":sctn1", $param["sctn1"], PDO::PARAM_STR);
        $stmt->execute();
        $return["status"] = true;
        $stmt = null;
        $conn = null;
      } catch (Exception $ex) {
        $return["status"] = false;
        $return["message"] = trim(str_replace("\n", " ", $ex->getMessage()));
        error_log($ex->getMessage());
      }
    }
    return $return;
  }

  public function delete($id) {
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "DELETE FROM emte.m_bcwno WHERE phone_no = :id";
    $stmt = $conn->prepare($sql);

    $stmt->bindValue(":id", strtoupper($id), PDO::PARAM_STR);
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

  public function getMenu($id) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select distinct(a.menu_id) as menu_id FROM emte.m_bcwno a WHERE a.phone_no = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":id", $id, PDO::PARAM_STR);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return[] = $row["menu_id"];
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function getNumberByMenu($menu_id) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select distinct a.phone_no, a.name1 FROM emte.m_bcwno a WHERE UPPER(a.menu_id) = :menu_id ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":menu_id", strtoupper($menu_id), PDO::PARAM_STR);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return[] = $row;
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function getNumberByMenuAndSection($menu_id, $section) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select distinct a.phone_no, a.name1 FROM emte.m_bcwno a WHERE UPPER(a.menu_id) = :menu_id AND sctn1 = :section ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":menu_id", strtoupper($menu_id), PDO::PARAM_STR);
    $stmt->bindValue(":section", $section, PDO::PARAM_STR);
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