<?php

if ($action == "m_customer") {
  $template["group"] = "Master Data";
  $template["menu"] = "Master Customer";
  $data["list"];
  $class = new Customer();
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
      $save = $class->delete($id);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Deleted");
      } else {
        header("Location: ?action=" . $action . "&error = " . $save["message"]);
      }
    } else {
      if ($id == "0") {
        $data["data"] = array();
      } else {
        $data["data"] = $class->getById($id);
      }
      require( TEMPLATE_PATH . "/t_customer_edit.php" );
    }
  } else {
    $data["list"] = $class->getList();
    require( TEMPLATE_PATH . "/t_customer_list.php" );
  }
}
?>