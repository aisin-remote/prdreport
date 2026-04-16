<?php
class Param
{
    public function getListInputProdQtyParam()
    {
        $return = [];
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT * FROM mach.m_param WHERE pid = 'INPUT_PRD_QTY' ORDER BY seq ASC";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $return[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }

    public function saveInputProdQtyParam($param)
    {
        $return = ["status" => false, "message" => ""];
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);

        foreach ($param as $row) {
            // Create (?, ?, ?, ?, ?) for each row
            $placeholders[] = "(?, ?, ?, ?, ?)";

            // Add values in the exact order: pid, seq, pval1, pval2, usrid
            $values[] = 'INPUT_PRD_QTY';
            $values[] = $row['seq'];
            $values[] = $row['pval1'];
            $values[] = $row['pval2'];
            $values[] = $row['usrid'];
        }

        $sql = "INSERT INTO mach.m_param (pid, seq, pval1, pval2, usrid)
                VALUES " . implode(',', $placeholders) . "
                ON CONFLICT ON CONSTRAINT m_param_pkey 
                DO UPDATE SET 
                    pval1 = EXCLUDED.pval1, 
                    pval2 = EXCLUDED.pval2, 
                    usrid = EXCLUDED.usrid";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute($values)) {
            $return["status"] = true;
            $return["message"] = "Data saved successfully";
        } else {
            $return["message"] = "Failed to save data";
        }
        $stmt = null;
        $conn = null;
        return $return;
    }
}
