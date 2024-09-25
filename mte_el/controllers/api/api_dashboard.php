<?php

if ($action == "api_dashboard") {
  $cSpart = new Sparepart();
  $data = [];
  $shown_spart = $cSpart->getListShownInDashboard();

  if (!empty($shown_spart)) {
    $stock_sato = $cSpart->getStockSato();
    $i = 0;
    foreach ($shown_spart as $row) {
      //cari stok sato
      $shown_spart[$i]["stock"] = 0;
      $shown_spart[$i]["min_stock"] = 0;
      $shown_spart[$i]["color"] = "bg-secondary";
      $shown_spart[$i]["part_type"] = "~";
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
  $data['shown_spart'] = $shown_spart;

  //get data for chart
  $year = $_REQUEST["tahun"];
//  $current_month = date("Ym");
  //get data activity category
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $sql = "select count(rclas) as cnt, rclas, name1 FROM "
          . "(select a.act_id, b.rclas, c.name1 "
          . "from emte.t_rpr_act a "
          . "inner join emte.t_rpr_act_cls b ON b.act_id = a.act_id "
          . "inner join emte.m_rclas c ON c.rclas = b.rclas "
          . "where to_char(a.dt_recv,'YYYY') = '$year' "
          . "AND c.cgrup = 'ACTUAL' "
          . "ORDER BY rclas asc) t "
          . "GROUP by rclas, name1";
  $stmt = $conn->prepare($sql);
  $data_chart1 = [];
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $row["cnt"] = floatval($row["cnt"]);
      $data_chart1[] = $row;
    }
  }
  $data["data_chart1"] = $data_chart1;

  $sql = "select sum(ln_stop) as stop, sum(no_stop) as nostop from emte.t_rpr_act where TO_CHAR(dt_recv,'YYYY') = '$year'";
  $stmt = $conn->prepare($sql);
  $data_chart2 = [];
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $data_chart2[0]["series"] = floatval(number_format(($row["nostop"] / 60), 2, '.', ""));
      $data_chart2[0]["labels"] = "Tidak Line Stop";
      $data_chart2[1]["series"] = floatval(number_format(($row["stop"] / 60), 2, '.', ""));
      $data_chart2[1]["labels"] = "Line Stop";
    }
  }
  $data["data_chart2"] = $data_chart2;

  $sql = "SELECT a.name1, "
          . "(select coalesce(sum(x.ln_stop),0) as menit FROM emte.t_rpr_act x inner join emte.t_rpr_req y ON y.req_id = x.req_id WHERE TO_CHAR(x.dt_recv,'YYYY') = '$year' AND y.line_code = a.line_code), "
          . "(select coalesce(count(x.ln_stop),0) as freq FROM emte.t_rpr_act x inner join emte.t_rpr_req y ON y.req_id = x.req_id WHERE TO_CHAR(x.dt_recv,'YYYY') = '$year' AND y.line_code = a.line_code) "
          . "FROM emte.m_line a";
  $stmt = $conn->prepare($sql);
  $data_chart3 = [];
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $row["menit"] = floatval($row["menit"]);
      $data_chart3[] = $row;
    }
  }
  $data["data_chart3"] = $data_chart3;
  echo json_encode($data);
}
?>