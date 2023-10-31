<?php

if ($action == "api_get_master") {
  //get customer
  $return = [];
  $cCust = new Customer();
  $return["cust"] = $cCust->getList();
  //get kanban setting
  $cKanban = new Kanban();
  $return["kanban"] = $cKanban->getById("1");
  $cPrinter = new ZebraNetworkPrinter();
  $return["printer"] = $cPrinter->getList();
  $cTempl = new ZPLTemplate();
  $return["template"] = $cTempl->getList();
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($return);
}
?>