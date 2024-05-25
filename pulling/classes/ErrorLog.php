<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of ErrorLog
 *
 * @author Dheo
 */
class ErrorLog {

  //put your code here
  public function insertErrorQueryLog($qtext, $errtx) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "INSERT INTO t_query_error_log (qtext,errtx) VALUES (:qtext,:errtx)";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":qtext", $qtext, PDO::PARAM_STR);
    $stmt->bindValue(":errtx", $errtx, PDO::PARAM_STR);
    try {
      $stmt->execute();
      $return["status"] = true;
    } catch (Exception $ex) {
      $return["status"] = false;
      $return["message"] = $ex->getMessage();
    }
    $stmt = null;
    $conn = null;
    return $return;
  }
}
