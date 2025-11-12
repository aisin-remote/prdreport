<?php
class Model
{
    public function getList()
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.* from body.m_model a ";
        $sql .= " ORDER by a.model_id ASC ";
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
    public function getById($modelid)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.* from body.m_model a where model_id = '".strtoupper($modelid)."' ";

        $sql .= " ORDER by a.model_id ASC ";
        $stmt = $conn->prepare($sql);
        // $stmt->bindValue(":id", strtoupper($id), PDO::PARAM_STR);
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
          $sql = "INSERT INTO body.m_model (model_id,name1) values (:modelid,:name1) ";
          $stmt = $conn->prepare($sql);
          $stmt->bindValue(":modelid", strtoupper($param["model_id"]), PDO::PARAM_STR);
          $stmt->bindValue(":name1", $param["name1"], PDO::PARAM_STR);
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
      
      public function updateStats($param = array()) {
        $return = array();
        if(empty($param)) {
          $return["status"] = false;
          $return["message"] = "Data Empty";
        } else {
          $conn = new PDO(DB_DSN,DB_USERNAME,DB_PASSWORD);
          $sql = "UPDATE body.m_model SET line_st = :line_st "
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
          $sql = "UPDATE body.m_model SET name1 = :name1 "
                  . "WHERE model_id = :modelid ";
          $stmt = $conn->prepare($sql);
          $stmt->bindValue(":modelid", strtoupper($param["model_id"]), PDO::PARAM_STR);
          $stmt->bindValue(":name1", $param["name1"], PDO::PARAM_STR);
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
      public function delete($lineid) {
        $return = array();
        if(empty($lineid)) {
          $return["status"] = false;
          $return["msg"] = "ID Empty";
        } else {
          $conn = new PDO(DB_DSN,DB_USERNAME,DB_PASSWORD);
          $sql = "DELETE FROM body.m_model WHERE model_id = '".strtoupper($lineid)."' ";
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