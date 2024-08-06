<?php
if ($action == "api_get_pdsno") {
    $param = $_REQUEST;
    $return = array();
    $date_from = date('Y-m-d H:i', strtotime('-6 hour', strtotime($param["date"])));
    $date_to = date('Y-m-d H:i', strtotime('+6 hour', strtotime($param["date"])));
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select pdsno from t_io_ldlist_h where lifnr = '".$param["cust"]."' and cycle1 = '".$param["cc"]."' and trim(rcvar) = '".$param["area"]."' 
    and to_char(crt_dt, 'yyyy-mm-dd HH:mm') between '$date_from' and '$date_to' ";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $return[] = trim($row["pdsno"]);
        }
    }
    $stmt = null;
    $conn = null;
    if (empty($return)) {
        $data["status"] = "failed";
        $data["message"] = "Data tidak ditemukan!";
    } else {
        $data["status"] = "success";
        $data["message"] = "Berhasil mengambil data!";
        $data["data"] = $return;
    }
    echo json_encode($data);
}