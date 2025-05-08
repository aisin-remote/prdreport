<?php
set_time_limit(0);
include ( dirname(__FILE__, 3) . "/db.php");
include ( dirname(__FILE__, 2) . "/config.php");
include ( dirname(__FILE__, 2) . "/classes/Whatsapp.php");

$conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
$whatsapp = new Whatsapp();

$date_from = date('Ym01');
$date_to = date('Ymd');
$last = date("d", strtotime("first day of this month"));
$now = date("d", strtotime("now"));
$month = date('F Y');
$dates = $last . " - " . $now . " " . $month;

$sql = "SELECT * FROM tag.m_whatsapp WHERE type1 = 'WEEKLY'";
$stmt = $conn->prepare($sql);
$nomor = "";
$template = "";

setlocale(LC_ALL, 'id_ID.UTF-8');
$hariIni = new DateTime();
$date = strftime('%d %B %Y', $hariIni->getTimestamp());

try {
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $nomor = $row["nomor"];
        $template = $row["template"];
    }
} catch (Exception $ex) {
    echo $ex->getMessage() . "\n";
}

$sql = "select b.desc1, 
count(case when to_char(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' and a.status in ('N','P','R','F','C') then a.docno end) as total, 
count(case when to_char(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' and a.tag = 'biru' and a.status in ('N','P','R','F','C') then a.docno end) as total_biru, 
count(case when to_char(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' and a.tag = 'biru' and a.status = 'P' then a.docno end) as total_pbiru, 
count(case when to_char(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' and a.tag = 'biru' and a.status IN ('R','N') then a.docno end) as total_rbiru, 
count(case when to_char(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' and a.tag = 'biru' and a.status = 'D' then a.docno end) as total_dbiru, 
count(case when to_char(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' and a.tag = 'merah' and a.status in ('N','P','R','F','C') then a.docno end) as total_merah, 
count(case when to_char(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' and a.tag = 'merah' and a.status = 'P' then a.docno end) as total_pmerah, 
count(case when to_char(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' and a.tag = 'merah' and a.status IN ('R','N') then a.docno end) as total_rmerah, 
count(case when to_char(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' and a.tag = 'merah' and a.status = 'D' then a.docno end) as total_dmerah 
FROM tag.t_abnormal a left join tag.m_plant b on b.plant_id = a.plant group by b.desc1";

$message = "";
$list_tag = array();
$stmt = $conn->prepare($sql);

try {
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $list_tag[] = $row;
    }
} catch (Exception $ex) {
    echo $ex->getMessage() . "\n";
}

foreach ($list_tag as $tag) {
    $message .= str_replace(
        ["{{DATE}}","{{WORKSITE}}","{{TOTAL}}","{{TOTAL_BIRU}}","{{TOTAL_PBIRU}}","{{TOTAL_RBIRU}}","{{TOTAL_DBIRU}}","{{TOTAL_MERAH}}","{{TOTAL_PMERAH}}","{{TOTAL_RMERAH}}","{{TOTAL_DMERAH}}"], 
        [strtoupper($dates),$tag["desc1"],number_format($tag["total"]),number_format($tag["total_biru"]),number_format($tag["total_pbiru"]),number_format($tag["total_rbiru"]),number_format($tag["total_dbiru"]),
                number_format($tag["total_merah"]),number_format($tag["total_pmerah"]),number_format($tag["total_rmerah"]),number_format($tag["total_dmerah"])], 
        $template) . "\n";
}

if (!empty($list_tag)) {
    $send = $whatsapp->sendViaRuangWA($nomor, $message);
} else {
    echo "No outstanding today";
}
?>