<?php
class PartUsage
{
    public function getList($date_from, $date_to)
    {
        $return = [];
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT devicekey,devicecomment,fidl,pickuperrors,visionerrors,to_char(TO_TIMESTAMP(devicekey, 'YYYYMMDDHH24MISS'), 'DD-MM-YYYY HH24:MI') AS TGL
        FROM wms.t_part_usg
        where (pickuperrors > 0 OR visionerrors > 0) AND devicekey::bigint >= $date_from AND devicekey::bigint <= $date_to ";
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