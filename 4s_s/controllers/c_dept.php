<?php
if ($action == "m_dept") {
  $template["group"] = "Master Data";
  $template["menu"] = "Departemen";
  $dept = new Dept();
  $tag = new Tag();

  if (isset($_GET["id"])) {
    $id = $_GET["id"];

    if (isset($_POST["save"])) {
      $param = $_POST;
      if ($id == "0") {
        $save = $dept->insert($param);
      } else {
        $save = $dept->update($param);
      }
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Saved!");
      } else {
        header("Location: ?action=" . $action . "&error=" . $save["message"]);
      }
    }
    $data["data"] = $dept->getById($id);
    require(TEMPLATE_PATH . "/t_dept_edit.php");
  } else {
    if (isset($_GET["delete"])) {
      $delete = $_GET["delete"];
      $dept_tag = $tag->getTagByDept($delete);
      if (empty($dept_tag)) {
        $save = $dept->delete($delete);
        if ($save["status"] == true) {
          header("Location: ?action=" . $action . "&success=Data%20Deleted!");
        } else {
          header("Location: ?action=" . $action . "&error=" . $save["message"]);
        }
      } else {
        header("Location: ?action=" . $action . "&error=Department sudah ada data transaksi. Delete Gagal!");
      }
    }
  
    $data["list"] = $dept->getList();
    require(TEMPLATE_PATH . "/t_dept_list.php");
  }
}
?>