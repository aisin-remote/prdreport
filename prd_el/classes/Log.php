<?php
class Log
{
    public function insertInboundLog($schema, $log_data)
    {
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "INSERT INTO " . $schema . ".t_inbound_api_log(endpoint,payload,response) values(:endpoint,:payload,:response)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":endpoint", $log_data["endpoint"], PDO::PARAM_STR);
        $stmt->bindValue(":payload", $log_data["payload"], PDO::PARAM_STR);
        $stmt->bindValue(":response", $log_data["response"], PDO::PARAM_STR);
        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }
}
