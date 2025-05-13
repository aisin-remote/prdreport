<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
include ( dirname(__FILE__, 3) . "/db.php");
include ( dirname(__FILE__, 2) . "/config.php");

$hist_dt = date("Y-m-d");
$myFile = dirname(__FILE__) . "/job_mchb_hist_log.txt";
$conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
$sql = "INSERT INTO wms.t_mchb_hist SELECT current_timestamp as hist_dt, * FROM wms.t_mchb ON CONFLICT DO NOTHING";
$message = "DO NOTHING";
try {
  $stmt = $conn->prepare($sql);
  $stmt->execute();
  $row_count = $stmt->rowCount();
  $message = "Process done, $row_count data was processed";
} catch (Exception $ex) {
  $message = $ex->getMessage();
}
$fh = fopen($myFile, 'a');
fwrite($fh, $hist_dt . " - " . $message . PHP_EOL);
fclose($fh);
echo $message;
?>