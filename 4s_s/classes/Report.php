<?php
class Report
{
    public function reportList($date_from, $date_to, $plant, $line, $color)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.*, to_char(a.abnormal_dt, 'DD-MM-YYYY') as date1, to_char(a.close_dt, 'DD-MM-YYYY') as date2, e.desc1 
        from tag.t_abnormal a
        left join mach.m_user b on b.usrid = a.signa_by
        left join mach.m_user c on c.usrid = a.signb_by
        left join mach.m_user d on d.usrid = a.signc_by
        left join tag.m_plant e on e.plant_id = a.plant
        where a.tag = '$color' ";
        if ($date_from != "*" && $date_to != "*") {
            $sql .= " AND TO_CHAR(a.abnormal_dt, 'YYYYMMDD') between '$date_from' AND '$date_to' ";
        }
        if ($plant != "*") {
            $sql .= " AND a.plant = '$plant' ";
        }
        if ($line != "*") {
            $sql .= " AND a.loc_code like '%$line%' ";
        }
        $sql .= " order by a.docno desc";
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
    public function reportListNotif($date_from, $date_to, $dept)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select *,to_char(find_dt, 'DD-MM-YYYY') as date 
        from tag.t_notif
        where 1=1 ";
        if ($date_from != "*" && $date_to != "*") {
            $sql .= " AND TO_CHAR(find_dt, 'YYYYMMDD') between '$date_from' AND '$date_to' ";
        }
        if (!empty($dept)) {
            $sql .= " and dept IN ('" . $dept . "')";
        }
        $sql .= " order by id desc";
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
