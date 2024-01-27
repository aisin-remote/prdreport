<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
if ($action == "t_component_ng") {
  $data = [];
  $template["group"] = "Transaction";
  $template["menu"] = "Component NG";
  $production = new Production();
  $data["lines"] = $production->getListLine();
  $data["shifts"] = $production->getListShift();
  if (isset($_POST["save"])) {

    $param = $_POST;
    $param["werks"] = "JE10";
    if ($param["line_id"] == "E11" || $param["line_id"] == "E12") {
      $param["lgort"] = "ASMP";
    } else if ($param["line_id"] == "E13") {
      $param["lgort"] = "ASIP";
    } else if ($param["line_id"] == "E14") {
      $param["lgort"] = "ASAN";
    }
    $param["crtby"] = $_SESSION[LOGIN_SESSION];
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "INSERT INTO t_component_ng (matnr, charg, werks, lgort, clabs, line_id, prd_dt, shift, crtdt, crtby) VALUES (:matnr, :charg, :werks, :lgort, :clabs, :line_id, :prd_dt, :shift, CURRENT_TIMESTAMP, :crtby);";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":matnr", $param["matnr"], PDO::PARAM_STR);
    $stmt->bindValue(":charg", $param["matnr"], PDO::PARAM_STR);
    $stmt->bindValue(":werks", $param["werks"], PDO::PARAM_STR);
    $stmt->bindValue(":lgort", $param["lgort"], PDO::PARAM_STR);
    $stmt->bindValue(":clabs", $param["clabs"], PDO::PARAM_STR);
    $stmt->bindValue(":line_id", $param["line_id"], PDO::PARAM_STR);
    $stmt->bindValue(":prd_dt", $param["prd_dt"], PDO::PARAM_STR);
    $stmt->bindValue(":shift", $param["shift"], PDO::PARAM_STR);
    $stmt->bindValue(":crtby", $param["crtby"], PDO::PARAM_STR);
    try {
      $stmt->execute();
      $message = "Component NG Posted";
      header("Location: ?action=" . $action . "&success=$message");
      die();
    } catch (Exception $ex) {
      $message = trim(str_replace("\n", " ", $ex->getMessage()));
      header("Location: ?action=" . $action . "&error=$message");
      die();
    }
  }
  require( TEMPLATE_PATH . "/t_comp_ng_edit.php" );
}

if ($action == "r_component_ng") {
  $production = new Production();
  $list = [];
  $template["group"] = "Report";
  $template["menu"] = "Component NG";
  $date_from = date("Ymd", strtotime(date("Y-m-d") . " -7 day"));
  if (!empty($_GET["date_from"])) {
    $date_from = $_GET["date_from"];
  }
  $date_to = date("Ymd");
  if (!empty($_GET["date_to"])) {
    $date_to = $_GET["date_to"];
  }
  $shift = null;
  if (!empty($_GET["shift"])) {
    $shift = $_GET["shift"];
  }
  $line_id = null;
  if (!empty($_GET["line_id"])) {
    $line_id = $_GET["line_id"];
  }
  $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
  $sql = "SELECT a.*, b.name1 as maktx, b.backno, c.name1 as line_name, d.pval1 as shift_name FROM t_component_ng a "
          . "INNER JOIN wms.m_mara b ON b.matnr = a.matnr "
          . "INNER JOIN m_prd_line c ON c.line_id = a.line_id AND c.line_ty = 'ECU' "
          . "INNER JOIN m_param d ON d.pid = 'SHIFT' and d.seq = a.shift "
          . "WHERE 1=1 AND to_char(a.prd_dt, 'YYYYMMDD') between '$date_from' AND '$date_to' ";
  if (!empty($shift)) {
    $sql .= " AND a.shift = '$shift' ";
  }
  if (!empty($line_id)) {
    $sql .= " AND a.line_id = '$line_id' ";
  }
  $stmt = $conn->prepare($sql);
  try {
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $list[] = $row;
    }
  } catch (Exception $ex) {
    $error = trim(str_replace("\n", " ", $ex->getMessage()));
  }
  $shiftlist = $production->getListShift();
  $line = $production->getListLine();
  require( TEMPLATE_PATH . "/t_comp_ng_rep.php" );
}
?>