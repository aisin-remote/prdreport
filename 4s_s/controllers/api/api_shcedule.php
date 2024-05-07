<?php
if ($action == "api_schedule_tv") {
    $dept = new Dept();
    $mach = new Mach();

    $from = date("Ymd", strtotime("-1 month"));
    $to = date("Ymd");

    $data["dept"] = $dept->getList();
    $data["line"] = $mach->getLine("mach");
    require(TEMPLATE_PATH . "/t_schedule.php");
}
if ($action == "api_get_schedule") {
    $param = $_REQUEST;
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select docno,tag,dept_id,finder,abnormal,loc_code,abnormal_dt,plan_dt 
    from tag.t_abnormal
    where status in ('P','P1') and close_dt is null ";
    if (!empty($param["date_from"]) && !empty($param["date_to"])) {
        $sql .= " AND to_char(abnormal_dt, 'YYYYMMDD') between '".$param["date_from"]."' and '".$param["date_to"]."'";
    }
    if (!empty($param["dept"])) {
        $sql .= " AND dept_id = '".$param["dept"]."' ";
    }
    if (!empty($param["line"])) {
        $sql .= " AND loc_code LIKE '%".$param["line"]."%' ";
    }
    $sql .= " order by docno asc ";
    $stmt = $conn->prepare($sql);
    $i = 0;
    $data_main = [];
    if ($stmt->execute()) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $date1 = (strtotime($row["abnormal_dt"]) * 1000);
            $date2 = (strtotime($row["plan_dt"]) * 1000);
            $data = [];
            $data["x"] = $row["dept_id"] . " - " . $row["loc_code"];
            $data["y"] = [$date1, $date2];
            if ((strtotime(date("Y-m-d H:i:s")) * 1000) > $date2) {
                $data["fillColor"] = "#6b32a8";
            } else if ((strtotime(date("Y-m-d H:i:s")) * 1000) <= $date2) {
                $data["fillColor"] = "#32a852";
            }
            $data_main[$i] = $data;

            $i++;
            // $return[] = $row;
        }
    }
    $stmt = null;
    $conn = null;

    $return["data_chart"] = $data_main;

    echo json_encode($return);
}
