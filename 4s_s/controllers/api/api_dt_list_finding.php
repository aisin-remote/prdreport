<?php

if ($action == "api_dt_list_finding") {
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
    $dept = " and a.dept_id IN ('" . $param["dept"] . "')";
  }
  if (!in_array("ADMIN", $user_roles)) {
    $plant = " and a.plant IN ('" . implode("','", $param["plant2"]) . "')";
  } else {
    $plant = "";
  }
  // if (!empty($param["plant"])) {
  //   $plant = " and a.plant IN ('" . implode("','", $param["plant2"]) . "')";
  // }
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  //get total record
  $manual_filter = "";
  // $param["date_from"] = date('Ym') . "01";
  // $param["date_to"] = date('Ymd');
  if (!empty($param["date_from"]) && !empty($param["date_to"])) {
    $manual_filter .= " AND TO_CHAR(a.abnormal_dt, 'YYYYMMDD') BETWEEN '" . $param["date_from"] . "' AND '" . $param["date_to"] . "' ";
  }
  $sql = "SELECT count(a.*) AS cnt FROM tag.t_abnormal a WHERE a.status in ('R','P','F') and a.tag = 'biru' $dept $plant $manual_filter";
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
  $order_by = $param["order"][0]["column"];
  if (empty($order_by) || $order_by == 0) {
    $order_by = 1;
  }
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
        WHERE a.status in ('R','P','F') and a.tag = 'biru' $dept $plant $manual_filter $search_string";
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
          . "a.docno as \"1\", "
          . "a.abnormal as \"2\", "
          . "a.tag as \"3\", "
          . "a.no_tag as \"4\", "
          . "a.dept_id as \"5\", "
          . "to_char(a.abnormal_dt, 'DD-MM-YYYY') as \"6\", "
          . "a.finder as \"7\", "
          . "c.desc1 as \"8\", "
          . "a.loc_code as \"9\", "
          . "a.status2 as \"10\", "
          . "a.remarks as \"11\", "
          . "a.plant "
          . "FROM tag.t_abnormal a "
          . "left join tag.m_dept b on b.dept_id = a.dept_id " 
          . "left join tag.m_plant c on c.plant_id = a.plant "
          . "WHERE a.status in ('R','P','F') and a.tag = 'biru' $dept $plant $manual_filter $search_string "
          . "ORDER BY $order_by $order_clause $limit_offset_string ";

  $stmt = $conn->prepare($sql);
  $data = [];
  try {
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      if ($row["3"] == "biru") {
        $row["3"] = "<span class='text-primary text-nowrap'>".ucfirst($row["3"])."</span>";
      } else {
        $row["3"] = "<span class='text-danger text-nowrap'>".ucfirst($row["3"])."</span>";
      }
      $row["12"] = "<div class='text-nowrap d-flex'>
      <a href='?action=t_plan_close&plant=" . $row["plant"] . "&proses=" . $row["1"] . "' class='btn btn-sm btn-success mr-2'><i class='fa-solid fa-timeline'></i> Proses</a>";
      if (in_array("ADMIN", $user_roles)) {
        $row["12"] .= "<button type='button' onclick='if(confirm(\"Apakah Anda yakin ingin menghapus temuan ini? " . $row["1"] . "\")) { window.location.href = \"?action=t_plan_close&del=" . $row["1"] . "\"; }' class='btn btn-sm btn-danger'>Hapus</button>";
      }
      $row["12"] .= "</div>";
      $row["0"] = "<input name='chk_id[]' class='chkbox' type='checkbox' value='" . $row["1"] . "' style='height: 18px; width: 18px;' />";
      $row["1"] = "<span class='text-nowrap'>".$row["1"]."</span>";
      $row["2"] = "<span class='text-nowrap'>".$row["2"]."</span";
      $row["4"] = "<span class='text-nowrap'>".$row["4"]."</span";
      $row["5"] = "<span class='text-nowrap'>".$row["5"]."</span";
      $row["6"] = "<span class='text-nowrap'>".$row["6"]."</span";
      $row["7"] = "<span class='text-nowrap'>".$row["7"]."</span";
      $row["8"] = "<span class='text-nowrap'>".$row["8"]."</span";
      $row["9"] = "<span class='text-nowrap'>".$row["9"]."</span";
      $row["10"] = "<span class='text-nowrap ".($row["10"] == "Delay" ? "text-danger" : "")."'>".$row["10"]."</span";
      $row["11"] = "<span class='text-nowrap'>".$row["11"]."</span";
      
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
if ($action == "api_dt_list_finding2") {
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
    $dept = " and d.deptid IN ('" . $param["dept"] . "')";
  }
  if (!in_array("ADMIN", $user_roles)) {
    $plant = " and a.plant IN ('" . implode("','", $param["plant2"]) . "')";
  } else {
    $plant = "";
  }
  // if (!empty($param["plant"])) {
  //   $plant = " and a.plant IN ('" . implode("','", $param["plant2"]) . "')";
  // }
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  //get total record
  $manual_filter = "";
  // $param["date_from"] = date('Ym') . "01";
  // $param["date_to"] = date('Ymd');
  if (!empty($param["date_from"]) && !empty($param["date_to"])) {
    $manual_filter .= " AND TO_CHAR(a.abnormal_dt, 'YYYYMMDD') BETWEEN '" . $param["date_from"] . "' AND '" . $param["date_to"] . "' ";
  }
  $sql = "SELECT count(a.*) AS cnt FROM tag.t_abnormal a
  left join tag.m_user_dept d on d.userid = a.abnormal_by WHERE a.status in ('R','P','F') and a.tag = 'merah' $dept $plant $manual_filter";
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
  $order_by = $param["order"][0]["column"];
  if (empty($order_by) || $order_by == 0) {
    $order_by = 1;
  }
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
        left join tag.m_user_dept d on d.userid = a.abnormal_by 
        WHERE a.status in ('R','P','F') and a.tag = 'merah' $dept $plant $manual_filter $search_string";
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
          . "a.docno as \"1\", "
          . "a.abnormal as \"2\", "
          . "a.tag as \"3\", "
          . "a.no_tag as \"4\", "
          . "a.dept_id as \"5\", "
          . "to_char(a.abnormal_dt, 'DD-MM-YYYY') as \"6\", "
          . "a.finder as \"7\", "
          . "c.desc1 as \"8\", "
          . "a.loc_code as \"9\", "
          . "a.status2 as \"10\", "
          . "a.remarks as \"11\", "
          . "a.plant "
          . "FROM tag.t_abnormal a "
          . "left join tag.m_dept b on b.dept_id = a.dept_id " 
          . "left join tag.m_plant c on c.plant_id = a.plant "
          . "left join tag.m_user_dept d on d.userid = a.abnormal_by "
          . "WHERE a.status in ('R','P','F') and a.tag = 'merah' $dept $plant $manual_filter $search_string "
          . "ORDER BY $order_by $order_clause $limit_offset_string ";

  $stmt = $conn->prepare($sql);
  $data = [];
  try {
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      if ($row["3"] == "biru") {
        $row["3"] = "<span class='text-primary text-nowrap'>".ucfirst($row["3"])."</span>";
      } else {
        $row["3"] = "<span class='text-danger text-nowrap'>".ucfirst($row["3"])."</span>";
      }
      $row["12"] = "<div class='text-nowrap d-flex'>";
      if (in_array("ADMIN", $user_roles)) {
        $row["12"] .= "<button type='button' onclick='if(confirm(\"Apakah Anda yakin ingin menghapus temuan ini? " . $row["1"] . "\")) { window.location.href = \"?action=t_plan_close&del=" . $row["1"] . "\"; }' class='btn btn-sm btn-danger'>Hapus</button>";
      }
      $row["12"] .= "</div>";
      $row["0"] = "<input name='chk_id[]' class='chkbox' type='checkbox' value='" . $row["1"] . "' style='height: 18px; width: 18px;' />";
      $row["1"] = "<span class='text-nowrap'>".$row["1"]."</span>";
      $row["2"] = "<span class='text-nowrap'>".$row["2"]."</span";
      $row["4"] = "<span class='text-nowrap'>".$row["4"]."</span";
      $row["5"] = "<span class='text-nowrap'>".$row["5"]."</span";
      $row["6"] = "<span class='text-nowrap'>".$row["6"]."</span";
      $row["7"] = "<span class='text-nowrap'>".$row["7"]."</span";
      $row["8"] = "<span class='text-nowrap'>".$row["8"]."</span";
      $row["9"] = "<span class='text-nowrap'>".$row["9"]."</span";
      $row["10"] = "<span class='text-nowrap ".($row["10"] == "Delay" ? "text-danger" : "")."'>".$row["10"]."</span";
      $row["11"] = "<span class='text-nowrap'>".$row["11"]."</span";
      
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
if ($action == "api_dt_list_finding3") {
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
    $dept = " and a.dept_id IN ('" . $param["dept"] . "')";
  }
  if (!in_array("ADMIN", $user_roles)) {
    $plant = " and a.plant IN ('" . implode("','", $param["plant2"]) . "')";
  } else {
    $plant = "";
  }
  // if (!empty($param["plant"])) {
  //   $plant = " and a.plant IN ('" . implode("','", $param["plant2"]) . "')";
  // }
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  //get total record
  $manual_filter = "";
  // $param["date_from"] = date('Ym') . "01";
  // $param["date_to"] = date('Ymd');
  if (!empty($param["date_from"]) && !empty($param["date_to"])) {
    $manual_filter .= " AND TO_CHAR(a.abnormal_dt, 'YYYYMMDD') BETWEEN '" . $param["date_from"] . "' AND '" . $param["date_to"] . "' ";
  }
  $sql = "SELECT count(a.*) AS cnt FROM tag.t_abnormal a
  left join tag.m_user_dept d on d.userid = a.abnormal_by WHERE a.status in ('R','P','F') and a.tag = 'merah' $dept $plant $manual_filter";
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
  $order_by = $param["order"][0]["column"];
  if (empty($order_by) || $order_by == 0) {
    $order_by = 1;
  }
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
        left join tag.m_user_dept d on d.userid = a.abnormal_by 
        WHERE a.status in ('R','P','F') and a.tag = 'merah' $dept $plant $manual_filter $search_string";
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
          . "a.docno as \"1\", "
          . "a.abnormal as \"2\", "
          . "a.tag as \"3\", "
          . "a.no_tag as \"4\", "
          . "a.dept_id as \"5\", "
          . "to_char(a.abnormal_dt, 'DD-MM-YYYY') as \"6\", "
          . "a.finder as \"7\", "
          . "c.desc1 as \"8\", "
          . "a.loc_code as \"9\", "
          . "a.status2 as \"10\", "
          . "a.remarks as \"11\", "
          . "a.plant "
          . "FROM tag.t_abnormal a "
          . "left join tag.m_dept b on b.dept_id = a.dept_id " 
          . "left join tag.m_plant c on c.plant_id = a.plant "
          . "left join tag.m_user_dept d on d.userid = a.abnormal_by "
          . "WHERE a.status in ('R','P','F') and a.tag = 'merah' $dept $plant $manual_filter $search_string "
          . "ORDER BY $order_by $order_clause $limit_offset_string ";

  $stmt = $conn->prepare($sql);
  $data = [];
  try {
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      if ($row["3"] == "biru") {
        $row["3"] = "<span class='text-primary text-nowrap'>".ucfirst($row["3"])."</span>";
      } else {
        $row["3"] = "<span class='text-danger text-nowrap'>".ucfirst($row["3"])."</span>";
      }
      $row["12"] = "<div class='text-nowrap d-flex'>
      <a href='?action=t_plan_close&plant=" . $row["plant"] . "&proses=" . $row["1"] . "' class='btn btn-sm btn-success mr-2'><i class='fa-solid fa-timeline'></i> Proses</a>";
      if (in_array("ADMIN", $user_roles)) {
        $row["12"] .= "<button type='button' onclick='if(confirm(\"Apakah Anda yakin ingin menghapus temuan ini? " . $row["1"] . "\")) { window.location.href = \"?action=t_plan_close&del=" . $row["1"] . "\"; }' class='btn btn-sm btn-danger'>Hapus</button>";
      }
      $row["12"] .= "</div>";
      $row["0"] = "<input name='chk_id[]' class='chkbox' type='checkbox' value='" . $row["1"] . "' style='height: 18px; width: 18px;' />";
      $row["1"] = "<span class='text-nowrap'>".$row["1"]."</span>";
      $row["2"] = "<span class='text-nowrap'>".$row["2"]."</span";
      $row["4"] = "<span class='text-nowrap'>".$row["4"]."</span";
      $row["5"] = "<span class='text-nowrap'>".$row["5"]."</span";
      $row["6"] = "<span class='text-nowrap'>".$row["6"]."</span";
      $row["7"] = "<span class='text-nowrap'>".$row["7"]."</span";
      $row["8"] = "<span class='text-nowrap'>".$row["8"]."</span";
      $row["9"] = "<span class='text-nowrap'>".$row["9"]."</span";
      $row["10"] = "<span class='text-nowrap ".($row["10"] == "Delay" ? "text-danger" : "")."'>".$row["10"]."</span";
      $row["11"] = "<span class='text-nowrap'>".$row["11"]."</span";
      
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
