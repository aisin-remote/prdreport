<?php

set_time_limit(0);

include ( dirname(__FILE__, 3) . "/db.php");
include ( dirname(__FILE__, 2) . "/config.php");
include ( dirname(__FILE__, 2) . "/classes/Whatsapp.php");
$conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);

$whatsapp = new Whatsapp();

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

$sql = "select b.desc1,count(a.*) as total,
count(case when a.status = 'N' then docno end) as total_new,
count(case when a.status = 'P' then docno end) as total_progress,
count(case when a.status = 'R' then docno end) as total_recv,
count(case when a.status = 'D' then docno end) as total_delay,
count(case when a.status = 'C' then docno end) as total_close,
count(case when a.status = 'F' then docno end) as total_finish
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
  $message .= str_replace(["{{WORKSITE}}","{{QTY_TOT}}","{{QTY_C}}","{{QTY_P}}","{{QTY_N}}","{{QTY_D}}","{{DATE}}", "{{QTY_N1}}"], 
[$tag["desc1"],number_format($tag["total"]),number_format($tag["total_finish"] + $tag["total_close"]),number_format($tag["total_progress"])
        ,number_format($tag["total_recv"]),number_format($tag["total_delay"]),$date,number_format($tag["total_new"])], $template) . "\n";
}

if (!empty($list_tag)) {
  $send = $whatsapp->sendViaRuangWA($nomor, $message);
} else {
  echo "No outstanding today";
}
?>