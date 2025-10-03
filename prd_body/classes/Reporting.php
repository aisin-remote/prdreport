<?php

class Reporting
{
    public function getById($line_id, $prd_dt, $shift)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT a.*, 
                    ld.name1 AS ld_name,
                    jp.name1 AS jp_name,
                    op1.name1 AS op1_name,
                    op2.name1 AS op2_name,
                    op3.name1 AS op3_name,
                    op4.name1 AS op4_name
                FROM t_prd_daily_h a
                LEFT JOIN m_prd_operator ld ON ld.empid = a.ldid
                LEFT JOIN m_prd_operator jp ON jp.empid = a.jpid
                LEFT JOIN m_prd_operator op1 ON op1.empid = a.op1id
                LEFT JOIN m_prd_operator op2 ON op2.empid = a.op2id
                LEFT JOIN m_prd_operator op3 ON op3.empid = a.op3id
                LEFT JOIN m_prd_operator op4 ON op4.empid = a.op4id "
            . "WHERE a.line_id = '$line_id' AND a.prd_dt = '$prd_dt' AND a.shift = '$shift' ";

        // echo $sql;
        // die();
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":line_id", strtoupper($line_id), PDO::PARAM_STR);
        $stmt->bindValue(":prd_dt", strtoupper($prd_dt), PDO::PARAM_STR);
        $stmt->bindValue(":shift", strtoupper($shift), PDO::PARAM_STR);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $return = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }

    public function getList($date_from = "*", $date_to = "*", $prd_year = null, $prd_month = null, $shift = null, $line_id = null, $ldid = null, $jpid = null)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select t.*,
        (select sum(stop_time) as stop_time from t_prd_daily_stop where prd_dt = t.prd_dt AND shift = t.shift AND line_id = t.line_id),
        (select coalesce(sum(ng_qty),0) as ng_tot FROM t_prd_daily_ng WHERE prd_dt = t.prd_dt AND shift = t.shift AND line_id = t.line_id), 
        (select coalesce(sum(ng_qty),0) as ng_ril FROM t_prd_daily_ng WHERE prd_dt = t.prd_dt AND shift = t.shift AND line_id = t.line_id AND ng_type LIKE 'RIL%'), 
        (select coalesce(sum(ng_qty),0) as ng_rol FROM t_prd_daily_ng WHERE prd_dt = t.prd_dt AND shift = t.shift AND line_id = t.line_id AND ng_type LIKE 'ROL%'), 
        round((t.prd_qty * t.cctime / 60 / t.prd_time * 100)::numeric, 2) as eff from 
        (select TO_CHAR(a.prd_dt, 'YYYY') as prd_year, TO_CHAR(a.prd_dt,'MM') as prd_month, f.pval1,
        a.prd_dt, a.line_id, b.name1 as line_name, a.shift, d.name1 as ld_name, e.name1 as jp_name,
        AVG(a.cctime) as cctime, sum(a.prd_time) as prd_time, sum(a.pln_qty) as pln_qty, sum(a.prd_qty) as prd_qty
        from t_prd_daily_i a 
        inner join m_prd_line b ON b.line_id = a.line_id and b.line_ty = 'DM'
        inner join t_prd_daily_h c on c.prd_dt = a.prd_dt and c.line_id = a.line_id and c.shift = a.shift
        left join m_prd_operator d on d.empid = c.ldid
        left join m_prd_operator e on e.empid = c.jpid
        inner join m_param f on f.pid = 'SHIFT' and f.seq = a.shift
        where 1=1 ";
        if ($date_from !== "*" && $date_to !== "*") {
            $sql .= " AND TO_CHAR(a.prd_dt, 'YYYYMMDD') between '$date_from' AND '$date_to' ";
        }
        if (!empty($prd_year)) {
            $sql .= " AND TO_CHAR(a.prd_dt, 'YYYY') = '$prd_year' ";
        }
        if (!empty($prd_month)) {
            $sql .= " AND TO_CHAR(a.prd_dt, 'MM') = '$prd_month' ";
        }
        if (!empty($shift)) {
            $sql .= " AND a.shift = '$shift' ";
        }
        if (!empty($line_id)) {
            $sql .= " AND a.line_id = '$line_id' ";
        }
        if (!empty($ldid)) {
            $sql .= " AND a.ldid = '$ldid' ";
        }
        if (!empty($jpid)) {
            $sql .= " AND a.jpid = '$jpid' ";
        }
        $sql .= " group by 1,2,3,4,5,6,7,8,9) t ";

        // echo '<pre>';
        // echo $sql;
        // '</pre>';
        // die();

        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $prd_qty = floatval($row["prd_qty"]);
                $ng_qty = floatval($row["ng_qty"]);
                $cctime = floatval($row["cctime"]);
                $prd_time = floatval($row["prd_time"]);
                $ril = $row["ng_ril"];
                $rol = $row["ng_rol"];

                $persen_ril = $ril * $cctime / 60 / $row["prd_time"] * 100;
                $roundril = round($persen_ril, 2);
                $persen_rol = $rol * $cctime / 60 / $row["prd_time"] * 100;
                $roundrol = round($persen_rol, 2);

                if ($prd_time == 0) {
                    $efficiency = 0;
                } else {
                    $efficiency = ($prd_qty * ($cctime / 60)) / $prd_time;
                }

                $roundEff = round($efficiency, 3);
                $totalEff = $roundEff * 100;

                $row["ril%"] = $roundril;
                $row["rol%"] = $roundrol;
                // $row["eff"] = $totalEff;
                $return[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }
    public function getListBackno($id)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.line_id,b.matnr,b.name1,b.cctime,b.backno
        from body.m_line_mara a
        left join body.m_mara b on b.matnr = a.matnr
        where a.line_id = '$id'
        order by b.cctime asc ";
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
    public function getListSum($date_from = "*", $date_to = "*", $line_id)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.line_id,to_char(a.prd_dt,'DD-MM-YYYY') as dats,c.name1 as linename,string_agg(distinct b.backno, ',') as backno,sum(a.menge) as menge,
        (select sum(menge) from body.t_prd_ng where line_id = a.line_id and to_char(prd_dt, 'DD-MM-YYYY') = to_char(a.prd_dt,'DD-MM-YYYY')) as mengeng
        from body.t_prd_ib_sum a
        left join body.m_mara b on b.matnr = a.matnr
        left join body.m_prd_line c on c.line_id = a.line_id
        where 1=1 ";
        if ($date_from !== "*" && $date_to !== "*") {
            $sql .= " AND TO_CHAR(a.prd_dt, 'YYYYMMDD') between '$date_from' AND '$date_to' ";
        }
        if (!empty($line_id)) {
            $sql .= " AND a.line_id = '$line_id' ";
        }
        $sql .= " group by a.prd_dt, c.name1, a.line_id order by a.prd_dt desc ";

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
    public function getListSum2($date_from = "*")
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.matnr,a.line_id,to_char(a.prd_dt,'MM-YYYY') as dats,c.name1 as linename,b.backno,b.name1,sum(a.menge) as menge
--,sum(d.menge) as mengeng
        from body.t_prd_ib_sum a
        left join body.m_mara b on b.matnr = a.matnr
        left join body.m_prd_line c on c.line_id = a.line_id
        --left join body.t_prd_ng d on d.line_id = a.line_id and to_char(d.prd_dt, 'MM-YYYY') = to_char(a.prd_dt,'MM-YYYY') and d.matnr = a.matnr
        where 1=1 ";
        if ($date_from !== "*") {
            $sql .= " AND TO_CHAR(a.prd_dt, 'YYYYMM') = '$date_from' ";
        }
        $sql .= " group by a.matnr,to_char(a.prd_dt,'MM-YYYY'), c.name1, a.line_id,b.backno,b.name1 ";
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

    public function getListMatnrPrd($date_from, $date_to, $line_id, $prd_dt, $backno)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "
            SELECT 
            a.matnr, 
            b.backno, 
            b.cctime,
            c.line_id, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '06:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '07:00' THEN a.menge ELSE 0 END) AS qty_06_07, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '07:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '08:00' THEN a.menge ELSE 0 END) AS qty_07_08, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '08:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '09:00' THEN a.menge ELSE 0 END) AS qty_08_09, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '09:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '10:00' THEN a.menge ELSE 0 END) AS qty_09_10, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '10:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '11:00' THEN a.menge ELSE 0 END) AS qty_10_11, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '11:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '12:00' THEN a.menge ELSE 0 END) AS qty_11_12, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '12:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '13:00' THEN a.menge ELSE 0 END) AS qty_12_13, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '13:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '14:00' THEN a.menge ELSE 0 END) AS qty_13_14, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '14:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '15:00' THEN a.menge ELSE 0 END) AS qty_14_15, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '15:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '16:00' THEN a.menge ELSE 0 END) AS qty_15_16, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '16:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '17:00' THEN a.menge ELSE 0 END) AS qty_16_17, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '17:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '18:00' THEN a.menge ELSE 0 END) AS qty_17_18, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '18:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '19:00' THEN a.menge ELSE 0 END) AS qty_18_19, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '19:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '20:00' THEN a.menge ELSE 0 END) AS qty_19_20, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '20:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '21:00' THEN a.menge ELSE 0 END) AS qty_20_21, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '21:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '22:00' THEN a.menge ELSE 0 END) AS qty_21_22, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '22:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '23:00' THEN a.menge ELSE 0 END) AS qty_22_23, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '23:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '00:00' THEN a.menge ELSE 0 END) AS qty_23_00, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '00:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '01:00' THEN a.menge ELSE 0 END) AS qty_00_01, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '01:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '02:00' THEN a.menge ELSE 0 END) AS qty_01_02,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '02:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '03:00' THEN a.menge ELSE 0 END) AS qty_02_03, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '03:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '04:00' THEN a.menge ELSE 0 END) AS qty_03_04,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '04:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '05:00' THEN a.menge ELSE 0 END) AS qty_04_05, 
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '05:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '06:00' THEN a.menge ELSE 0 END) AS qty_05_06, 


            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '06:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '07:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_06_07,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '07:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '08:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_07_08,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '08:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '09:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_08_09,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '09:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '10:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_09_10,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '10:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '11:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_10_11,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '11:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '12:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_11_12,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '12:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '13:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_12_13,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '13:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '14:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_13_14,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '14:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '15:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_14_15,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '15:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '16:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_15_16,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '16:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '17:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_16_17,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '17:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '18:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_17_18,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '18:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '19:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_18_19,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '19:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '20:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_19_20,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '20:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '21:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_20_21,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '21:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '22:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_21_22,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '22:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '23:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_22_23,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '23:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '00:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_23_00,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '00:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '01:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_00_01,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '01:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '02:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_01_02,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '02:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '03:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_03_03,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '03:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '04:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_03_04,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '04:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '05:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_04_05,
            SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '05:00' AND TO_CHAR(a.str_dt, 'HH24:MI') < '06:00' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS intv_05_06,


            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '06:00' AND TO_CHAR(d.str_dt, 'HH24:MI') < '07:00' ) AS ng_06_07,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '07:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '08:00' ) AS ng_07_08,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '08:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '09:00' ) AS ng_08_09,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '09:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '10:00' ) AS ng_09_10,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '10:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '11:00' ) AS ng_10_11,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '11:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '12:00' ) AS ng_11_12,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '12:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '13:00' ) AS ng_12_13,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '13:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '14:00' ) AS ng_13_14,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '14:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '15:00' ) AS ng_14_15,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '15:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '16:00' ) AS ng_15_16,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '16:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '17:00' ) AS ng_16_17,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '17:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '18:00' ) AS ng_17_18,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '18:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '19:00' ) AS ng_18_19,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '19:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '20:00' ) AS ng_19_20,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '20:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '21:00' ) AS ng_20_21,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '21:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '22:00' ) AS ng_21_22,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '22:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '23:00' ) AS ng_22_23,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '23:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '00:00' ) AS ng_23_00,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '00:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '01:00' ) AS ng_00_01,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '01:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '02:00' ) AS ng_01_02,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '02:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '03:00' ) AS ng_02_03,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '03:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '04:00' ) AS ng_03_04,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '04:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '05:00' ) AS ng_04_05,
            ( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '05:00'AND TO_CHAR(d.str_dt, 'HH24:MI') < '06:00' ) AS ng_05_06

            FROM body.t_prd_ib a
            LEFT JOIN body.m_mara b ON b.matnr = a.matnr
            LEFT JOIN body.m_line_mara c ON c.matnr = a.matnr
            LEFT JOIN body.t_prd_ib_sum d ON d.matnr =  a.matnr AND d.line_id = a.line_id
            WHERE 1=1 
            ";
        if ($line_id !== "") {
            $sql .= " AND c.line_id = '$line_id'";
        }
        // if ($date_from !== "" && $date_to !== "") {
        //     $sql .= " AND TO_CHAR(a.prd_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to'";
        // }
        if ($backno !== "" ) {
            $sql .= " AND b.backno = '$backno'";
        }
        if ($prd_dt !== "" ) {
            $sql .= " AND TO_CHAR(a.prd_dt, 'YYYYMMDD') = '$prd_dt'";
        }
        $sql .= " GROUP BY 
        a.line_id,
        a.matnr, 
        b.backno, 
        c.line_id, 
        b.cctime";
        // print_r($sql);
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

    public function getListMatnrPrd2($date_from, $days, $line_id, $matnr)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $queryDaily = "SELECT EXTRACT(DAY FROM DATE_TRUNC('MONTH', CURRENT_DATE) + INTERVAL '1 MONTH - 1 day') AS days_in_month";
        $stmtDaily = $conn->query($queryDaily);
        $row = $stmtDaily->fetch(PDO::FETCH_ASSOC);
        $daysInMonth = (int)$row['days_in_month'];
        // $selectCases = '';
        $selectCases2 = '';
        $selectCasesNG = '';
        // $hours = range(0, 23); // 00 to 23

        // for ($day = 1; $day <= $daysInMonth; $day++) {
        //     $dayFormatted = str_pad($day, 2, '0', STR_PAD_LEFT); // '01', '02', ...
        //     $fullDate = $date_from . $dayFormatted; // contoh: '20250701'

        //     foreach ($hours as $hour) {
        //         $startHour = str_pad($hour, 2, '0', STR_PAD_LEFT) . ':00';
        //         $endHour = str_pad(($hour + 1) % 24, 2, '0', STR_PAD_LEFT) . ':00';

        //         $labelStart = str_pad($hour, 2, '0', STR_PAD_LEFT);
        //         $labelEnd = str_pad(($hour + 1) % 24, 2, '0', STR_PAD_LEFT);

        //         $alias = "qty_{$labelStart}_{$labelEnd}_{$dayFormatted}";

        //         $selectCases2 .= "SUM(CASE WHEN TO_CHAR(a.str_dt, 'HH24:MI') >= '$startHour' AND TO_CHAR(a.str_dt, 'HH24:MI') < '$endHour' AND TO_CHAR(a.prd_dt, 'YYYYMMDD') = '$fullDate' THEN a.menge ELSE 0 END) AS $alias,\n";
        //     }
        // }

        $timeSlots = [];

        for ($i = 6; $i < 30; $i++) {
            $startHour = $i % 24;
            $endHour = ($i + 1) % 24;

            $labelStart = str_pad($startHour, 2, '0', STR_PAD_LEFT);
            $labelEnd = str_pad($endHour, 2, '0', STR_PAD_LEFT);

            $timeSlots[] = [$labelStart, $labelEnd];
        }

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dayFormatted = str_pad($day, 2, '0', STR_PAD_LEFT); // ex: '01'
            $fullDate = $date_from . $dayFormatted; // ex: '20250701'

            foreach ($timeSlots as [$start, $end]) {
                $startTime = $start . ':00';
                $endTime = $end . ':00';
                $alias = "qty_{$start}_{$end}_{$dayFormatted}";
                $aliasNg = "ng_{$start}_{$end}_{$dayFormatted}";

                $selectCases2 .= "SUM(CASE WHEN TO_CHAR(b.crt_dt, 'HH24:MI') >= '$startTime' AND TO_CHAR(b.crt_dt, 'HH24:MI') < '$endTime' AND TO_CHAR(b.crt_dt, 'YYYYMMDD') = '$fullDate' THEN b.menge ELSE 0 END) AS $alias,\n";
    
                $selectCasesNG .= "( SELECT COALESCE(SUM(d.menge),0) FROM body.t_prd_ng d WHERE d.line_id = a.line_id AND d.matnr = a.matnr AND TO_CHAR(d.str_dt, 'HH24:MI') >= '$startTime' AND TO_CHAR(d.str_dt, 'HH24:MI') < '$endTime' ) AS $aliasNg,\n";
            }
        }
        
        // foreach ($timeSlots as [$start, $end]) {
        //     $startTime = $start . ':00';
        //     $endTime = $end . ':00';
        //     $aliasNg = "ng_{$start}_{$end}";
        // }
        // echo '<pre>';
        // print_r($selectCases2);
        // print_r($selectCasesNG);
        // echo '</pre>';
        // die();
        
        $sql = "
            SELECT 
        a.line_id,
        TO_CHAR(a.prd_dt, 'YYYYMM') AS prd_dt,
        $selectCases2
        $selectCasesNG
        SUM(CASE WHEN TO_CHAR(a.prd_dt, 'YYYYMM') = '$date_from' THEN a.menge ELSE 0 END) AS total_qty 
        FROM body.t_prd_ib_sum a
        left join body.t_prd_ib b on b.line_id = a.line_id and b.matnr = a.matnr and b.prd_dt = a.prd_dt
        WHERE 1=1 AND TO_CHAR(a.prd_dt, 'YYYYMM') = '$date_from' ";
        if ($line_id !== "") {
            $sql .= " AND a.line_id = '$line_id'";
        }
        if ($matnr !== "") {
            $sql .= " AND a.matnr = '$matnr'";
        }
        // if ($date_from !== "" && $day !== "") {
        //     $sql .= " AND TO_CHAR(a.prd_dt, 'YYYYMMDD') = '" . $date_from . "" . $day . "'";
        // }
        $sql .= " GROUP BY a.line_id, a.matnr, TO_CHAR(a.prd_dt, 'YYYYMM') ORDER BY a.line_id, prd_dt";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $return[] = $row;
            }
        }
        // echo '<pre>';
        // print_r($sql);
        // echo '</pre>';
        // die();
        // echo '<pre>';
        // print_r($return);
        // echo '</pre>';
        // die();
        $stmt = null;
        $conn = null;
        return $return;
    }

    public function getListMatnrPrdTotal($date_from, $date_to, $line_id, $prd_dt, $backno)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT 
            a.matnr, 
            b.backno, 
            b.cctime,
            c.line_id, 
            COALESCE(SUM(a.menge),0) AS qty, 
            -- COALESCE(SUM(EXTRACT(EPOCH FROM (d.end_dt - d.str_dt)) / 60),0) AS intv
            COALESCE(SUM(EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60)) AS intv
            FROM body.t_prd_ib a
            LEFT JOIN body.m_mara b ON b.matnr = a.matnr
            LEFT JOIN body.m_line_mara c ON c.matnr = a.matnr
            LEFT JOIN body.t_prd_ib_sum d ON d.matnr =  a.matnr AND d.line_id = a.line_id
            WHERE 1=1 
            ";
        if ($line_id !== "") {
            $sql .= " AND c.line_id = '$line_id'";
        }
        // if ($date_from !== "" && $date_to !== "") {
        //     $sql .= " AND TO_CHAR(a.prd_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to'";
        // }
        if ($backno !== "" ) {
            $sql .= " AND b.backno = '$backno'";
        }
        if ($prd_dt !== "" ) {
            $sql .= " AND TO_CHAR(a.prd_dt, 'YYYYMMDD') = '$prd_dt'";
        }
        $sql .= " GROUP BY a.matnr, b.backno, c.line_id, b.cctime";
        // print_r($sql);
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

    public function getListInbOK($date_from = "*", $date_to = "*")
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.ib_id,b.name1 as linename,to_char(a.str_dt, 'DD-MM-YYYY HH24:MI') as str_dt,a.matnr,c.backno,c.name1 as maktx,
        to_char(a.crt_dt, 'DD-MM-YYYY HH24:MI') as crtdt, d.name1,a.menge,to_char(a.prd_dt, 'YYYY-MM-DD') as prd_dt
        from body.t_prd_ib a 
        left join body.m_prd_line b on b.line_id = a.line_id
        left join body.m_mara c on c.matnr = a.matnr
        left join body.m_user d on d.usrid = a.crt_by
        where 1=1 ";
        if ($date_from !== "*" && $date_to !== "*") {
            $sql .= " AND TO_CHAR(a.prd_dt, 'YYYY-MM-DD') between '$date_from' AND '$date_to' ";
        }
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
    public function getListLogApi($date_from = "*", $date_to = "*")
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select *, to_char(a.crtdt, 'DD-MM-YYYY HH24:MI') as dats from body.t_log_api a
        where 1=1 ";
        if ($date_from !== "*" && $date_to !== "*") {
            $sql .= " AND TO_CHAR(a.crtdt, 'YYYY-MM-DD') between '$date_from' AND '$date_to' ";
        }
        $sql .= " order by a.id desc ";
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
    public function getListInbStop($date_from = "*", $date_to = "*")
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.id,b.name1 as linename,to_char(a.prd_dt, 'DD-MM-YYYY') as prd_dt,to_char(a.str_dt, 'DD-MM-YYYY HH24:MI') as str_dt
        ,to_char(a.end_dt, 'DD-MM-YYYY HH24:MI') as end_dt,a.matnr,c.backno,c.name1 as maktx,to_char(a.crt_dt, 'DD-MM-YYYY HH24:MI') as crtdt, 
        d.name1,e.name1 as stopname,to_char(a.prd_dt, 'YYYY-MM-DD') as prd_dt,a.desc1
        from body.t_prd_stop a 
        left join body.m_prd_line b on b.line_id = a.line_id
        left join body.m_mara c on c.matnr = a.matnr
        left join body.m_user d on d.usrid = a.crt_by
        left join body.m_prd_stop_reason_action e on e.srna_id = a.srna_id
        where 1=1 ";
        if ($date_from !== "*" && $date_to !== "*") {
            $sql .= " AND TO_CHAR(a.prd_dt, 'YYYY-MM-DD') between '$date_from' AND '$date_to' ";
        }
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
    public function getListLogStop($date_from = "*", $date_to = "*")
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.id,b.name1 as linename,to_char(a.prd_dt, 'DD-MM-YYYY') as prd_dt,to_char(a.str_dt, 'DD-MM-YYYY HH24:MI') as str_dt
        ,to_char(a.end_dt, 'DD-MM-YYYY HH24:MI') as end_dt,a.matnr,c.backno,c.name1 as maktx,to_char(a.crt_dt, 'DD-MM-YYYY HH24:MI') as crtdt, 
        d.name1,e.name1 as stopname,to_char(a.prd_dt, 'YYYY-MM-DD') as prd_dt,a.desc1,a.type1
        from body.t_prd_stop_log a 
        left join body.m_prd_line b on b.line_id = a.line_id
        left join body.m_mara c on c.matnr = a.matnr
        left join body.m_user d on d.usrid = a.crt_by
        left join body.m_prd_stop_reason_action e on e.srna_id = a.srna_id
        where 1=1 ";
        if ($date_from !== "*" && $date_to !== "*") {
            $sql .= " AND TO_CHAR(a.prd_dt, 'YYYY-MM-DD') between '$date_from' AND '$date_to' ";
        }
        $sql .= " order by a.id desc ";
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
    public function getListInbNG($date_from = "*", $date_to = "*")
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.id,b.name1 as linename,to_char(a.str_dt, 'DD-MM-YYYY HH24:MI') as str_dt,a.matnr,c.backno,c.name1 as maktx,
        to_char(a.crt_dt, 'DD-MM-YYYY HH24:MI') as crtdt, d.name1,a.menge,e.pval2 as ng,to_char(a.prd_dt, 'YYYY-MM-DD') as prd_dt
        from body.t_prd_ng a 
        left join body.m_prd_line b on b.line_id = a.line_id
        left join body.m_mara c on c.matnr = a.matnr
        left join body.m_user d on d.usrid = a.crt_by
        left join body.m_param e on e.pid = 'NG_TYPE' and e.pval1 = a.ng_id
        where 1=1 ";
        if ($date_from !== "*" && $date_to !== "*") {
            $sql .= " AND TO_CHAR(a.prd_dt, 'YYYY-MM-DD') between '$date_from' AND '$date_to' ";
        }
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

    public function getList2($line_id, $prd_dt, $shift)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT a.line_id, a.prd_dt, a.shift, a.prd_seq, a.time_start, a.time_end, a.cctime, 
        a.pln_qty, coalesce(a.prd_qty, 0) as prd_qty, a.prd_time, a.apr_by, b.name1 as apr_name, 
        c.name1, c.model_id, coalesce(d.ng_qty, 0) as tot_ng, coalesce(f.ng_qty, 0) as tot_ng2, coalesce(e.stop_time, 0) as loss_time, coalesce(SUM(x.ng_qty), 0) as steuchi, coalesce(a.wip, 0) as wip, a.real_dt 
        FROM t_prd_daily_i a 
        LEFT JOIN m_user b ON a.apr_by = b.usrid 
        LEFT JOIN m_dm_dies_asset c ON a.dies_id::integer = c.dies_id 
        LEFT JOIN (
                        SELECT line_id, prd_dt, shift, prd_seq, COALESCE(SUM(ng_qty), 0) as ng_qty
                        FROM t_prd_daily_ng
                        GROUP BY line_id, prd_dt, shift, prd_seq
                    ) d ON a.line_id = d.line_id AND a.prd_dt = d.prd_dt AND a.shift = d.shift AND a.prd_seq = d.prd_seq
                    LEFT JOIN (
                        SELECT line_id, prd_dt, shift, prd_seq, COALESCE(SUM(stop_time), 0) as stop_time
                        FROM t_prd_daily_stop
                        GROUP BY line_id, prd_dt, shift, prd_seq
                    ) e ON a.line_id = e.line_id AND a.prd_dt = e.prd_dt AND a.shift = e.shift AND a.prd_seq = e.prd_seq 
                    LEFT JOIN (
                        SELECT a.line_id, a.prd_dt, a.shift, COALESCE(SUM(a.ng_qty), 0) as ng_qty
                        FROM t_prd_daily_ng a
                        LEFT JOIN (
                            SELECT line_id, line_ty, name1 AS line_name
                            FROM m_prd_line
                            WHERE line_ty = 'DM'
                        ) b ON a.line_id = b.line_id
                        WHERE a.line_id = b.line_id
                        GROUP BY a.line_id, a.prd_dt, a.shift
                    ) f ON a.line_id = f.line_id AND a.prd_dt = f.prd_dt AND a.shift = f.shift 
                    LEFT JOIN ( 
                        SELECT e.pval2, d.model_id, a.line_id, a.prd_dt, a.shift, COUNT(a.ng_type) as rol, SUM(a.ng_qty) as ng_qty 
                        FROM t_prd_daily_ng a 
                        INNER JOIN t_prd_daily_i c ON a.line_id = c.line_id AND a.prd_dt = c.prd_dt AND a.shift = c.shift AND a.prd_seq = c.prd_seq
                        INNER JOIN m_dm_dies_asset d ON c.dies_id = d.dies_id::character varying
                        INNER JOIN m_param e ON a.ng_type = e.pval1
                        WHERE a.ng_type LIKE 'ROL%' AND a.line_id SIMILAR TO '[0-9]+' AND e.pval2 LIKE '%STEUCHI%'
                        GROUP BY 1,2,3,4,5
                    ) x ON a.line_id = x.line_id AND a.prd_dt = x.prd_dt AND a.shift = x.shift AND c.model_id = x.model_id 
                    WHERE a.line_id = '$line_id' AND a.prd_dt = '$prd_dt' AND a.shift = '$shift'
                    GROUP BY 1,2,3,4,5,6,7,9,10,11,12,13,14,15,16,17
                    ORDER BY a.real_dt, a.time_start asc ";

        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            $tot_pln_qty = 0;
            $tot_prd_qty = 0;
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $prd_qty = floatval($row["prd_qty"]);
                $ng_qty = floatval($row["ng_qty"]);
                $cctime = floatval($row["cctime"]);
                $prd_time = floatval($row["prd_time"]);
                $pln_qty = floatval($row["pln_qty"]);

                $tot_pln_qty += $pln_qty;
                $row["tot_pln_qty"] = $tot_pln_qty;

                $tot_prd_qty += $prd_qty;
                $row["tot_prd_qty"] = $tot_prd_qty;

                if ($prd_time == 0) {
                    $efficiency = 0;
                } else if ($pln_qty < 0) {
                    $efficiency = 0;
                } else {
                    $efficiency = ($prd_qty * $cctime / 60) / $prd_time * 100;
                }

                $roundEff = round($efficiency, 2);
                // $totalEff = $roundEff * 100;

                $row["eff"] = $roundEff;

                $return[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }

    public function getList3($line_id, $prd_dt, $shift)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select t.*,  
        round(CASE 
        WHEN t.prd_time = 0 THEN NULL  -- or another value such as 0 if you prefer
        ELSE (t.prd_qty * t.cctime / 60 / t.prd_time * 100)::numeric
    	END, 2) as eff from 
        (select TO_CHAR(a.prd_dt,'DD-MM-YYYY') as prd_dty, TO_CHAR(a.prd_dt,'MM') as prd_dtm, 
        a.prd_dt, a.line_id, b.name1 as line_name, a.shift, c.group_id, c.model_id, c.dies_no, 
        coalesce(AVG(a.cctime),0) as cctime, 
        coalesce(sum(a.prd_time),0) as prd_time, 
        coalesce(sum(a.pln_qty),0) as pln_qty, 
        coalesce(sum(a.prd_qty),0) as prd_qty, 
        coalesce(sum(a.wip),0) as wip,
        sum((select coalesce(sum(stop_time),0) FROM t_prd_daily_stop s inner join m_prd_stop_reason_action b ON b.srna_id = s.stop_id AND b.app_id = 'AISIN_PRD' AND b.type1 = 'S' where s.prd_dt = a.prd_dt AND s.shift = a.shift AND s.line_id = a.line_id AND s.prd_seq = a.prd_seq AND b.type2 = 'P' )) as loss_time_p,
        sum((select coalesce(sum(stop_time),0) FROM t_prd_daily_stop s inner join m_prd_stop_reason_action b ON b.srna_id = s.stop_id AND b.app_id = 'AISIN_PRD' AND b.type1 = 'S' where s.prd_dt = a.prd_dt AND s.shift = a.shift AND s.line_id = a.line_id AND s.prd_seq = a.prd_seq AND b.type2 = 'U' )) as loss_time,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq)) as ng_tot,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type like 'RIL%')) as ng_ril,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type like 'ROL%')) as ng_rol,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'ROL1')) as ng_rol1,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'ROL2')) as ng_rol2,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'ROL3')) as ng_rol3,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'ROL4')) as ng_rol4,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'ROL5')) as ng_rol5,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'ROL6')) as ng_rol6,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'ROL7')) as ng_rol7,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'ROL8')) as ng_rol8,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'ROL9')) as ng_rol9,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'ROL10')) as ng_rol10,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'RIL1')) as ng_ril1,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'RIL2')) as ng_ril2,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'RIL3')) as ng_ril3,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'RIL4')) as ng_ril4,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'RIL5')) as ng_ril5,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'RIL6')) as ng_ril6,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'RIL7')) as ng_ril7,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'RIL8')) as ng_ril8,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'RIL9')) as ng_ril9,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'RIL10')) as ng_ril10,
		sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND line_id = a.line_id AND prd_seq = a.prd_seq AND ng_type = 'RIL11')) as ng_ril11,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND shift = a.shift AND prd_seq = a.prd_seq AND line_id = a.line_id AND ng_type = 'RIL12')) as ng_ril12,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND prd_seq = a.prd_seq AND shift = a.shift AND line_id = a.line_id AND ng_type = 'RIL13')) as ng_ril13,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND prd_seq = a.prd_seq AND shift = a.shift AND line_id = a.line_id AND ng_type = 'RIL14')) as ng_ril14,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND prd_seq = a.prd_seq AND shift = a.shift AND line_id = a.line_id AND ng_type = 'RIL15')) as ng_ril15,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND prd_seq = a.prd_seq AND shift = a.shift AND line_id = a.line_id AND ng_type = 'RIL16')) as ng_ril16,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND prd_seq = a.prd_seq AND shift = a.shift AND line_id = a.line_id AND ng_type = 'RIL17')) as ng_ril17,
        sum((select coalesce(sum(ng_qty),0) FROM t_prd_daily_ng WHERE prd_dt = a.prd_dt AND prd_seq = a.prd_seq AND shift = a.shift AND line_id = a.line_id AND ng_type = 'RIL999')) as ng_ril999
        from t_prd_daily_i a 
        inner join m_prd_line b ON b.line_id = a.line_id
        inner join m_dm_dies_asset c on c.dies_id = CAST(a.dies_id as bigint)
        where a.prd_dt = '$prd_dt' and a.shift = '$shift' AND a.line_id = '$line_id'
        group by 1,2,3,4,5,6,7,8,9) t ";

        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $nett_opr = $row["nett_opr"];
                $tot_ng = $row["ng_tot"];
                $prd_qty = $row["prd_qty"];
                $cctime = $row["cctime"];
                $losstime = $row["loss_time"];
                $ril = $row["ng_ril"];
                $rol = $row["ng_rol"];
                $wip = $row["wip"];

                $tot_qty = $prd_qty + $tot_ng + $wip;
                $waktu_shift = $row["prd_time"] + $row["loss_time_p"];
                // $efficiency = (($prd_qty * $cctime) / 60) / $row["prd_time"];
                // $roundEff2 = round($efficiency, 2);
                // $totalEff2 = $roundEff2 * 100;
                $loss_persen = $losstime / $row["prd_time"] * 100;
                $roundloss = round($loss_persen, 2);
                $persen_ril = $ril * $cctime / 60 / $row["prd_time"] * 100;
                $roundril = round($persen_ril, 2);
                $persen_rol = $rol * $cctime / 60 / $row["prd_time"] * 100;
                $roundrol = round($persen_rol, 2);
                $persen_wip = $wip * $cctime / 60 / $row["prd_time"] * 100;
                $roundwip = round($persen_wip, 2);
                $total = round($row["eff"] + $roundloss + $roundril + $roundrol + $roundwip, 2);

                $row["total%"] = $total;
                $row["ril%"] = $roundril;
                $row["rol%"] = $roundrol;
                $row["loss%"] = $roundloss;
                $row["wip%"] = $roundwip;
                // $row["eff"] = $totalEff2;
                $row["tot_qty"] = $tot_qty;
                $row["nett_opr"] = $nett_opr;
                $row["waktu_shift"] = $waktu_shift;
                $return[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }

    public function getPrdTime($line_id, $prd_dt, $shift)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT SUM(prd_time) as nett_opr FROM t_prd_daily_i "
            . "WHERE line_id = '$line_id' AND prd_dt = '$prd_dt' AND shift = '$shift' ";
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

    public function getReportDetail($date_from = "*", $date_to = "*", $shift = "*", $line_id = "*", $group = "*", $model = "*", $dies_no = "*")
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT a.*, b.*, c.*, c.name1 as dies_name, d.*, e.*, e.name1 as line_name, f.name1 as operator,
                (select count(*) as stop_count from t_prd_daily_stop where line_id = a.line_id AND prd_dt = a.prd_dt AND shift = a.shift and prd_seq = a.prd_seq),
                (select SUM(stop_time) as loss_time from t_prd_daily_stop where line_id = a.line_id AND prd_dt = a.prd_dt AND shift = a.shift and prd_seq = a.prd_seq),
                (select SUM(ng_qty) as ng_count from t_prd_daily_ng where line_id = a.line_id AND prd_dt = a.prd_dt AND shift = a.shift and prd_seq = a.prd_seq), g.name1 as apr_name
                from t_prd_daily_i a
                left join t_prd_daily_h b on b.prd_dt = a.prd_dt and b.shift = a.shift and b.line_id = a.line_id
                left join m_dm_dies_asset c on CAST(c.dies_id as varchar) = a.dies_id
                left join m_param d on d.pid = 'SHIFT' and d.seq = a.shift
                inner join m_prd_line e on e.line_id = a.line_id and e.line_ty = 'DM'
                left join m_prd_operator f on f.empid = b.jpid
                left join m_user g on g.usrid = a.apr_by
                where 1=1 ";

        if ($date_from != "*" && $date_to != "*") {
            $sql .= " AND TO_CHAR(a.prd_dt, 'YYYYMMDD') between '$date_from' AND '$date_to' ";
        }
        if ($shift != "*") {
            $sql .= " AND a.shift = '$shift' ";
        }
        if ($line_id != "*") {
            $sql .= " AND a.line_id = '$line_id' ";
        }
        if ($group != "*") {
            $sql .= " AND c.group_id = '$group' ";
        }
        if ($model != "*") {
            $sql .= " AND c.model_id = '$model' ";
        }
        if ($dies_no != "*") {
            $sql .= " AND c.dies_id = $dies_no ";
        }

        $sql .= " ORDER BY a.real_dt, a.time_start asc ";
        // echo $sql;
        // die();
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            $tot_pln_qty = 0;
            $tot_prd_qty = 0;
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $prd_qty = floatval($row["prd_qty"]);
                $ng_qty = floatval($row["ng_qty"]);
                $cctime = floatval($row["cctime"]);
                $prd_time = floatval($row["prd_time"]);
                $pln_qty = floatval($row["pln_qty"]);

                $tot_pln_qty += $pln_qty;
                $row["tot_pln_qty"] = $tot_pln_qty;

                $tot_prd_qty += $prd_qty;
                $row["tot_prd_qty"] = $tot_prd_qty;

                if ($prd_time == 0) {
                    $efficiency = 0;
                } else {
                    $efficiency = ($prd_qty * $cctime / 60) / $prd_time;
                }

                $roundEff = round($efficiency, 2);
                $totalEff = $roundEff * 100;

                $row["eff"] = $totalEff;

                $return[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }

    public function getReportStop($date_from = "*", $date_to = "*", $shift = "*", $line_id = "*", $group = "*", $model = "*", $dies_no = "*")
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT a.*, b.*, c.*, d.name1 as dies_name, d.*, e.*, f.name1 as line_name, g.name1 as operator, g.*, h.*, h.name1 as stop, k.name1 as action, j.name1 as eksekutor,
                (select count(*) as stop_count from t_prd_daily_stop where line_id = a.line_id AND prd_dt = a.prd_dt AND shift = a.shift and prd_seq = a.prd_seq),
                (select SUM(stop_time) as loss_time from t_prd_daily_stop where line_id = a.line_id AND prd_dt = a.prd_dt AND shift = a.shift and prd_seq = a.prd_seq),
                (select SUM(ng_qty) as ng_count from t_prd_daily_ng where line_id = a.line_id AND prd_dt = a.prd_dt AND shift = a.shift and prd_seq = a.prd_seq)
                from t_prd_daily_i a
                inner join t_prd_daily_h b on b.prd_dt = a.prd_dt and b.shift = a.shift and b.line_id = a.line_id
                inner join t_prd_daily_stop c on c.prd_dt = a.prd_dt and c.shift = a.shift and c.line_id = a.line_id and c.prd_seq = a.prd_seq
                inner join m_dm_dies_asset d on cast(d.dies_id as varchar) = a.dies_id
                inner join m_param e on e.pid = 'SHIFT' and e.seq = a.shift
                inner join m_prd_line f on f.line_id = a.line_id and f.line_ty = 'DM'
                inner join m_prd_operator g on g.empid = b.jpid
                inner join m_prd_stop_reason_action h on h.srna_id = c.stop_id and h.app_id = 'AISIN_PRD'
                left join t_prd_daily_exec i on i.line_id = a.line_id and i.prd_dt = a.prd_dt and i.shift = a.shift and i.prd_seq = c.prd_seq and i.stop_seq = c.stop_seq
                left join m_prd_operator j on j.empid = i.empid
                left join m_prd_stop_reason_action k on k.srna_id = c.action_id and k.app_id =  'AISIN_PRD'
                where 1=1 ";

        if ($date_from != "*" && $date_to != "*") {
            $sql .= " AND TO_CHAR(a.prd_dt, 'YYYYMMDD') between '$date_from' AND '$date_to' ";
        }
        if ($shift != "*") {
            $sql .= " AND a.shift = '$shift' ";
        }
        if ($line_id != "*") {
            $sql .= " AND a.line_id = '$line_id' ";
        }
        if ($group != "*") {
            $sql .= " AND d.group_id = '$group' ";
        }
        if ($model != "*") {
            $sql .= " AND d.model_id = '$model' ";
        }
        if ($dies_no != "*") {
            $sql .= " AND d.dies_id = '$dies_no' ";
        }

        $sql .= " ORDER BY a.shift, a.prd_seq ASC ";

        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            $tot_pln_qty = 0;
            $tot_prd_qty = 0;
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $prd_qty = floatval($row["prd_qty"]);
                $ng_qty = floatval($row["ng_qty"]);
                $cctime = floatval($row["cctime"]);
                $prd_time = floatval($row["prd_time"]);
                $pln_qty = floatval($row["pln_qty"]);

                $tot_pln_qty += $pln_qty;
                $row["tot_pln_qty"] = $tot_pln_qty;

                $tot_prd_qty += $prd_qty;
                $row["tot_prd_qty"] = $tot_prd_qty;

                if ($prd_time == 0) {
                    $efficiency = 0;
                } else {
                    $efficiency = (($prd_qty - $ng_qty) * $cctime / 60) / $prd_time;
                }

                $roundEff = round($efficiency, 3);
                $totalEff = $roundEff * 100;

                // echo $totalEff;
                // die();

                $row["eff"] = $totalEff;

                $return[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }

    public function getSteuchiList($line_id, $prd_dt, $shift, $prd_seq)
    {
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT a.prd_seq, e.pval2, d.model_id, a.line_id, a.prd_dt, a.shift, COUNT(a.ng_type) as rol, SUM(a.ng_qty) as steuchi
        FROM t_prd_daily_ng a 
        INNER JOIN t_prd_daily_i c ON a.line_id = c.line_id AND a.prd_dt = c.prd_dt AND a.shift = c.shift AND a.prd_seq = c.prd_seq 
        INNER JOIN m_dm_dies_asset d ON c.dies_id = d.dies_id::character varying 
        INNER JOIN m_param e ON a.ng_type = e.pval1 
        WHERE a.line_id = '$line_id' AND a.prd_dt = '$prd_dt' AND a.shift = '$shift' AND a.prd_seq = '$prd_seq' AND a.ng_type LIKE 'ROL%' AND a.line_id SIMILAR TO '[0-9]+' AND e.pval2 LIKE '%STEUCHI%' 
        GROUP BY 1,2,3,4,5,6 ";
        // echo $sql;
        // die();
        $stmt = $conn->prepare($sql);
        if ($stmt->execute() or die($stmt->errorInfo()[2])) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $return[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }

    public function getListShift()
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT * FROM m_param WHERE pid = 'SHIFT' ORDER BY seq ASC";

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

    public function getDiesExcel($line_id, $prd_dt, $shift)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select CONCAT(c.group_id, ' ', c.model_id) as dies_id, 
        coalesce(sum(a.pln_qty),0) as pln_qty
        from t_prd_daily_i a 
        inner join m_prd_line b ON b.line_id = a.line_id
        inner join m_dm_dies_asset c on c.dies_id = CAST(a.dies_id as bigint)
        where a.prd_dt = '$prd_dt' and a.shift = '$shift' AND a.line_id = '$line_id'
        group by 1 ";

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

    public function getListLog()
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT *, TO_CHAR(crt_dt, 'DD-MM-YYYY') as date, TO_CHAR(crt_dt, 'HH24:MM:SS') as time FROM t_logger ORDER BY id DESC";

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
    public function updateStopDesc($param)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "UPDATE body.t_prd_stop set desc1 = '" . $param["desc1"] . "',chgby = '".$_SESSION[LOGIN_SESSION]."' WHERE id = '" . $param["edit_id"] . "' ";

        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
        $return["status"] = true;
        } else {
        $error = $stmt->errorInfo();
        $return["status"] = false;
        $return["message"] = trim(str_replace("\n", " ", $error[2]));
        error_log($error[2]);
        }
        $stmt = null;
        $conn = null;
        return $return;
    }
}