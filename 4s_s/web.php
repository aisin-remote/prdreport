<?php

if (!isset($_SESSION[LOGIN_SESSION])) {
  $action = "login";
} else {
  $user = new User();
  $notif = new Notif();
  $data["notif"] = $notif->getListByUser(strtoupper($_SESSION[LOGIN_SESSION]));
  $_SESSION["USERMENU"] = $user->getMenuByUser($_SESSION[LOGIN_SESSION]);
  $_SESSION["MENUGROUP"] = $user->getMenuGroupByUser($_SESSION[LOGIN_SESSION]);
  //$_SESSION["LIFNR"] = $user->getVendorID($_SESSION[LOGIN_SESSION]);
  /* cek auth */
  $cek_auth = false;
  foreach ($_SESSION["USERMENU"] as $menu) {
    if (strtoupper($menu["menuid"]) == strtoupper($action)) {
      $cek_auth = true;
      $menu_group = $menu["groupid"];
      break;
    }
  }
  if ($action == "logout" || $action == "home" || $action == "profile" || $action == "login") {
    $cek_auth = true;
  }
  if ($cek_auth == false) {
    $error = "You don't have Authorization to view $action Page, please call System Administrator";
    require(TEMPLATE_PATH . "/t_error.php");
    die();
  }
  //check license
  // $class_license = new License();
  // $cek_license = $class_license->isSoftwareActivated();
  $role = new Role();
  $userid = $_SESSION[LOGIN_SESSION];
  $userRole = $role->getByUser($userid);
  $userRoles = [];
  foreach ($userRole as $row) {
    $userRoles[] = $row["roleid"];
  }

  if (in_array('ADMIN', $userRoles)) {
    $filter_dept = null;
    $filter_plant = null;
    $filter_plant2 = null;
  } else {
    $filter_dept = implode("','", $user->getUserDept($userid));
    $filter_plant = implode("','", $user->getUserPlant($userid));
    $filter_plant2 = implode("','", $user->getUserPlant2($userid));
  }

  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $sql = "select count(*) as cnt from tag.t_abnormal where status = 'N' ";
  if (!empty($filter_dept)) {
    $sql .= " and dept_id IN ('" . $filter_dept . "') ";
  }
  if (!empty($filter_plant2)) {
    $sql .= " and plant IN ('" . $filter_plant2 . "') ";
  }
  $badge_new = 0;
  $stmt = $conn->prepare($sql);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $badge_new = $row["cnt"];
    }
  }
  $sql = "select count(*) as cnt from tag.t_abnormal where status IN ('R','P','F') and tag = 'biru' ";
  if (!empty($filter_dept)) {
    $sql .= " and dept_id IN ('" . $filter_dept . "') ";
  }
  if (!empty($filter_plant2)) {
    $sql .= " and plant IN ('" . $filter_plant2 . "') ";
  }
  $badge_list = 0;
  $stmt = $conn->prepare($sql);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $badge_list = $row["cnt"];
    }
  }
  $sql = "select count(*) as cnt from tag.t_abnormal a
  left join tag.m_user_dept d on d.userid = a.abnormal_by where status IN ('R','P','F') and tag = 'merah' ";
  if (!empty($filter_dept)) {
    $sql .= " and d.deptid IN ('" . $filter_dept . "') ";
  }
  if (!empty($filter_plant2)) {
    $sql .= " and a.plant IN ('" . $filter_plant2 . "') ";
  }
  $badge_list2 = 0;
  $stmt = $conn->prepare($sql);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $badge_list2 = $row["cnt"];
    }
  }
  $sql = "select count(*) as cnt from tag.t_abnormal where status IN ('R','P','F')  and tag = 'merah'";
  if (!empty($filter_dept)) {
    $sql .= " and dept_id IN ('" . $filter_dept . "') ";
  }
  if (!empty($filter_plant2)) {
    $sql .= " and plant IN ('" . $filter_plant2 . "') ";
  }
  $badge_list3 = 0;
  $stmt = $conn->prepare($sql);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $badge_list3 = $row["cnt"];
    }
  }
  $sql = "SELECT count(a.*) AS cnt FROM tag.t_abnormal a left join tag.m_plant b on b.plant_id = a.plant
  left join tag.m_user_dept h on h.userid = a.abnormal_by WHERE a.status = 'F' ";
  if (!empty($filter_dept)) {
    $sql .= " and (a.dept_id IN ('" . $filter_dept . "') or h.deptid IN ('" . $filter_dept . "')) ";
  }
  if (!empty($filter_plant2)) {
    $sql .= " and a.plant IN ('" . $filter_plant2 . "') ";
  }
  $badge_list4 = 0;
  $stmt = $conn->prepare($sql);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $badge_list4 = $row["cnt"];
    }
  }
  $sql = "select count(a.*) as cnt from tag.t_abnormal a inner join tag.m_user_dept h on h.userid = a.abnormal_by where a.status IN ('D') ";
  if (!empty($filter_dept)) {
    $sql .= " and h.deptid IN ('" . $filter_dept . "') ";
  }
  if (!empty($filter_plant2)) {
    $sql .= " and a.plant IN ('" . $filter_plant2 . "') ";
  }
  $badge_dec = 0;
  $stmt = $conn->prepare($sql);
  if ($stmt->execute()) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $badge_dec = $row["cnt"];
    }
  }
}

foreach (glob(CONTROLLER_PATH . "/*.php") as $filename) {
  include $filename;
}
