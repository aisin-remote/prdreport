<?php

set_time_limit(0);
include ("../../db.php");
include ("../config.php");
include ("../classes/SparePart.php");

$class = new SparePart();
$myFile = dirname(__FILE__) . "/sync_master_sato_log.txt";
$stock_sato = $class->getStockSato($_SESSION[LOGIN_SESSION]);
if (!empty($stock_sato)) {
  $i = 0;
  foreach ($stock_sato as $row) {
    $param_ins = [];
    $param_ins["part_id"] = $row["id_item"];
    $param_ins["name1"] = $row["part_name"];
    $param_ins["vendor"] = $row["maker"];
    $param_ins["type1"] = $row["part_type"];
    $param_ins["meins"] = "PCS";
    $param_ins["dash"] = "";
    $param_ins["price"] = $row["Price_per_Pcs"];
    $save = [];
    if ($class->isExist($row["id_item"]) > 0) {
      $save = $class->update($param_ins);
    } else {
      $save = $class->insert($param_ins);
    }
    $fh = fopen($myFile, 'a');
    fwrite($fh, $save["message"] . "\n");
    fclose($fh);
    $i++;
  }
  $message = "Process done $i part processed from SATO";
  echo $message;
}
?>