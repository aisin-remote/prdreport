<?php

class Sparepart {

  public function getMasterList() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.* FROM emte.m_spart a "
            . "WHERE 1 = 1 ORDER by type1 ASC";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if ($row["dash"] == "X") {
          $row["dash_tx"] = "Yes";
        } else {
          $row["dash_tx"] = "No";
        }
        $return[] = $row;
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function getMasterById($id) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT * FROM emte.m_spart WHERE part_id = '$id'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return = $row;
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
      $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
      $sql = "INSERT INTO emte.m_spart(part_id, name1, vendor, type1, meins, dash, price, origin) VALUES (:part_id, :name1, :vendor, :type1, :meins, :dash, :price, :origin);";
      $stmt = $conn->prepare($sql);

      $stmt->bindValue(":part_id", strtoupper($param["part_id"]), PDO::PARAM_STR);
      $stmt->bindValue(":name1", $param["name1"], PDO::PARAM_STR);
      $stmt->bindValue(":vendor", $param["vendor"], PDO::PARAM_STR);
      $stmt->bindValue(":type1", $param["type1"], PDO::PARAM_STR);
      $stmt->bindValue(":meins", $param["meins"], PDO::PARAM_STR);
      $stmt->bindValue(":dash", $param["dash"], PDO::PARAM_STR);
      $stmt->bindValue(":price", $param["price"], PDO::PARAM_STR);
      $stmt->bindValue(":origin", $param["origin"], PDO::PARAM_STR);
      if ($stmt->execute()) {
        $return["status"] = true;
        $return["message"] = "Sparepart " . $param["part_id"] . " saved";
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

  public function update($param = []) {
    $return = array();
    if (empty($param)) {
      $return["status"] = false;
      $return["message"] = "Data Empty";
    } else {
      $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
      $sql = "UPDATE emte.m_spart SET name1=:name1, vendor=:vendor, type1=:type1, meins=:meins, price=:price WHERE part_id=:part_id";
      $stmt = $conn->prepare($sql);

      $stmt->bindValue(":part_id", strtoupper($param["part_id"]), PDO::PARAM_STR);
      $stmt->bindValue(":name1", $param["name1"], PDO::PARAM_STR);
      $stmt->bindValue(":vendor", $param["vendor"], PDO::PARAM_STR);
      $stmt->bindValue(":type1", $param["type1"], PDO::PARAM_STR);
      $stmt->bindValue(":meins", $param["meins"], PDO::PARAM_STR);
      $stmt->bindValue(":price", $param["price"], PDO::PARAM_STR);
      if ($stmt->execute()) {
        $return["status"] = true;
        $return["message"] = "Sparepart " . $param["part_id"] . " saved";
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
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "DELETE FROM emte.m_spart WHERE part_id = :id;";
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

  public function isExist($id) {
    $return = 0;
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT count(*) as cnt FROM emte.m_spart WHERE part_id = '$id'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return = intval($row["cnt"]);
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function getSatoProductLink() {
    $return = "";
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT pval1, pval2 FROM m_param WHERE pid = 'SATO_URL' AND seq = 'MAT'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return = $row;
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }

  public function getStockSato($userid = "SYS") {
    $get_url = $this->getSatoProductLink();
    $url = $get_url['pval1'];
    $method = "GET";
    $post = false;
    $data = [];
    if ($get_url["pval2"] == "POST") {
      $method = "POST";
      $post = true;
    }

    if (!empty($url)) {
      $curl = curl_init();
      $headers = [
          "Content-Type: application/json",
          "User-Agent: PostmanRuntime/7.31.1",
          "Accept: appication/json",
          "Connection: keep-alive"
      ];
      curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
      curl_setopt($curl, CURLOPT_URL, $url);
      curl_setopt($curl, CURLOPT_POST, $post);
      curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 30);
      curl_setopt($curl, CURLOPT_TIMEOUT, 30);
      curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
      $result = curl_exec($curl);
      $param_log = [];
      $param_log["api_url"] = $url;
      $param_log["api_body"] = "";
      $param_log["api_response"] = $result;
      $param_log["crt_by"] = $userid;
      $this->insertApiLog($param_log);

      curl_close($curl);
      $data = json_decode($result, true);
    }
    return $data;
  }

  public function deleteMasterSatoAll() {
    $return = [];
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "DELETE FROM emte.m_spart WHERE origin = 'SATO'";
    $stmt = $conn->prepare($sql);
    try {
      $stmt->execute();
      $return["status"] = true;
    } catch (Exception $ex) {
      $error = $ex->getMessage();
      $return["status"] = false;
      $return["message"] = trim(str_replace("\n", " ", $error));
    }
    return $return;
  }

  public function insertApiLog($param = []) {
    $return = [];
    if (empty($param)) {
      $return["status"] = false;
      $return["message"] = "Paramenter Empty";
    } else {
      $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
      $sql = "INSERT INTO t_api_log (api_url, api_body, api_response, crt_by, app_id) VALUES (:api_url, :api_body, :api_response, :crt_by, '" . APP . "')";
      $stmt = $conn->prepare($sql);
      $stmt->bindValue(":api_url", $param["api_url"], PDO::PARAM_STR);
      $stmt->bindValue(":api_body", $param["api_body"], PDO::PARAM_STR);
      $stmt->bindValue(":api_response", $param["api_response"], PDO::PARAM_STR);
      $stmt->bindValue(":crt_by", $param["crt_by"], PDO::PARAM_STR);

      if ($stmt->execute() or die($stmt->errorInfo()[2])) {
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

  public function setShownInDashboard($id, $dash) {
    $return = array();
    if (empty($id)) {
      $return["status"] = false;
      $return["message"] = "Data Empty";
    } else {
      $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
      $sql = "UPDATE emte.m_spart SET  dash=:dash WHERE part_id=:part_id";
      $stmt = $conn->prepare($sql);

      $stmt->bindValue(":part_id", strtoupper($id), PDO::PARAM_STR);
      $stmt->bindValue(":dash", $dash, PDO::PARAM_STR);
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

  public function setShownInDashboardAll($dash) {
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "UPDATE emte.m_spart SET  dash=:dash";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":dash", $dash, PDO::PARAM_STR);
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

  public function getListShownInDashboard() {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT a.* FROM emte.m_spart a "
            . "INNER JOIN emte.m_spart_dash b ON b.part_id = a.part_id "
            . "WHERE 1 = 1 ";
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