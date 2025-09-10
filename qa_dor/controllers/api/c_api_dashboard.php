<?php
if ($action == "api_dashboard") {
    if (!empty($_REQUEST["month"])) {
        $month = $_REQUEST["month"];
        $year = $_REQUEST["year"];
        $tanggal = $year . "-" . str_pad($month,2,'0',STR_PAD_LEFT);
        $query = "to_char(prd_dt, 'YYYY-MM') = '$tanggal'";
    } else {
        $query = "to_char(prd_dt, 'YYYYMM') = to_char(current_timestamp, 'YYYYMM')";
    }
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.partno, b.name1, to_char(a.prd_dt, 'YYYYMM') as prd_month,  
    avg(coalesce(a.accur,0)) as rasio    
    from qas.t_tmpl_h a    
    left join qas.m_tmpl_h b on b.partno = a.partno    
    where 1=1 and a.del <> 'X' and a.status = 'C' ";
    if (!empty($_REQUEST["month"])) {
        $month = $_REQUEST["month"];
        $year = $_REQUEST["year"];
        $tanggal = $year . "-" . str_pad($month,2,'0',STR_PAD_LEFT);
        $sql .= " and to_char(a.prd_dt, 'YYYY-MM') = '$tanggal'";
    } else {
        $sql .= " and to_char(a.prd_dt, 'YYYYMM') = to_char(current_timestamp, 'YYYYMM')";
    }
    $sql .= " group by a.partno, b.name1, to_char(a.prd_dt, 'YYYYMM')
    order by REPLACE(a.partno, '-', '') asc";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $return["data"][] = $row;
        }
    }

    $sql1 = "select a.partno, b.name1
    from qas.m_planning a
    left join qas.m_tmpl_h b on b.partno = a.partno
    where 1=1 ";
    if (!empty($_REQUEST["month"])) {
        $month = $_REQUEST["month"];
        $year = $_REQUEST["year"];
        $sql1 .= " and a.month = '$month' and a.year = '$year' ";
    } else {
        $sql1 .= " and a.month = to_char(current_timestamp, 'MM') and a.year = to_char(current_timestamp, 'YYYY') ";
    }
    $sql1 .= " order by REPLACE(a.partno, '-', '') asc";
    $stmt1 = $conn->prepare($sql1);
    if ($stmt1->execute()) {
        while ($row1 = $stmt1->fetch(PDO::FETCH_ASSOC)) {
            $return["head"][] = $row1;
        }
    }
    $return["sql"][0] = $sql;
    // $return["sql"][1] = $sql1;
    echo json_encode($return);
}
?>