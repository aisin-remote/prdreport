<?php
class Report
{
    public function getList($date_from = "*", $date_to = "*", $shift = "*", $type = "*")
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.*,TO_CHAR(a.crt_dt, 'DD-MM-YYYY HH24:MI:SS') as date,b.name1 as shift_name,c.type1,c.name1 as type_name, d.name1 as crtby from qas_ant.t_trn_hdr a
        left join qas_ant.m_shift b on a.shift = b.shift
        left join qas_ant.m_cktyp c on a.type1 = c.type1
        left join m_user d on a.crt_by = d.usrid
        where 1=1 ";
        if ($date_from !== "*" && $date_to !== "*") {
            $sql .= " AND TO_CHAR(a.crt_dt, 'YYYYMMDD') between '$date_from' AND '$date_to' ";
        }
        if ($shift !== "*") {
            $sql .= " AND a.shift = '$shift' ";
        }
        if ($type !== "*") {
            $sql .= " AND a.type1 = '$type' ";
        }
        // echo $sql;
        // die();
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch()) {
                $return[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }

    public function getListDtl($date_from = "*", $date_to = "*", $shift = "*", $type = "*")
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.*,TO_CHAR(a.crt_dt, 'DD-MM-YYYY HH24:MI:SS') as date,b.name1 as shift_name,c.name1 as type_name, d.*, g.name1 as groups, e.name1 as items, f.name1 as device, e.std_min, e.std_max, e.std_uom
        from qas_ant.t_trn_hdr a
        left join qas_ant.m_shift b on a.shift = b.shift
        left join qas_ant.m_cktyp c on a.type1 = c.type1
        left join qas_ant.t_trn_itm d on d.date1 = a.date1 and d.shift = a.shift and d.type1 = a.type1
        left join qas_ant.m_ckitm e on e.itm_id = d.itm_id
        left join qas_ant.m_mdev f on f.mdev_id = e.mdev_id
        left join qas_ant.m_ckgrp g on g.grp_id = e.grp_id
        where 1=1 ";
        if ($date_from !== "*" && $date_to !== "*") {
            $sql .= " AND TO_CHAR(a.crt_dt, 'YYYYMMDD') between '$date_from' AND '$date_to' ";
        }
        if ($shift !== "*") {
            $sql .= " AND a.shift = '$shift' ";
        }
        if ($type !== "*") {
            $sql .= " AND a.type1 = '$type' ";
        }
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch()) {
                $return[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }
}
?>