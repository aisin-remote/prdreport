<?php
class StockOpname
{
    public function generateID()
    {
        $return = null;
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT CAST(COALESCE(MAX (docno), '71'||to_char(current_timestamp, 'YYYYMMDD')||'0000000') AS bigint)+1 AS lastid
            FROM wms.t_opname_h WHERE docno LIKE '71'||to_char(current_timestamp, 'YYYYMMDD')||'%'";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $return = $row["lastid"];
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }
    public function zeroStock($lgort, $matnr, $charg, $clabs)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        if (floatval($clabs) < 0) {
            $sql = "UPDATE wms.t_mchb set clabs = clabs + " . floatval($clabs) . " where werks = 'JE10' and lgort = '$lgort' and matnr = '$matnr' and charg = '$charg' and clabs > 0";
        } else if (floatval($clabs) > 0) {
            $sql = "UPDATE wms.t_mchb set clabs = clabs - " . floatval($clabs) . " where werks = 'JE10' and lgort = '$lgort' and matnr = '$matnr' and charg = '$charg' and clabs > 0";
        }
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
    public function getListH($date_from, $date_to)
    {
        $return = [];
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.*,to_char(a.crtdt, 'DD-MM-YYYY') as dats,b.name1
            from wms.t_opname_h a
            left join m_user b on b.usrid = a.crtby "
            . "WHERE 1=1 ";
        if (!empty($date_from) && !empty($date_to)) {
            $sql .= " AND to_char(a.crtdt, 'YYYY-MM-DD') between '$date_from' AND '$date_to' ";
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
    public function getListI($docno)
    {
        $return = [];
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.*,b.name1,b.backno,c.stats
        from wms.t_opname_i a
        left join wms.m_mara b on b.matnr = a.matnr
        left join wms.t_opname_h c on c.docno = a.docno
        where a.docno = '$docno'";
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
    public function insertH($param = array())
    {
        $return = array();
        if (empty($param)) {
            $return["status"] = false;
            $return["message"] = "Data Empty";
        } else {
            $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
            $sql = "INSERT INTO wms.t_opname_h (docno, werks, crtby, crtdt, stats) "
                . "values (:docno, :werks, :crtby, CURRENT_TIMESTAMP, :stats) ";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":docno", $param["docno"], PDO::PARAM_STR);
            $stmt->bindValue(":werks", $param["werks"], PDO::PARAM_STR);
            $stmt->bindValue(":crtby", $param["crtby"], PDO::PARAM_STR);
            $stmt->bindValue(":stats", $param["stats"], PDO::PARAM_STR);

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
    public function insertI($param = array())
    {
        $return = array();
        if (empty($param)) {
            $return["status"] = false;
            $return["message"] = "Data Empty";
        } else {
            $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
            $sql = "INSERT INTO wms.t_opname_i (docno, werks, lgort, matnr, charg, clabs1, clabs2) "
                . "values (:docno, :werks, :lgort, :matnr, :charg, (select coalesce(clabs,0) from wms.t_mchb where lgort = '" . $param["lgort"] . "' and matnr = '" . $param["matnr"] . "' and charg = '" . $param["charg"] . "'), :clabs2) ";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":docno", $param["docno"], PDO::PARAM_STR);
            $stmt->bindValue(":werks", $param["werks"], PDO::PARAM_STR);
            $stmt->bindValue(":lgort", $param["lgort"], PDO::PARAM_STR);
            $stmt->bindValue(":matnr", $param["matnr"], PDO::PARAM_STR);
            $stmt->bindValue(":charg", $param["charg"], PDO::PARAM_STR);
            $stmt->bindValue(":clabs2", $param["clabs2"], PDO::PARAM_STR);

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
    public function completeStats($id)
    {
        $return = array();
        if (empty($id)) {
            $return["status"] = false;
            $return["message"] = "Data Empty";
        } else {
            $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
            $sql = "update wms.t_opname_h set stats = 'C' where docno = '$id' ";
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
        }
        return $return;
    }
    public function delete($id)
    {
        $return = array();
        if (empty($id)) {
            $return["status"] = false;
            $return["message"] = "Data Empty";
        } else {
            $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
            $sql = "delete from wms.t_opname_h where docno = '$id' ";
            $stmt = $conn->prepare($sql);

            if ($stmt->execute()) {
                $conn->exec("delete from wms.t_opname_i where docno = '$id'");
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
?>