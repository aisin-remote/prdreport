<?php

set_time_limit(0);

include ( dirname(__FILE__, 3) . "/db.php");
include ( dirname(__FILE__, 2) . "/config.php");
include ( dirname(__FILE__, 2) . "/classes/Whatsapp.php");
$conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);

$whatsapp = new Whatsapp();

$sql = "SELECT * FROM tag.m_whatsapp WHERE type1 = 'DAILY'";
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

$sql = "select b.desc1,count(a.*) as cnt 
FROM tag.t_abnormal a
left join tag.m_plant b on b.plant_id = a.plant
where to_char(a.abnormal_dt,'YYYYMMDD') < TO_CHAR(CURRENT_TIMESTAMP,'YYYYMMDD')
AND a.status = 'N'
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
  $message .= str_replace(["{{WORKSITE}}","{{DATE}}", "{{QTY}}"], [$tag["desc1"],$date, number_format($tag["cnt"])], $template) . "\n";
}

if (!empty($list_tag)) {
  $send = $whatsapp->sendViaRuangWA($nomor, $message);
} else {
  echo "No outstanding today";
}
?>