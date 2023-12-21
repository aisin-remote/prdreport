<?php
if ($action == "api_approve") {
  $tag = new Tag();
  $param = $_POST;
  $approve = $tag->approve($param);
  echo json_encode($approve);
}
?>