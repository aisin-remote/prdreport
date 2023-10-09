<?php
class Summary
{
    function getSummary1($start_date, $end_date)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT a.date1, a.shift, a.type1, TO_CHAR(a.date1, 'DD') as tanggal,
                (select count(result1) from qas_ant.t_trn_itm where result1 = 'OK' and date1 = a.date1 and shift = a.shift and type1 = a.type1) as ok_qty,
                (select count(result1) from qas_ant.t_trn_itm where date1 = a.date1 and shift = a.shift and type1 = a.type1) as tot_qty
                FROM qas_ant.t_trn_itm a
                WHERE a.date1 BETWEEN '$start_date' AND '$end_date'
                GROUP BY a.date1, a.shift, a.type1
                ORDER BY a.date1 ASC, a.shift ASC, a.type1 ASC ";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                if ($row["type1"] === "F") {
                    $row["type1"] = "First";
                } elseif ($row["type1"] === "L") {
                    $row["type1"] = "Last";
                }

                if ($row["tot_qty"] !== $row["ok_qty"]) {
                    $row["color"] = "red";
                    $row["icon"] = "close";
                    $row["ind"] = "X";
                } else if ($row["tot_qty"] === $row["ok_qty"]) {
                    $row["color"] = "green";
                    $row["icon"] = "circle";
                    $row["ind"] = "O";
                }

                $return[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }

    function getSummary2($start_date, $end_date)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT a.date1, a.shift, a.type1, TO_CHAR(a.date1, 'DD') as tanggal,
                (select count(result1) from qas_ant.t_trn_itm where result1 = 'OK' and date1 = a.date1 and shift = a.shift and type1 = a.type1) as ok_qty,
                (select count(result1) from qas_ant.t_trn_itm where date1 = a.date1 and shift = a.shift and type1 = a.type1) as tot_qty
                FROM qas_ant.t_trn_itm a
                WHERE a.date1 BETWEEN '$start_date' AND '$end_date'
                GROUP BY a.date1, a.shift, a.type1
                ORDER BY a.date1 ASC, a.shift ASC, a.type1 ASC ";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                if ($row["type1"] === "F") {
                    $row["type1"] = "First";
                } elseif ($row["type1"] === "L") {
                    $row["type1"] = "Last";
                }

                if ($row["tot_qty"] !== $row["ok_qty"]) {
                    $row["color"] = "red";
                    $row["icon"] = "close";
                    $row["ind"] = "X";
                } else if ($row["tot_qty"] === $row["ok_qty"]) {
                    $row["color"] = "green";
                    $row["icon"] = "circle";
                    $row["ind"] = "O";
                }

                $return[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }

    function getSummary3($start_date, $end_date)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT a.date1, a.shift, a.type1, TO_CHAR(a.date1, 'DD') as tanggal,
                (select count(result1) from qas_ant.t_trn_itm where result1 = 'OK' and date1 = a.date1 and shift = a.shift and type1 = a.type1) as ok_qty,
                (select count(result1) from qas_ant.t_trn_itm where date1 = a.date1 and shift = a.shift and type1 = a.type1) as tot_qty
                FROM qas_ant.t_trn_itm a
                WHERE a.date1 BETWEEN '$start_date' AND '$end_date'
                GROUP BY a.date1, a.shift, a.type1
                ORDER BY a.date1 ASC, a.shift ASC, a.type1 ASC ";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                if ($row["type1"] === "F") {
                    $row["type1"] = "First";
                } elseif ($row["type1"] === "L") {
                    $row["type1"] = "Last";
                }

                if ($row["tot_qty"] !== $row["ok_qty"]) {
                    $row["color"] = "red";
                    $row["icon"] = "close";
                    $row["ind"] = "X";
                } else if ($row["tot_qty"] === $row["ok_qty"]) {
                    $row["color"] = "green";
                    $row["icon"] = "circle";
                    $row["ind"] = "O";
                }
                $return[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }

    function getSummary4($start_date, $end_date)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT a.date1, a.shift, a.type1, TO_CHAR(a.date1, 'DD') as tanggal,
                (select count(result1) from qas_ant.t_trn_itm where result1 = 'OK' and date1 = a.date1 and shift = a.shift and type1 = a.type1) as ok_qty,
                (select count(result1) from qas_ant.t_trn_itm where date1 = a.date1 and shift = a.shift and type1 = a.type1) as tot_qty
                FROM qas_ant.t_trn_itm a
                WHERE a.date1 BETWEEN '$start_date' AND '$end_date'
                GROUP BY a.date1, a.shift, a.type1
                ORDER BY a.date1 ASC, a.shift ASC, a.type1 ASC ";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                if ($row["type1"] === "F") {
                    $row["type1"] = "First";
                } elseif ($row["type1"] === "L") {
                    $row["type1"] = "Last";
                }

                if ($row["tot_qty"] !== $row["ok_qty"]) {
                    $row["color"] = "red";
                    $row["icon"] = "close";
                    $row["ind"] = "X";
                } else if ($row["tot_qty"] === $row["ok_qty"]) {
                    $row["color"] = "green";
                    $row["icon"] = "circle";
                    $row["ind"] = "O";
                }

                $return[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }

    function getShift($start_date, $end_date)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "SELECT a.date1, a.shift, TO_CHAR(a.date1, 'DD') as day1
                FROM qas_ant.t_trn_itm a
                WHERE a.date1 BETWEEN '$start_date' AND '$end_date'
                GROUP BY a.date1, a.shift
                ORDER BY a.date1 ASC, a.shift ASC ";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                if ($row["shift"] === "1") {
                    $row["shift"] = "Pagi";
                } elseif ($row["shift"] === "2") {
                    $row["shift"] = "Malam";
                }

                $return[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $return;
    }
}
?>