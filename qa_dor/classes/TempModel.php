<?php
class TempModel
{
    public function getList()
    {
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select * from qas.m_tmpl_h";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch()) {
                $result[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $result;
    }
    public function getListModel()
    {
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select distinct mtart from qas.m_tmpl_h where mtart is not null";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch()) {
                $result[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $result;
    }

    public function getHeaderById($id)
    {
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select * from qas.m_tmpl_h where partno = '" . $id . "' ";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch()) {
                $result[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $result;
    }

    public function getGrupById($id)
    {
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select * from qas.m_tmpl_i where partno = '" . $id . "' order by no::integer asc";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch()) {
                $result[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $result;
    }

    public function getGrup($id, $tmpid)
    {
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select * from qas.m_tmpl_i where partno = '" . $tmpid . "' and grupid = '" . $id . "' order by regexp_replace(desc1, '[^0-9]+', '', 'g')::integer asc";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch()) {
                $result[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $result;
    }
    public function countH($id)
    {
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select count(partno) as seq from qas.m_tmpl_h where partno like '" . $id . "%'";
        // die($sql);
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch()) {
                $result = $row["seq"];
            }
        }
        $stmt = null;
        $conn = null;
        return $result;
    }

    public function getItemById($grup, $id)
    {
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select * from qas.m_tmpl_map where partno = '" . $id . "' and grupid = '" . $grup . "' ";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch()) {
                $result[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $result;
    }

    public function getListItemById($id)
    {
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select * from qas.m_tmpl_map where partno = '" . $id . "' order by regexp_replace(cellid, '[^0-9]+', '', 'g')::integer, cellid asc";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch()) {
                $result[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $result;
    }

    public function insertHeader($param = array())
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "insert into qas.m_tmpl_h (partno, name1, crtby, tmpfl, sign_pos, rasio_pos, mtart)
            values ('" . $param["partno"] . "', '" . $param["partname"] . "', '" . LOGIN_SESSION . "', '" . $param["excel"] . "', '" . $param["sign"] . "', '" . $param["rasio"] . "', '" . $param["mtart"] . "') returning partno";
        // echo $sql;
        // die();
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            // $return["id"] = $conn->lastInsertId("partno");
            while ($row = $stmt->fetch()) {
                $return["id"] = $row["partno"];
            }
            $return["status"] = true;
        } else {
            $error = $stmt->errorInfo();
            $return["status"] = false;
            $return["message"] = trim(str_replace("\n", " ", $error[2]));
            error_log($error[2]);
        }
        $stmt = null;
        $conn = null;
        return $return;
    }
    public function copyHeader($id,$newId)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "insert into qas.m_tmpl_h (partno,name1,crtdt,crtby,tmpfl,sign_pos,rasio_pos) select '$newId' as partno,name1,current_timestamp,'ADMIN' as crtby,tmpfl,sign_pos,rasio_pos from qas.m_tmpl_h where partno = '$id' returning partno";
        // echo $sql;
        // die();
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            // $return["id"] = $conn->lastInsertId("partno");
            while ($row = $stmt->fetch()) {
                $return["id"] = $row["partno"];
            }
            $return["status"] = true;
        } else {
            $error = $stmt->errorInfo();
            $return["status"] = false;
            $return["message"] = trim(str_replace("\n", " ", $error[2]));
            error_log($error[2]);
        }
        $stmt = null;
        $conn = null;
        return $return;
    }
    public function copyGrup($id,$newId)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "insert into qas.m_tmpl_i (partno,desc1,grupid,img,no) select '$newId' as partno,desc1,grupid,img,no from qas.m_tmpl_i where partno = '$id' returning partno";
        // echo $sql;
        // die();
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            // $return["id"] = $conn->lastInsertId("partno");
            while ($row = $stmt->fetch()) {
                $return["id"] = $row["partno"];
            }
            $return["status"] = true;
        } else {
            $error = $stmt->errorInfo();
            $return["status"] = false;
            $return["message"] = trim(str_replace("\n", " ", $error[2]));
            error_log($error[2]);
        }
        $stmt = null;
        $conn = null;
        return $return;
    }
    public function copyField($id,$newId)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "insert into qas.m_tmpl_map (partno, grupid, cellid, desc1, cell_map,std_min,std_max,std_uom,dev1,cat1,nominal) select '$newId' as partno, grupid, cellid, desc1, cell_map,std_min,std_max,std_uom,dev1,cat1,nominal from qas.m_tmpl_map where partno = '$id' returning partno";
        // echo $sql;
        // die();
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            // $return["id"] = $conn->lastInsertId("partno");
            while ($row = $stmt->fetch()) {
                $return["id"] = $row["partno"];
            }
            $return["status"] = true;
        } else {
            $error = $stmt->errorInfo();
            $return["status"] = false;
            $return["message"] = trim(str_replace("\n", " ", $error[2]));
            error_log($error[2]);
        }
        $stmt = null;
        $conn = null;
        return $return;
    }

    public function insertGrup($param = array(), $id)
    {
        $return = array();
        // print_r($param["grup"]);
        // die();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "insert into qas.m_tmpl_i (tmpid, desc1, grupid, img) values (";
        $arr_insert = array();
        $i = 0;
        foreach ($param["grup"] as $grup) {
            $i++;
            $arr_insert[] = "'" . $id . "', '" . $grup . "', '" . $i . "', '" . $param["image"][$i - 1] . "'";
        }
        // echo "<pre>";
        // print_r($arr_insert);
        // echo "</pre>";
        // die();
        $sql .= implode("),(", $arr_insert);
        $sql .= ")";
        // echo $sql;
        // die();
        $stmt = $conn->prepare($sql);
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
        return $return;
    }

    public function insertMap($param = array(), $partno, $grupid)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "insert into qas.m_tmpl_map (partno, grupid, cellid, desc1, cell_map,std_min,std_max,std_uom,dev1,cat1) values 
        ('$partno', '$grupid', '" . $param["cellid"] . "', '" . $param["desc1"] . "', '" . $param["field"] . "', '" . $param["std_min"] . "', '" . $param["std_max"] . "', '" . $param["std_uom"] . "', '" . $param["dev1"] . "', '" . $param["cat"] . "')";

        $stmt = $conn->prepare($sql);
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
        return $return;
    }

    public function updateHeader($param = array(), $id)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "update qas.m_tmpl_h set partno = '" . $param["partno"] . "', name1 = '" . $param["partname"] . "', chgby = '" . LOGIN_SESSION . "', chgdt = current_timestamp, tmpfl = '" . $param["excel"] . "', sign_pos = '".$param["sign"]."', rasio_pos = '".$param["rasio"]."', mtart = '".$param["mtart"]."' where partno = '$id' ";
        $stmt = $conn->prepare($sql);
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
        return $return;
    }

    public function updateGrup($param = array(), $id)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $conn->exec("DELETE from qas.m_tmpl_i where tmpid = $id ");
        $sql = "insert into qas.m_tmpl_i (tmpid, desc1, grupid, img) values ";
        $arr_insert = array();
        $i = 0;
        foreach ($param["grup"] as $grup) {
            $arr_insert[] = "((select max(tmpid) from qas.m_tmpl_h), '" . $grup . "', '" . $i + 1 . "', '" . $param["image"][$i] . "')";
            $i++;
        }
        $sql .= implode(",", $arr_insert);
        // echo $sql;
        // die();
        $stmt = $conn->prepare($sql);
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
        return $return;
    }

    public function updateMap($param = array(), $partno, $grupid)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $conn->exec("DELETE from qas.m_tmpl_map where partno = '" . $param["partno"] . "' and grupid = '" . $param["grupid"] . "'");
        $sql = "insert into qas.m_tmpl_map (partno, grupid, cellid, desc1, cell_map,std_min,std_max,std_uom,dev1,cat1) values ";
        $arr_insert = array();
        $i = 0;
        foreach ($param["field"] as $field) {
            if (!empty($field)) {
                $arr_insert[] = "('" . $partno . "', '" . $grupid . "', " . $param["cellid"][$i] . ", '" . $param["desc"][$i] . "', '" . $field . "', '" . $param["std_min"][$i] . "', '" . $param["std_max"][$i] . "', '" . $param["std_uom"][$i] . "', '" . $param["dev1"][$i] . "', '" . $param["cat"][$i] . "')";
                $i++;
            }
        }

        $sql .= implode(",", $arr_insert);
        $stmt = $conn->prepare($sql);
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
        return $return;
    }

    public function countGrup($id)
    {
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select count(*) from qas.m_tmpl_i where tmpid = $id ";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch()) {
                $result[] = $row;
            }
        }
        $stmt = null;
        $conn = null;
        return $result;
    }

    public function mapIsExist($partno, $grupid, $cellid)
    {
        $return = false;
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select count(*) as cnt from qas.m_tmpl_map where partno = '$partno' and grupid = '$grupid' and cellid = '$cellid' ";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $count = intval($row["cnt"]);
            }
        }
        if ($count > 0) {
            $return = true;
        }
        $stmt = null;
        $conn = null;
        return $return;
    }
    public function deleteTmpl($id) {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "delete from qas.m_tmpl_h where partno = '$id' ";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            $conn->exec("delete from qas.m_tmpl_i where partno = '$id'");
            $conn->exec("delete from qas.m_tmpl_map where partno = '$id'");
            $return["status"] = true;
        } else {
            $error = $stmt->errorInfo();
            $return["status"] = false;
            $return["message"] = trim(str_replace("\n", " ", $error[2]));
            error_log($error[2]);
        }
        $stmt = null;
        $conn = null;
        return $return;
    }
}
?>