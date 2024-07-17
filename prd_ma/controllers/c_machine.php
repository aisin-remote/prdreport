<?php
if ($action == "m_machine") {
  $template["group"] = "Master Data";
  $template["menu"] = "Master Mesin MA";
  $data["list"];
  $class = new Machine();
  if (isset($_GET["mach_id"]) && isset($_GET["line_id"])) {
    $id = $_GET["mach_id"];
    $id2 = $_GET["line_id"];
    if (isset($_POST["save"])) {
      $param = $_POST;
      $param["stats"] = "1";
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
      $save = $class->delete($id, $id2);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Deleted");
      } else {
        header("Location: ?action=" . $action . "&error=" . $save["message"]);
      }
    } else {
      if ($id == "0") {
        $data["data"] = array();
      } else {
        $data["data"] = $class->getById($id, $id2);
      }
      $data["line_list"] = $class->getListLine();
      require(TEMPLATE_PATH . "/t_machine_edit.php");
    }
  } else {
    $data["list"] = $class->getList();
    require(TEMPLATE_PATH . "/t_machine_list.php");
  }

}

if ($action == "m_mach_assy") {
  $template["group"] = "Master Data";
  $template["menu"] = "Master Mesin ASSY";
  $data["list"];
  $class = new Machine();
  if (isset($_GET["mach_id"]) && isset($_GET["line_id"])) {
    $id = $_GET["mach_id"];
    $id2 = $_GET["line_id"];
    if (isset($_POST["save"])) {
      $param = $_POST;
      $param["stats"] = "1";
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
      $save = $class->delete($id, $id2);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Deleted");
      } else {
        header("Location: ?action=" . $action . "&error=" . $save["message"]);
      }
    } else {
      if ($id == "0") {
        $data["data"] = array();
      } else {
        $data["data"] = $class->getById($id, $id2);
      }
      $data["line_list"] = $class->getListLine2();
      require(TEMPLATE_PATH . "/t_machine_edit2.php");
    }
  } else {
    $data["list"] = $class->getList2();
    require(TEMPLATE_PATH . "/t_machine_list2.php");
  }

}
?>