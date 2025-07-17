<?php

class InitStock
{
    //put your code here
    public function getList()
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT a.*,b.name1,b.backno FROM wms.t_init a
        left join wms.m_mara b on b.matnr = a.matnr "
            . "WHERE 1=1 ";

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
        $sql = "SELECT a.* FROM wms.m_werks a "
            . "WHERE werks = :id ";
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

    public function insert($param = array())
    {
        $return = array();
        if (empty($param)) {
            $return["status"] = false;
            $return["message"] = "Data Empty";
        } else {
            $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
            $sql = "INSERT INTO wms.t_init (matnr, werks, lgort, menge,uom, crtby) "
                . "values (:matnr, :werks, :lgort, :qty,:uom, :crtby) ";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":matnr", strtoupper(trim($param["matnr"])), PDO::PARAM_STR);
            $stmt->bindValue(":werks", strtoupper(trim($param["werks"])), PDO::PARAM_STR);
            $stmt->bindValue(":lgort", strtoupper(trim($param["lgort"])), PDO::PARAM_STR);
            $stmt->bindValue(":qty", strtoupper(trim($param["qty"])), PDO::PARAM_STR);
            $stmt->bindValue(":uom", strtoupper(trim($param["uom"])), PDO::PARAM_STR);
            $stmt->bindValue(":crtby", $_SESSION[LOGIN_SESSION], PDO::PARAM_STR);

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

    public function update($param = array())
    {
        $return = array();
        if (empty($param)) {
            $return["status"] = false;
            $return["message"] = "Data Empty";
        } else {
            $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
            $sql = "UPDATE wms.m_werks SET name1 = :name1, chg_by = :chg_by, chg_dt = CURRENT_TIMESTAMP  "
                . "WHERE :werks = :werks";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":werks", strtoupper(trim($param["werks"])), PDO::PARAM_STR);
            $stmt->bindValue(":name1", $param["name1"], PDO::PARAM_STR);
            $stmt->bindValue(":chg_by", $param["chg_by"], PDO::PARAM_STR);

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

    public function isExist($id)
    {
        $return = 0;
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT count(*) as cnt FROM wms.m_werks a "
            . "WHERE werks = :id ";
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

    public function delete()
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "DELETE FROM wms.t_init ";
        $stmt = $conn->prepare($sql);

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

    public function isUsed($id)
    {
        $return = 0;
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT  ( 
        SELECT COUNT(*) 
        FROM   wms.t_mseg 
			WHERE werks = '$id' 
        ) AS count1, 
        (
        SELECT COUNT(*) 
        FROM   wms.m_lgort 
			where werks = '$id' 
        ) AS count2 ";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", strtoupper($id), PDO::PARAM_STR);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $return = floatval($row["count1"]) + floatval($row["count2"]);
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }
}

?>