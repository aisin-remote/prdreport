<?php
if ($action == "line_status") {
  $template["group"] = "Transaction";
  $template["menu"] = "Line Status";
  $line = new Line();
  $mach = new Mach();
  $log = new Log();

  if (isset($_GET["status"])) {
    $line_id = $_GET["line"];
    $status = $_GET["status"];
    $response = $line->updateStatus($line_id, $status);
    if ($response == true) {
      $lines = $line->getLineById($line_id);
      // if ($status == 5) {
      //   $api_status = 1;
      // } else {
      //   $api_status = 0;
      // }
      $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
      $api_url = "https://avicenna.aiia.co.id/line/status/" . urlencode($lines[0]["name1"]) . "/" . $api_status;
      
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, $api_url);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Timeout 10 detik agar sistem tidak hang jika API lambat
      
      // Opsional: Jika server Anda mengalami masalah validasi SSL/Sertifikat HTTPS, 
      // hapus tanda komentar (//) pada baris di bawah ini:
      // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
      
      $api_response = curl_exec($ch);
      $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
      $log->insertInboundLog("public", ["endpoint" => $api_url, "payload" => $json_data, "response" => $api_response]);
      curl_close($ch);
      $conn->exec("UPDATE m_prd_mach SET stats = $status WHERE line_id = '$line_id' ");
    }
  }

  $status = $line->getListStatus();
  $data["line"] = $line->getLine();
  require(TEMPLATE_PATH . "/t_line_st.php");
}
