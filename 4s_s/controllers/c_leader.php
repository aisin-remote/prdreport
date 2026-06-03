<?php
if ($action == "m_ldr") {
  $template["group"] = "Master Data";
  $template["menu"] = "Leader";
  $dept = new Dept();
  $ldr = new Leader();
  $tag = new Tag();
  $user = new User();

  if (isset($_GET["id"])) {
    $id = $_GET["id"];

    if (isset($_POST["save"])) {
      $param = $_POST;
      if ($id == "0") {
        foreach ($param["leader"] as $ldr_id) {
          $param_ldr = array(
            "dept_id" => $param["dept"],
            "usrid" => $ldr_id
          );
          $save_ldr = $ldr->insert($param_ldr);
        }
      } else {
        $param["id"] = $id;
        $ldr->delete($id);
        foreach ($param["leader"] as $ldr_id) {
          $param_ldr = array(
            "dept_id" => $param["dept"],
            "usrid" => $ldr_id
          );
          $save_ldr = $ldr->insert($param_ldr);
        }
      }
      if ($save_ldr["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Saved");
      } else {
        header("Location: ?action=" . $action . "&id=" . $id . "&error=" . $save["message"]);
      }
    } else {
      $data["dept"] = $dept->getList();
      $data["user"] = $user->getList();
      $data["data"] = $ldr->getLdrById($id);
      require(TEMPLATE_PATH . "/t_leader_edit.php");
    }
  } else {
    if (isset($_GET["delete"])) {
      $dept_id = $_GET["delete"];
      $save = $ldr->delete($dept_id);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Deleted");
      } else {
        header("Location: ?action=" . $action . "&id=" . $id . "&error=" . $save["message"]);
      }
    }
    $data["list"] = $ldr->getList();
    require(TEMPLATE_PATH . "/t_leader_list.php");
  }
}
?>