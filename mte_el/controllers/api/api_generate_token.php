<?php

if ($action == "api_generate_token") {
  $userid = $_REQUEST["userid"];
  $class = new User();
  $save = [];
  if (!empty($userid)) {
    $save = $class->generateToken($userid);
  } else {
    $save["status"] = false;
    $save["message"] = "Required Parameter Empty";
  }
  echo json_encode($save);
}
?>