<?php
if ($action == "model") {
  $template["group"] = "Master Data";
  $template["menu"] = "Model";
  $data["list"];
  $class = new Model();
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
      }
      // $device_types = $class->getDeviceType();
      require(TEMPLATE_PATH . "/t_model_edit.php");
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
    $data["list"] = $class->getList();
    require(TEMPLATE_PATH . "/t_model_list.php");
  }
}
