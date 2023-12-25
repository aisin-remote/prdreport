<?php

if ($action == "m_machine") {
  $template["group"] = "Master Data";
  $template["menu"] = "Mesin";
  $data["list"];
  $class = new Machine();
  $mLine = new Line();
  if (isset($_GET["id"])) {
    $id = $_GET["id"];
    if (isset($_POST["save"])) {
      $param = $_POST;
      $save = array();
      if ($id == "0") {
        $save = $class->insert($param);
      } else {
        $save = $class->update($param);
      }
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Saved");
      } else {
        header("Location: ?action=" . $action . "&id=" . $id . "&error=" . $save["message"]);
      }
    } else if (isset($_GET["delete"])) {
      $save = array();
      $save = $class->delete($id);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Deleted");
      } else {
        header("Location: ?action=" . $action . "&error=" . $save["message"]);
      }
    } else {
      if ($id == "0") {
        $data["data"] = array();
      } else {
        $data["data"] = $class->getById($id);
      }
      $data["line"] = $mLine->getList();
      require( TEMPLATE_PATH . "/t_mach_edit.php" );
    }
  } else {
    $data["list"] = $class->getList();
    require( TEMPLATE_PATH . "/t_mach_list.php" );
  }
}
?>