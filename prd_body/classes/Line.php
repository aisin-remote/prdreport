<?php
class Line
{
    public function getListLine()
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.*,b.name1 as maktx,b.backno,c.menge from body.m_prd_line a
        left join body.m_mara b on b.matnr = a.matnr_dash
        left join body.t_prd_ib_sum c on c.line_id = a.line_id and c.str_dt = a.str_dt and c.matnr = a.matnr_dash ";

        $sql .= " ORDER by a.line_id ASC ";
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
    public function getById($id)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.* from body.m_prd_line a where line_id = :id ";

        $sql .= " ORDER by a.line_id ASC ";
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
        if(empty($param)) {
          $return["status"] = false;
          $return["message"] = "Data Empty";
        } else {
          $conn = new PDO(DB_DSN,DB_USERNAME,DB_PASSWORD);
          $sql = "INSERT INTO body.m_prd_line (line_id,name1,allow_change_product) values (:lineid,:name1,:allow_change_product) ";
          $stmt = $conn->prepare($sql);
          $stmt->bindValue(":lineid", strtoupper($param["lineid"]), PDO::PARAM_STR);
          $stmt->bindValue(":name1", $param["name1"], PDO::PARAM_STR);
          $stmt->bindValue(":allow_change_product", $param["allow_change_product"], PDO::PARAM_STR);
          if($stmt->execute()) {
            $return["status"] = true;
            if(!empty($param["matnr"])) {
              $this->insertLineMara($param["lineid"], $param["matnr"]);          
            }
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
      
      public function updateStats($param = array()) {
        $return = array();
        if(empty($param)) {
          $return["status"] = false;
          $return["message"] = "Data Empty";
        } else {
          $conn = new PDO(DB_DSN,DB_USERNAME,DB_PASSWORD);
          $sql = "UPDATE body.m_prd_line SET line_st = :line_st "
                  . "WHERE line_id = :lineid ";
          $stmt = $conn->prepare($sql);
          $stmt->bindValue(":lineid", strtoupper($param["lineid"]), PDO::PARAM_STR);
          $stmt->bindValue(":line_st", $param["line_st"], PDO::PARAM_STR);
          if($stmt->execute()) {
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
        if(empty($param)) {
          $return["status"] = false;
          $return["message"] = "Data Empty";
        } else {
          $conn = new PDO(DB_DSN,DB_USERNAME,DB_PASSWORD);
          $sql = "UPDATE body.m_prd_line SET name1 = :name1, allow_change_product = :allow_change_product "
                  . "WHERE line_id = :lineid ";
          $stmt = $conn->prepare($sql);
          $stmt->bindValue(":lineid", strtoupper($param["lineid"]), PDO::PARAM_STR);
          $stmt->bindValue(":name1", $param["name1"], PDO::PARAM_STR);
          $stmt->bindValue(":allow_change_product", $param["allow_change_product"], PDO::PARAM_STR);
          if($stmt->execute()) {
            $return["status"] = true;
            $this->deleteLineMara($param["lineid"]);
            if(!empty($param["matnr"])) {
              $this->insertLineMara($param["lineid"], $param["matnr"]);          
            }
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
      
      public function insertLineMaraSingle($param) {
        $return = array();
        $conn = new PDO(DB_DSN,DB_USERNAME,DB_PASSWORD);
        $sql = "INSERT INTO body.m_line_mara (line_id, matnr) VALUES (:lineid, :matnr)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":lineid", strtoupper($param["lineid"]), PDO::PARAM_STR);
        $stmt->bindValue(":matnr", $param["matnr"], PDO::PARAM_STR);
        if($stmt->execute()) {
          $return["status"] = true;
        } else {
          $return["status"] = false;
          $error = $stmt->errorInfo();
          $return["message"] = trim(str_replace("\n", " ", $error[2]));
        }
        $stmt = null;
        $conn = null;
        return $return;
      }
      public function insertLineMara($lineid, $matnr = array()) {
        $return = array();
        if(empty($lineid) || empty($matnr)) {
          $return["status"] = false;
          $return["msg"] = "One of Parameter Empty";
        } else {
          $conn = new PDO(DB_DSN,DB_USERNAME,DB_PASSWORD);
          $sql = "INSERT INTO body.m_line_mara (line_id, matnr) VALUES ";
          $arr_insert = array();
          foreach($matnr as $mats) {
            $arr_insert[] = "('$lineid','$mats')";
          }
          $sql .= implode(",", $arr_insert);
          $stmt = $conn->prepare($sql);
          if($stmt->execute()) {
            $return["status"] = true;
          } else {
            $return["status"] = false;
            $error = $stmt->errorInfo();
            $return["message"] = trim(str_replace("\n", " ", $error[2]));
          }
          $stmt = null;
          $conn = null;
        }
        return $return;
      }
      
      public function deleteLineMara($lineid) {
        $return = array();
        if(empty($lineid)) {
          $return["status"] = false;
          $return["msg"] = "ID Empty";
        } else {
          $conn = new PDO(DB_DSN,DB_USERNAME,DB_PASSWORD);
          $sql = "DELETE FROM body.m_line_mara WHERE line_id = '".strtoupper($lineid)."' ";
          $stmt = $conn->prepare($sql);
          if($stmt->execute()) {
            $return["status"] = true;
          } else {
            $return["status"] = false;
            $error = $stmt->errorInfo();
            $return["message"] = trim(str_replace("\n", " ", $error[2]));
          }
          $stmt = null;
          $conn = null;
        }
        return $return;
      }
      public function delete($lineid) {
        $return = array();
        if(empty($lineid)) {
          $return["status"] = false;
          $return["msg"] = "ID Empty";
        } else {
          $conn = new PDO(DB_DSN,DB_USERNAME,DB_PASSWORD);
          $sql = "DELETE FROM body.m_prd_line WHERE line_id = '".strtoupper($lineid)."' ";
          $stmt = $conn->prepare($sql);
          if($stmt->execute()) {
            $return["status"] = true;
          } else {
            $return["status"] = false;
            $error = $stmt->errorInfo();
            $return["message"] = trim(str_replace("\n", " ", $error[2]));
          }
          $stmt = null;
          $conn = null;
        }
        return $return;
      }
}
?>