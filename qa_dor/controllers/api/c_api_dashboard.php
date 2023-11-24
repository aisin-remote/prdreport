<?php
if ($action == "api_dashboard") {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.partno, b.name1, AVG(a.accur) as rasio, to_char(a.prd_dt, 'YYYYMM') as prd_month, a.doc_no 
    from qas.t_tmpl_h a
    left join qas.m_tmpl_h b on b.partno = a.partno
    where 1=1 ";
    if (!empty($_REQUEST["month"])) {
        $month = $_REQUEST["month"];
        $year = $_REQUEST["year"];
        $tanggal = $year . "-" . $month;
        $sql .= " and to_char(a.prd_dt, 'YYYY-MM') = '$tanggal'";
    } else {
        $sql .= " and to_char(a.prd_dt, 'YYYYMM') = to_char(current_timestamp, 'YYYYMM')";
    }
    $sql .= " group by 1,2,4,5";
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
    $stmt1 = $conn->prepare($sql1);
    if ($stmt1->execute()) {
        while ($row1 = $stmt1->fetch(PDO::FETCH_ASSOC)) {
            $return["head"][] = $row1;
        }
    }
    echo json_encode($return);
}
?>