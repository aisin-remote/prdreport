<?php
if ($action == "m_loc") {
  $template["group"] = "Master Data";
  $template["menu"] = "Location";
  $loc = new Location();

  $data["list"] = $loc->getList();
  require(TEMPLATE_PATH . "/t_loc_edit.php");
}
?>