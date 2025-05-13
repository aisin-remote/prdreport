<?php

class Material {

  //put your code here
  public function getList($mtart = null) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.*, b.name1 as mat_type, c.name1 as mat_group FROM wms.m_mara a "
            . " LEFT JOIN wms.m_mtart b ON b.mtart = a.mtart "
            . " LEFT JOIN wms.m_matkl c ON c.matkl = a.matkl "
            . "WHERE 1=1 ";
    if (!empty($mtart)) {
      $sql .= " AND a.mtart = '$mtart' ";
    }
    $sql .= " ORDER BY matnr ASC ";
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

  public function getListByType($type = null, $matkl = null, $werks = null, $lgort = null) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.*, b.name1 as mat_type, c.name1 as mat_group FROM wms.m_mara a "
            . " LEFT JOIN wms.m_mtart b ON b.mtart = a.mtart "
            . " LEFT JOIN wms.m_matkl c ON c.matkl = a.matkl "
            // . " LEFT JOIN wms.t_mchb d ON d.matnr = a.matnr "
            . "WHERE 1=1 ";
    if (!empty($type)) {
      $sql .= " and a.mtart = '$type' ";
    }
    if (!empty($matkl)) {
      $sql .= " AND a.matkl = '$matkl' ";
    }
    if (!empty($werks)) {
      $sql .= " AND d.werks = '$werks' ";
    }
    if (!empty($lgort)) {
      $sql .= " AND a.lgort = '$lgort' ";
    }
    $sql .= " ORDER BY matnr ASC ";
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
  public function getListByTypeMstr($type = null, $matkl = null, $werks = null, $lgort = null) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    // $sql = "SELECT a.*, b.name1 as mat_type, c.name1 as mat_group FROM wms.m_mara a "
    //         . " LEFT JOIN wms.m_mtart b ON b.mtart = a.mtart "
    //         . " LEFT JOIN wms.m_matkl c ON c.matkl = a.matkl "
    //         // . " LEFT JOIN wms.t_mchb d ON d.matnr = a.matnr "
    //         . "WHERE 1=1 ";
    $sql = "select b.*,c.name1 as mat_type, d.name1 as mat_group
    from wms.t_mchb a
    left join wms.m_mara b on a.matnr = b.matnr
    left join wms.m_mtart c on b.mtart = c.mtart
    left join wms.m_matkl d on b.matkl = d.matkl
    where 1=1 and a.lgort = 'MSTR' and a.clabs > 0 ";
    if (!empty($type)) {
      $sql .= " and b.mtart = '$type' ";
    }
    if (!empty($matkl)) {
      $sql .= " AND b.matkl = '$matkl' ";
    }
    if (!empty($werks)) {
      $sql .= " AND a.werks = '$werks' ";
    }
    if (!empty($lgort)) {
      $sql .= " AND a.lgort = '$lgort' ";
    }
    $sql .= " ORDER BY b.matnr ASC ";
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
    $sql = "SELECT a.* FROM wms.m_mara a "
            . "WHERE matnr = :id ";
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

  public function getByLoc($loc) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.* FROM wms.m_mara a "
            . "WHERE lgort = :id ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":id", strtoupper($loc), PDO::PARAM_STR);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return[] = $row;
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }
  public function getByLoc2($loc) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.*,b.name1 FROM wms.t_mchb a 
            LEFT JOIN wms.m_mara b ON a.matnr = b.matnr 
            WHERE a.lgort = :id and a.clabs > 0 ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":id", strtoupper($loc), PDO::PARAM_STR);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return[] = $row;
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
      $sql = "INSERT INTO wms.m_mara (matnr, mtart, name1, meins, ematn, crt_by, crt_dt, matkl, cctime, lgort, backno, class, qty_persheet) "
              . "values (:matnr, :mtart, :name1, :meins, :ematn, :crt_by, CURRENT_TIMESTAMP, :matkl, :cctime, :lgort, :backno, :class, :qty_persheet) ";
      $stmt = $conn->prepare($sql);
      $stmt->bindValue(":matnr", strtoupper(trim($param["matnr"])), PDO::PARAM_STR);
      $stmt->bindValue(":mtart", strtoupper(trim($param["mtart"])), PDO::PARAM_STR);
      $stmt->bindValue(":name1", $param["name1"], PDO::PARAM_STR);
      $stmt->bindValue(":meins", $param["meins"], PDO::PARAM_STR);
      $stmt->bindValue(":ematn", $param["ematn"], PDO::PARAM_STR);
      $stmt->bindValue(":crt_by", $param["crt_by"], PDO::PARAM_STR);
      $stmt->bindValue(":matkl", strtoupper(trim($param["matkl"])), PDO::PARAM_STR);
      $stmt->bindValue(":cctime", $param["cctime"], PDO::PARAM_STR);
      $stmt->bindValue(":lgort", $param["lgort"], PDO::PARAM_STR);
      $stmt->bindValue(":backno", $param["backno"], PDO::PARAM_STR);
      $stmt->bindValue(":class", $param["class"], PDO::PARAM_STR);
      $stmt->bindValue(":qty_persheet", $param["qty_persheet"], PDO::PARAM_STR);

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
      $sql = "UPDATE wms.m_mara SET mtart = :mtart, matkl = :matkl, name1 = :name1, "
              . "meins = :meins, ematn = :ematn, chg_by = :chg_by, chg_dt = CURRENT_TIMESTAMP, "
              . "cctime = :cctime, lgort = :lgort, backno = :backno, class = :class, qty_persheet = :qty_persheet "
              . "WHERE matnr = :matnr";
      $stmt = $conn->prepare($sql);
      $stmt->bindValue(":matnr", strtoupper(trim($param["matnr"])), PDO::PARAM_STR);
      $stmt->bindValue(":mtart", strtoupper(trim($param["mtart"])), PDO::PARAM_STR);
      $stmt->bindValue(":name1", trim($param["name1"]), PDO::PARAM_STR);
      $stmt->bindValue(":meins", strtoupper(trim($param["meins"])), PDO::PARAM_STR);
      $stmt->bindValue(":ematn", strtoupper(trim($param["ematn"])), PDO::PARAM_STR);
      $stmt->bindValue(":chg_by", $param["chg_by"], PDO::PARAM_STR);
      $stmt->bindValue(":matkl", strtoupper(trim($param["matkl"])), PDO::PARAM_STR);
      $stmt->bindValue(":cctime", $param["cctime"], PDO::PARAM_STR);
      $stmt->bindValue(":lgort", $param["lgort"], PDO::PARAM_STR);
      $stmt->bindValue(":backno", $param["backno"], PDO::PARAM_STR);
      $stmt->bindValue(":class", $param["class"], PDO::PARAM_STR);
      $stmt->bindValue(":qty_persheet", $param["qty_persheet"], PDO::PARAM_STR);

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

  public function isExist($id) {
    $return = 0;
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT count(*) as cnt FROM wms.m_mara a "
            . "WHERE matnr = :id ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":id", strtoupper($id), PDO::PARAM_STR);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return = floatval($row["cnt"]);
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function delete($id) {
    $return = array();
    if (empty($id)) {
      $return["status"] = false;
      $return["message"] = "ID Empty";
    } else {
      $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
      $sql = "DELETE FROM wms.m_mara WHERE matnr = :id";
      $stmt = $conn->prepare($sql);
      $stmt->bindValue(":id", strtoupper(trim($id)), PDO::PARAM_STR);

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

  public function isUsed($id) {
    $return = 0;
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT count(*) as cnt FROM wms.t_mseg "
            . "WHERE matnr = :id ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":id", strtoupper($id), PDO::PARAM_STR);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return = floatval($row["cnt"]);
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function getType($mtarts = []) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.* FROM wms.m_mtart a "
            . "WHERE 1=1 ";
    if (!empty($mtarts)) {
      $sql .= " AND mtart IN ('" . implode("','", $mtarts) . "')";
    }
    $sql .= "ORDER BY mtart ASC";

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

  public function getGroup() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.* FROM wms.m_matkl a "
            . "WHERE 1=1 ORDER BY matkl ASC";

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