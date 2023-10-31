<?php

class ZebraNetworkPrinter {

  //put your code here
  public function getList() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.* FROM eprn.m_printer a "
            . "WHERE 1=1 ";

    $sql .= " ORDER by a.printer_ip ASC ";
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
    $sql = "SELECT a.* FROM eprn.m_printer a "
            . "WHERE a.printer_ip = :id ";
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
      $sql = "INSERT INTO eprn.m_printer (printer_ip, printer_port, printer_name, lt, ls, printer_dpi, label_width, label_height, ll, pw) "
              . "values (:printer_ip, :printer_port, :printer_name, :lt, :ls, :printer_dpi, :label_width, :label_height, :ll, :pw) ";
      $stmt = $conn->prepare($sql);
      $stmt->bindValue(":printer_ip", strtoupper(trim($param["printer_ip"])), PDO::PARAM_STR);
      $stmt->bindValue(":printer_port", $param["printer_port"], PDO::PARAM_STR);
      $stmt->bindValue(":printer_name", $param["printer_name"], PDO::PARAM_STR);
      $stmt->bindValue(":lt", $param["lt"], PDO::PARAM_STR);
      $stmt->bindValue(":ls", $param["ls"], PDO::PARAM_STR);
      $stmt->bindValue(":printer_dpi", $param["printer_dpi"], PDO::PARAM_STR);
      $stmt->bindValue(":label_width", $param["label_width"], PDO::PARAM_STR);
      $stmt->bindValue(":label_height", $param["label_height"], PDO::PARAM_STR);
      $stmt->bindValue(":ll", $param["ll"], PDO::PARAM_STR);
      $stmt->bindValue(":pw", $param["pw"], PDO::PARAM_STR);

      if ($stmt->execute()) {
        $return["status"] = true;
      } else {
        $error = $stmt->errorInfo();
        $return["status"] = false;
        $return["message"] = trim(str_replace("\n", " ", $error[2]));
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
      $sql = "UPDATE eprn.m_printer SET printer_port = :printer_port, printer_name = :printer_name, "
              . "lt = :lt, ls = :ls, printer_dpi = :printer_dpi, label_width = :label_width, label_height = :label_height, ll = :ll, pw = :pw "
              . "WHERE printer_ip = :printer_ip";
      $stmt = $conn->prepare($sql);
      $stmt->bindValue(":printer_ip", strtoupper(trim($param["printer_ip"])), PDO::PARAM_STR);
      $stmt->bindValue(":printer_port", $param["printer_port"], PDO::PARAM_STR);
      $stmt->bindValue(":printer_name", $param["printer_name"], PDO::PARAM_STR);
      $stmt->bindValue(":lt", $param["lt"], PDO::PARAM_STR);
      $stmt->bindValue(":ls", $param["ls"], PDO::PARAM_STR);
      $stmt->bindValue(":printer_dpi", $param["printer_dpi"], PDO::PARAM_STR);
      $stmt->bindValue(":label_width", $param["label_width"], PDO::PARAM_STR);
      $stmt->bindValue(":label_height", $param["label_height"], PDO::PARAM_STR);
      $stmt->bindValue(":ll", $param["ll"], PDO::PARAM_STR);
      $stmt->bindValue(":pw", $param["pw"], PDO::PARAM_STR);

      if ($stmt->execute()) {
        $return["status"] = true;
      } else {
        $error = $stmt->errorInfo();
        $return["status"] = false;
        $return["message"] = trim(str_replace("\n", " ", $error[2]));
      }
      $stmt = null;
      $conn = null;
    }
    return $return;
  }

  public function delete($id) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "DELETE FROM eprn.m_printer WHERE printer_ip = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":id", strtoupper($id), PDO::PARAM_STR);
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

  public function insertPrintingLog($scn_data, $prn_data, $crt_by) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "INSERT INTO eprn.t_prn_log (scn_data, prn_data, crt_by) VALUES (:scn_data, :prn_data, :crt_by)";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":scn_data", $scn_data, PDO::PARAM_STR);
    $stmt->bindValue(":prn_data", $prn_data, PDO::PARAM_STR);
    $stmt->bindValue(":crt_by", $crt_by, PDO::PARAM_STR);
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
}

?>