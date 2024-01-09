<?php
ini_set("error_reporting", E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED & ~E_WARNING);

include "vendors/phpqrcode/qrlib.php";
$qr_data = $_REQUEST["data"];

QRcode::png($qr_data);
?>