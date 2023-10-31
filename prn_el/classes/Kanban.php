<?php

class Kanban {

  //put your code here
  public function getList() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.* FROM eprn.m_kanban a "
            . "WHERE 1=1 ";

    $sql .= " ORDER by a.kbn_id ASC ";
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
    $sql = "SELECT a.* FROM eprn.m_kanban a "
            . "WHERE a.kbn_id = :id ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":id", strtoupper($id), PDO::PARAM_STR);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return = $row;
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function insert($param = array()) {
    $return = array();
    if (empty($param)) {
      $return["status"] = false;
      $return["message"] = "Data Empty";
    } else {
      $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
      $sql = "INSERT INTO eprn.m_kanban (separator, data_pos, char_pos1, char_pos2) "
              . "values (:separator, :data_pos, :char_pos1, :char_pos2) ";
      $stmt = $conn->prepare($sql);
      $stmt->bindValue(":separator", $param["separator"], PDO::PARAM_STR);
      $stmt->bindValue(":data_pos", $param["data_pos"], PDO::PARAM_STR);
      $stmt->bindValue(":char_pos1", $param["char_pos1"], PDO::PARAM_STR);
      $stmt->bindValue(":char_pos2", $param["char_pos2"], PDO::PARAM_STR);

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

  public function update($param = array()) {
    $return = array();
    if (empty($param)) {
      $return["status"] = false;
      $return["message"] = "Data Empty";
    } else {
      $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
      $sql = "UPDATE eprn.m_kanban SET separator = :separator, data_pos = :data_pos, char_pos1 = :char_pos1, char_pos2 = :char_pos2 "
              . "WHERE kbn_id = :kbn_id";
      $stmt = $conn->prepare($sql);
      $stmt->bindValue(":separator", $param["separator"], PDO::PARAM_STR);
      $stmt->bindValue(":data_pos", $param["data_pos"], PDO::PARAM_STR);
      $stmt->bindValue(":char_pos1", $param["char_pos1"], PDO::PARAM_STR);
      $stmt->bindValue(":char_pos2", $param["char_pos2"], PDO::PARAM_STR);
      $stmt->bindValue(":kbn_id", $param["kbn_id"], PDO::PARAM_STR);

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

  public function delete($id) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "DELETE FROM eprn.m_kanban WHERE kbn_id = :id";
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
}

?>