<?php

if ($action == "api_get_material") {
  $type = $_REQUEST["type"];
  $matkl = $_REQUEST["matkl"];
  $class = new Material();
  $data = $class->getListByType($type, $matkl);
  echo json_encode($data);
}
?>