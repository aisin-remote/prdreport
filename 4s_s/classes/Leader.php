<?php
class Leader {
    public function getList()
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.dept_id,b.desc1,string_agg(c.name1,', ') as ldr_name from tag.m_leader a 
        left join tag.m_dept b on b.dept_id = a.dept_id
        left join mach.m_user c on c.usrid = a.usrid
        group by a.dept_id, b.desc1";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $return[] = $row;
        }
        }
        $conn = null;
        $stmt = null;
        return $return;
    }
    public function getListDtl($dept)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select a.*,c.name1 from tag.m_leader a 
        left join mach.m_user c on c.usrid = a.usrid
        where a.dept_id = '$dept'";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $return[] = $row;
        }
        }
        $conn = null;
        $stmt = null;
        return $return;
    }
    public function getLdrById($id)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "select * from tag.m_leader
        where dept_id = '$id'";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $return[] = $row;
        }
        }
        $conn = null;
        $stmt = null;
        return $return;
    }
    public function insert($param)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "insert into tag.m_leader (dept_id,usrid) values ('" . $param["dept_id"] . "', '" . $param["usrid"] . "')";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
        $return["status"] = true;
        } else {
        $return["status"] = false;
        $return["message"] = $stmt->errorInfo();
        }
        $conn = null;
        $stmt = null;
        return $return;
    }
    public function update($param)
    {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "update tag.m_leader set dept_id = '" . $param["dept_id"] . "', usrid = '" . $param["usrid"] . "' 
        where dept_id = '" . $param["id"] . "'";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
        $return["status"] = true;
        } else {
        $return["status"] = false;
        $return["message"] = $stmt->errorInfo()[2];
        }
        $conn = null;
        $stmt = null;
        return $return;
    }
    public function delete($dept_id) {
        $return = array();
        $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
        $sql = "delete from tag.m_leader where dept_id = '$dept_id' ";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
        $return["status"] = true;
        } else {
        $return["status"] = false;
        $return["message"] = $stmt->errorInfo()[2];
        }
        $conn = null;
        $stmt = null;
        return $return;
    }
}