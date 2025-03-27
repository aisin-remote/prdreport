<?php
if ($action == "line") {
  $template["group"] = "Master Data";
  $template["menu"] = "Line";
  $data["list"];
  $class = new Line();
  $mara = new Material();
  // $production = new Production();
  if (isset($_GET["id"])) {
    $id = $_GET["id"];
    if (isset($_POST["save"])) {
      $param = $_POST;
      $param["crt_by"] = $_SESSION[LOGIN_SESSION];
      $param["chg_by"] = $_SESSION[LOGIN_SESSION];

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
    } else {
      if ($id == "0") {
        $data["data"] = array();
      } else {
        $data["data"] = $class->getById($id);
        $data["data"]["matnr"] = $mara->getLineMaraById($id);
      }
      $matnr = $mara->getList();
      // $device_types = $class->getDeviceType();
      require(TEMPLATE_PATH . "/t_line_edit.php");
    }
  } else {
    if (isset($_GET["delete"])) {
      $id = $_GET["delete"];
      $delete = $class->delete($id);
      if ($delete["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Deleted");
      } else {
        header("Location: ?action=" . $action . "&error=" . $delete["message"]);
      }
    }
    $data["list"] = $class->getListLine();
    require(TEMPLATE_PATH . "/t_line_list.php");
  }
}
