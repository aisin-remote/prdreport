<?php

if ($action == "api_get_material") {
  $type = $_REQUEST["type"];
  $matkl = $_REQUEST["matkl"];
  $lgort = $_REQUEST["lgort"];
  $werks = $_REQUEST["werks"];
  $class = new Material();
  $data = $class->getListByType($type, $matkl, $werks, $lgort);
  echo json_encode($data);
}
?>