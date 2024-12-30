<?php
class PartUsage
{
    public function getList($date_from, $date_to)
    {
        $return = [];
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT devicekey,devicecomment,fidl,pickuperrors,visionerrors,TO_DATE(devicekey, 'YYYYMMDDHH24MISS') AS TGL
        FROM wms.t_part_usg
        where (pickuperrors > 0 OR visionerrors > 0) AND devicekey >= $date_from AND devicekey <= $date_to ";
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