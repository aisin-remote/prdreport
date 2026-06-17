<?php
if ($action == "api_dashboard_tag") {
    $return = array();
    $mach = $_GET["mach"];
    $year = $_GET["year"];
    if (!$year) {
        $year = date("Y");
    }
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select * from tag.t_abnormal
    where status in ('R', 'P', 'F') and plant = '$mach' and to_char(abnormal_dt, 'YYYY') = '$year' ";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $return["maps"][] = $row;
        }
    }

    $sql1 = "select 
count(case when x.tag IN ('merah', 'biru') and x.plant = '$mach' and x.status IN ('R','P','F','C') then x.docno end) as temuan,
count(case when x.tag IN ('merah', 'biru') and x.plant = '$mach' and x.status = 'C' then x.docno end) as finish,
count(case when x.tag IN ('merah', 'biru') and x.plant = '$mach' and x.status IN ('P','F') then x.docno end) as progress,
count(case when x.tag IN ('merah', 'biru') and x.plant = '$mach' and current_timestamp > x.plan_dt and x.status IN ('P') then x.docno end) as delay,
count(case when x.tag = 'merah' and x.plant = '$mach' and x.status IN ('R','P','F','C') then x.docno end) as tot_merah,
count(case when x.tag = 'biru' and x.plant = '$mach' and x.status IN ('R','P','F','C') then x.docno end) as tot_biru,
count(case when x.tag IN ('biru','merah') and x.plant = '$mach' and x.status IN ('R','P','F') then x.docno end) as tot_balance,
    to_char(x.abnormal_dt, 'MM-YYYY') as date
    from tag.t_abnormal x
    where x.plant = '$mach' and to_char(x.abnormal_dt, 'YYYY') = '$year'
    group by to_char(x.abnormal_dt, 'MM-YYYY')
    order by date asc";
    $stmt1 = $conn->prepare($sql1);
    if ($stmt1->execute()) {
        while ($row = $stmt1->fetch(PDO::FETCH_ASSOC)) {
            $return["charts"][] = $row;
        }
    }

    $return["sql"] = $sql1;
    $sql = null;
    $sql1 = null;
    $stmt = null;
    $stmt1 = null;

    echo json_encode($return);
}
if ($action == "api_dashboard_tag_monthly") {
    $return = array();
    // $year = date('M');
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);

    $sql1 = "select 
    a.desc1,
    count(case when x.tag IN ('merah', 'biru') and x.status IN ('R','P','F','C') then x.docno end) as temuan,
    count(case when x.tag IN ('merah', 'biru') and x.status = 'C' then x.docno end) as finish,
    to_char(x.abnormal_dt, 'MM-YYYY') as date
    from tag.t_abnormal x
    left join tag.m_plant a on a.plant_id = x.plant
    where to_char(x.abnormal_dt, 'MM-YYYY') = to_char(current_timestamp, 'MM-YYYY')
    group by a.desc1,to_char(x.abnormal_dt, 'MM-YYYY')
    order by date asc";
    $stmt1 = $conn->prepare($sql1);
    if ($stmt1->execute()) {
        while ($row = $stmt1->fetch(PDO::FETCH_ASSOC)) {
            $return["charts"][] = $row;
        }
    }

    $return["sql"] = $sql1;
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
    where status in ('R', 'P', 'F') and plant = '$mach' ";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $return["maps"][] = $row;
        }
    }

    $sql1 = "select 
count(case when x.tag IN ('merah', 'biru') and x.plant = '$mach' and x.status IN ('R','P','F','C') then x.docno end) as temuan,
count(case when x.tag IN ('merah', 'biru') and x.plant = '$mach' and x.status = 'C' then x.docno end) as finish,
count(case when x.tag IN ('merah', 'biru') and x.plant = '$mach' and x.status IN ('P','F') then x.docno end) as progress,
count(case when x.tag IN ('merah', 'biru') and x.plant = '$mach' and current_timestamp > x.plan_dt and x.status IN ('P') then x.docno end) as delay,
count(case when x.tag = 'merah' and x.plant = '$mach' and x.status IN ('R','P','F','C') then x.docno end) as tot_merah,
count(case when x.tag = 'biru' and x.plant = '$mach' and x.status IN ('R','P','F','C') then x.docno end) as tot_biru,
count(case when x.tag IN ('biru','merah') and x.plant = '$mach' and x.status IN ('R','P','F') then x.docno end) as tot_balance,
    to_char(x.abnormal_dt, 'MM-YYYY') as date
    from tag.t_abnormal x
    where x.plant = '$mach' and to_char(x.abnormal_dt, 'YYYY') = to_char(current_timestamp, 'YYYY')
    group by to_char(x.abnormal_dt, 'MM-YYYY')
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

    $data["plant"] = $plant->getListA();
    require(TEMPLATE_PATH . "/t_home_tv.php");
}
?>