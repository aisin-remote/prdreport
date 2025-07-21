<?php
if ($action == "sto_opname") {
    $template["group"] = "Transaction";
    $template["menu"] = "Stock Opname";
    $sto = new StockOpname();
    $cMatDoc = new MaterialDocument();
    $cStock = new Stock();

    if (isset($_GET["id"])) {
        $id = $_GET["id"];

        if (isset($_GET["post"])) {
            $items = $sto->getListI($id);
            $mblnr = $cMatDoc->generateID();
            $mjahr = date("Y");
            $mkpf["mblnr"] = $mblnr;
            $mkpf["mjahr"] = $mjahr;
            $mkpf["budat"] = date("Y-m-d");
            $mkpf["crt_by"] = $_SESSION[LOGIN_SESSION];
            $mkpf["xblnr"] = $id;
            $save = $cMatDoc->insertHeader($mkpf);
            if ($save["status"] == true) {
                $seq = 1;
                foreach ($items as $i) {
                    $sto->zeroStock($i["lgort"], $i["matnr"], $i["matnr"], $i["clabs1"]);
                    $mchb2["matnr"] = trim($i["matnr"]);
                    $mchb2["werks"] = "JE10";
                    $mchb2["lgort"] = trim($i["lgort"]);
                    $mchb2["charg"] = trim($i["matnr"]);
                    $mchb2["clabs"] = trim($i["clabs2"]);
                    $mchb2["cinsm"] = 0;
                    $mchb2["chg_by"] = $_SESSION[LOGIN_SESSION];
                    $mchb2["crt_by"] = $_SESSION[LOGIN_SESSION];

                    $add_stock = $cStock->addStock($mchb2);
                    if ($add_stock["status"] == true) {
                        $mseg["mblnr"] = $mblnr;
                        $mseg["mjahr"] = $mjahr;
                        $mseg["mblpo"] = $seq;
                        $mseg["matnr"] = $mchb2["matnr"];
                        $mseg["bwart"] = "311";
                        $mseg["shkzg"] = "C";
                        $mseg["menge"] = $mchb2["clabs"];
                        $mseg["werks"] = $mchb2["werks"];
                        $mseg["lgort"] = $mchb2["lgort"];
                        $mseg["charg"] = $mchb2["charg"];
                        $mseg["ebeln"] = "";
                        $mseg["aufnr"] = "";
                        $insert_mseg = $cMatDoc->insertItem($mseg);
                        if ($insert_mseg["status"] == true) {
                            $sto->completeStats($id);

                        } else {
                            $cMatDoc->rollBackMaterialDocument($mblnr, $mjahr);
                            $cStock->reduceStock($mchb2);
                            $message = $insert_mseg["message"];
                            header("Location: ?action=$action&error=$message");
                            die();
                        }
                    }
                    $seq++;
                }
                $message = "SUCCESS : Post to Stock, Material Document $mblnr - $mjahr created";
                header("Location: ?action=$action&success=$message");
                die();
            }
        }

        $data["list"] = $sto->getListI($id);
        require(TEMPLATE_PATH . "/t_opname_i.php");
    } else {
        if (isset($_GET['upload'])) {
            require_once 'classes/PHPExcel.php';
            require_once 'classes/PHPExcel/IOFactory.php';
            $fileName = $_FILES["excel"]["tmp_name"];

            try {
                $objPHPExcel = PHPExcel_IOFactory::load($fileName);
            } catch (Exception $e) {
                header("Location: ?action=" . $action . "&error=" . $e->getMessage());
                exit();
            }
            $activeSheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
            $success = 0;
            $fail = 0;
            $processed = 0;
            $i = 0;
            if (!empty($activeSheetData)) {
                $param["docno"] = $sto->generateID();
                $param["lgort"] = trim($row["A"]);
                $param["matnr"] = trim($row["B"]);
                $param["menge"] = trim($row["D"]);
                $param["stats"] = "N";
                $param["werks"] = "JE10";
                $param["crtby"] = $_SESSION[LOGIN_SESSION];

                $save = $sto->insertH($param);
                if ($save["status"] == true) {
                    foreach ($activeSheetData as $row) {
                        if (empty($row["A"])) {
                            break;
                        }
                        if ($i > 0) {
                            $param2["docno"] = $param["docno"];
                            $param2["werks"] = $param["werks"];
                            $param2["lgort"] = trim($row["A"]);
                            $param2["matnr"] = trim($row["B"]);
                            $param2["charg"] = trim($row["B"]);
                            $param2["clabs2"] = trim($row["D"]);

                            $save1 = $sto->insertI($param2);
                            if ($save1["status"] == true) {
                                $success += 1;
                            } else {
                                $fail += 1;
                            }
                            $processed++;
                        }
                        $i++;
                    }
                }
                $message = "Upload Complete [$success] data success, [$fail] data failed, [$processed] data processed";
                header("Location: ?action=" . $action . "&success=$message");
            }
        }

        if (isset($_GET["delete"])) {
            $id = $_GET["delete"];
            $del = $sto->delete($id);
            if ($del["status"] == true) {
                header("Location: ?action=$action&success=Delete Document Success");
                die();
            } else {
                $message = $del["message"];
                header("Location: ?action=$action&error=$message");
                die();
            }
        }

        $date_from = date('Y-m-d');
        if (!empty($_GET["date_from"])) {
            $date_from = $_GET["date_from"];
        }
        $date_to = date('Y-m-d');
        if (!empty($_GET["date_to"])) {
            $date_to = $_GET["date_to"];
        }
        $data["list"] = $sto->getListH($date_from, $date_to);
        require(TEMPLATE_PATH . "/t_opname_h.php");
    }
}
?>