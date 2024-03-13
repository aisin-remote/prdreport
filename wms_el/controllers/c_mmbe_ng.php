<?php

if ($action == "mmbe_ng") {
  $template["group"] = "Report";
  $template["menu"] = "Report Stock (NG)";
  $class = new Stock();
  $cPlant = new Plant();
  $cSloc = new StoreLocation();
  $cMara = new Material();

  $data["plants"] = $cPlant->getList();
  $data["lgorts"] = $cSloc->getList($data["plants"][0]["werks"]);
  $data["materials"] = $cMara->getList();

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
  $type = 'BYP';
//  if (isset($_GET["type"])) {
//    $type = $_GET["type"];
//  }
  $matkl = null;
  if (isset($_GET["matkl"])) {
    $matkl = $_GET["matkl"];
  }
  $data["mtarts"] = $cMara->getType([$type]);
  $data["matkls"] = $cMara->getGroup();
  $data["list"] = $class->getList($matnr, $werks, $lgort, $type, $matkl, "NG");
  require( TEMPLATE_PATH . "/t_mmbe.php" );
}
?>