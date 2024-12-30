<?php
class PartUsage
{
    public function getList($date_from, $date_to)
    {
        $return = [];
        $conn = new PDO(DB_DSN1, DB_USERNAME1, DB_PASSWORD1);
        $sql = "SELECT DEVICEKEY,DEVICECOMMENT,FIDL,FEEDCOUNT,PICKUPERRORS,VISIONERRORS,TO_DATE(DEVICEKEY, 'YYYYMMDDHH24MISS') AS TGL
        FROM FUJIUSER.DEVICETRACE
        where (PICKUPERRORS > 0 OR VISIONERRORS > 0) AND DEVICEKEY >= $date_from AND DEVICEKEY <= $date_to ";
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