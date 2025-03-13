<?php

if ($action == "m_bcwno") {
  $template["group"] = "Master Data";
  $template["menu"] = "Broadcast Phone Number";
  $data["list"];
  $class = new BroadcastNumber();
  $cOrder = new OrderRepair();
  $cMenu = new Menu();
  if (isset($_GET["id"])) {
    $id = $_GET["id"];
    if (isset($_POST["save"])) {
      $param = $_POST;
      $save = array();
      $menus = $param["menus"];
      $section = $param["sctn1"];
      if ($id == "0") {
        foreach ($section as $sec) {
          foreach ($menus as $mn) {
            $param2 = $param;
            $param2["sctn1"] = $sec;
            $param2["menu_id"] = $mn;
            $save = $class->insert($param2);
          }
        }
      } else {
        $delete = $class->delete($id);
        foreach ($section as $sec) {
          foreach ($menus as $mn) {
            $param2 = $param;
            $param2["sctn1"] = $sec;
            $param2["menu_id"] = $mn;
            $save = $class->insert($param2);
          }
        }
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
        $data["rolemenu"] = $class->getMenu($id);
        $data["section"] = $class->getSectionList($id);
      }
      $data["menu"] = $cMenu->getList();
      $list_sctn1 = $cOrder->getMasterSection();
      require( TEMPLATE_PATH . "/t_bcwno_edit.php" );
    }
  } else {
    $data["list"] = $class->getList();
    require( TEMPLATE_PATH . "/t_bcwno_list.php" );
  }
}
?>