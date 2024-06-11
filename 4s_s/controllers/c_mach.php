<?php
if ($action == "m_mach") {
  $template["group"] = "Master Data";
  $template["menu"] = "Area";
  $plant = new Plants();
  $mach = new Mach();

  if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $id1 = $_GET["id1"];
    $id2 = $_GET["id2"];

    if (isset($_POST["save"])) {
      $param = $_POST;
      if ($id == "0") {
        $save = $mach->insert($param);
      } else {
        $param["id"] = $id;
        $param["id1"] = $id1;
        $param["id2"] = $id2;
        $save = $mach->update($param);
      }
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Saved");
      } else {
        header("Location: ?action=" . $action . "&id=" . $id . "&id1=" . $id1 . "&id2=" . $id2 . "&error=" . $save["message"]);
      }
    } else {
      $data["plant"] = $plant->getList();
      $data["data"] = $mach->getById($id, $id1, $id2);
      require(TEMPLATE_PATH . "/t_mach_edit.php");
    }
  } else {
    if (isset($_GET["delete"])) {
      $plant = $_GET["delete"];
      $line = $_GET["delete1"];
      $loc = $_GET["delete2"];

      $save = $mach->delete($plant,$line,$loc);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Deleted");
      } else {
        header("Location: ?action=" . $action . "&id=" . $id . "&error=" . $save["message"]);
      }
    }
    $data["list"] = $mach->getList();
    require(TEMPLATE_PATH . "/t_mach_list.php");
  }
}
?>