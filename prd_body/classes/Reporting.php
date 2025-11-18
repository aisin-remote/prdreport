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
        // die($sql);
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
    public function getListSum2Model($date_from = "*")
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select b.mtart,d.name1 as model,a.line_id,to_char(a.prd_dt,'MM-YYYY') as dats,c.name1 as linename,sum(a.menge) as menge
        --,sum(d.menge) as mengeng
        from body.t_prd_ib_sum a
        left join body.m_mara b on b.matnr = a.matnr
        left join body.m_prd_line c on c.line_id = a.line_id
        left join body.m_model d on d.model_id = b.mtart
        --left join body.t_prd_ng d on d.line_id = a.line_id and to_char(d.prd_dt, 'MM-YYYY') = to_char(a.prd_dt,'MM-YYYY') and d.matnr = a.matnr
        where 1=1 ";
        if ($date_from !== "*") {
            $sql .= " AND TO_CHAR(a.prd_dt, 'YYYYMM') = '$date_from' ";
        }
        $sql .= " group by b.mtart,to_char(a.prd_dt,'MM-YYYY'), c.name1, a.line_id,d.name1 ";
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
            WITH stop_hourly AS (
    SELECT
        a.line_id,
        a.matnr,
        TO_CHAR(a.str_dt, 'HH24') AS jam,
        
        -- Asumsi kolom Anda adalah 'loss_name'. Ganti jika perlu.
        -- Kita hitung setiap loss type di sini
        COALESCE(COUNT(CASE WHEN UPPER(b.name1) like '%BRIEFING%' THEN 1 END), 0) AS stop_BRIEFING,
        COALESCE(COUNT(CASE WHEN UPPER(b.name1) like '%CEK MESIN%' THEN 1 END), 0) AS stop_CEK_MESIN,
        COALESCE(COUNT(CASE WHEN UPPER(b.name1) like '%5S%' THEN 1 END), 0) AS stop_5S, -- Hati-hati dengan spasi, '5 S'
        COALESCE(COUNT(CASE WHEN UPPER(b.name1) like '%DANDORY%' THEN 1 END), 0) AS stop_DANDORY,
        COALESCE(COUNT(CASE WHEN UPPER(b.name1) like '%QC CEK%' THEN 1 END), 0) AS stop_CEK_QA,
        COALESCE(COUNT(CASE WHEN UPPER(b.name1) like '%MATERIAL HABIS%' THEN 1 END), 0) AS stop_NO_MATERIAL,
        COALESCE(COUNT(CASE WHEN UPPER(b.name1) like '%SORT STOP%' THEN 1 END), 0) AS stop_NO_KANBAN,
        COALESCE(COUNT(CASE WHEN UPPER(b.name1) like '%TROUBLE MESIN%' THEN 1 END), 0) AS stop_TROUBLE_MESIN,
        COALESCE(COUNT(CASE WHEN UPPER(b.name1) like '%TROUBLE JIG%' THEN 1 END), 0) AS stop_TROUBLE_JIG,
        COALESCE(COUNT(CASE WHEN UPPER(b.name1) like '%SCW QUALITY%' THEN 1 END), 0) AS stop_QUALITY_PROBLEM,
        COALESCE(COUNT(CASE WHEN UPPER(b.name1) like '%TRIAL ENG%' THEN 1 END), 0) AS stop_TRIAL_ENG,
        COALESCE(COUNT(CASE WHEN UPPER(b.name1) like '%IMPROVE%' THEN 1 END), 0) AS stop_IMPROVE,
        COALESCE(COUNT(CASE WHEN
            NOT (
                UPPER(b.name1) LIKE '%BRIEFING%' OR
                UPPER(b.name1) LIKE '%CEK MESIN%' OR
                UPPER(b.name1) LIKE '%5S%' OR
                UPPER(b.name1) LIKE '%DANDORY%' OR
                UPPER(b.name1) LIKE '%QC CEK%' OR
                UPPER(b.name1) LIKE '%MATERIAL HABIS%' OR
                UPPER(b.name1) LIKE '%SORT STOP%' OR
                UPPER(b.name1) LIKE '%TROUBLE MESIN%' OR
                UPPER(b.name1) LIKE '%TROUBLE JIG%' OR
                UPPER(b.name1) LIKE '%SCW QUALITY%' OR
                UPPER(b.name1) LIKE '%TRIAL ENG%' OR
                UPPER(b.name1) LIKE '%IMPROVE%'
            )
        THEN 1 END), 0) AS stop_OTHER,
        COALESCE(COUNT(CASE WHEN b.type2 = 'P' THEN 1 END), 0) AS stop_STOP_TERENCANA,

        -- TOTAL adalah COUNT(*)
        COALESCE(COUNT(*), 0) AS stop_TOTAL
    FROM
        body.t_prd_stop a
	LEFT JOIN
		body.m_prd_stop_reason_action b on b.srna_id = a.srna_id
    WHERE
        TO_CHAR(a.prd_dt, 'YYYYMMDD') = '20251105'
        AND a.line_id = 'AS600'
    GROUP BY
        a.line_id, a.matnr, TO_CHAR(a.str_dt, 'HH24')
),
ng_hourly AS (
    SELECT
        line_id,
        matnr,
        TO_CHAR(str_dt, 'HH24') AS jam, -- Ambil jam-nya saja
        COALESCE(SUM(menge), 0) AS total_ng
    FROM
        body.t_prd_ng
    WHERE
        TO_CHAR(prd_dt, 'YYYYMMDD') = '$prd_dt' -- Filter tanggal NG di sini
        AND line_id = '$line_id'  -- Filter line_id NG di sini
    GROUP BY
        line_id, matnr, TO_CHAR(str_dt, 'HH24')
),
ib_with_interval AS (
    SELECT
        a.matnr,
        a.line_id,
        a.menge,
        TO_CHAR(a.str_dt, 'HH24') AS jam,
        
        /* * Ini adalah logika baru yang Anda minta:
         * Ambil str_dt baris ini, lalu kurangi dengan:
         * COALESCE(
         * LAG(...) -> str_dt dari baris sebelumnya,
         * a.crt_dt -> JIKA LAG() null (ini baris pertama), pakai crt_dt
         * )
         */
        EXTRACT(EPOCH FROM (
            a.str_dt - COALESCE(
                LAG(a.str_dt) OVER (
                    PARTITION BY a.line_id, a.matnr 
                    ORDER BY a.crt_dt asc
                ), 
                a.crt_dt
            )
        )) / 60 AS calculated_interval
FROM 
        body.t_prd_ib a
    WHERE 
        -- Filter utama untuk t_prd_ib dipindahkan ke sini
        -- Ini penting untuk performa window function
        TO_CHAR(a.prd_dt, 'YYYYMMDD') = '$prd_dt' 
        AND a.line_id = '$line_id'
	order by a.crt_dt asc
)

/* STEP 2: Query utama yang menggabungkan data IB (t_prd_ib) dengan data NG (dari CTE).
*/
SELECT 
    a.matnr, 
    b.backno, 
    b.cctime, 
    c.line_id,
    
    -- Kuantitas (QTY) dari t_prd_ib
    SUM(CASE WHEN a.jam = '06' THEN a.menge ELSE 0 END) AS qty_06_07,
    SUM(CASE WHEN a.jam = '07' THEN a.menge ELSE 0 END) AS qty_07_08,
    SUM(CASE WHEN a.jam = '08' THEN a.menge ELSE 0 END) AS qty_08_09,
    SUM(CASE WHEN a.jam = '09' THEN a.menge ELSE 0 END) AS qty_09_10,
    SUM(CASE WHEN a.jam = '10' THEN a.menge ELSE 0 END) AS qty_10_11,
    SUM(CASE WHEN a.jam = '11' THEN a.menge ELSE 0 END) AS qty_11_12,
    SUM(CASE WHEN a.jam = '12' THEN a.menge ELSE 0 END) AS qty_12_13,
    SUM(CASE WHEN a.jam = '13' THEN a.menge ELSE 0 END) AS qty_13_14,
    SUM(CASE WHEN a.jam = '14' THEN a.menge ELSE 0 END) AS qty_14_15,
    SUM(CASE WHEN a.jam = '15' THEN a.menge ELSE 0 END) AS qty_15_16,
    SUM(CASE WHEN a.jam = '16' THEN a.menge ELSE 0 END) AS qty_16_17,
    SUM(CASE WHEN a.jam = '17' THEN a.menge ELSE 0 END) AS qty_17_18,
    SUM(CASE WHEN a.jam = '18' THEN a.menge ELSE 0 END) AS qty_18_19,
    SUM(CASE WHEN a.jam = '19' THEN a.menge ELSE 0 END) AS qty_19_20,
    SUM(CASE WHEN a.jam = '20' THEN a.menge ELSE 0 END) AS qty_20_21,
    SUM(CASE WHEN a.jam = '21' THEN a.menge ELSE 0 END) AS qty_21_22,
    SUM(CASE WHEN a.jam = '22' THEN a.menge ELSE 0 END) AS qty_22_23,
    SUM(CASE WHEN a.jam = '23' THEN a.menge ELSE 0 END) AS qty_23_00,
    SUM(CASE WHEN a.jam = '00' THEN a.menge ELSE 0 END) AS qty_00_01,
    SUM(CASE WHEN a.jam = '01' THEN a.menge ELSE 0 END) AS qty_01_02,
    SUM(CASE WHEN a.jam = '02' THEN a.menge ELSE 0 END) AS qty_02_03,
    SUM(CASE WHEN a.jam = '03' THEN a.menge ELSE 0 END) AS qty_03_04,
    SUM(CASE WHEN a.jam = '04' THEN a.menge ELSE 0 END) AS qty_04_05,
    SUM(CASE WHEN a.jam = '05' THEN a.menge ELSE 0 END) AS qty_05_06,

    -- Interval (INTV) dari t_prd_ib
    SUM(CASE WHEN a.jam = '06' THEN a.calculated_interval ELSE 0 END) AS intv_06_07,
    SUM(CASE WHEN a.jam = '07' THEN a.calculated_interval ELSE 0 END) AS intv_07_08,
    SUM(CASE WHEN a.jam = '08' THEN a.calculated_interval ELSE 0 END) AS intv_08_09,
    SUM(CASE WHEN a.jam = '09' THEN a.calculated_interval ELSE 0 END) AS intv_09_10,
    SUM(CASE WHEN a.jam = '10' THEN a.calculated_interval ELSE 0 END) AS intv_10_11,
    SUM(CASE WHEN a.jam = '11' THEN a.calculated_interval ELSE 0 END) AS intv_11_12,
    SUM(CASE WHEN a.jam = '12' THEN a.calculated_interval ELSE 0 END) AS intv_12_13,
    SUM(CASE WHEN a.jam = '13' THEN a.calculated_interval ELSE 0 END) AS intv_13_14,
    SUM(CASE WHEN a.jam = '14' THEN a.calculated_interval ELSE 0 END) AS intv_14_15,
    SUM(CASE WHEN a.jam = '15' THEN a.calculated_interval ELSE 0 END) AS intv_15_16,
    SUM(CASE WHEN a.jam = '16' THEN a.calculated_interval ELSE 0 END) AS intv_16_17,
    SUM(CASE WHEN a.jam = '17' THEN a.calculated_interval ELSE 0 END) AS intv_17_18,
    SUM(CASE WHEN a.jam = '18' THEN a.calculated_interval ELSE 0 END) AS intv_18_19,
    SUM(CASE WHEN a.jam = '19' THEN a.calculated_interval ELSE 0 END) AS intv_19_20,
    SUM(CASE WHEN a.jam = '20' THEN a.calculated_interval ELSE 0 END) AS intv_20_21,
    SUM(CASE WHEN a.jam = '21' THEN a.calculated_interval ELSE 0 END) AS intv_21_22,
    SUM(CASE WHEN a.jam = '22' THEN a.calculated_interval ELSE 0 END) AS intv_22_23,
    SUM(CASE WHEN a.jam = '23' THEN a.calculated_interval ELSE 0 END) AS intv_23_00,
    SUM(CASE WHEN a.jam = '00' THEN a.calculated_interval ELSE 0 END) AS intv_00_01,
    SUM(CASE WHEN a.jam = '01' THEN a.calculated_interval ELSE 0 END) AS intv_01_02,
    SUM(CASE WHEN a.jam = '02' THEN a.calculated_interval ELSE 0 END) AS intv_02_03,
    SUM(CASE WHEN a.jam = '03' THEN a.calculated_interval ELSE 0 END) AS intv_03_04,
    SUM(CASE WHEN a.jam = '04' THEN a.calculated_interval ELSE 0 END) AS intv_04_05,
    SUM(CASE WHEN a.jam = '05' THEN a.calculated_interval ELSE 0 END) AS intv_05_06,

    -- Kuantitas (NG) dari CTE ng_hourly
    -- Kita gunakan MAX() karena datanya sudah di-GROUP BY di CTE
    MAX(CASE WHEN ng1.jam = '06' THEN ng1.total_ng ELSE 0 END) AS ng_06_07,
    MAX(CASE WHEN ng1.jam = '07' THEN ng1.total_ng ELSE 0 END) AS ng_07_08,
    MAX(CASE WHEN ng1.jam = '08' THEN ng1.total_ng ELSE 0 END) AS ng_08_09,
    MAX(CASE WHEN ng1.jam = '09' THEN ng1.total_ng ELSE 0 END) AS ng_09_10,
    MAX(CASE WHEN ng1.jam = '10' THEN ng1.total_ng ELSE 0 END) AS ng_10_11,
    MAX(CASE WHEN ng1.jam = '11' THEN ng1.total_ng ELSE 0 END) AS ng_11_12,
    MAX(CASE WHEN ng1.jam = '12' THEN ng1.total_ng ELSE 0 END) AS ng_12_13,
    MAX(CASE WHEN ng1.jam = '13' THEN ng1.total_ng ELSE 0 END) AS ng_13_14,
    MAX(CASE WHEN ng1.jam = '14' THEN ng1.total_ng ELSE 0 END) AS ng_14_15,
    MAX(CASE WHEN ng1.jam = '15' THEN ng1.total_ng ELSE 0 END) AS ng_15_16,
    MAX(CASE WHEN ng1.jam = '16' THEN ng1.total_ng ELSE 0 END) AS ng_16_17,
    MAX(CASE WHEN ng1.jam = '17' THEN ng1.total_ng ELSE 0 END) AS ng_17_18,
    MAX(CASE WHEN ng1.jam = '18' THEN ng1.total_ng ELSE 0 END) AS ng_18_19,
    MAX(CASE WHEN ng1.jam = '19' THEN ng1.total_ng ELSE 0 END) AS ng_19_20,
    MAX(CASE WHEN ng1.jam = '20' THEN ng1.total_ng ELSE 0 END) AS ng_20_21,
    MAX(CASE WHEN ng1.jam = '21' THEN ng1.total_ng ELSE 0 END) AS ng_21_22,
    MAX(CASE WHEN ng1.jam = '22' THEN ng1.total_ng ELSE 0 END) AS ng_22_23,
    MAX(CASE WHEN ng1.jam = '23' THEN ng1.total_ng ELSE 0 END) AS ng_23_00,
    MAX(CASE WHEN ng1.jam = '00' THEN ng1.total_ng ELSE 0 END) AS ng_00_01,
    MAX(CASE WHEN ng1.jam = '01' THEN ng1.total_ng ELSE 0 END) AS ng_01_02,
    MAX(CASE WHEN ng1.jam = '02' THEN ng1.total_ng ELSE 0 END) AS ng_02_03,
    MAX(CASE WHEN ng1.jam = '03' THEN ng1.total_ng ELSE 0 END) AS ng_03_04,
    MAX(CASE WHEN ng1.jam = '04' THEN ng1.total_ng ELSE 0 END) AS ng_04_05,
    MAX(CASE WHEN ng1.jam = '05' THEN ng1.total_ng ELSE 0 END) AS ng_05_06,

    -- STOP UNTUK: BRIEFING
    MAX(CASE WHEN ng.jam = '06' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_06_07,
    MAX(CASE WHEN ng.jam = '07' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_07_08,
    MAX(CASE WHEN ng.jam = '08' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_08_09,
    MAX(CASE WHEN ng.jam = '09' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_09_10,
    MAX(CASE WHEN ng.jam = '10' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_10_11,
    MAX(CASE WHEN ng.jam = '11' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_11_12,
    MAX(CASE WHEN ng.jam = '12' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_12_13,
    MAX(CASE WHEN ng.jam = '13' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_13_14,
    MAX(CASE WHEN ng.jam = '14' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_14_15,
    MAX(CASE WHEN ng.jam = '15' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_15_16,
    MAX(CASE WHEN ng.jam = '16' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_16_17,
    MAX(CASE WHEN ng.jam = '17' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_17_18,
    MAX(CASE WHEN ng.jam = '18' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_18_19,
    MAX(CASE WHEN ng.jam = '19' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_19_20,
    MAX(CASE WHEN ng.jam = '20' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_20_21,
    MAX(CASE WHEN ng.jam = '21' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_21_22,
    MAX(CASE WHEN ng.jam = '22' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_22_23,
    MAX(CASE WHEN ng.jam = '23' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_23_00,
    MAX(CASE WHEN ng.jam = '00' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_00_01,
    MAX(CASE WHEN ng.jam = '01' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_01_02,
    MAX(CASE WHEN ng.jam = '02' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_02_03,
    MAX(CASE WHEN ng.jam = '03' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_03_04,
    MAX(CASE WHEN ng.jam = '04' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_04_05,
    MAX(CASE WHEN ng.jam = '05' THEN ng.stop_BRIEFING ELSE 0 END) AS stop_BRIEFING_05_06,

    -- STOP UNTUK: CEK MESIN
    MAX(CASE WHEN ng.jam = '06' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_06_07,
    MAX(CASE WHEN ng.jam = '07' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_07_08,
    MAX(CASE WHEN ng.jam = '08' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_08_09,
    MAX(CASE WHEN ng.jam = '09' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_09_10,
    MAX(CASE WHEN ng.jam = '10' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_10_11,
    MAX(CASE WHEN ng.jam = '11' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_11_12,
    MAX(CASE WHEN ng.jam = '12' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_12_13,
    MAX(CASE WHEN ng.jam = '13' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_13_14,
    MAX(CASE WHEN ng.jam = '14' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_14_15,
    MAX(CASE WHEN ng.jam = '15' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_15_16,
    MAX(CASE WHEN ng.jam = '16' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_16_17,
    MAX(CASE WHEN ng.jam = '17' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_17_18,
    MAX(CASE WHEN ng.jam = '18' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_18_19,
    MAX(CASE WHEN ng.jam = '19' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_19_20,
    MAX(CASE WHEN ng.jam = '20' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_20_21,
    MAX(CASE WHEN ng.jam = '21' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_21_22,
    MAX(CASE WHEN ng.jam = '22' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_22_23,
    MAX(CASE WHEN ng.jam = '23' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_23_00,
    MAX(CASE WHEN ng.jam = '00' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_00_01,
    MAX(CASE WHEN ng.jam = '01' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_01_02,
    MAX(CASE WHEN ng.jam = '02' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_02_03,
    MAX(CASE WHEN ng.jam = '03' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_03_04,
    MAX(CASE WHEN ng.jam = '04' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_04_05,
    MAX(CASE WHEN ng.jam = '05' THEN ng.stop_CEK_MESIN ELSE 0 END) AS stop_CEK_MESIN_05_06,
    
    -- STOP UNTUK: 5S
    MAX(CASE WHEN ng.jam = '06' THEN ng.stop_5S ELSE 0 END) AS stop_5S_06_07,
    MAX(CASE WHEN ng.jam = '07' THEN ng.stop_5S ELSE 0 END) AS stop_5S_07_08,
    MAX(CASE WHEN ng.jam = '08' THEN ng.stop_5S ELSE 0 END) AS stop_5S_08_09,
    MAX(CASE WHEN ng.jam = '09' THEN ng.stop_5S ELSE 0 END) AS stop_5S_09_10,
    MAX(CASE WHEN ng.jam = '10' THEN ng.stop_5S ELSE 0 END) AS stop_5S_10_11,
    MAX(CASE WHEN ng.jam = '11' THEN ng.stop_5S ELSE 0 END) AS stop_5S_11_12,
    MAX(CASE WHEN ng.jam = '12' THEN ng.stop_5S ELSE 0 END) AS stop_5S_12_13,
    MAX(CASE WHEN ng.jam = '13' THEN ng.stop_5S ELSE 0 END) AS stop_5S_13_14,
    MAX(CASE WHEN ng.jam = '14' THEN ng.stop_5S ELSE 0 END) AS stop_5S_14_15,
    MAX(CASE WHEN ng.jam = '15' THEN ng.stop_5S ELSE 0 END) AS stop_5S_15_16,
    MAX(CASE WHEN ng.jam = '16' THEN ng.stop_5S ELSE 0 END) AS stop_5S_16_17,
    MAX(CASE WHEN ng.jam = '17' THEN ng.stop_5S ELSE 0 END) AS stop_5S_17_18,
    MAX(CASE WHEN ng.jam = '18' THEN ng.stop_5S ELSE 0 END) AS stop_5S_18_19,
    MAX(CASE WHEN ng.jam = '19' THEN ng.stop_5S ELSE 0 END) AS stop_5S_19_20,
    MAX(CASE WHEN ng.jam = '20' THEN ng.stop_5S ELSE 0 END) AS stop_5S_20_21,
    MAX(CASE WHEN ng.jam = '21' THEN ng.stop_5S ELSE 0 END) AS stop_5S_21_22,
    MAX(CASE WHEN ng.jam = '22' THEN ng.stop_5S ELSE 0 END) AS stop_5S_22_23,
    MAX(CASE WHEN ng.jam = '23' THEN ng.stop_5S ELSE 0 END) AS stop_5S_23_00,
    MAX(CASE WHEN ng.jam = '00' THEN ng.stop_5S ELSE 0 END) AS stop_5S_00_01,
    MAX(CASE WHEN ng.jam = '01' THEN ng.stop_5S ELSE 0 END) AS stop_5S_01_02,
    MAX(CASE WHEN ng.jam = '02' THEN ng.stop_5S ELSE 0 END) AS stop_5S_02_03,
    MAX(CASE WHEN ng.jam = '03' THEN ng.stop_5S ELSE 0 END) AS stop_5S_03_04,
    MAX(CASE WHEN ng.jam = '04' THEN ng.stop_5S ELSE 0 END) AS stop_5S_04_05,
    MAX(CASE WHEN ng.jam = '05' THEN ng.stop_5S ELSE 0 END) AS stop_5S_05_06,

    -- STOP UNTUK: DANDORY
    MAX(CASE WHEN ng.jam = '06' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_06_07,
    MAX(CASE WHEN ng.jam = '07' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_07_08,
    MAX(CASE WHEN ng.jam = '08' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_08_09,
    MAX(CASE WHEN ng.jam = '09' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_09_10,
    MAX(CASE WHEN ng.jam = '10' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_10_11,
    MAX(CASE WHEN ng.jam = '11' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_11_12,
    MAX(CASE WHEN ng.jam = '12' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_12_13,
    MAX(CASE WHEN ng.jam = '13' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_13_14,
    MAX(CASE WHEN ng.jam = '14' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_14_15,
    MAX(CASE WHEN ng.jam = '15' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_15_16,
    MAX(CASE WHEN ng.jam = '16' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_16_17,
    MAX(CASE WHEN ng.jam = '17' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_17_18,
    MAX(CASE WHEN ng.jam = '18' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_18_19,
    MAX(CASE WHEN ng.jam = '19' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_19_20,
    MAX(CASE WHEN ng.jam = '20' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_20_21,
    MAX(CASE WHEN ng.jam = '21' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_21_22,
    MAX(CASE WHEN ng.jam = '22' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_22_23,
    MAX(CASE WHEN ng.jam = '23' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_23_00,
    MAX(CASE WHEN ng.jam = '00' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_00_01,
    MAX(CASE WHEN ng.jam = '01' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_01_02,
    MAX(CASE WHEN ng.jam = '02' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_02_03,
    MAX(CASE WHEN ng.jam = '03' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_03_04,
    MAX(CASE WHEN ng.jam = '04' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_04_05,
    MAX(CASE WHEN ng.jam = '05' THEN ng.stop_DANDORY ELSE 0 END) AS stop_DANDORY_05_06,
    
    -- STOP UNTUK: CEK QA
    MAX(CASE WHEN ng.jam = '06' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_06_07,
    MAX(CASE WHEN ng.jam = '07' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_07_08,
    MAX(CASE WHEN ng.jam = '08' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_08_09,
    MAX(CASE WHEN ng.jam = '09' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_09_10,
    MAX(CASE WHEN ng.jam = '10' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_10_11,
    MAX(CASE WHEN ng.jam = '11' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_11_12,
    MAX(CASE WHEN ng.jam = '12' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_12_13,
    MAX(CASE WHEN ng.jam = '13' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_13_14,
    MAX(CASE WHEN ng.jam = '14' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_14_15,
    MAX(CASE WHEN ng.jam = '15' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_15_16,
    MAX(CASE WHEN ng.jam = '16' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_16_17,
    MAX(CASE WHEN ng.jam = '17' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_17_18,
    MAX(CASE WHEN ng.jam = '18' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_18_19,
    MAX(CASE WHEN ng.jam = '19' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_19_20,
    MAX(CASE WHEN ng.jam = '20' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_20_21,
    MAX(CASE WHEN ng.jam = '21' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_21_22,
    MAX(CASE WHEN ng.jam = '22' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_22_23,
    MAX(CASE WHEN ng.jam = '23' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_23_00,
    MAX(CASE WHEN ng.jam = '00' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_00_01,
    MAX(CASE WHEN ng.jam = '01' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_01_02,
    MAX(CASE WHEN ng.jam = '02' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_02_03,
    MAX(CASE WHEN ng.jam = '03' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_03_04,
    MAX(CASE WHEN ng.jam = '04' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_04_05,
    MAX(CASE WHEN ng.jam = '05' THEN ng.stop_CEK_QA ELSE 0 END) AS stop_CEK_QA_05_06,

    -- STOP UNTUK: NO MATERIAL
    MAX(CASE WHEN ng.jam = '06' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_06_07,
    MAX(CASE WHEN ng.jam = '07' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_07_08,
    MAX(CASE WHEN ng.jam = '08' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_08_09,
    MAX(CASE WHEN ng.jam = '09' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_09_10,
    MAX(CASE WHEN ng.jam = '10' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_10_11,
    MAX(CASE WHEN ng.jam = '11' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_11_12,
    MAX(CASE WHEN ng.jam = '12' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_12_13,
    MAX(CASE WHEN ng.jam = '13' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_13_14,
    MAX(CASE WHEN ng.jam = '14' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_14_15,
    MAX(CASE WHEN ng.jam = '15' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_15_16,
    MAX(CASE WHEN ng.jam = '16' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_16_17,
    MAX(CASE WHEN ng.jam = '17' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_17_18,
    MAX(CASE WHEN ng.jam = '18' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_18_19,
    MAX(CASE WHEN ng.jam = '19' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_19_20,
    MAX(CASE WHEN ng.jam = '20' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_20_21,
    MAX(CASE WHEN ng.jam = '21' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_21_22,
    MAX(CASE WHEN ng.jam = '22' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_22_23,
    MAX(CASE WHEN ng.jam = '23' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_23_00,
    MAX(CASE WHEN ng.jam = '00' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_00_01,
    MAX(CASE WHEN ng.jam = '01' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_01_02,
    MAX(CASE WHEN ng.jam = '02' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_02_03,
    MAX(CASE WHEN ng.jam = '03' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_03_04,
    MAX(CASE WHEN ng.jam = '04' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_04_05,
    MAX(CASE WHEN ng.jam = '05' THEN ng.stop_NO_MATERIAL ELSE 0 END) AS stop_NO_MATERIAL_05_06,

    -- STOP UNTUK: NO KANBAN
    MAX(CASE WHEN ng.jam = '06' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_06_07,
    MAX(CASE WHEN ng.jam = '07' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_07_08,
    MAX(CASE WHEN ng.jam = '08' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_08_09,
    MAX(CASE WHEN ng.jam = '09' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_09_10,
    MAX(CASE WHEN ng.jam = '10' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_10_11,
    MAX(CASE WHEN ng.jam = '11' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_11_12,
    MAX(CASE WHEN ng.jam = '12' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_12_13,
    MAX(CASE WHEN ng.jam = '13' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_13_14,
    MAX(CASE WHEN ng.jam = '14' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_14_15,
    MAX(CASE WHEN ng.jam = '15' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_15_16,
    MAX(CASE WHEN ng.jam = '16' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_16_17,
    MAX(CASE WHEN ng.jam = '17' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_17_18,
    MAX(CASE WHEN ng.jam = '18' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_18_19,
    MAX(CASE WHEN ng.jam = '19' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_19_20,
    MAX(CASE WHEN ng.jam = '20' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_20_21,
    MAX(CASE WHEN ng.jam = '21' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_21_22,
    MAX(CASE WHEN ng.jam = '22' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_22_23,
    MAX(CASE WHEN ng.jam = '23' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_23_00,
    MAX(CASE WHEN ng.jam = '00' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_00_01,
    MAX(CASE WHEN ng.jam = '01' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_01_02,
    MAX(CASE WHEN ng.jam = '02' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_02_03,
    MAX(CASE WHEN ng.jam = '03' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_03_04,
    MAX(CASE WHEN ng.jam = '04' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_04_05,
    MAX(CASE WHEN ng.jam = '05' THEN ng.stop_NO_KANBAN ELSE 0 END) AS stop_NO_KANBAN_05_06,

    -- STOP UNTUK: TROUBLE MESIN
    MAX(CASE WHEN ng.jam = '06' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_06_07,
    MAX(CASE WHEN ng.jam = '07' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_07_08,
    MAX(CASE WHEN ng.jam = '08' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_08_09,
    MAX(CASE WHEN ng.jam = '09' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_09_10,
    MAX(CASE WHEN ng.jam = '10' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_10_11,
    MAX(CASE WHEN ng.jam = '11' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_11_12,
    MAX(CASE WHEN ng.jam = '12' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_12_13,
    MAX(CASE WHEN ng.jam = '13' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_13_14,
    MAX(CASE WHEN ng.jam = '14' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_14_15,
    MAX(CASE WHEN ng.jam = '15' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_15_16,
    MAX(CASE WHEN ng.jam = '16' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_16_17,
    MAX(CASE WHEN ng.jam = '17' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_17_18,
    MAX(CASE WHEN ng.jam = '18' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_18_19,
    MAX(CASE WHEN ng.jam = '19' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_19_20,
    MAX(CASE WHEN ng.jam = '20' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_20_21,
    MAX(CASE WHEN ng.jam = '21' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_21_22,
    MAX(CASE WHEN ng.jam = '22' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_22_23,
    MAX(CASE WHEN ng.jam = '23' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_23_00,
    MAX(CASE WHEN ng.jam = '00' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_00_01,
    MAX(CASE WHEN ng.jam = '01' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_01_02,
    MAX(CASE WHEN ng.jam = '02' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_02_03,
    MAX(CASE WHEN ng.jam = '03' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_03_04,
    MAX(CASE WHEN ng.jam = '04' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_04_05,
    MAX(CASE WHEN ng.jam = '05' THEN ng.stop_TROUBLE_MESIN ELSE 0 END) AS stop_TROUBLE_MESIN_05_06,

    -- STOP UNTUK: TROUBLE JIG
    MAX(CASE WHEN ng.jam = '06' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_06_07,
    MAX(CASE WHEN ng.jam = '07' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_07_08,
    MAX(CASE WHEN ng.jam = '08' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_08_09,
    MAX(CASE WHEN ng.jam = '09' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_09_10,
    MAX(CASE WHEN ng.jam = '10' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_10_11,
    MAX(CASE WHEN ng.jam = '11' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_11_12,
    MAX(CASE WHEN ng.jam = '12' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_12_13,
    MAX(CASE WHEN ng.jam = '13' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_13_14,
    MAX(CASE WHEN ng.jam = '14' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_14_15,
    MAX(CASE WHEN ng.jam = '15' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_15_16,
    MAX(CASE WHEN ng.jam = '16' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_16_17,
    MAX(CASE WHEN ng.jam = '17' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_17_18,
    MAX(CASE WHEN ng.jam = '18' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_18_19,
    MAX(CASE WHEN ng.jam = '19' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_19_20,
    MAX(CASE WHEN ng.jam = '20' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_20_21,
    MAX(CASE WHEN ng.jam = '21' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_21_22,
    MAX(CASE WHEN ng.jam = '22' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_22_23,
    MAX(CASE WHEN ng.jam = '23' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_23_00,
    MAX(CASE WHEN ng.jam = '00' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_00_01,
    MAX(CASE WHEN ng.jam = '01' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_01_02,
    MAX(CASE WHEN ng.jam = '02' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_02_03,
    MAX(CASE WHEN ng.jam = '03' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_03_04,
    MAX(CASE WHEN ng.jam = '04' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_04_05,
    MAX(CASE WHEN ng.jam = '05' THEN ng.stop_TROUBLE_JIG ELSE 0 END) AS stop_TROUBLE_JIG_05_06,

    -- STOP UNTUK: QUALITY PROBLEM
    MAX(CASE WHEN ng.jam = '06' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_06_07,
    MAX(CASE WHEN ng.jam = '07' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_07_08,
    MAX(CASE WHEN ng.jam = '08' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_08_09,
    MAX(CASE WHEN ng.jam = '09' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_09_10,
    MAX(CASE WHEN ng.jam = '10' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_10_11,
    MAX(CASE WHEN ng.jam = '11' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_11_12,
    MAX(CASE WHEN ng.jam = '12' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_12_13,
    MAX(CASE WHEN ng.jam = '13' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_13_14,
    MAX(CASE WHEN ng.jam = '14' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_14_15,
    MAX(CASE WHEN ng.jam = '15' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_15_16,
    MAX(CASE WHEN ng.jam = '16' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_16_17,
    MAX(CASE WHEN ng.jam = '17' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_17_18,
    MAX(CASE WHEN ng.jam = '18' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_18_19,
    MAX(CASE WHEN ng.jam = '19' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_19_20,
    MAX(CASE WHEN ng.jam = '20' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_20_21,
    MAX(CASE WHEN ng.jam = '21' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_21_22,
    MAX(CASE WHEN ng.jam = '22' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_22_23,
    MAX(CASE WHEN ng.jam = '23' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_23_00,
    MAX(CASE WHEN ng.jam = '00' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_00_01,
    MAX(CASE WHEN ng.jam = '01' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_01_02,
    MAX(CASE WHEN ng.jam = '02' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_02_03,
    MAX(CASE WHEN ng.jam = '03' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_03_04,
    MAX(CASE WHEN ng.jam = '04' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_04_05,
    MAX(CASE WHEN ng.jam = '05' THEN ng.stop_QUALITY_PROBLEM ELSE 0 END) AS stop_QUALITY_PROBLEM_05_06,

    -- STOP UNTUK: TRIAL ENG
    MAX(CASE WHEN ng.jam = '06' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_06_07,
    MAX(CASE WHEN ng.jam = '07' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_07_08,
    MAX(CASE WHEN ng.jam = '08' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_08_09,
    MAX(CASE WHEN ng.jam = '09' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_09_10,
    MAX(CASE WHEN ng.jam = '10' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_10_11,
    MAX(CASE WHEN ng.jam = '11' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_11_12,
    MAX(CASE WHEN ng.jam = '12' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_12_13,
    MAX(CASE WHEN ng.jam = '13' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_13_14,
    MAX(CASE WHEN ng.jam = '14' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_14_15,
    MAX(CASE WHEN ng.jam = '15' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_15_16,
    MAX(CASE WHEN ng.jam = '16' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_16_17,
    MAX(CASE WHEN ng.jam = '17' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_17_18,
    MAX(CASE WHEN ng.jam = '18' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_18_19,
    MAX(CASE WHEN ng.jam = '19' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_19_20,
    MAX(CASE WHEN ng.jam = '20' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_20_21,
    MAX(CASE WHEN ng.jam = '21' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_21_22,
    MAX(CASE WHEN ng.jam = '22' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_22_23,
    MAX(CASE WHEN ng.jam = '23' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_23_00,
    MAX(CASE WHEN ng.jam = '00' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_00_01,
    MAX(CASE WHEN ng.jam = '01' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_01_02,
    MAX(CASE WHEN ng.jam = '02' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_02_03,
    MAX(CASE WHEN ng.jam = '03' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_03_04,
    MAX(CASE WHEN ng.jam = '04' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_04_05,
    MAX(CASE WHEN ng.jam = '05' THEN ng.stop_TRIAL_ENG ELSE 0 END) AS stop_TRIAL_ENG_05_06,

    -- STOP UNTUK: IMPROVE
    MAX(CASE WHEN ng.jam = '06' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_06_07,
    MAX(CASE WHEN ng.jam = '07' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_07_08,
    MAX(CASE WHEN ng.jam = '08' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_08_09,
    MAX(CASE WHEN ng.jam = '09' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_09_10,
    MAX(CASE WHEN ng.jam = '10' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_10_11,
    MAX(CASE WHEN ng.jam = '11' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_11_12,
    MAX(CASE WHEN ng.jam = '12' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_12_13,
    MAX(CASE WHEN ng.jam = '13' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_13_14,
    MAX(CASE WHEN ng.jam = '14' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_14_15,
    MAX(CASE WHEN ng.jam = '15' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_15_16,
    MAX(CASE WHEN ng.jam = '16' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_16_17,
    MAX(CASE WHEN ng.jam = '17' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_17_18,
    MAX(CASE WHEN ng.jam = '18' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_18_19,
    MAX(CASE WHEN ng.jam = '19' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_19_20,
    MAX(CASE WHEN ng.jam = '20' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_20_21,
    MAX(CASE WHEN ng.jam = '21' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_21_22,
    MAX(CASE WHEN ng.jam = '22' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_22_23,
    MAX(CASE WHEN ng.jam = '23' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_23_00,
    MAX(CASE WHEN ng.jam = '00' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_00_01,
    MAX(CASE WHEN ng.jam = '01' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_01_02,
    MAX(CASE WHEN ng.jam = '02' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_02_03,
    MAX(CASE WHEN ng.jam = '03' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_03_04,
    MAX(CASE WHEN ng.jam = '04' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_04_05,
    MAX(CASE WHEN ng.jam = '05' THEN ng.stop_IMPROVE ELSE 0 END) AS stop_IMPROVE_05_06,

    -- STOP UNTUK: OTHER
    MAX(CASE WHEN ng.jam = '06' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_06_07,
    MAX(CASE WHEN ng.jam = '07' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_07_08,
    MAX(CASE WHEN ng.jam = '08' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_08_09,
    MAX(CASE WHEN ng.jam = '09' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_09_10,
    MAX(CASE WHEN ng.jam = '10' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_10_11,
    MAX(CASE WHEN ng.jam = '11' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_11_12,
    MAX(CASE WHEN ng.jam = '12' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_12_13,
    MAX(CASE WHEN ng.jam = '13' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_13_14,
    MAX(CASE WHEN ng.jam = '14' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_14_15,
    MAX(CASE WHEN ng.jam = '15' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_15_16,
    MAX(CASE WHEN ng.jam = '16' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_16_17,
    MAX(CASE WHEN ng.jam = '17' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_17_18,
    MAX(CASE WHEN ng.jam = '18' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_18_19,
    MAX(CASE WHEN ng.jam = '19' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_19_20,
    MAX(CASE WHEN ng.jam = '20' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_20_21,
    MAX(CASE WHEN ng.jam = '21' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_21_22,
    MAX(CASE WHEN ng.jam = '22' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_22_23,
    MAX(CASE WHEN ng.jam = '23' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_23_00,
    MAX(CASE WHEN ng.jam = '00' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_00_01,
    MAX(CASE WHEN ng.jam = '01' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_01_02,
    MAX(CASE WHEN ng.jam = '02' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_02_03,
    MAX(CASE WHEN ng.jam = '03' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_03_04,
    MAX(CASE WHEN ng.jam = '04' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_04_05,
    MAX(CASE WHEN ng.jam = '05' THEN ng.stop_OTHER ELSE 0 END) AS stop_OTHER_05_06,

    -- STOP UNTUK: STOP TERENCANA
    MAX(CASE WHEN ng.jam = '06' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_06_07,
    MAX(CASE WHEN ng.jam = '07' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_07_08,
    MAX(CASE WHEN ng.jam = '08' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_08_09,
    MAX(CASE WHEN ng.jam = '09' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_09_10,
    MAX(CASE WHEN ng.jam = '10' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_10_11,
    MAX(CASE WHEN ng.jam = '11' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_11_12,
    MAX(CASE WHEN ng.jam = '12' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_12_13,
    MAX(CASE WHEN ng.jam = '13' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_13_14,
    MAX(CASE WHEN ng.jam = '14' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_14_15,
    MAX(CASE WHEN ng.jam = '15' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_15_16,
    MAX(CASE WHEN ng.jam = '16' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_16_17,
    MAX(CASE WHEN ng.jam = '17' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_17_18,
    MAX(CASE WHEN ng.jam = '18' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_18_19,
    MAX(CASE WHEN ng.jam = '19' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_19_20,
    MAX(CASE WHEN ng.jam = '20' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_20_21,
    MAX(CASE WHEN ng.jam = '21' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_21_22,
    MAX(CASE WHEN ng.jam = '22' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_22_23,
    MAX(CASE WHEN ng.jam = '23' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_23_00,
    MAX(CASE WHEN ng.jam = '00' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_00_01,
    MAX(CASE WHEN ng.jam = '01' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_01_02,
    MAX(CASE WHEN ng.jam = '02' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_02_03,
    MAX(CASE WHEN ng.jam = '03' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_03_04,
    MAX(CASE WHEN ng.jam = '04' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_04_05,
    MAX(CASE WHEN ng.jam = '05' THEN ng.stop_STOP_TERENCANA ELSE 0 END) AS stop_STOP_TERENCANA_05_06

FROM 
    ib_with_interval a
LEFT JOIN 
    body.m_mara b ON b.matnr = a.matnr
LEFT JOIN 
    body.m_line_mara c ON c.matnr = a.matnr
LEFT JOIN 
    ng_hourly ng1 ON a.matnr = ng1.matnr AND a.line_id = ng1.line_id
LEFT JOIN 
    stop_hourly ng ON a.matnr = ng.matnr AND a.line_id = ng.line_id AND a.jam = ng.jam

WHERE 1=1 
            ";
        if ($line_id !== "") {
            $sql .= " AND a.line_id = '$line_id' AND c.line_id = '$line_id'";
        }
        // if ($date_from !== "" && $date_to !== "") {
        //     $sql .= " AND TO_CHAR(a.prd_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to'";
        // }
        if ($backno !== "" ) {
            $sql .= " AND b.backno in ('".implode("','",explode(",",$backno))."')";
        }
        // if ($prd_dt !== "" ) {
        //     $sql .= " AND TO_CHAR(a.prd_dt, 'YYYYMMDD') = '$prd_dt'";
        // }
        $sql .= " GROUP BY 
    a.line_id, a.matnr, b.backno, c.line_id, b.cctime;";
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
        // --- 1. Inisialisasi ---
        
        // Dapatkan jumlah hari yang benar berdasarkan $date_from
        $year = substr($date_from, 0, 4);
        $month = substr($date_from, 4, 2);
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int)$month, (int)$year);

        // Buat slot jam (06-07, 07-08, ..., 05-06)
        $timeSlots = [];
        for ($i = 6; $i < 30; $i++) {
            $startHour = str_pad($i % 24, 2, '0', STR_PAD_LEFT);
            $endHour = str_pad(($i + 1) % 24, 2, '0', STR_PAD_LEFT);
            $timeSlots[$startHour] = "{$startHour}_{$endHour}";
        }

        // --- 2. Persiapan Query (Aman & Efisien) ---
        $conn = null;
        $finalReturn = [];
        
        try {
            $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // --- PERBAIKAN 1: Filter WHERE dan Parameter ---
            $sqlWhereQty = "";
            $sqlWhereNg = "";
            // Parameter :date_from WAJIB ada di awal
            $sqlParams = [':date_from' => $date_from];

            if (!empty($line_id)) {
                // Gunakan alias 'a.' untuk kejelasan
                $sqlWhereQty .= " AND a.line_id = :line_id";
                $sqlWhereNg .= " AND a.line_id = :line_id";
                $sqlParams[':line_id'] = $line_id;
            }
            if (!empty($matnr)) {
                // Gunakan alias 'a.' untuk kejelasan
                $sqlWhereQty .= " AND a.matnr = :matnr";
                $sqlWhereNg .= " AND a.matnr = :matnr";
                $sqlParams[':matnr'] = $matnr;
            }

            // --- QUERY 1: Ambil semua data QTY dan NG per jam ---
            
            // --- PERBAIKAN 2: Gunakan :date_from dan hapus JOIN yang tidak perlu ---
            $sqlData = "
                SELECT 
                    line_id, 
                    matnr, 
                    data_day, 
                    data_hour, 
                    SUM(total_qty) as total_qty, 
                    SUM(total_ng) as total_ng,
                    SUM(total_interval) as calculated_interval
                FROM (
                    
                    -- ---- START BAGIAN t_prd_ib ----
                    SELECT
                        line_id,
                        matnr,
                        TO_CHAR(crt_dt, 'DD') AS data_day,
                        TO_CHAR(crt_dt, 'HH24') AS data_hour,
                        SUM(menge) AS total_qty,
                        0 AS total_ng,
                        SUM(calculated_interval) AS total_interval
                    FROM (
                        SELECT
                            a.line_id, 
                            a.matnr,
                            a.crt_dt,
                            a.str_dt,
                            a.menge,
                            EXTRACT(EPOCH FROM (
                                a.str_dt - COALESCE(
                                    LAG(a.str_dt) OVER (
                                        PARTITION BY a.line_id, a.matnr 
                                        ORDER BY a.crt_dt asc
                                    ), 
                                    a.crt_dt
                                )
                            )) / 60 AS calculated_interval
                        FROM body.t_prd_ib a
                        -- LEFT JOIN m_mara b TIDAK DIPERLUKAN LAGI
                        WHERE TO_CHAR(a.crt_dt, 'YYYYMM') = :date_from $sqlWhereQty
                    ) AS raw_ib_data
                    GROUP BY line_id, matnr, TO_CHAR(crt_dt, 'DD'), TO_CHAR(crt_dt, 'HH24')
                    -- ---- AKHIR BAGIAN t_prd_ib ----

                    UNION ALL
                    
                    -- ---- START BAGIAN t_prd_ng ----
                    SELECT
                        a.line_id, a.matnr,
                        TO_CHAR(a.str_dt, 'DD') AS data_day,
                        TO_CHAR(a.str_dt, 'HH24') AS data_hour,
                        0 AS total_qty,
                        SUM(a.menge) AS total_ng,
                        0 as total_interval
                    FROM body.t_prd_ng a
                    -- LEFT JOIN m_mara b TIDAK DIPERLUKAN LAGI
                    WHERE TO_CHAR(a.str_dt, 'YYYYMM') = :date_from $sqlWhereNg
                    GROUP BY a.line_id, a.matnr, TO_CHAR(a.str_dt, 'DD'), TO_CHAR(a.str_dt, 'HH24')
                    -- ---- AKHIR BAGIAN t_prd_ng ----

                ) AS combined_data
                GROUP BY line_id, matnr, data_day, data_hour
            ";
            
            $stmtData = $conn->prepare($sqlData);
            // $sqlParams sekarang akan berisi :date_from, :line_id, dan :matnr
            $stmtData->execute($sqlParams);

            // Proses data mentah ke dalam struktur yang mudah diakses
            $resultStructure = [];
            $linesAndMats = []; 
            
            while ($row = $stmtData->fetch(PDO::FETCH_ASSOC)) {
                $line = $row['line_id'];
                $mat = $row['matnr']; // Kunci sekarang matnr
                $day = $row['data_day'];  
                $hour = $row['data_hour'];

                $linesAndMats[$line][$mat] = true; 

                if (isset($timeSlots[$hour])) {
                    $slotKey = $timeSlots[$hour];
                    $resultStructure[$line][$mat][$day][$slotKey] = [
                        'qty' => (float)$row['total_qty'],
                        'ng' => (float)$row['total_ng'],
                        'interval' => (float)$row['calculated_interval']
                    ];
                }
            }
            $stmtData = null;


            // --- QUERY TAMBAHAN: Ambil jumlah stop berdasarkan kategori ---
            // --- PERBAIKAN 3: Gunakan $sqlWhereQty (yg sudah benar) dan GROUP BY matnr ---
            $sqlStop = "
                SELECT
                    a.line_id,
                    a.matnr, -- diganti dari c.mtart
                    TO_CHAR(a.str_dt, 'DD') AS data_day,
                    TO_CHAR(a.str_dt, 'HH24') AS data_hour,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%BRIEFING%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_briefing,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%CEK MESIN%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_cek_mesin,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%5 S%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_5s,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%DANDORY%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_dandory,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%CEK QA%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_cek_qa,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%NO MATERIAL%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_no_material,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%NO KANBAN%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_no_kanban,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%TROUBLE MESIN%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_trouble_mesin,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%TROUBLE JIG%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_trouble_jig,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%QUALITY PROBLEM%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_quality_problem,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%TRIAL ENG%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_trial_eng,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%IMPROVE%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_improve,
                    SUM(CASE WHEN
                    NOT (
                        UPPER(b.name1) LIKE '%BRIEFING%' OR
                        UPPER(b.name1) LIKE '%CEK MESIN%' OR
                        UPPER(b.name1) LIKE '%5 S%' OR
                        UPPER(b.name1) LIKE '%DANDORY%' OR
                        UPPER(b.name1) LIKE '%CEK QA%' OR
                        UPPER(b.name1) LIKE '%NO MATERIAL%' OR
                        UPPER(b.name1) LIKE '%NO KANBAN%' OR
                        UPPER(b.name1) LIKE '%TROUBLE MESIN%' OR
                        UPPER(b.name1) LIKE '%TROUBLE JIG%' OR
                        UPPER(b.name1) LIKE '%QUALITY PROBLEM%' OR
                        UPPER(b.name1) LIKE '%TRIAL ENG%' OR
                        UPPER(b.name1) LIKE '%IMPROVE%' OR
                        b.type2 = 'P'
                    )
                THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_other,
                    SUM(CASE WHEN b.type2 = 'P' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_terencana
                FROM body.t_prd_stop a
                LEFT JOIN body.m_prd_stop_reason_action b ON b.srna_id = a.srna_id
                -- Hapus JOIN ke m_mara (c) karena tidak perlu
                WHERE TO_CHAR(a.prd_dt, 'YYYYMM') = :date_from $sqlWhereQty -- $sqlWhereQty sudah memfilter line_id dan matnr dari tabel 'a'
                GROUP BY a.line_id, a.matnr, TO_CHAR(a.str_dt, 'DD'), TO_CHAR(a.str_dt, 'HH24')
            ";
            $stmtStop = $conn->prepare($sqlStop);
            $stmtStop->execute($sqlParams);

            $stopData = [];
            while ($row = $stmtStop->fetch(PDO::FETCH_ASSOC)) {
                $line = $row['line_id'];
                $mat = $row['matnr']; // Kunci sekarang matnr
                $day = $row['data_day'];
                $hour = $row['data_hour'];

                if (isset($timeSlots[$hour])) {
                    $slotKey = $timeSlots[$hour];
                    unset($row['line_id'], $row['matnr'], $row['data_day'], $row['data_hour']);
                    $stopData[$line][$mat][$day][$slotKey] = $row;
                }
            }
            $stmtStop = null;


            // --- QUERY TAMBAHAN: Ambil cctime dari m_mara ---
            $allMatnrs = [];
            foreach ($linesAndMats as $line => $mats) {
                $allMatnrs = array_merge($allMatnrs, array_keys($mats));
            }
            $allMatnrs = array_unique($allMatnrs);

            $cctimes = [];
            if (!empty($allMatnrs)) {
                // Query ini sudah benar (mengambil cctime by matnr)
                $matnrPlaceholders = implode(',', array_fill(0, count($allMatnrs), '?'));
                $sqlCctime = "SELECT matnr, cctime FROM body.m_mara WHERE matnr IN ($matnrPlaceholders)";
                $stmtCctime = $conn->prepare($sqlCctime);
                $stmtCctime->execute(array_values($allMatnrs));
                while ($row = $stmtCctime->fetch(PDO::FETCH_ASSOC)) {
                    $cctimes[$row['matnr']] = (float)$row['cctime'];
                }
                $stmtCctime = null;
            }

            // --- QUERY 2: Ambil total qty bulanan dari tabel summary ---
            // --- PERBAIKAN 4: Tambahkan alias 'a' pada FROM ---
            $sqlTotal = "
                SELECT a.line_id, a.matnr, SUM(a.menge) AS total_qty_month
                FROM body.t_prd_ib_sum a -- Tambahkan alias 'a'
                WHERE TO_CHAR(a.prd_dt, 'YYYYMM') = :date_from $sqlWhereQty
                GROUP BY a.line_id, a.matnr -- Tambahkan alias 'a'
            ";
            
            $stmtTotal = $conn->prepare($sqlTotal);
            $stmtTotal->execute($sqlParams);

            $totals = [];
            while ($row = $stmtTotal->fetch(PDO::FETCH_ASSOC)) {
                $totals[$row['line_id']][$row['matnr']] = (float)$row['total_qty_month'];
            }
            $stmtTotal = null;


            // --- 3. Proses Pivot di PHP (Finalisasi) ---
            // (Bagian ini sepertinya sudah benar mengganti 'mat' dengan $mat)
            
            foreach ($linesAndMats as $line => $mats) {
                foreach ($mats as $mat => $true) {
                    
                    // Siapkan baris dasar
                    $flatRow = [
                        'line_id' => $line,
                        'matnr' => $mat, // Benar
                        'cctime' => $cctimes[$mat] ?? 0, // Benar
                        'prd_dt' => $date_from,
                        'total_qty' => $totals[$line][$mat] ?? 0 // Benar
                    ];

                    // Loop untuk membuat semua 1400+ kolom (qty & ng)
                    for ($d = 1; $d <= $daysInMonth; $d++) {
                        $dayStr = str_pad($d, 2, '0', STR_PAD_LEFT);
                        
                        foreach ($timeSlots as $hourKey => $slotKey) {
                            $aliasQty = "qty_{$slotKey}_{$dayStr}";
                            $aliasNg = "ng_{$slotKey}_{$dayStr}";
                            $aliasInterval = "interval_{$slotKey}_{$dayStr}";

                            // Ambil data dari struktur, default ke 0 jika tidak ada
                            $qty = $resultStructure[$line][$mat][$dayStr][$slotKey]['qty'] ?? 0;
                            $ng = $resultStructure[$line][$mat][$dayStr][$slotKey]['ng'] ?? 0;
                            $interval = $resultStructure[$line][$mat][$dayStr][$slotKey]['interval'] ?? 0;

                            $flatRow[$aliasQty] = $qty;
                            $flatRow[$aliasNg] = $ng;
                            $flatRow[$aliasInterval] = $interval;

                            // Tambahkan data stop ke baris, default ke 0 jika tidak ada
                            $stop_briefing = $stopData[$line][$mat][$dayStr][$slotKey]['stop_briefing'] ?? 0;
                            $stop_cek_mesin = $stopData[$line][$mat][$dayStr][$slotKey]['stop_cek_mesin'] ?? 0;
                            $stop_5s = $stopData[$line][$mat][$dayStr][$slotKey]['stop_5s'] ?? 0;
                            $stop_dandory = $stopData[$line][$mat][$dayStr][$slotKey]['stop_dandory'] ?? 0;
                            $stop_cek_qa = $stopData[$line][$mat][$dayStr][$slotKey]['stop_cek_qa'] ?? 0;
                            $stop_no_material = $stopData[$line][$mat][$dayStr][$slotKey]['stop_no_material'] ?? 0;
                            $stop_no_kanban = $stopData[$line][$mat][$dayStr][$slotKey]['stop_no_kanban'] ?? 0;
                            $stop_trouble_mesin = $stopData[$line][$mat][$dayStr][$slotKey]['stop_trouble_mesin'] ?? 0;
                            $stop_trouble_jig = $stopData[$line][$mat][$dayStr][$slotKey]['stop_trouble_jig'] ?? 0;
                            $stop_quality_problem = $stopData[$line][$mat][$dayStr][$slotKey]['stop_quality_problem'] ?? 0;
                            $stop_trial_eng = $stopData[$line][$mat][$dayStr][$slotKey]['stop_trial_eng'] ?? 0;
                            $stop_improve = $stopData[$line][$mat][$dayStr][$slotKey]['stop_improve'] ?? 0;
                            $stop_other = $stopData[$line][$mat][$dayStr][$slotKey]['stop_other'] ?? 0;
                            $stop_terencana = $stopData[$line][$mat][$dayStr][$slotKey]['stop_terencana'] ?? 0;

                            // Buat alias untuk setiap kategori stop
                            $flatRow["stop_briefing_{$slotKey}_{$dayStr}"] = $stop_briefing;
                            $flatRow["stop_cek_mesin_{$slotKey}_{$dayStr}"] = $stop_cek_mesin;
                            $flatRow["stop_5s_{$slotKey}_{$dayStr}"] = $stop_5s;
                            $flatRow["stop_dandory_{$slotKey}_{$dayStr}"] = $stop_dandory;
                            $flatRow["stop_cek_qa_{$slotKey}_{$dayStr}"] = $stop_cek_qa;
                            $flatRow["stop_no_material_{$slotKey}_{$dayStr}"] = $stop_no_material;
                            $flatRow["stop_no_kanban_{$slotKey}_{$dayStr}"] = $stop_no_kanban;
                            $flatRow["stop_trouble_mesin_{$slotKey}_{$dayStr}"] = $stop_trouble_mesin;
                            $flatRow["stop_trouble_jig_{$slotKey}_{$dayStr}"] = $stop_trouble_jig;
                            $flatRow["stop_quality_problem_{$slotKey}_{$dayStr}"] = $stop_quality_problem;
                            $flatRow["stop_trial_eng_{$slotKey}_{$dayStr}"] = $stop_trial_eng;
                            $flatRow["stop_improve_{$slotKey}_{$dayStr}"] = $stop_improve;
                            $flatRow["stop_other_{$slotKey}_{$dayStr}"] = $stop_other;
                            $flatRow["stop_terencana_{$slotKey}_{$dayStr}"] = $stop_terencana;
                        }
                    }
                    
                    $finalReturn[] = $flatRow;
                }
            }

        } catch (PDOException $e) {
            // Sebaiknya catat error ini ke log
            error_log("Database Error in getListMatnrPrd2: " . $e->getMessage());
            return []; // Kembalikan array kosong jika terjadi error
        } finally {
            $conn = null;
        }

        return $finalReturn;
    }
    public function getListMatnrPrd2Model($date_from, $days, $line_id, $mtart)
    {
        // --- 1. Inisialisasi ---
        
        // Dapatkan jumlah hari yang benar berdasarkan $date_from
        $year = substr($date_from, 0, 4);
        $month = substr($date_from, 4, 2);
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int)$month, (int)$year);

        // Buat slot jam (06-07, 07-08, ..., 05-06)
        // $timeSlots adalah [key_jam => 'label_slot'] cth: ['06' => '06_07']
        $timeSlots = [];
        for ($i = 6; $i < 30; $i++) {
            $startHour = str_pad($i % 24, 2, '0', STR_PAD_LEFT);
            $endHour = str_pad(($i + 1) % 24, 2, '0', STR_PAD_LEFT);
            $timeSlots[$startHour] = "{$startHour}_{$endHour}";
        }

        // --- 2. Persiapan Query (Aman & Efisien) ---
        $conn = null;
        $finalReturn = [];
        
        try {
            $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Siapkan filter WHERE dan parameter PDO untuk keamanan
            $sqlWhereQty = "";
            $sqlWhereNg = "";
            // $sqlParams = [':date_from' => $date_from];

            if (!empty($line_id)) {
                $sqlWhereQty .= " AND a.line_id = '".$line_id."'";
                $sqlWhereNg .= " AND a.line_id = '".$line_id."'";
                // $sqlParams[':line_id'] = $line_id;
            }
            if (!empty($mtart)) {
                $sqlWhereQty .= " AND b.mtart = '".$mtart."'";
                $sqlWhereNg .= " AND b.mtart = '".$mtart."'";
                // $sqlParams[':mtart'] = $mtart;
            }

            // --- QUERY 1: Ambil semua data QTY dan NG per jam dalam satu kali jalan ---
            // Kita gabungkan data dari t_prd_ib (qty) dan t_prd_ng (ng)
            $sqlData = "
                SELECT 
                    line_id, 
                    mtart, 
                    data_day, 
                    data_hour, 
                    SUM(total_qty) as total_qty, 
                    SUM(total_ng) as total_ng,
                    SUM(total_interval) as calculated_interval
                FROM (
                    
                    -- ---- START BAGIAN t_prd_ib (YANG DIPERBAIKI) ----
                    -- Langkah 2: Agregasi (GROUP BY) data yang sudah punya interval
                    SELECT
                        line_id,
                        mtart,
                        TO_CHAR(crt_dt, 'DD') AS data_day,
                        TO_CHAR(crt_dt, 'HH24') AS data_hour,
                        SUM(menge) AS total_qty,
                        0 AS total_ng,
                        SUM(calculated_interval) AS total_interval
                    FROM (
                        -- Langkah 1: Hitung interval untuk SETIAP baris (TANPA GROUP BY)
                        SELECT
                            a.line_id, 
                            b.mtart,
                            a.crt_dt, -- Diperlukan untuk GROUP BY di langkah 2
                            a.str_dt, -- Diperlukan untuk kalkulasi
                            a.menge,
                            EXTRACT(EPOCH FROM (
                                a.str_dt - COALESCE(
                                    LAG(a.str_dt) OVER (
                                        PARTITION BY a.line_id, b.mtart 
                                        ORDER BY a.crt_dt asc
                                    ), 
                                    a.crt_dt
                                )
                            )) / 60 AS calculated_interval
                        FROM body.t_prd_ib a
                        LEFT JOIN body.m_mara b ON b.matnr = a.matnr
                        WHERE TO_CHAR(a.crt_dt, 'YYYYMM') = '".$date_from."' $sqlWhereQty
                    ) AS raw_ib_data
                    GROUP BY line_id, mtart, TO_CHAR(crt_dt, 'DD'), TO_CHAR(crt_dt, 'HH24')
                    -- ---- AKHIR BAGIAN t_prd_ib ----

                    UNION ALL
                    
                    -- ---- START BAGIAN t_prd_ng (TETAP SAMA) ----
                    SELECT
                        a.line_id, b.mtart,
                        TO_CHAR(a.str_dt, 'DD') AS data_day,
                        TO_CHAR(a.str_dt, 'HH24') AS data_hour,
                        0 AS total_qty,
                        SUM(a.menge) AS total_ng,
                        0 as total_interval -- Ganti nama agar konsisten
                    FROM body.t_prd_ng a
                    LEFT JOIN body.m_mara b ON b.matnr = a.matnr
                    WHERE TO_CHAR(a.str_dt, 'YYYYMM') = '".$date_from."' $sqlWhereNg
                    GROUP BY a.line_id, b.mtart, TO_CHAR(a.str_dt, 'DD'), TO_CHAR(a.str_dt, 'HH24')
                    -- ---- AKHIR BAGIAN t_prd_ng ----

                ) AS combined_data
                GROUP BY line_id, mtart, data_day, data_hour
            ";
            
            $stmtData = $conn->prepare($sqlData);
            $stmtData->execute();

            // Proses data mentah ke dalam struktur yang mudah diakses
            // Format: $resultStructure[line_id][matnr][day][slot_label] = ['qty' => X, 'ng' => Y]
            $resultStructure = [];
            $linesAndMats = []; // Untuk melacak kombinasi unik line/matnr
            
            while ($row = $stmtData->fetch(PDO::FETCH_ASSOC)) {
                $line = $row['line_id'];
                $mat = $row['mtart'];
                $day = $row['data_day'];  // '01', '02'
                $hour = $row['data_hour']; // '06', '07'

                // Catat kombinasi unik
                $linesAndMats[$line][$mat] = true; 

                // Hanya proses jam yang kita pedulikan (06:00 - 05:59)
                if (isset($timeSlots[$hour])) {
                    $slotKey = $timeSlots[$hour]; // '06_07'
                    $resultStructure[$line][$mat][$day][$slotKey] = [
                        'qty' => (float)$row['total_qty'],
                        'ng' => (float)$row['total_ng'],
                        'interval' => (float)$row['calculated_interval']
                    ];
                }
            }
            $stmtData = null;

            // --- QUERY TAMBAHAN: Ambil jumlah stop berdasarkan kategori ---
            $sqlStop = "
                SELECT
                    a.line_id,
                    c.mtart,
                    TO_CHAR(a.str_dt, 'DD') AS data_day,
                    TO_CHAR(a.str_dt, 'HH24') AS data_hour,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%BRIEFING%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_briefing,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%CEK MESIN%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_cek_mesin,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%5 S%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_5s,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%DANDORY%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_dandory,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%CEK QA%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_cek_qa,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%NO MATERIAL%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_no_material,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%NO KANBAN%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_no_kanban,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%TROUBLE MESIN%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_trouble_mesin,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%TROUBLE JIG%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_trouble_jig,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%QUALITY PROBLEM%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_quality_problem,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%TRIAL ENG%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_trial_eng,
                    SUM(CASE WHEN UPPER(b.name1) LIKE '%IMPROVE%' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_improve,
                    SUM(CASE WHEN
                    NOT (
                        UPPER(b.name1) LIKE '%BRIEFING%' OR
                        UPPER(b.name1) LIKE '%CEK MESIN%' OR
                        UPPER(b.name1) LIKE '%5 S%' OR
                        UPPER(b.name1) LIKE '%DANDORY%' OR
                        UPPER(b.name1) LIKE '%CEK QA%' OR
                        UPPER(b.name1) LIKE '%NO MATERIAL%' OR
                        UPPER(b.name1) LIKE '%NO KANBAN%' OR
                        UPPER(b.name1) LIKE '%TROUBLE MESIN%' OR
                        UPPER(b.name1) LIKE '%TROUBLE JIG%' OR
                        UPPER(b.name1) LIKE '%QUALITY PROBLEM%' OR
                        UPPER(b.name1) LIKE '%TRIAL ENG%' OR
                        UPPER(b.name1) LIKE '%IMPROVE%' OR
                        b.type2 = 'P'
                    )
                THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_other,
                    SUM(CASE WHEN b.type2 = 'P' THEN EXTRACT(EPOCH FROM (a.end_dt - a.str_dt)) / 60 ELSE 0 END) AS stop_terencana
                FROM body.t_prd_stop a
                LEFT JOIN body.m_prd_stop_reason_action b ON b.srna_id = a.srna_id
                left join body.m_mara c on c.matnr = a.matnr
                WHERE TO_CHAR(a.prd_dt, 'YYYYMM') = '".$date_from."' AND a.line_id = '".$line_id."' AND c.mtart = '".$mtart."'
                GROUP BY a.line_id, c.mtart, TO_CHAR(a.str_dt, 'DD'), TO_CHAR(a.str_dt, 'HH24')
            ";

            $stmtStop = $conn->prepare($sqlStop);
            $stmtStop->execute();

            $stopData = [];
            while ($row = $stmtStop->fetch(PDO::FETCH_ASSOC)) {
                $line = $row['line_id'];
                $mat = $row['mtart'];
                $day = $row['data_day'];
                $hour = $row['data_hour'];

                if (isset($timeSlots[$hour])) {
                    $slotKey = $timeSlots[$hour];
                    // Hapus kolom yang tidak perlu sebelum disimpan
                    unset($row['line_id'], $row['mtart'], $row['data_day'], $row['data_hour']);
                    $stopData[$line][$mat][$day][$slotKey] = $row;
                }
            }
            $stmtStop = null;


            // --- QUERY TAMBAHAN: Ambil cctime dari m_mara ---
            $allMatnrs = [];
            foreach ($linesAndMats as $line => $mats) {
                $allMatnrs = array_merge($allMatnrs, array_keys($mats));
            }
            $allMatnrs = array_unique($allMatnrs);

            $cctimes = [];
            if (!empty($allMatnrs)) {
                $matnrPlaceholders = implode(',', array_fill(0, count($allMatnrs), '?'));
                $sqlCctime = "SELECT mtart, avg(cctime) as cctime FROM body.m_mara WHERE mtart IN ($matnrPlaceholders) group by mtart";
                $stmtCctime = $conn->prepare($sqlCctime);
                $stmtCctime->execute(array_values($allMatnrs));
                while ($row = $stmtCctime->fetch(PDO::FETCH_ASSOC)) {
                    $cctimes[$row['mtart']] = (float)$row['cctime'];
                }
                $stmtCctime = null;
            }

            // --- QUERY 2: Ambil total qty bulanan dari tabel summary (sesuai query asli) ---
            $sqlTotal = "
                SELECT a.line_id, b.mtart, SUM(a.menge) AS total_qty_month
                FROM body.t_prd_ib_sum a
                left join body.m_mara b on b.matnr = a.matnr
                WHERE TO_CHAR(a.prd_dt, 'YYYYMM') = '".$date_from."' $sqlWhereQty
                GROUP BY a.line_id, b.mtart
            ";
            
            $stmtTotal = $conn->prepare($sqlTotal);
            $stmtTotal->execute();

            $totals = [];
            while ($row = $stmtTotal->fetch(PDO::FETCH_ASSOC)) {
                $totals[$row['line_id']][$row['mtart']] = (float)$row['total_qty_month'];
            }
            $stmtTotal = null;


            // --- 3. Proses Pivot di PHP (Finalisasi) ---
            // Ubah $resultStructure menjadi array 'flat' yang diinginkan
            
            foreach ($linesAndMats as $line => $mats) {
                foreach ($mats as $mat => $true) {
                    
                    // Siapkan baris dasar
                    $flatRow = [
                        'line_id' => $line,
                        'matnr' => $mat,
                        'cctime' => $cctimes[$mat] ?? 0,
                        'prd_dt' => $date_from,
                        'total_qty' => $totals[$line][$mat] ?? 0
                    ];

                    // Loop untuk membuat semua 1400+ kolom (qty & ng)
                    for ($d = 1; $d <= $daysInMonth; $d++) {
                        $dayStr = str_pad($d, 2, '0', STR_PAD_LEFT); // '01', '02', ...
                        
                        foreach ($timeSlots as $hourKey => $slotKey) { // '06' => '06_07'
                            $aliasQty = "qty_{$slotKey}_{$dayStr}";
                            $aliasNg = "ng_{$slotKey}_{$dayStr}";
                            $aliasInterval = "interval_{$slotKey}_{$dayStr}";

                            // Ambil data dari struktur, default ke 0 jika tidak ada
                            $qty = $resultStructure[$line][$mat][$dayStr][$slotKey]['qty'] ?? 0;
                            $ng = $resultStructure[$line][$mat][$dayStr][$slotKey]['ng'] ?? 0;
                            $interval = $resultStructure[$line][$mat][$dayStr][$slotKey]['interval'] ?? 0;

                            $flatRow[$aliasQty] = $qty;
                            $flatRow[$aliasNg] = $ng;
                            $flatRow[$aliasInterval] = $interval;

                            // Tambahkan data stop ke baris, default ke 0 jika tidak ada
                            $stop_briefing = $stopData[$line][$mat][$dayStr][$slotKey]['stop_briefing'] ?? 0;
                            $stop_cek_mesin = $stopData[$line][$mat][$dayStr][$slotKey]['stop_cek_mesin'] ?? 0;
                            $stop_5s = $stopData[$line][$mat][$dayStr][$slotKey]['stop_5s'] ?? 0;
                            $stop_dandory = $stopData[$line][$mat][$dayStr][$slotKey]['stop_dandory'] ?? 0;
                            $stop_cek_qa = $stopData[$line][$mat][$dayStr][$slotKey]['stop_cek_qa'] ?? 0;
                            $stop_no_material = $stopData[$line][$mat][$dayStr][$slotKey]['stop_no_material'] ?? 0;
                            $stop_no_kanban = $stopData[$line][$mat][$dayStr][$slotKey]['stop_no_kanban'] ?? 0;
                            $stop_trouble_mesin = $stopData[$line][$mat][$dayStr][$slotKey]['stop_trouble_mesin'] ?? 0;
                            $stop_trouble_jig = $stopData[$line][$mat][$dayStr][$slotKey]['stop_trouble_jig'] ?? 0;
                            $stop_quality_problem = $stopData[$line][$mat][$dayStr][$slotKey]['stop_quality_problem'] ?? 0;
                            $stop_trial_eng = $stopData[$line][$mat][$dayStr][$slotKey]['stop_trial_eng'] ?? 0;
                            $stop_improve = $stopData[$line][$mat][$dayStr][$slotKey]['stop_improve'] ?? 0;
                            $stop_other = $stopData[$line][$mat][$dayStr][$slotKey]['stop_other'] ?? 0;
                            $stop_terencana = $stopData[$line][$mat][$dayStr][$slotKey]['stop_terencana'] ?? 0;

                            // Buat alias untuk setiap kategori stop
                            $flatRow["stop_briefing_{$slotKey}_{$dayStr}"] = $stop_briefing;
                            $flatRow["stop_cek_mesin_{$slotKey}_{$dayStr}"] = $stop_cek_mesin;
                            $flatRow["stop_5s_{$slotKey}_{$dayStr}"] = $stop_5s;
                            $flatRow["stop_dandory_{$slotKey}_{$dayStr}"] = $stop_dandory;
                            $flatRow["stop_cek_qa_{$slotKey}_{$dayStr}"] = $stop_cek_qa;
                            $flatRow["stop_no_material_{$slotKey}_{$dayStr}"] = $stop_no_material;
                            $flatRow["stop_no_kanban_{$slotKey}_{$dayStr}"] = $stop_no_kanban;
                            $flatRow["stop_trouble_mesin_{$slotKey}_{$dayStr}"] = $stop_trouble_mesin;
                            $flatRow["stop_trouble_jig_{$slotKey}_{$dayStr}"] = $stop_trouble_jig;
                            $flatRow["stop_quality_problem_{$slotKey}_{$dayStr}"] = $stop_quality_problem;
                            $flatRow["stop_trial_eng_{$slotKey}_{$dayStr}"] = $stop_trial_eng;
                            $flatRow["stop_improve_{$slotKey}_{$dayStr}"] = $stop_improve;
                            $flatRow["stop_other_{$slotKey}_{$dayStr}"] = $stop_other;
                            $flatRow["stop_terencana_{$slotKey}_{$dayStr}"] = $stop_terencana;
                        }
                    }
                    
                    $finalReturn[] = $flatRow;
                }
            }
        } catch (PDOException $e) {
            error_log("Database Error in getListMatnrPrd2: " . $e->getMessage());
            return []; // Kembalikan array kosong jika terjadi error
        } finally {
            $conn = null;
        }
        return $finalReturn;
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
            $sql .= " AND b.backno in ('".implode("','",explode(",",$backno))."')";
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
}