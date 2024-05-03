<?php
class Notif
{
    public function getListByUser($usrid)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT * FROM tag.t_notif a WHERE UPPER(a.usrid) = '".$usrid."'";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":usrid", strtoupper($usrid), PDO::PARAM_STR);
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
