<?php

if ($action == "api_dt_close_finding") {
  $return = [];
  $param = $_GET;
  $role = new Role();
  $user_role = $role->getByUser($_SESSION[LOGIN_SESSION]);
  $user_roles = array_column($user_role, "roleid");
  /*
   * werks:
    lgort:
    stbin:
    matnr:
   */
  if (!empty($param["dept"])) {
    $dept = " and (a.dept_id IN ('" . $param["dept"] . "') or h.deptid IN ('" . $param["dept"] . "'))";
  }
  if (!in_array("ADMIN", $user_roles)) {
    $plant = " and a.plant IN ('" . implode("','", $param["plant"]) . "')";
  } else {
    $plant = "";
  }
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  //get total record
  $manual_filter = "";
  // $param["date_from"] = date('Ym') . "01";
  // $param["date_to"] = date('Ymd');
  if (!empty($param["date_from"]) && !empty($param["date_to"])) {
    $manual_filter .= " AND TO_CHAR(a.abnormal_dt, 'YYYYMMDD') BETWEEN '" . $param["date_from"] . "' AND '" . $param["date_to"] . "' ";
  }
  $sql = "SELECT count(a.*) AS cnt FROM tag.t_abnormal a left join tag.m_plant b on b.plant_id = a.plant
  left join tag.m_user_dept h on h.userid = a.abnormal_by WHERE a.status = 'F' $dept $plant $manual_filter";
  $stmt = $conn->prepare($sql);
  $return["draw"] = intval($param["draw"]);
  try {
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $return["recordsTotal"] = $row["cnt"];
    }
  } catch (Exception $ex) {
    echo "<pre>";
    print_r($ex);
    echo "</pre>";
    die();
  }

  //get filtered data
  $limit = intval($param["length"]);
  $offset = $param["start"];
  $order_by = $param["order"][0]["column"] + 1;
  $order_clause = $param["order"][0]["dir"];
  $search = $param["search"]["value"];
  $search_string = "";
  $limit_offset_string = " LIMIT $limit OFFSET $offset ";
  if (!empty($search)) {
    $search_string = " AND ( a.docno ILIKE '%$search%' OR a.abnormal ILIKE '%$search%' OR a.tag ILIKE '%$search%' OR a.dept_id ILIKE '%$search%' OR a.finder ILIKE '%$search%' OR b.desc1 ILIKE '%$search%' OR a.status2 ILIKE '%$search%' ) ";
  }
  //get record filtered before limit and offset
  $sql = "SELECT count(a.*) as cnt FROM tag.t_abnormal a 
        left join tag.m_plant b on b.plant_id = a.plant
        left join tag.m_user_dept h on h.userid = a.abnormal_by
        WHERE a.status = 'F' $dept $plant $manual_filter $search_string";
  $stmt = $conn->prepare($sql);
  try {
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $return["recordsFiltered"] = $row["cnt"];
    }
  } catch (Exception $ex) {
    echo "<pre>";
    print_r($ex);
    echo "</pre>";
    die();
  }

  $sql = "SELECT "
          . "a.docno as \"0\", "
          . "a.abnormal as \"1\", "
          . "a.tag as \"2\", "
          . "a.no_tag as \"3\", "
          . "a.dept_id as \"4\", "
          . "to_char(a.abnormal_dt, 'DD-MM-YYYY') as \"5\", "
          . "a.finder as \"6\", "
          . "c.desc1 as \"7\", "
          . "a.loc_code as \"8\", "
          . "a.pic as \"9\", "
          . "a.improve as \"10\", "
          . "to_char(a.plan_dt, 'DD-MM-YYYY') as \"11\", "
          . "a.status2 as \"12\", "
          . "a.plant "
          . "FROM tag.t_abnormal a "
          . "left join tag.m_dept b on b.dept_id = a.dept_id " 
          . "left join tag.m_plant c on c.plant_id = a.plant "
          . "left join tag.m_user_dept h on h.userid = a.abnormal_by "
          . "WHERE a.status = 'F' $dept $plant $manual_filter $search_string "
          . "ORDER BY $order_by $order_clause $limit_offset_string ";

  $stmt = $conn->prepare($sql);
  $data = [];
  try {
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      if ($row["2"] == "biru") {
        $row["2"] = "<span class='text-primary text-nowrap'>".ucfirst($row["2"])."</span>";
      } else {
        $row["2"] = "<span class='text-danger text-nowrap'>".ucfirst($row["2"])."</span>";
      }
      $row["13"] = "<div class='text-nowrap'>
      <a href='?action=t_close&plant=" . $row["plant"] . "&close=" . $row["0"] . "' class='btn btn-sm btn-success mr-2'><i class='fa-solid fa-timeline'></i> Proses</a>
      <a href='?action=t_close&plant=" . $row["plant"] . "&sign=" . $row["0"] . "' class='btn btn-sm btn-success mr-2'><i class='fa-solid fa-magnifying-glass'></i> Cek Leader</a>
      <a href='?action=t_close&plant=" . $row["plant"] . "&spv=" . $row["0"] . "' class='btn btn-sm btn-success'><i class='fa-solid fa-comment'></i> SPV Comment</a>
      </div>";
      $row["0"] = "<span class='text-nowrap'>".$row["0"]."</span>";
      $row["1"] = "<span class='text-nowrap'>".$row["1"]."</span";
      $row["3"] = "<span class='text-nowrap'>".$row["3"]."</span";
      $row["4"] = "<span class='text-nowrap'>".$row["4"]."</span";
      $row["5"] = "<span class='text-nowrap'>".$row["5"]."</span";
      $row["6"] = "<span class='text-nowrap'>".$row["6"]."</span";
      $row["7"] = "<span class='text-nowrap'>".$row["7"]."</span";
      $row["8"] = "<span class='text-nowrap'>".$row["8"]."</span";
      $row["9"] = "<span class='text-nowrap'>".$row["9"]."</span";
      $row["10"] = "<span class='text-nowrap'>".$row["10"]."</span";
      $row["11"] = "<span class='text-nowrap'>".$row["11"]."</span";
      $row["12"] = "<span class='text-nowrap ".($row["12"] == "Delay" ? "text-danger" : "")."'>".$row["12"]."</span";
      
      $data[] = $row;
    }
  } catch (Exception $ex) {
    echo "<pre>";
    print_r($ex);
    echo "</pre>";
    die();
  }
  $return["data"] = $data;
  $return["sql"] = $sql;
  $data = [];

  echo json_encode($return);
}
