<?php

if ($action == "m_spart") {
  $template["group"] = "Master Data";
  $template["menu"] = "Spare Part";
  $data["list"];
  $class = new SparePart();
  if (isset($_GET["id"])) {
    $id = $_GET["id"];
    if (isset($_POST["save"])) {
      $param = $_POST;
      $param["dash"] = (isset($_POST["dash"])) ? "X" : "";
      $save = array();
      if ($id == "0") {
        $save = $class->insert($param);
      } else {
        $save = $class->update($param);
      }
      if ($save["status"] == true) {
        $class->setShownInDashboard($param["part_id"], $param["dash"]);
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
        $data["data"] = $class->getMasterById($id);
      }
      require( TEMPLATE_PATH . "/t_spart_edit.php" );
    }
  } else if (isset($_GET["refresh_from_sato"])) {
    $class->deleteMasterSatoAll();
    $stock_sato = $class->getStockSato($_SESSION[LOGIN_SESSION]);
    if (!empty($stock_sato)) {
      $i = 0;
      foreach ($stock_sato as $row) {
        $param_ins = [];
        $param_ins["part_id"] = $row["id_item"];
        $param_ins["name1"] = $row["part_name"];
        $param_ins["vendor"] = $row["maker"];
        $param_ins["type1"] = $row["part_type"];
        $param_ins["meins"] = "PCS";
        $param_ins["dash"] = "";
        $param_ins["price"] = $row["Price_per_Pcs"];
        $param_ins["origin"] = "SATO";
        if ($class->isExist($row["id_item"]) > 0) {
          $class->update($param_ins);
        } else {
          $class->insert($param_ins);
        }
        $i++;
      }
      $message = "Process done $i part processed from SATO";
      header("Location: ?action=" . $action . "&success=$message");
    } else {
      $message = "Problem with SATO API";
      header("Location: ?action=" . $action . "&error=$message");
    }
    die();
  } else if (isset($_GET["update_status_dashboard"])) {
    $dash = $_POST["dash"];
    $class->setShownInDashboardAll("");
    if (!empty($dash)) {
      foreach ($dash as $row => $value) {
        $class->setShownInDashboard($row, "X");
      }
    }
    $message = "Data Updated";
    header("Location: ?action=" . $action . "&success=$message");
    die();
  } else {
    $data["list"] = $class->getMasterList();
    require( TEMPLATE_PATH . "/t_spart_list.php" );
  }
}
?>