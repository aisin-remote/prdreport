<?php
class Logger
{
    public function insert($param = array())
    {
        $return = array();
        if (empty($param)) {
            $return["status"] = false;
            $return["message"] = "Data Empty";
        } else {
            $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
            $sql = "INSERT INTO body.t_log_api (endpoint, body, response, status) "
                . "values (:endpoint, :body, :response, :status) ";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(":endpoint", $param["endpoint"], PDO::PARAM_STR);
            $stmt->bindValue(":body", $param["body"], PDO::PARAM_STR);
            $stmt->bindValue(":response", $param["response"], PDO::PARAM_STR);
            $stmt->bindValue(":status", $param["status"], PDO::PARAM_STR);

            if ($stmt->execute()) {
                $return["status"] = true;
            } else {
                $error = $stmt->errorInfo();
                $return["status"] = false;
                $return["message"] = trim(str_replace("\n", " ", $error[2]));
                error_log($error[2]);
            }
            $stmt = null;
            $conn = null;
        }
        return $return;
    }
}