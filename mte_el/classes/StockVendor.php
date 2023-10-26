<?php

class StockVendor {

  //put your code here
  public function getList($vendor = null, $matnr = null) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.*, b.name1 as vendor, b.notelp FROM emte.m_stock a "
            . " LEFT JOIN emte.m_vendor b ON b.email = a.email "
            . " WHERE 1 = 1";
    if (!empty($vendor)) {
      $sql .= " AND a.email = '$vendor' ";
    }
    if (!empty($matnr)) {
      $sql .= " AND a.matnr = '$matnr' ";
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

  public function getVendorList() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT * FROM emte.m_vendor "
            . " WHERE 1 = 1 ";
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

  public function getMasterMaterialList() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT distinct matnr, name1 FROM emte.m_stock ORDER by name1 ASC";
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
}

?>