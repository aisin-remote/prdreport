<?php
if ($action == "api_dashboard_tag") {
    $return = array();
    $mach = $_GET["mach"];
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select * from tag.t_abnormal
    where status in ('N', 'P', 'P1') and plant = '$mach' --and to_char(abnormal_dt, 'YYYY') = to_char(current_timestamp, 'YYYY') ";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $return["maps"][] = $row;
        }
    }

    $sql1 = "select (select count(a.docno) as temuan from tag.t_abnormal a where tag IN ('merah', 'biru') and to_char(a.abnormal_dt, 'YYYY-MM') = to_char(x.abnormal_dt, 'YYYY-MM')), 
    (select count(b.docno) as finish from tag.t_abnormal b where tag IN ('merah', 'biru') and status = 'C' and to_char(b.abnormal_dt, 'YYYY-MM') = to_char(x.abnormal_dt, 'YYYY-MM')),
    (select count(c.docno) as progress from tag.t_abnormal c where tag IN ('merah', 'biru') and status IN ('P','P1') and to_char(c.abnormal_dt, 'YYYY-MM') = to_char(x.abnormal_dt, 'YYYY-MM')),
    (select count(d.docno) as delay from tag.t_abnormal d where tag IN ('merah', 'biru') and current_timestamp > plan_dt and status IN ('P','P1') and to_char(d.abnormal_dt, 'YYYY-MM') = to_char(x.abnormal_dt, 'YYYY-MM')),
    to_char(x.abnormal_dt, 'MM-YYYY') as date
    from tag.t_abnormal x
    where plant = '$mach' --and to_char(x.abnormal_dt, 'YYYY') = to_char(current_timestamp, 'YYYY')
    group by 1,2,3,4,5
    order by date asc";
    $stmt1 = $conn->prepare($sql1);
    if ($stmt1->execute()) {
        while ($row = $stmt1->fetch(PDO::FETCH_ASSOC)) {
            $return["charts"][] = $row;
        }
    }

    $sql = null;
    $sql1 = null;
    $stmt = null;
    $stmt1 = null;

    echo json_encode($return);
}
if ($action == "api_dashboard_tv") {
    $plant = new Plants();
    $return = array();
    $mach = $_GET["mach"];
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select * from tag.t_abnormal
    where status in ('N', 'P', 'P1') and plant = '$mach' ";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $return["maps"][] = $row;
        }
    }

    $sql1 = "select (select count(a.docno) as temuan from tag.t_abnormal a where tag IN ('merah', 'biru') and to_char(a.abnormal_dt, 'YYYY-MM') = to_char(x.abnormal_dt, 'YYYY-MM')), 
    (select count(b.docno) as finish from tag.t_abnormal b where tag IN ('merah', 'biru') and status = 'C' and to_char(b.abnormal_dt, 'YYYY-MM') = to_char(x.abnormal_dt, 'YYYY-MM')),
    (select count(c.docno) as progress from tag.t_abnormal c where tag IN ('merah', 'biru') and status IN ('P','P1') and to_char(c.abnormal_dt, 'YYYY-MM') = to_char(x.abnormal_dt, 'YYYY-MM')),
    (select count(d.docno) as delay from tag.t_abnormal d where tag IN ('merah', 'biru') and current_timestamp > plan_dt and status IN ('P','P1') and to_char(d.abnormal_dt, 'YYYY-MM') = to_char(x.abnormal_dt, 'YYYY-MM')),
    to_char(x.abnormal_dt, 'MM-YYYY') as date
    from tag.t_abnormal x
    where plant = '$mach' --and to_char(x.abnormal_dt, 'YYYY') = to_char(current_timestamp, 'YYYY')
    group by 1,2,3,4,5
    order by date asc";
    $stmt1 = $conn->prepare($sql1);
    if ($stmt1->execute()) {
        while ($row = $stmt1->fetch(PDO::FETCH_ASSOC)) {
            $return["charts"][] = $row;
        }
    }

    $sql = null;
    $sql1 = null;
    $stmt = null;
    $stmt1 = null;

    $data["plant"] = $plant->getList();
    require(TEMPLATE_PATH . "/t_home_tv.php");
}
?>