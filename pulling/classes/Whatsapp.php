<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Whatsapp
 *
 * @author Dheo
 */
class Whatsapp {

  protected $token_ruang_wa = "";
  protected $url_api_ruang_wa = "https://app.fastwa.com/api/v1/4D9AF7CE224B91C9CE14FFDDB55D248D/";

  public function __construct() {
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "SELECT pval1 as token_wa FROM m_param WHERE pid = 'TOKEN_WA' AND seq = '1'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $this->token_ruang_wa = $row["token_wa"];
      }
    }
    $stmt = null;
    $conn = null;
  }

  public function checkDeviceRuangWA() {

    $curl = curl_init();
    $url = $this->url_api_ruang_wa . "device";

    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_HEADER => 0,
        CURLOPT_RETURNTRANSFER => 1,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_POST => 1,
        CURLOPT_POSTFIELDS => array(
            'token' => $this->token_ruang_wa
        ),
        CURLOPT_HTTPHEADER => "Content-Type: application/x-www-form-urlencoded"
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    return json_decode($response)->message;
  }

  public function sendViaRuangWA($number, $message) {

    $curl = curl_init();
    $url = $this->url_api_ruang_wa . "send_text";

    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_HEADER => 0,
        CURLOPT_RETURNTRANSFER => 1,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_POST => 1,
        CURLOPT_POSTFIELDS => array(
            'api_key' => $this->token_ruang_wa,
            'phone' => $number,
            'message' => $message,
        ),
        CURLOPT_HTTPHEADER => array(
            'Content-Type' => "application/x-www-form-urlencoded"
        )
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);
    if (!empty($err)) {
      $this->writeLog($err);
    }
    $this->writeLog($response);
    curl_close($curl);

    return json_decode($response)->status; /* sent || error */
  }

  public function generateQrCodeRuangWA() {

    $curl = curl_init();
    $url = $this->url_api_ruang_wa . "qrcode";
    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_HEADER => 0,
        CURLOPT_RETURNTRANSFER => 1,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_POST => 1,
        CURLOPT_POSTFIELDS => array(
            'token' => $this->token_ruang_wa
        ),
        CURLOPT_HTTPHEADER => array(
            'Content-Type' => "application/x-www-form-urlencoded"
        )
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);
    return json_decode($response);
  }

  public function writeLog($message) {
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "INSERT INTO t_wa_log (text1) values (:message)";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":message", $message, PDO::PARAM_STR);
    if ($stmt->execute()) {
      $return["status"] = true;
    } else {
      $error = $stmt->errorInfo();
      $return["status"] = false;
      $return["message"] = trim(str_replace("\n", " ", $error[2]));
    }
    $stmt = null;
    $conn = null;
  }
}

?>