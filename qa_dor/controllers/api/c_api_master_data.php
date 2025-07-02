<?php
if ($action == "api_insert_grup") {
    $grup = $_POST["grup"];
    $partno = $_POST["partno"];
    $image = $_FILES["image"];
    $no = $_POST["no"];
    $param = new Param();

    $grupid = $param->generateGroupId($partno);

    $img = base64_encode(file_get_contents($image["tmp_name"]));

    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "INSERT INTO qas.m_tmpl_i (partno, grupid, desc1, img, no) VALUES ('" . $partno . "', '" . $grupid[0]["grupid"] . "', '" . $grup . "', '" . $img . "', '" . $no . "')";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
        $return["status"] = true;
        $return["message"] = "Data saved successfully";
    } else {
        $return["status"] = false;
        $return["message"] = "Error: " . $sql . "<br>" . $conn->errorInfo();
    }

    echo json_encode($return);
}
if ($action == "api_insert_field") {
    $partno = $_POST["partno"];
    $grupid = $_POST["grupid"];
    $desc = $_POST["desc"];
    $field = $_POST["field"];
    $cellid = $_POST["cellid"];
    $std_min = $_POST["std_min"];
    $std_max = $_POST["std_max"];
    $std_uom = $_POST["std_uom"];
    $dev1 = $_POST["dev1"];
    $cat = $_POST["cat"];
    $templ = new TempModel();
    $list_field = $templ->getListItemById($partno);

    foreach ($list_field as $key => $value) {
        if ($value["cellid"] == $cellid) {
            $return["status"] = "false1";
            $return["message"] = "Nomor already exist!";
            echo json_encode($return);
            die();
        }
        if ($value["cell_map"] == $field) {
            $return["status"] = "false2";
            $return["message"] = "Field already exist!";
            echo json_encode($return);
            die();
        }
    }

    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "INSERT INTO qas.m_tmpl_map (partno, grupid, cellid, desc1, cell_map,std_min,std_max,std_uom,dev1,cat1) VALUES ('" . $partno . "', '" . $grupid . "', '" . $cellid . "', '" . $desc . "', '" . $field . "', '" . $std_min . "', '" . $std_max . "', '" . $std_uom . "', '" . $dev1 . "', '" . $cat . "')";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
        $return["status"] = true;
        $return["message"] = "Data saved successfully";
    } else {
        $return["status"] = false;
        $return["message"] = "Error: " . $sql . "<br>" . $conn->errorInfo();
    }

    echo json_encode($return);
}
if ($action == "api_edit_field") {
    $partno = $_POST["partno"];
    $grupid = $_POST["grup"];
    $cellid = $_POST["cellid"];
    $desc = $_POST["desc"];
    $field = $_POST["field"];
    $std_min = $_POST["std_min"];
    $std_max = $_POST["std_max"];
    $std_uom = $_POST["std_uom"];
    $dev1 = $_POST["dev"];
    $cat = $_POST["cat"];
    // $templ = new TempModel();
    // $list_field = $templ->getListItemById($partno);

    // foreach ($list_field as $key => $value) {
    //     if ($value["cellid"] == $cellid) {
    //         $return["status"] = "false1";
    //         $return["message"] = "Nomor already exist!";
    //         echo json_encode($return);
    //         die();
    //     }
    //     if ($value["cell_map"] == $field) {
    //         $return["status"] = "false2";
    //         $return["message"] = "Field already exist!";
    //         echo json_encode($return);
    //         die();
    //     }
    // }

    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "update qas.m_tmpl_map set desc1 = '$desc', cell_map = '$field', std_min = '$std_min', std_max = '$std_max', std_uom = '$std_uom', dev1 = '$dev1', cat1 = '$cat' where partno = '$partno' and grupid = '$grupid' and cellid = '$cellid' ";
    // $sql = "INSERT INTO qas.m_tmpl_map (partno, grupid, cellid, desc1, cell_map,std_min,std_max,std_uom,dev1,cat1) VALUES ('" . $partno . "', '" . $grupid . "', '" . $cellid . "', '" . $desc . "', '" . $field . "', '" . $std_min . "', '" . $std_max . "', '" . $std_uom . "', '" . $dev1 . "', '" . $cat . "')";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
        $return["status"] = true;
        $return["message"] = "Data saved successfully";
    } else {
        $return["status"] = false;
        $return["message"] = "Error: " . $sql . "<br>" . $conn->errorInfo()[2];
    }

    echo json_encode($return);
}
if ($action == "api_delete_grup") {
    $partno = $_POST["partno"];
    $grupid = $_POST["grupid"];

    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "DELETE FROM qas.m_tmpl_i WHERE partno = '" . $partno . "' AND grupid = '" . $grupid . "'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
        $sql = "DELETE FROM qas.m_tmpl_map WHERE partno = '" . $partno . "' AND grupid = '" . $grupid . "'";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute()) {
            $return["status"] = true;
            $return["message"] = "Data deleted successfully";
        } else {
            $return["status"] = false;
            $return["message"] = "Error: " . $sql . " - " . $conn->errorInfo();
        }
    } else {
        $return["status"] = false;
        $return["message"] = "Error: " . $sql . " - " . $conn->errorInfo();
    }

    echo json_encode($return);
}
if ($action == "api_delete_field") {
    $partno = $_POST["partno"];
    $grupid = $_POST["grupid"];
    $cellid = $_POST["cellid"];

    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "DELETE FROM qas.m_tmpl_map WHERE partno = '" . $partno . "' AND grupid = '" . $grupid . "' AND cellid = '" . $cellid . "'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
        $return["status"] = true;
        $return["message"] = "Data deleted successfully";
    } else {
        $return["status"] = false;
        $return["message"] = "Error: " . $sql . "<br>" . $conn->errorInfo();
    }

    echo json_encode($return);
}
if ($action == "api_insert_field_excel") {
    $class = new TempModel();
    require_once 'vendor/autoload.php';

    $return = array();

    $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
    $fileName = $_FILES["excel"]["tmp_name"];
    $grupid = $_POST["grupid"];
    $partno = $_POST["partno"];
    $templ = new TempModel();
    $list_field = $templ->getListItemById($partno);

    // echo $fileName . "+" . $grupid . "+" . $partno;
    // die();
    try {
        //code...
        $sheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($fileName);

        $activeSheetData = $sheet->getActiveSheet()->toArray(null, true, true, true);

        $success = 0;
        $fail = 0;
        $processed = 0;
        $i = 0;

        foreach ($activeSheetData as $row) {
            if ($i > 0) {
                //check if exist
                $param = array();
                if (empty($row["A"])) {
                    break;
                }

                foreach ($list_field as $key => $value) {
                    if ($value["cellid"] == $row["A"]) {
                        $return["status"] = "false1";
                        $return["message"] = "Nomor already exist!";
                        echo json_encode($return);
                        die();
                    }
                    if ($value["cell_map"] == $row["C"]) {
                        $return["status"] = "false2";
                        $return["message"] = "Field already exist!";
                        echo json_encode($return);
                        die();
                    }
                }

                $param["cellid"] = $row["A"];
                $param["desc1"] = $row["B"];
                $param["cat"] = $row["C"];
                $param["dev1"] = $row["D"];
                $param["std_min"] = $row["E"];
                $param["std_max"] = $row["F"];
                $param["std_uom"] = $row["G"];
                $param["field"] = $row["H"];

                if ($class->mapIsExist($partno, $grupid, $row["cellid"])) {
                    $save = $class->updateMap($param, $partno, $grupid);
                } else {
                    $save = $class->insertMap($param, $partno, $grupid);
                }

                if ($save["status"] == true) {
                    $success += 1;
                } else {
                    $fail += 1;
                }
                $processed++;
            }
            $i++;
        }

        $return["status"] = true;
        $return["message"] = "Upload Complete [$success] data success, [$fail] data failed, [$processed] data processed";
    } catch (\Throwable $th) {
        //throw $th;
        $return["status"] = false;
        $return["message"] = "Error: " . $th->getMessage();
    }

    echo json_encode($return);
}
if ($action == "api_partno_model") {
    $model = $_REQUEST["model"];

    $return = array();
    $conn = new PDO(DB_DSN, DB_USERNAME, DB_PASSWORD);
    $sql = "select partno,name1 from qas.m_tmpl_h where mtart = '$model'";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute()) {
        while ($row = $stmt->fetch()) {
            $return[] = $row;
        }
    } else {
        $return["status"] = false;
        $return["message"] = "Error: " . $sql . "<br>" . $conn->errorInfo();
    }
    $conn = null;
    $sql = null;

    echo json_encode($return);
}