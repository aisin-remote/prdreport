<?php

set_time_limit(0);

include ( dirname(__FILE__, 3) . "/db.php");
include ( dirname(__FILE__, 2) . "/config.php");
include ( dirname(__FILE__, 2) . "/classes/Whatsapp.php");
$conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);

$whatsapp = new Whatsapp();

$date_from = date('Ym01');
$date_to = date('Ymt');
$month = date('F Y');

$sql = "SELECT * FROM tag.m_whatsapp WHERE type1 = 'MONTHLY'";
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
count(case when to_char(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' and a.tag = 'merah' and a.status in ('N','P','R','F','C') then a.docno end) as total_merah,
count(case when to_char(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' and a.tag = 'biru' and a.status = 'D' then a.docno end) as delay_biru,
count(case when to_char(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' and a.tag = 'merah' and a.status = 'D' then a.docno end) as delay_merah
FROM tag.t_abnormal a
left join tag.m_plant b on b.plant_id = a.plant
group by b.desc1";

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
  $message .= str_replace(["{{MONTH}}","{{WORKSITE}}","{{TOTAL}}","{{TOTAL_BIRU}}","{{DELAY_BIRU}}","{{TOTAL_MERAH}}","{{DELAY_MERAH}}"], 
[strtoupper($month),$tag["desc1"],number_format($tag["total"]),number_format($tag["total_biru"]),
          number_format($tag["delay_biru"]),number_format($tag["total_merah"]),number_format($tag["delay_merah"])], $template) . "\n";
}

if (!empty($list_tag)) {
  $send = $whatsapp->sendViaRuangWA($nomor, $message);
} else {
  echo "No outstanding today";
}
?>