<?php
class Notif
{
    public function getListByUser($usrid)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT *,c.desc1 as deptname, to_char(a.find_dt, 'DD-MM-YYYY') as date1, b.name1 as username 
        FROM tag.t_notif a 
        left join mach.m_user b on b.usrid = a.usrid
        left join tag.m_dept c on c.dept_id = a.dept
        WHERE UPPER(a.usrid) = '".$usrid."' 
        order by a.find_dt desc";
        // die($sql);
        $stmt = $conn->prepare($sql);
        // $stmt->bindValue(":usrid", strtoupper($usrid), PDO::PARAM_STR);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $return[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }

    public function markRead($user) {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "update tag.t_notif set ind = 'X' where upper(usrid) = upper('$user') ";
        // die($sql);
        $stmt = $conn->prepare($sql);
        // $stmt->bindValue(":usrid", strtoupper($usrid), PDO::PARAM_STR);
        if ($stmt->execute()) {
            $return["status"] = true;
        } else {
            $return["status"] = false;
            $return["message"] = $stmt->errorInfo()[2];
            error_log($stmt->errorInfo()[2]);
        }
        $stmt = null;
        $conn = null;
        return $return;
    }
}
