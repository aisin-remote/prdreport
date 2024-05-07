<?php
class Notif
{
    public function getListByUser($usrid)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT *, to_char(a.find_dt, 'DD-MM-YYYY') as date1, b.name1 as username 
        FROM tag.t_notif a 
        left join mach.m_user b on b.usrid = a.usrid
        WHERE UPPER(a.usrid) = '".$usrid."' order by a.id desc";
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
}
