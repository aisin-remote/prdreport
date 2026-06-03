<?php
class Tag
{
  public function generateDocNo($plant)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select COALESCE(MAX (LEFT(docno,10)::bigint), cast(to_char(current_timestamp, 'YYMMDD')||'0000' as bigint)) + 1 as lastid
        from tag.t_abnormal where docno like to_char(current_timestamp, 'YYMMDD')||'%' and plant = '$plant'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return = $row["lastid"];
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }
  public function getTagByPlant($plant) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select docno from tag.t_abnormal where plant = '$plant' ";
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
  public function getTagByLoc($plant,$loc) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select docno from tag.t_abnormal where plant = '$plant' and loc_code like '%$loc' ";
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
  public function getTagByDept($dept) {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select docno from tag.t_abnormal where dept_id = '$dept' ";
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
  public function getListByDocno($docno)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.*, to_char(a.abnormal_dt, 'DD-MM-YYYY') as date1, b.desc1 as dept_name, to_char(a.plan_dt, 'DD-MM-YYYY') as date2, c.desc1, to_char(a.signa_dt, 'DD-MM-YYYY') as signadt, to_char(a.signb_dt, 'DD-MM-YYYY') as signbdt, to_char(a.signc_dt, 'DD-MM-YYYY') as signcdt, to_char(a.close_dt, 'DD-MM-YYYY') as closedt,c.suffix1
    from tag.t_abnormal a
    left join tag.m_dept b on b.dept_id = a.dept_id 
    left join tag.m_plant c on c.plant_id = a.plant
    where a.docno IN ('" . implode("','", $docno) . "')";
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
  public function getListByStats($date_from,$date_to,$status, $dept, $plant)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.docno,a.abnormal,a.tag,a.no_tag,a.improve,a.remarks,a.pic,a.status2,a.dept_id,a.plant,a.finder,c.desc1,a.loc_code, to_char(a.abnormal_dt, 'DD-MM-YYYY') as date1, b.desc1 as dept_name, to_char(a.plan_dt, 'DD-MM-YYYY') as date2, c.desc1, to_char(a.signa_dt, 'DD-MM-YYYY') as signadt, to_char(a.signb_dt, 'DD-MM-YYYY') as signbdt, to_char(a.signc_dt, 'DD-MM-YYYY') as signcdt, to_char(a.close_dt, 'DD-MM-YYYY') as closedt
    from tag.t_abnormal a
    left join tag.m_dept b on b.dept_id = a.dept_id 
    left join tag.m_plant c on c.plant_id = a.plant
    inner join tag.m_user_dept h on h.userid = a.abnormal_by
    where a.status IN ('" . implode("','", $status) . "') ";
    if (!empty($date_from) && !empty($date_to)) {
      $sql .= " AND TO_CHAR(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' ";
    }
    if (!empty($dept)) {
      $sql .= " and h.deptid IN ('" . $dept . "') ";
    }
    if (!empty($plant)) {
      $sql .= " and a.plant IN ('" . $plant . "') ";
    }
    $sql .= " order by a.docno desc";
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
  public function getListByStatsDept($date_from,$date_to,$status, $dept, $plant)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.docno,a.abnormal,a.tag,a.no_tag,a.improve,a.remarks,a.pic,a.status2,a.dept_id,a.plant,a.finder,c.desc1,a.loc_code, to_char(a.abnormal_dt, 'DD-MM-YYYY') as date1, b.desc1 as dept_name, to_char(a.plan_dt, 'DD-MM-YYYY') as date2, c.desc1, to_char(a.signa_dt, 'DD-MM-YYYY') as signadt, to_char(a.signb_dt, 'DD-MM-YYYY') as signbdt, to_char(a.signc_dt, 'DD-MM-YYYY') as signcdt, to_char(a.close_dt, 'DD-MM-YYYY') as closedt
    from tag.t_abnormal a
    left join tag.m_dept b on b.dept_id = a.dept_id 
    left join tag.m_plant c on c.plant_id = a.plant
    inner join tag.m_user_dept h on h.userid = a.abnormal_by
    where a.status IN ('" . implode("','", $status) . "') and a.tag = 'biru' ";
    if (!empty($date_from) && !empty($date_to)) {
      $sql .= " AND TO_CHAR(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' ";
    }
    if (!empty($dept)) {
      $sql .= " and h.deptid IN ('" . $dept . "') ";
    }
    if (!empty($plant)) {
      $sql .= " and a.plant IN ('" . $plant . "') ";
    }
    $sql .= " order by a.docno desc";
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
  public function getListByStatsDepttoOther($date_from,$date_to,$status, $dept, $plant)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.docno,a.abnormal,a.tag,a.no_tag,a.improve,a.remarks,a.pic,a.status2,a.dept_id,a.plant,a.finder,c.desc1,a.loc_code, to_char(a.abnormal_dt, 'DD-MM-YYYY') as date1, b.desc1 as dept_name, to_char(a.plan_dt, 'DD-MM-YYYY') as date2, c.desc1, to_char(a.signa_dt, 'DD-MM-YYYY') as signadt, to_char(a.signb_dt, 'DD-MM-YYYY') as signbdt, to_char(a.signc_dt, 'DD-MM-YYYY') as signcdt, to_char(a.close_dt, 'DD-MM-YYYY') as closedt
    from tag.t_abnormal a
    left join tag.m_dept b on b.dept_id = a.dept_id 
    left join tag.m_plant c on c.plant_id = a.plant
    left join tag.m_user_dept h on h.userid = a.abnormal_by
    where a.status IN ('" . implode("','", $status) . "') and a.tag = 'merah' ";
    if (!empty($date_from) && !empty($date_to)) {
      $sql .= " AND TO_CHAR(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' ";
    }
    if (!empty($dept)) {
      $sql .= " and h.deptid IN ('" . $dept . "') ";
    }
    if (!empty($plant)) {
      $sql .= " and a.plant IN ('" . $plant . "') ";
    }
    $sql .= " order by a.docno desc";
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
  public function getListByStatsOthertoDept($date_from,$date_to,$status, $dept, $plant)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.docno,a.abnormal,a.tag,a.no_tag,a.improve,a.remarks,a.pic,a.status2,a.dept_id,a.plant,a.finder,c.desc1,a.loc_code, to_char(a.abnormal_dt, 'DD-MM-YYYY') as date1, b.desc1 as dept_name, to_char(a.plan_dt, 'DD-MM-YYYY') as date2, c.desc1, to_char(a.signa_dt, 'DD-MM-YYYY') as signadt, to_char(a.signb_dt, 'DD-MM-YYYY') as signbdt, to_char(a.signc_dt, 'DD-MM-YYYY') as signcdt, to_char(a.close_dt, 'DD-MM-YYYY') as closedt
    from tag.t_abnormal a
    left join tag.m_dept b on b.dept_id = a.dept_id 
    left join tag.m_plant c on c.plant_id = a.plant
    inner join tag.m_user_dept h on h.userid = a.abnormal_by
    where a.status IN ('" . implode("','", $status) . "') and a.tag = 'merah' ";
    if (!empty($date_from) && !empty($date_to)) {
      $sql .= " AND TO_CHAR(a.abnormal_dt, 'YYYYMMDD') BETWEEN '$date_from' AND '$date_to' ";
    }
    if (!empty($dept)) {
      $sql .= " and a.dept_id IN ('" . $dept . "') ";
    }
    if (!empty($plant)) {
      $sql .= " and a.plant IN ('" . $plant . "') ";
    }
    $sql .= " order by a.docno desc";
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
  public function getById($docno)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.*, to_char(a.abnormal_dt, 'DD-MM-YYYY') as date1, b.desc1 as dept_name, to_char(a.plan_dt, 'DD-MM-YYYY') as date2, c.desc1, to_char(a.signa_dt, 'DD-MM-YYYY') as signadt, to_char(a.signb_dt, 'DD-MM-YYYY') as signbdt, to_char(a.signc_dt, 'DD-MM-YYYY') as signcdt, to_char(a.close_dt, 'DD-MM-YYYY') as closedt
    from tag.t_abnormal a
    left join tag.m_dept b on b.dept_id = a.dept_id 
    left join tag.m_plant c on c.plant_id = a.plant
    where a.no_tag = :notag ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':notag', $docno, PDO::PARAM_STR);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return = $row;
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }
  public function getById1($docno)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select a.*, d.deptid as user_dept_id, to_char(a.abnormal_dt, 'DD-MM-YYYY') as date1, b.desc1 as dept_name, to_char(a.plan_dt, 'DD-MM-YYYY') as date2, c.desc1, to_char(a.signa_dt, 'DD-MM-YYYY') as signadt, to_char(a.signb_dt, 'DD-MM-YYYY') as signbdt, to_char(a.signc_dt, 'DD-MM-YYYY') as signcdt, to_char(a.close_dt, 'DD-MM-YYYY') as closedt
    from tag.t_abnormal a
    left join tag.m_dept b on b.dept_id = a.dept_id 
    left join tag.m_plant c on c.plant_id = a.plant
    left join tag.m_user_dept d on d.userid = a.abnormal_by
    where a.docno = :notag ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':notag', $docno, PDO::PARAM_STR);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return = $row;
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }
  public function getByTag($tag)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select docno from tag.t_abnormal where UPPER(TRIM(no_tag)) = UPPER(TRIM(:tag)) and status <> 'C' ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':tag', $tag, PDO::PARAM_STR);
    if ($stmt->execute()) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $return = $row;
      }
    }
    $stmt = null;
    $conn = null;
    return $return;
  }
  public function insert($param,$dept)
  {
    $loc = $param["line"] . " - " . $param["area"] . " " . $param["loc"];
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "insert into tag.t_abnormal (docno,tag,dept_id,finder,loc_code,abnormal,abnormal_dt,abnormal_by,status,lat1,long1,img,plant,no_tag,status2,type1) values (:docno,:tag,:dept_id,:finder,:loc_code,:abnormal,:date,:abnormal_by,:status,:lat1,:long1,:img,:plant,:no_tag,:status2,:type1)";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":docno", $param["docno"], PDO::PARAM_STR);
    $stmt->bindValue(":tag", $param["color"], PDO::PARAM_STR);
    $stmt->bindValue(":dept_id", $dept, PDO::PARAM_STR);
    $stmt->bindValue(":finder", $param["finder"], PDO::PARAM_STR);
    $stmt->bindValue(":loc_code", $loc, PDO::PARAM_STR);
    $stmt->bindValue(":abnormal", $param["abnormal"], PDO::PARAM_STR);
    $stmt->bindValue(":date", $param["date"], PDO::PARAM_STR);
    $stmt->bindValue(":abnormal_by", $_SESSION[LOGIN_SESSION], PDO::PARAM_STR);
    $stmt->bindValue(":status", $param["status"], PDO::PARAM_STR);
    $stmt->bindValue(":lat1", $param["lat"], PDO::PARAM_STR);
    $stmt->bindValue(":long1", $param["long"], PDO::PARAM_STR);
    $stmt->bindValue(":img", $param["img"], PDO::PARAM_STR);
    $stmt->bindValue(":plant", $param["plant"], PDO::PARAM_STR);
    $stmt->bindValue(":no_tag", $param["notag"], PDO::PARAM_STR);
    $stmt->bindValue(":status2", $param["status2"], PDO::PARAM_STR);
    $stmt->bindValue(":type1", $param["type1"], PDO::PARAM_STR);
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

  public function update($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "update tag.t_abnormal set improve = :improve, plan_dt = :plan_dt, pic = :pic, plan_by = :plan_by, status = :status, status2 = :status2 where docno = :docno ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":docno", $param["docno"], PDO::PARAM_STR);
    $stmt->bindValue(":improve", $param["improve"], PDO::PARAM_STR);
    $stmt->bindValue(":plan_dt", $param["plan_dt"], PDO::PARAM_STR);
    $stmt->bindValue(":pic", $param["pic"], PDO::PARAM_STR);
    $stmt->bindValue(":plan_by", $_SESSION[LOGIN_SESSION], PDO::PARAM_STR);
    $stmt->bindValue(":status", $param["status"], PDO::PARAM_STR);
    $stmt->bindValue(":status2", $param["status2"], PDO::PARAM_STR);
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
  public function update2($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "update tag.t_abnormal set status = :status,remarks = :remarks, status2 = :status2 where docno = :docno ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":docno", $param["docno"], PDO::PARAM_STR);
    $stmt->bindValue(":status", $param["status"], PDO::PARAM_STR);
    $stmt->bindValue(":remarks", $param["alasan"], PDO::PARAM_STR);
    $stmt->bindValue(":status2", $param["status2"], PDO::PARAM_STR);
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

  public function update3($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "update tag.t_abnormal set improve = :improve, plan_dt = :plan_dt, pic = :pic, plan_by = :plan_by, status = :status, status2 = :status2, img2 = :img2, remark_delay = :reason, edit_by = '".$_SESSION[LOGIN_SESSION]."' where docno = :docno ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":docno", $param["docno"], PDO::PARAM_STR);
    $stmt->bindValue(":improve", $param["improve"], PDO::PARAM_STR);
    $stmt->bindValue(":plan_dt", $param["plan_dt"], PDO::PARAM_STR);
    $stmt->bindValue(":pic", $param["pic"], PDO::PARAM_STR);
    $stmt->bindValue(":plan_by", $_SESSION[LOGIN_SESSION], PDO::PARAM_STR);
    $stmt->bindValue(":status", $param["status"], PDO::PARAM_STR);
    $stmt->bindValue(":status2", $param["status2"], PDO::PARAM_STR);
    $stmt->bindValue(":img2", $param["img"], PDO::PARAM_STR);
    $stmt->bindValue(":reason", $param["reason"], PDO::PARAM_STR);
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
  public function updatePic($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "update tag.t_abnormal set dept_id = '" . $param["dept"] . "', status2 = 'Change PIC' where docno = '" . $param["docno"] . "' ";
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
  public function updatePic2($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "update tag.t_abnormal set dept_id = '" . $param["dept"] . "',status = 'N', status2 = 'Created', remarks = '' where docno = '" . $param["docno"] . "' ";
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

  public function updateStats($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "update tag.t_abnormal set status = '" . $param["status"] . "',status2 = '" . $param["status2"] . "', signa_dt = null,signb_dt = null,signc_dt = null,signa_by = null,signb_by = null,signc_by = null,signa = null,signb = null,signc = null, remarks = '" . $param["remarks"] . "',close_by = null,close_dt = null where docno = '" . $param["docno"] . "' ";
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

  public function updateClose($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "update tag.t_abnormal set status = :status, close_dt = current_timestamp, comment1 = :comment1, close_by = :close_by, status2 = :status2 where docno = :docno ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":docno", $param["docno"], PDO::PARAM_STR);
    $stmt->bindValue(":status", $param["status"], PDO::PARAM_STR);
    $stmt->bindValue(":comment1", $param["comment1"], PDO::PARAM_STR);
    $stmt->bindValue(":close_by", $_SESSION[LOGIN_SESSION], PDO::PARAM_STR);
    $stmt->bindValue(":status2", $param["status2"], PDO::PARAM_STR);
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
  public function updateClose2($param)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "update tag.t_abnormal set status = :status, img2 = :img2, status2 = :status2 where docno = :docno ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":docno", $param["docno"], PDO::PARAM_STR);
    $stmt->bindValue(":status", $param["status"], PDO::PARAM_STR);
    $stmt->bindValue(":img2", $param["img"], PDO::PARAM_STR);
    $stmt->bindValue(":status2", $param["status2"], PDO::PARAM_STR);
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

  public function approve($id, $grup, $ttd, $signby, $remarks)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    if ($grup == "a") {
      $sql = "update tag.t_abnormal set signa_dt = current_timestamp, signa_by = '" . $signby . "', signa = '$ttd' where docno = '" . $id . "' ";
    } else if ($grup == "b") {
      $sql = "update tag.t_abnormal set signb_dt = current_timestamp, signb_by = '" . $signby . "', signb = '$ttd' where docno = '" . $id . "' ";
    } else if ($grup == "c") {
      $sql = "update tag.t_abnormal set signc_dt = current_timestamp, signc_by = '" . $signby . "', signc = '$ttd' where docno = '" . $id . "' ";
    } else if ($grup == "spv") {
      $sql = "update tag.t_abnormal set signspv_dt = current_timestamp, signspv_by = '" . $signby . "', signspv = '$ttd', remark_spv = '" . $remarks . "' where docno = '" . $id . "' ";
    }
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

  public function deletePlan($id)
  {
    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "delete from tag.t_abnormal where docno = '$id' ";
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
}
