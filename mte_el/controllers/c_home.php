<?php

if ($action == "home") {
  $template["group"] = "Home";
  $template["menu"] = "Dashboard";

  $cOrder = new OrderRepair();

  $list_sctn1 = $cOrder->getMasterSection();
  $cSpart = new Sparepart();
  $shown_spart = $cSpart->getListShownInDashboard();

  if (!empty($shown_spart)) {
    $stock_sato = []; //$cSpart->getStockSato();
    $i = 0;
    foreach ($shown_spart as $row) {
      //cari stok sato
      $shown_spart[$i]["stock"] = 0;
      $shown_spart[$i]["min_stock"] = 0;
      $shown_spart[$i]["color"] = "bg-secondary";
      if (!empty($stock_sato)) {
        foreach ($stock_sato as $row2) {
          if ($row2["id_item"] == $row["part_id"]) {
            $shown_spart[$i]["stock"] = floatval($row2["qty_stock"]);
            $shown_spart[$i]["min_stock"] = floatval($row2["min_stock"]);
            if ($shown_spart[$i]["stock"] > 0 && $shown_spart[$i]["stock"] < $shown_spart[$i]["min_stock"]) {
              $shown_spart[$i]["color"] = "bg-c-yellow";
            } else if ($shown_spart[$i]["stock"] > 0 && $shown_spart[$i]["stock"] >= $shown_spart[$i]["min_stock"]) {
              $shown_spart[$i]["color"] = "bg-c-green";
            } else if ($shown_spart[$i]["stock"] == 0) {
              $shown_spart[$i]["color"] = "bg-c-pink";
            }
            $shown_spart[$i]["part_type"] = $row2["part_type"];
            break;
          }
        }
      }
      $i++;
    }
  }
  require(TEMPLATE_PATH . "/t_home.php");
}