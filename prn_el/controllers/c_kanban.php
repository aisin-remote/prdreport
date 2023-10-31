<?php

if ($action == "kanban_setting") {
  $template["group"] = "Master Data";
  $template["menu"] = "Kanban Setting";
  $data["list"];
  $class = new Kanban();
  $data["data"] = $class->getById("1");
  if (isset($_POST["save"])) {
    $param = $_POST;
    $save = array();
    if ($param["kbn_id"] == "0") {
      $save = $class->insert($param);
    } else {
      $save = $class->update($param);
    }
    if ($save["status"] == true) {
      header("Location: ?action=" . $action . "&success=Data%20Saved");
    } else {
      header("Location: ?action=" . $action . "&error=" . $save["message"]);
    }
  }
  require( TEMPLATE_PATH . "/t_kanban.php" );
}
?>