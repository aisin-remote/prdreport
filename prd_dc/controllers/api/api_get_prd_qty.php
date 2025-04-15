<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
if ($action == "api_get_prd_qty") {
  $date = $_REQUEST["date"];
  $line_id = $_REQUEST["line_id"];
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $sql = "select
          b.name1 as \"lineId\",
          a.prd_dt as \"productionDate\",
          a.real_dt as \"inputDate\",
          c.model_id||' '||c.name1 as \"diesName\",
          d.pval1 as \"shift\",
          a.dies_id,
          a.time_start as \"timeStart\",
          a.time_end as \"timeEnd\",
          a.pln_qty as \"planningQuantity\",
          a.prd_qty as \"productionQuantity\",
          (select coalesce(sum(ng_qty::int),0) as \"NGQuantity\" FROM t_prd_daily_ng
           WHERE line_id = a.line_id AND prd_dt = a.prd_dt AND shift = a.shift AND prd_seq = a.prd_seq)
          from t_prd_daily_i a
          INNER JOIN m_prd_line b ON a.line_id = a.line_id
          INNER JOIN m_dm_dies_asset c ON c.dies_id = CAST(a.dies_id as bigint)
          INNER JOIN m_param d ON d.pid = 'SHIFT' AND d.seq = a.shift
          where b.line_ty = 'DM'
          AND a.line_id IN (SELECT line_id FROM m_prd_line WHERE line_ty = 'DM') 
          AND a.prd_dt = '$date'
          AND b.name1 = '$line_id'
          order by a.line_id asc, a.real_dt asc, a.time_start asc";
  $stmt = $conn->prepare($sql);
  $return = [];
  $data_prd = [];
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $data_prd[] = $row;
    }
  }
  if (!empty($data_prd)) {
    $return["status"] = true;
    $return["data"] = $data_prd;
  } else {
    $return["status"] = false;
    $return["message"] = "No data Found";
  }
  $stmt = null;
  $conn = null;
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($return);
}
?>