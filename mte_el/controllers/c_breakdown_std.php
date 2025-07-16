<?php

if ($action == "m_breakdown_std") {
  $template["group"] = "Master Data";
  $template["menu"] = "Breakdown Standard";
  $data = [];
  $class = new OrderRepair();
  if (isset($_POST["save"])) {
    $save = $class->updateMasterDailyRepStd($_POST["stdval"]);
    if ($save["status"] == true) {
      $success = "Data Saved";
    } else {
      $error = $save["message"];
    }
  }
  $data["list"] = $class->getMasterDailyRepStd();
  require( TEMPLATE_PATH . "/t_breakdown_std_edit.php" );
}
?>