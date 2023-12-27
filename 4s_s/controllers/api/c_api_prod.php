<?php
if ($action == "api_approve") {
  $tag = new Tag();
  $param = $_POST;
  $approve = $tag->approve($param);
  echo json_encode($approve);
}
if ($action == "api_get_loc") {
  $mach = new Mach();
  $param = $_GET;
  $data = $mach->getLoc($param["plant"], $param["line"]);
  echo json_encode($data);
}
?>