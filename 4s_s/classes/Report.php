<?php
class Report
{
    public function reportList($date_from, $date_to, $plant, $color, $deptid)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.*, to_char(a.abnormal_dt, 'DD-MM-YYYY') as date1, to_char(a.close_dt, 'DD-MM-YYYY') as date2, e.desc1, string_agg(distinct(regexp_replace(f.comment, E'[\\n\\r]+', ' ', 'g' )), ';') as spv_com, string_agg(distinct(regexp_replace(g.comment, E'[\\n\\r]+', ' ', 'g' )), ';') as ldr_com
        from tag.t_abnormal a
        left join mach.m_user b on b.usrid = a.signa_by
        left join mach.m_user c on c.usrid = a.signb_by
        left join mach.m_user d on d.usrid = a.signc_by
        left join tag.m_plant e on e.plant_id = a.plant
		left join tag.t_comment f on f.docno = a.docno and f.role = 'S'
		left join tag.t_comment g on g.docno = a.docno and g.role = 'L'
        where a.tag = '$color' and a.status <> 'D' ";
        if (!empty($date_from) && !empty($date_to)) {
            $sql .= " AND TO_CHAR(a.abnormal_dt, 'YYYYMMDD') between '$date_from' AND '$date_to' ";
        }
        if (!empty($plant)) {
            $sql .= " AND a.plant IN ('" . $plant . "') ";
        }
        if (!empty($deptid)) {
            $sql .= " and a.dept_id IN ('" . $deptid . "')";
        }
        $sql .= " group by 1,2,3,4,5,6,7,8,9,10,e.desc1
		order by a.docno desc";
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
    public function reportListBiru($date_from, $date_to, $plant, $plant2, $color, $deptid)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.*, to_char(a.abnormal_dt, 'DD-MM-YYYY') as date1, to_char(a.close_dt, 'DD-MM-YYYY') as date2, e.desc1, string_agg(distinct(regexp_replace(f.comment, E'[\\n\\r]+', ' ', 'g' )), ';') as spv_com, string_agg(distinct(regexp_replace(g.comment, E'[\\n\\r]+', ' ', 'g' )), ';') as ldr_com
        from tag.t_abnormal a
        left join mach.m_user b on b.usrid = a.signa_by
        left join mach.m_user c on c.usrid = a.signb_by
        left join mach.m_user d on d.usrid = a.signc_by
        left join tag.m_plant e on e.plant_id = a.plant
		left join tag.t_comment f on f.docno = a.docno and f.role = 'S'
		left join tag.t_comment g on g.docno = a.docno and g.role = 'L'
        where a.tag = '$color' and a.status <> 'D' ";
        if (!empty($date_from) && !empty($date_to)) {
            $sql .= " AND TO_CHAR(a.abnormal_dt, 'YYYYMMDD') between '$date_from' AND '$date_to' ";
        }
        if (!empty($plant)) {
            $sql .= " and (a.plant IN ('" . implode("','", $plant2) . "') OR a.plant IN ('" . implode("','", $plant) . "')) ";
        }
        if (!empty($deptid)) {
            $sql .= " and a.dept_id IN ('" . $deptid . "')";
        }
        $sql .= " group by 1,2,3,4,5,6,7,8,9,10,e.desc1
		order by a.docno desc";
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
    public function reportListMerah($date_from, $date_to, $plant, $plant2, $color, $deptid)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.*, to_char(a.abnormal_dt, 'DD-MM-YYYY') as date1, to_char(a.close_dt, 'DD-MM-YYYY') as date2, e.desc1, string_agg(distinct(regexp_replace(f.comment, E'[\\n\\r]+', ' ', 'g' )), ';') as spv_com, string_agg(distinct(regexp_replace(g.comment, E'[\\n\\r]+', ' ', 'g' )), ';') as ldr_com
        from tag.t_abnormal a
        left join mach.m_user b on b.usrid = a.signa_by
        left join mach.m_user c on c.usrid = a.signb_by
        left join mach.m_user d on d.usrid = a.signc_by
        left join tag.m_plant e on e.plant_id = a.plant
		left join tag.t_comment f on f.docno = a.docno and f.role = 'S'
		left join tag.t_comment g on g.docno = a.docno and g.role = 'L'
        left join tag.m_user_dept h on h.userid = a.abnormal_by
        where a.tag = '$color' and a.status <> 'D' ";
        if (!empty($date_from) && !empty($date_to)) {
            $sql .= " AND TO_CHAR(a.abnormal_dt, 'YYYYMMDD') between '$date_from' AND '$date_to' ";
        }
        if (!empty($plant)) {
            $sql .= " and (a.plant IN ('" . implode("','", $plant2) . "') OR a.plant IN ('" . implode("','", $plant) . "'))";
        }
        if (!empty($deptid)) {
            $sql .= " and (a.dept_id IN ('" . $deptid . "') or h.deptid IN ('" . $deptid . "'))";
        }
        $sql .= " group by 1,2,3,4,5,6,7,8,9,10,e.desc1
		order by a.docno desc";
        // echo $sql;
        // die();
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
