<?php 
if($action == "cavity") {
  $template["group"] = "Master Data";
  $template["menu"] = "Cavity";
  $data["list"];
  $class = new Cavity();
  if(isset($_GET["id"])) {
    $id = $_GET["id"];
    if(isset($_POST["save"])) {
      $param = $_POST;
      $save = array();
      if($id == "0") {
        $save = $class->insert($param);
      } else {
        $save = $class->update($param);
      }
      if($save["status"] == true) {
        header("Location: ?action=".$action."&success=Data%20Saved");
      } else {
        header("Location: ?action=".$action."&id=".$id."&error=".$save["message"]);
      }
    } else {
      if($id == "0") {
        $data["data"] = array();
      } else {
        $data["data"] = $class->getById($id);
      }
      require( TEMPLATE_PATH . "/t_cavity_edit.php" );
    }
  } else {
    if(isset($_GET["delete"])) {
      $save = array();
      $save = $class->delete($_GET["delete"]);
      if($save["status"] == true) {
        header("Location: ?action=".$action."&success=Menu%20Deleted");
      } else {
        header("Location: ?action=".$action."&error=".$save["message"]);
      }
    }
    $data["list"] = $class->getList();
    require( TEMPLATE_PATH . "/t_cavity_list.php" );
  }
  
}
?>