<?php

set_time_limit(0);

include ( dirname(__FILE__, 3) . "/db.php");
include ( dirname(__FILE__, 2) . "/config.php");
include ( dirname(__FILE__, 2) . "/classes/Whatsapp.php");
$conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);

$whatsapp = new Whatsapp();

$sql = "SELECT * FROM tag.m_whatsapp WHERE id = '1'";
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

$sql = "select count(*) as cnt FROM tag.t_abnormal
where to_char(abnormal_dt,'YYYYMMDD') < TO_CHAR(CURRENT_TIMESTAMP,'YYYYMMDD')
AND status = 'N'";

$count = 0;
$stmt = $conn->prepare($sql);
try {
  $stmt->execute();
  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $count = intval($row["cnt"]);
  }
} catch (Exception $ex) {
  echo $ex->getMessage() . "\n";
}

if ($count > 0) {
  $message = str_replace(["{{DATE}}", "{{QTY}}"], [$date, $count], $template);
  echo $message;
  $send = $whatsapp->sendViaRuangWA($nomor, $message);
} else {
  echo "No outstanding today";
}
?>