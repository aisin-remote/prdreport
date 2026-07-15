<?php

if ($action == "api_dt_rep_red") {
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
    $plant = " and (a.plant IN ('" . implode("','", $param["plant2"]) . "') OR a.plant IN ('" . implode("','", $param["plant"]) . "'))";
  } else {
    $plant = "";
  }
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  //get total record
  $manual_filter = "";
  if (!empty($param["date_from"]) && !empty($param["date_to"])) {
    $manual_filter .= " AND TO_CHAR(a.abnormal_dt, 'YYYYMMDD') BETWEEN '" . $param["date_from"] . "' AND '" . $param["date_to"] . "' ";
  } else {
    $manual_filter .= " AND TO_CHAR(a.abnormal_dt, 'YYYYMMDD') BETWEEN '" . date('Ym') . "01" . "' AND '" . date('Ymd') . "' ";
  }
  // if (!empty($param["plant"])) {
  //   $manual_filter .= " AND a.plant = '" . $param["plant2"] . "' ";
  // }
  $sql = "SELECT count(a.*) AS cnt FROM tag.t_abnormal a left join tag.m_plant e on e.plant_id = a.plant left join tag.m_user_dept h on h.userid = a.abnormal_by WHERE a.tag = 'merah' $dept $plant $manual_filter";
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
  if (empty($order_by) || $order_by == 0) {
    $order_by = 1;
  }
  $order_clause = $param["order"][0]["dir"];
  $search = $param["search"]["value"];
  $search_string = "";
  $limit_offset_string = " LIMIT $limit OFFSET $offset ";
  if (!empty($search)) {
    $search_string = " AND ( a.docno ILIKE '%$search%' OR a.abnormal ILIKE '%$search%' OR a.dept_id ILIKE '%$search%' OR a.finder ILIKE '%$search%' OR e.desc1 ILIKE '%$search%' OR a.status2 ILIKE '%$search%' ) ";
  }
  //get record filtered before limit and offset
  $sql = "SELECT count(a.*) as cnt FROM tag.t_abnormal a 
        left join tag.m_plant e on e.plant_id = a.plant
        left join tag.m_user_dept h on h.userid = a.abnormal_by
        WHERE a.tag = 'merah' $dept $plant $manual_filter $search_string";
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
    . "to_char(a.abnormal_dt, 'DD-MM-YYYY') as \"3\", "
    . "a.finder as \"4\", "
    . "e.desc1 as \"5\", "
    . "a.loc_code as \"6\", "
    . "a.improve as \"7\", "
    . "to_char(a.plan_dt, 'DD-MM-YYYY') as \"8\", "
    . "a.pic as \"14\", "
    . "to_char(a.close_dt, 'DD-MM-YYYY') as \"18\", "
    . "a.status, "
    . "a.signa, "
    . "a.signb, "
    . "a.signc, "
    . "a.signa_by, "
    . "a.signb_by, "
    . "a.signc_by, "
    . "string_agg(distinct(regexp_replace(g.comment || '-' || g1.name1, E'[\\n\\r]+', ' ', 'g' )), ';') as ldr_com, "
    . "string_agg(distinct(regexp_replace(f.comment || '-' || f1.name1, E'[\\n\\r]+', ' ', 'g' )), ';') as spv_com, "
    . "a.plant, "
    . "a.plan_dt, "
    . "a.dept_id, "
    . "a.remarks as \"20\", "
    . "a.remark_delay as \"21\" "
    . "FROM tag.t_abnormal a "
    . "left join tag.m_plant e on e.plant_id = a.plant "
    . "left join tag.t_comment f on f.docno = a.docno and f.role = 'S' "
    . "left join tag.t_comment g on g.docno = a.docno and g.role = 'L' "
    . "left join tag.m_user_dept h on h.userid = a.abnormal_by "
    . "left join mach.m_user f1 on f1.usrid = f.usrid and f.role = 'S' "
    . "left join mach.m_user g1 on g1.usrid = g.usrid and g.role = 'L' "
    . "WHERE a.tag = 'merah' $dept $plant $manual_filter $search_string "
    . "GROUP BY a.docno, a.abnormal, a.abnormal_dt, a.finder, e.desc1, a.loc_code, a.improve, a.pic, a.close_dt, a.status, a.signa, a.signb, a.signc, a.signa_by, a.signb_by, a.signc_by, a.plant, a.plan_dt "
    . "ORDER BY $order_by $order_clause $limit_offset_string ";

  $stmt = $conn->prepare($sql);
  $data = [];
  try {
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      if ($row["dept_id"] == "MTE") {
        $mte = "<i class='material-icons'>check</i>";
      } else {
        $mte = "-";
      }
      if ($row["dept_id"] == "ENG") {
        $eng = "<i class='material-icons'>check</i>";
      } else {
        $eng = "-";
      }
      if ($row["dept_id"] == "ITD") {
        $itd = "<i class='material-icons'>check</i>";
      } else {
        $itd = "-";
      }
      if ($row["dept_id"] == "STY") {
        $sty = "<i class='material-icons'>check</i>";
      } else {
        $sty = "-";
      }
      if ($row["dept_id"] == "UTY") {
        $uty = "<i class='material-icons'>check</i>";
      } else {
        $uty = "-";
      }

      if (!empty($row["signa"])) {
        $ttda = "<img width='70' height='50' alt='" . $row["signa_by"] . "' src='" . $row["signa"] . "'></img>";
      } else {
        $ttda = "-";
      }

      if (!empty($row["signb"])) {
        $ttdb = "<img width='70' height='50' alt='" . $row["signb_by"] . "' src='" . $row["signb"] . "'></img>";
      } else {
        $ttdb = "-";
      }

      if (!empty($row["signc"])) {
        $ttdc = "<img width='70' height='50' alt='" . $row["signc_by"] . "' src='" . $row["signc"] . "'></img>";
      } else {
        $ttdc = "-";
      }

      $date1 = new DateTime($row["plan_dt"]);
      $date2 = new DateTime("now");
      $date1->setTime(23, 59, 59);

      if ($row["status"] == "N") {
        $status = "New";
      } else if ($row["status"] == "P" && ($date2 <= $date1 || $date2 == $date1)) {
        $status = "Progress";
      } else if ($row["status"] == "C") {
        $status = "Closed";
      } else if ($row["status"] == "P" && ($date2 > $date1)) {
        $status = "Delay";
      } else if ($row["status"] == "R") {
        $status = "Received";
      } else if ($row["status"] == "F") {
        $status = "Finish";
      }

      $tgl_close = $row["18"];

      $row["0"] = "<input name='chk_id[]' class='chkbox' type='checkbox' value='" . $row["1"] . "' style='height: 18px; width: 18px;' />";
      $row["1"] = "<span class='text-nowrap'>" . $row["1"] . "</span";
      $row["2"] = "<span class='text-nowrap'>" . $row["2"] . "</span";
      $row["3"] = "<span class='text-nowrap'>" . $row["3"] . "</span";
      $row["4"] = "<span class='text-nowrap'>" . $row["4"] . "</span";
      $row["5"] = "<span class='text-nowrap'>" . $row["5"] . "</span";
      $row["6"] = "<span class='text-nowrap'>" . $row["6"] . "</span";
      $row["7"] = "<span class='text-nowrap'>" . $row["7"] . "</span";
      $row["8"] = "<span class='text-nowrap'>" . $row["8"] . "</span";
      $row["9"] = "<span class='text-nowrap'>" . $mte . "</span";
      $row["10"] = "<span class='text-nowrap'>" . $eng . "</span";
      $row["11"] = "<span class='text-nowrap'>" . $itd . "</span";
      $row["12"] = "<span class='text-nowrap'>" . $sty . "</span";
      $row["13"] = "<span class='text-nowrap'>" . $uty . "</span";
      $row["14"] = "<span class='text-nowrap'>" . $row["14"] . "</span";
      $row["15"] = "<span class='text-nowrap'>" . $ttda . "<br/>" . $row["signa_by"] . "</span";
      $row["16"] = "<span class='text-nowrap'>" . $ttdb . "<br/>" . $row["signb_by"] . "</span";
      $row["17"] = "<span class='text-nowrap'>" . $ttdc . "<br/>" . $row["signc_by"] . "</span";
      $row["18"] = "<span class='text-nowrap'>" . $tgl_close . "</span";
      $row["19"] = "<span class='text-nowrap ".($status == "Delay" ? "text-danger" : "")."'>" . $status . "</span";
      $row["20"] = "<span class='text-nowrap'>" . $row["20"] . "</span";
      $row["21"] = "<span class='text-nowrap'>" . $row["21"] . "</span";
      $row["22"] = "<span class='text-nowrap'><button class='btn btn-sm btn-primary' onclick='openLdr(\"" . $row["ldr_com"] . "\")'>View Comment</button></span>";
      $row["23"] = "<span class='text-nowrap'><button class='btn btn-sm btn-primary' onclick='openSpv(\"" . $row["spv_com"] . "\")'>View Comment</button></span>";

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
