<?php

if ($action == "mb5b") {
  $template["group"] = "Report";
  $template["menu"] = "Stock at Posting Date";
  $class = new Stock();
  $cPlant = new Plant();
  $cSloc = new StoreLocation();
  $cMara = new Material();
  // if (isset($_GET["check"])) {
  // $date_from = $_REQUEST["date_from"];
  // $date_between = date("Y-m-d", strtotime($date_from . " +1 day"));
  // $date_to = $_REQUEST["date_to"];
  // $matnr = $_REQUEST["matnr"];
  // $werks = $_REQUEST["werks"];
  // $lgort = $_REQUEST["lgort"];
  // $strtime_from = strtotime($date_from);
  // $strtime_to = strtotime($date_to);
  // $qty_open = 0;
  // $qty_close = 0;
  // $qty_plus = 0;
  // $qty_min = 0;
  // if ($strtime_from > $strtime_to) {
  //   header("Location: ?action=" . $action . "&error=[Date From] lebih besar dari [Date To]");
  // }
  // if ($date_from == $date_to) {
  //   //jika tanggal yang sama
  //   $open_stock = $mDoc->getList('1990-01-01', $date_from, $matnr, $werks, $lgort);
  //   //mulai kalkulasi stock
  //   if (!empty($open_stock)) {
  //     foreach ($open_stock as $ops) {
  //       if ($ops["shkzg"] == "D" && empty($ops["xblnr"])) {
  //         $qty_open -= $ops["menge"];
  //       } else if ($ops["shkzg"] == "C" && empty($ops["xblnr"])) {
  //         $qty_open += $ops["menge"];
  //       }
  //     }
  //   }
  //   $qty_close = $qty_open;
  // } else {
  //   $open_stock = $mDoc->getList('1990-01-01', $date_from, $matnr, $werks, $lgort);
  //   //mulai kalkulasi stock
  //   if (!empty($open_stock)) {
  //     foreach ($open_stock as $ops) {
  //       if ($ops["shkzg"] == "D") {
  //         $qty_open -= floatval($ops["menge"]);
  //       } else if ($ops["shkzg"] == "C") {
  //         $qty_open += floatval($ops["menge"]);
  //       }
  //     }
  //   }
  //   $moving_stock = $mDoc->getList($date_between, $date_to, $matnr, $werks, $lgort);
  //   //mulai kalkulasi stock
  //   if (!empty($moving_stock)) {
  //     foreach ($moving_stock as $mov) {
  //       if ($mov["shkzg"] == "D") {
  //         $qty_min += floatval($mov["menge"]);
  //       } else if ($mov["shkzg"] == "C") {
  //         $qty_plus += floatval($mov["menge"]);
  //       }
  //     }
  //   }

  //   $qty_close = $qty_open + $qty_plus - $qty_min;
  $data["plants"] = $cPlant->getList();
  $data["lgorts"] = $cSloc->getList($data["plants"][0]["werks"]);
  $data["materials"] = $cMara->getList();

  $date = date('Y-m-d');
  if (isset($_GET["date"])) {
    $date = $_GET["date"];
  }
  $matnr = null;
  if (isset($_GET["matnr"])) {
    $matnr = $_GET["matnr"];
  }
  $werks = null;
  if (isset($_GET["werks"])) {
    $werks = $_GET["werks"];
    $data["lgorts"] = $cSloc->getList($werks);
  }
  $lgort = null;
  if (isset($_GET["lgort"])) {
    $lgort = $_GET["lgort"];
  }
  $type = null;
  if (isset($_GET["type"])) {
    $type = $_GET["type"];
  }
  $matkl = null;
  if (isset($_GET["matkl"])) {
    $matkl = $_GET["matkl"];
  }
  $hour = null;
  if (isset($_GET["hour"])) {
    $hour = $_GET["hour"];
  }
  $data["mtarts"] = $cMara->getType();
  $data["matkls"] = $cMara->getGroup();
  $data["list"] = $class->getList2($date, $matnr, $werks, $lgort, $type, $matkl, null, $hour);
  require(TEMPLATE_PATH . "/t_mb5b_2.php");
  // } else {
  //   $mat_list = $cMat->getList();
  //   $mtart_list = $cMat->getType();
  //   $matkl_list = $cMat->getGroup();
  //   $loc_list = $cLoc->getList();
  //   $pln_list = $cPln->getList();
  //   require( TEMPLATE_PATH . "/t_mb5b_1.php" );
  // }
}
?>