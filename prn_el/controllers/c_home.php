<?php

if ($action == "home") {
  $template["group"] = "Home";
  $template["menu"] = "Home";
  require(TEMPLATE_PATH . "/t_home.php");
}