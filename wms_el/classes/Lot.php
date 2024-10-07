<?php
class Lot
{
    public function getList()
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select *, to_char(a.exp_dt, 'DD-MM-YYYY') as date from wms.t_lot a left join wms.m_mara b on b.matnr = a.matnr ";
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
    function getById($id,$matnr)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT *, to_char(exp_dt, 'YYYY-MM-DD') as date FROM wms.t_lot WHERE lot = :id AND matnr = :matnr";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_STR);
        $stmt->bindValue(":matnr", $matnr, PDO::PARAM_STR);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $return = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }

    function insert($param)
    {
        $return = array();
        if (empty($param)) {
            $return["status"] = false;
            $return["message"] = "Data Empty";
        } else {
            $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
            $sql = "INSERT INTO wms.t_lot (lot,matnr,exp_dt,status) values (:lot,:matnr,:exp_dt,:status) ";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":lot", strtoupper($param["lot"]), PDO::PARAM_STR);
            $stmt->bindValue(":matnr", $param["matnr"], PDO::PARAM_STR);
            $stmt->bindValue(":exp_dt", $param["exp_dt"], PDO::PARAM_STR);
            $stmt->bindValue(":status", $param["status"], PDO::PARAM_STR);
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

    function update($param)
    {
        $return = array();
        if (empty($param)) {
            $return["status"] = false;
            $return["message"] = "Data Empty";
        } else {
            $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
            $sql = "UPDATE wms.t_lot SET matnr = :matnr, exp_dt = :exp_dt "
                . "WHERE lot = :lot and matnr = :matnr1";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":lot", strtoupper($param["lot"]), PDO::PARAM_STR);
            $stmt->bindValue(":matnr", $param["matnr"], PDO::PARAM_STR);
            $stmt->bindValue(":matnr1", $param["matnr1"], PDO::PARAM_STR);
            $stmt->bindValue(":exp_dt", $param["exp_dt"], PDO::PARAM_STR);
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
    function delete($id, $matnr)
    {
        $return = array();
        if (empty($id)) {
            $return["status"] = false;
            $return["message"] = "Data Empty";
        } else {
            $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
            $sql = "delete from wms.t_lot "
                . "WHERE lot = :lot and matnr = :matnr";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":lot", $id, PDO::PARAM_STR);
            $stmt->bindValue(":matnr", $matnr, PDO::PARAM_STR);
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
}