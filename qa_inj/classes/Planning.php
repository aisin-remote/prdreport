<?php
class Planning
{
    public function getList()
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.partno, b.name1, a.month, a.year from qas_inj.m_planning a
        left join qas_inj.m_tmpl_h b on b.partno = a.partno
        order by a.partno";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $return[] = $row;
            }
        }
        return $return;
    }

    public function getPlanById($partno, $month, $year)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.partno, b.name1, a.month, a.year from qas_inj.m_planning a
        left join qas_inj.m_tmpl_h b on b.partno = a.partno
        where a.partno = :partno and a.month = :month and a.year = :year";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":partno", $partno);
        $stmt->bindParam(":month", $month);
        $stmt->bindParam(":year", $year);
        if ($stmt->execute()) {
            $return = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return $return;
    }

    public function insert($param)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "insert into qas_inj.m_planning (partno, month, crtdt, crtby, year) values (:partno, :month, current_timestamp, :crtby, :year)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":partno", $param["partno"]);
        $stmt->bindParam(":month", $param["month"]);
        $stmt->bindParam(":crtby", $_SESSION["USERNAME"]);
        $stmt->bindParam(":year", $param["year"]);

        if ($stmt->execute()) {
            $return["status"] = true;
        } else {
            $return["status"] = false;
            $return["message"] = $stmt->errorInfo()[2];
        }
        return $return;
    }

    public function update($param, $month, $year)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "update qas_inj.m_planning set partno = :partno, month = :month, year = :year where partno = :id and month = '$month' and year = '$year'";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":id", $param["id"]);
        $stmt->bindParam(":partno", $param["partno"]);
        $stmt->bindParam(":month", $param["month"]);
        $stmt->bindParam(":year", $param["year"]);

        if ($stmt->execute()) {
            $return["status"] = true;
        } else {
            $return["status"] = false;
            $return["message"] = $stmt->errorInfo()[2];
        }
        return $return;
    }

    public function isExist($id, $month, $year)
    {
        $return = false;
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT count(*) as cnt FROM qas_inj.m_planning WHERE partno = :id and month = :month and year = :year";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_STR);
        $stmt->bindValue(":month", $month, PDO::PARAM_STR);
        $stmt->bindValue(":year", $year, PDO::PARAM_STR);
        $count = 0;
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $count = intval($row["cnt"]);
            }
        }
        if ($count > 0) {
            $return = true;
        }
        $stmt = null;
        $conn = null;
        return $return;
    }
    public function deletePlan($id,$month,$year) {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "delete from qas_inj.m_planning where partno = '$id' and month = '$month' and year = '$year'";
        $stmt = $conn->prepare($sql);

        if ($stmt->execute()) {
            $return["status"] = true;
        } else {
            $return["status"] = false;
            $return["message"] = $stmt->errorInfo()[2];
        }
        return $return;
    }
}
?>