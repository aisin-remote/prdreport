<?php

class Report {

  //put your code here
  public function getOrderRepairReport() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.*, b.* FROM emte.t_rpr_req a "
            . "LEFT JOIN emte.t_rpr_act b ON b.req_id = a.req_id";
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