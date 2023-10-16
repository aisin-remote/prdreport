<?php
if ($action == "t_rpr_act") {
  $template["group"] = "Transaction";
  $template["menu"] = "Order Repair Activity";
  $class = new OrderRepair();
  if (isset($_GET["id"]) && isset($GET_["req_id"])) {

  } else {
    $date_from = null;
    if (!empty($_GET["date_from"])) {
      $date_from = $_GET["date_from"];
    }
    $date_to = null;
    if (!empty($_GET["date_to"])) {
      $date_to = $_GET["date_to"];
    }
    $stats = null;
    if (!empty($_GET["stats"])) {
      $stats = $_GET["stats"];
    }
    $data["list"] = $class->getRequestList($date_from, $date_to, $stats);
    require(TEMPLATE_PATH . "/t_rpr_req_list.php");
  }
}
?>