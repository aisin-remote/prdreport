<?php
if ($action == "home") {
  $template["group"] = "Home";
  $template["menu"] = "Dashboard";
  $plant = new Plants();

  if (isset($_GET["id"])) {
    $id = $_GET["id"];

    // if ($id == "mach") {
      $data["plantid"] = $plant->getById($id);
      $data["plant"] = $plant->getListA();
      require(TEMPLATE_PATH . "/t_home.php");
    // }
  } else {
    $data["plant"] = $plant->getListA();
    require(TEMPLATE_PATH . "/t_home.php");
  }
}
