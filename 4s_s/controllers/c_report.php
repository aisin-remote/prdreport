<?php
if ($action == "r_blue") {
    $template["group"] = "Report";
    $template["menu"] = "Report TAG Biru";
    $rep = new Report();
    $plnt = new Plants();
    $tag = new Tag();
    $notif = new Notif();

    if (isset($_GET["read"])) {
        $read = $notif->markRead($_SESSION[LOGIN_SESSION]);
        if ($read["status"] == true) {
            header("Location: ?action=" . $action);
            die();
        } else {
            header("Location: ?action=" . $action . "&error=" . $read["message"]);
            die();
        }
    }

    // $date_from = "*";
    $date_from = date('Ym') . "01";
    if (!empty($_GET["date_from"])) {
        $date_from = $_GET["date_from"];
    }

    // $date_to = "*";
    $date_to = date('Ymd');
    if (!empty($_GET["date_to"])) {
        $date_to = $_GET["date_to"];
    }

    $plant = "*";
    if (!empty($_GET["plant"])) {
        $plant = $_GET["plant"];
    }

    $data["list"] = $rep->reportListBiru($date_from, $date_to, [$filter_plant], [$filter_plant2], 'biru', $filter_dept);

    if (isset($_GET["print"])) {
        $data_tag = explode(";", $_REQUEST["docno"]);

        // $data_pallet = $class->rawPalletHdr("*", "*", $data_pallet_no, "export");
        // $list_pallet = $class2->getRawPallet($data_pallet_no);
        $list_tag = $tag->getListByDocno($data_tag);
        require (TEMPLATE_PATH . "/t_tag_print.php");
        die();
    }

    if (isset($_GET["excel"])) {
        require_once 'vendor/autoload.php';
        $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();

        $spreadsheet->getActiveSheet()->mergeCells('A1:A2');
        $spreadsheet->getActiveSheet()->mergeCells('B1:B2');
        $spreadsheet->getActiveSheet()->mergeCells('C1:C2');
        $spreadsheet->getActiveSheet()->mergeCells('D1:D2');
        $spreadsheet->getActiveSheet()->mergeCells('E1:E2');
        $spreadsheet->getActiveSheet()->mergeCells('F1:F2');
        $spreadsheet->getActiveSheet()->mergeCells('G1:G2');
        $spreadsheet->getActiveSheet()->mergeCells('H1:H2');
        $spreadsheet->getActiveSheet()->mergeCells('I1:K1');
        $spreadsheet->getActiveSheet()->mergeCells('L1:L2');
        $spreadsheet->getActiveSheet()->mergeCells('M1:M2');

        $spreadsheet->getActiveSheet()->getStyle('A1:M2')->getFont()->setBold(true);
        $spreadsheet->getActiveSheet()->getStyle('A1:M2')->getAlignment()->setHorizontal('center');
        $spreadsheet->getActiveSheet()->getStyle('A1:M2')->getAlignment()->setVertical('center');
        $spreadsheet->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getStyle('A1:M2')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        $spreadsheet->getActiveSheet()->setCellValue('A1', 'Document No.');
        $spreadsheet->getActiveSheet()->setCellValue('B1', 'Temuan 4S');
        $spreadsheet->getActiveSheet()->setCellValue('C1', 'Tanggal Temuan');
        $spreadsheet->getActiveSheet()->setCellValue('D1', 'Penemu');
        $spreadsheet->getActiveSheet()->setCellValue('E1', 'Plant');
        $spreadsheet->getActiveSheet()->setCellValue('F1', 'Area Temuan');
        $spreadsheet->getActiveSheet()->setCellValue('G1', 'Ide Improvement');
        $spreadsheet->getActiveSheet()->setCellValue('H1', 'PIC');
        $spreadsheet->getActiveSheet()->setCellValue('I1', 'Sign Leader');
        $spreadsheet->getActiveSheet()->setCellValue('I2', 'Grup A');
        $spreadsheet->getActiveSheet()->setCellValue('J2', 'Grup B');
        $spreadsheet->getActiveSheet()->setCellValue('K2', 'Grup C');
        $spreadsheet->getActiveSheet()->setCellValue('L1', 'Tanggal Close');
        $spreadsheet->getActiveSheet()->setCellValue('M1', 'Comment Atasan');

        $i = 3;
        foreach ($data["list"] as $row) {
            $spreadsheet->getActiveSheet()->getRowDimension($i)->setRowHeight(35);
            $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':M' . ($i + 1))->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':M' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':M' . $i)->getBorders()->getVertical()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

            $ttda = explode(",", $row["signa"])[1];
            $ttdb = explode(",", $row["signb"])[1];
            $ttdc = explode(",", $row["signc"])[1];
            $imga = base64_decode($ttda);
            $imgb = base64_decode($ttdb);
            $imgc = base64_decode($ttdc);

            $patha = "media/" . $row["docno"] . "_A.jpeg";
            $pathb = "media/" . $row["docno"] . "_B.jpeg";
            $pathc = "media/" . $row["docno"] . "_C.jpeg";

            file_put_contents($patha, $imga);
            file_put_contents($pathb, $imgb);
            file_put_contents($pathc, $imgc);

            $spreadsheet->getActiveSheet()->setCellValue('A' . $i, $row["docno"]);
            $spreadsheet->getActiveSheet()->setCellValue('B' . $i, $row["abnormal"]);
            $spreadsheet->getActiveSheet()->setCellValue('C' . $i, $row["date1"]);
            $spreadsheet->getActiveSheet()->setCellValue('D' . $i, $row["finder"]);
            $spreadsheet->getActiveSheet()->setCellValue('E' . $i, $row["desc1"]);
            $spreadsheet->getActiveSheet()->setCellValue('F' . $i, $row["loc_code"]);
            $spreadsheet->getActiveSheet()->setCellValue('G' . $i, $row["improve"]);
            $spreadsheet->getActiveSheet()->setCellValue('H' . $i, $row["pic"]);
            $spreadsheet->getActiveSheet()->setCellValue('L' . $i, $row["date2"]);
            $spreadsheet->getActiveSheet()->setCellValue('M' . $i, $row["remark_spv"]);

            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing1 = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing2 = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();

            $drawing->setName('TTD A');
            $drawing->setDescription('TTD A');
            $drawing->setPath($patha);
            $drawing->setCoordinates('I' . $i);
            $drawing->setHeight(35);
            $drawing->setWorksheet($spreadsheet->getActiveSheet());

            $drawing1->setName('TTD B');
            $drawing1->setDescription('TTD B');
            $drawing1->setPath($pathb);
            $drawing1->setCoordinates('J' . $i);
            $drawing1->setHeight(35);
            $drawing1->setWorksheet($spreadsheet->getActiveSheet());

            $drawing2->setName('TTD C');
            $drawing2->setDescription('TTD C');
            $drawing2->setPath($pathc);
            $drawing2->setCoordinates('K' . $i);
            $drawing2->setHeight(35);
            $drawing2->setWorksheet($spreadsheet->getActiveSheet());

            $i++;
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Report_Biru_' . $date_from . ' - ' . $date_to . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        ob_end_clean();
        $writer->save('php://output');

        foreach ($data["list"] as $row1) {
            $patha = "media/" . $row1["docno"] . "_A.jpeg";
            $pathb = "media/" . $row1["docno"] . "_B.jpeg";
            $pathc = "media/" . $row1["docno"] . "_C.jpeg";
            unlink($patha);
            unlink($pathb);
            unlink($pathc);
        }
        die();
    }

    $data["plant"] = $plnt->getList();
    require (TEMPLATE_PATH . "/t_rep_blue.php");
}
if ($action == "r_red") {
    $template["group"] = "Report";
    $template["menu"] = "Report TAG Merah";
    $rep = new Report();
    $plnt = new Plants();
    $tag = new Tag();
    $notif = new Notif();

    if (isset($_GET["read"])) {
        $read = $notif->markRead($_SESSION[LOGIN_SESSION]);
        if ($read["status"] == true) {
            header("Location: ?action=" . $action);
            die();
        } else {
            header("Location: ?action=" . $action . "&error=" . $read["message"]);
            die();
        }
    }

    $date_from = date('Ym') . "01";
    // $date_from = "*";
    if (!empty($_GET["date_from"])) {
        $date_from = $_GET["date_from"];
    }

    $date_to = date('Ymd');
    // $date_to = "*";
    if (!empty($_GET["date_to"])) {
        $date_to = $_GET["date_to"];
    }

    $plant = "";
    if (!empty($_GET["plant"])) {
        $plant = $_GET["plant"];
    }

    $line = "";
    if (!empty($_GET["dept"])) {
        $dept = $_GET["dept"];
    }

    $data["list"] = $rep->reportListMerah($date_from, $date_to, [$filter_plant], [$filter_plant2], 'merah', $filter_dept);

    if (isset($_GET["print"])) {
        $data_tag = explode(";", $_REQUEST["docno"]);

        // $data_pallet = $class->rawPalletHdr("*", "*", $data_pallet_no, "export");
        // $list_pallet = $class2->getRawPallet($data_pallet_no);
        $list_tag = $tag->getListByDocno($data_tag);
        require (TEMPLATE_PATH . "/t_tag_print.php");
        die();
    }

    if (isset($_GET["excel"])) {
        require_once 'vendor/autoload.php';
        $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();

        $spreadsheet->getActiveSheet()->mergeCells('A1:A2');
        $spreadsheet->getActiveSheet()->mergeCells('B1:B2');
        $spreadsheet->getActiveSheet()->mergeCells('C1:C2');
        $spreadsheet->getActiveSheet()->mergeCells('D1:D2');
        $spreadsheet->getActiveSheet()->mergeCells('E1:E2');
        $spreadsheet->getActiveSheet()->mergeCells('F1:F2');
        $spreadsheet->getActiveSheet()->mergeCells('G1:G2');
        $spreadsheet->getActiveSheet()->mergeCells('M1:M2');
        $spreadsheet->getActiveSheet()->mergeCells('H1:L1');
        $spreadsheet->getActiveSheet()->mergeCells('N1:P1');
        // $spreadsheet->getActiveSheet()->mergeCells('P1:P2');
        $spreadsheet->getActiveSheet()->mergeCells('Q1:Q2');
        $spreadsheet->getActiveSheet()->mergeCells('R1:R2');

        $spreadsheet->getActiveSheet()->getStyle('A1:R2')->getFont()->setBold(true);
        $spreadsheet->getActiveSheet()->getStyle('A1:R2')->getAlignment()->setHorizontal('center');
        $spreadsheet->getActiveSheet()->getStyle('A1:R2')->getAlignment()->setVertical('center');
        $spreadsheet->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension('R')->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getStyle('A1:R2')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        $spreadsheet->getActiveSheet()->setCellValue('A1', 'Document No.');
        $spreadsheet->getActiveSheet()->setCellValue('B1', 'Temuan 4S');
        $spreadsheet->getActiveSheet()->setCellValue('C1', 'Tanggal Temuan');
        $spreadsheet->getActiveSheet()->setCellValue('D1', 'Penemu');
        $spreadsheet->getActiveSheet()->setCellValue('E1', 'Plant');
        $spreadsheet->getActiveSheet()->setCellValue('F1', 'Area Temuan');
        $spreadsheet->getActiveSheet()->setCellValue('G1', 'Ide Improvement');
        $spreadsheet->getActiveSheet()->setCellValue('H1', 'Department');
        $spreadsheet->getActiveSheet()->setCellValue('H2', 'MTE');
        $spreadsheet->getActiveSheet()->setCellValue('I2', 'ENG');
        $spreadsheet->getActiveSheet()->setCellValue('J2', 'ITD');
        $spreadsheet->getActiveSheet()->setCellValue('K2', 'STY');
        $spreadsheet->getActiveSheet()->setCellValue('L2', 'UTY');
        $spreadsheet->getActiveSheet()->setCellValue('M1', 'PIC');
        $spreadsheet->getActiveSheet()->setCellValue('N1', 'Sign Leader');
        $spreadsheet->getActiveSheet()->setCellValue('N2', 'Grup A');
        $spreadsheet->getActiveSheet()->setCellValue('O2', 'Grup B');
        $spreadsheet->getActiveSheet()->setCellValue('P2', 'Grup C');
        $spreadsheet->getActiveSheet()->setCellValue('Q1', 'Tanggal Close');
        $spreadsheet->getActiveSheet()->setCellValue('R1', 'Comment Atasan');

        $i = 3;
        foreach ($data["list"] as $row) {
            $spreadsheet->getActiveSheet()->getRowDimension($i)->setRowHeight(35);
            $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':R' . ($i + 1))->getAlignment()->setVertical('center');
            $spreadsheet->getActiveSheet()->getStyle('H' . $i . ':K' . ($i + 1))->getAlignment()->setHorizontal('center');
            $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':R' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':R' . $i)->getBorders()->getVertical()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

            $ttda = explode(",", $row["signa"])[1];
            $ttdb = explode(",", $row["signb"])[1];
            $ttdc = explode(",", $row["signc"])[1];
            $imga = base64_decode($ttda);
            $imgb = base64_decode($ttdb);
            $imgc = base64_decode($ttdc);

            $patha = "media/" . $row["docno"] . "_A.jpeg";
            $pathb = "media/" . $row["docno"] . "_B.jpeg";
            $pathc = "media/" . $row["docno"] . "_C.jpeg";

            file_put_contents($patha, $imga);
            file_put_contents($pathb, $imgb);
            file_put_contents($pathc, $imgc);

            $mte = "";
            $eng = "";
            $itd = "";
            $omd = "";

            if ($row["dept_id"] == "MTE") {
                $mte = "V";
            } else {
                $mte = "-";
            }
            if ($row["dept_id"] == "ENG") {
                $eng = "V";
            } else {
                $eng = "-";
            }
            if ($row["dept_id"] == "ITD") {
                $itd = "V";
            } else {
                $itd = "-";
            }
            if ($row["dept_id"] == "STY") {
                $sty = "V";
            } else {
                $sty = "-";
            }
            if ($row["dept_id"] == "UTY") {
                $uty = "V";
            } else {
                $uty = "-";
            }

            $spreadsheet->getActiveSheet()->setCellValue('A' . $i, $row["docno"]);
            $spreadsheet->getActiveSheet()->setCellValue('B' . $i, $row["abnormal"]);
            $spreadsheet->getActiveSheet()->setCellValue('C' . $i, $row["date1"]);
            $spreadsheet->getActiveSheet()->setCellValue('D' . $i, $row["finder"]);
            $spreadsheet->getActiveSheet()->setCellValue('E' . $i, $row["desc1"]);
            $spreadsheet->getActiveSheet()->setCellValue('F' . $i, $row["loc_code"]);
            $spreadsheet->getActiveSheet()->setCellValue('G' . $i, $row["improve"]);
            $spreadsheet->getActiveSheet()->setCellValue('H' . $i, $mte);
            $spreadsheet->getActiveSheet()->setCellValue('I' . $i, $eng);
            $spreadsheet->getActiveSheet()->setCellValue('J' . $i, $itd);
            $spreadsheet->getActiveSheet()->setCellValue('K' . $i, $sty);
            $spreadsheet->getActiveSheet()->setCellValue('L' . $i, $uty);
            $spreadsheet->getActiveSheet()->setCellValue('M' . $i, $row["pic"]);
            $spreadsheet->getActiveSheet()->setCellValue('Q' . $i, $row["date2"]);
            $spreadsheet->getActiveSheet()->setCellValue('R' . $i, $row["remark_spv"]);

            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing1 = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing2 = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();

            $drawing->setName('TTD A');
            $drawing->setDescription('TTD A');
            $drawing->setPath($patha);
            $drawing->setCoordinates('N' . $i);
            $drawing->setHeight(35);
            $drawing->setWorksheet($spreadsheet->getActiveSheet());

            $drawing1->setName('TTD B');
            $drawing1->setDescription('TTD B');
            $drawing1->setPath($pathb);
            $drawing1->setCoordinates('O' . $i);
            $drawing1->setHeight(35);
            $drawing1->setWorksheet($spreadsheet->getActiveSheet());

            $drawing2->setName('TTD C');
            $drawing2->setDescription('TTD C');
            $drawing2->setPath($pathc);
            $drawing2->setCoordinates('P' . $i);
            $drawing2->setHeight(35);
            $drawing2->setWorksheet($spreadsheet->getActiveSheet());

            $i++;
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Report_Merah_' . $date_from . ' - ' . $date_to . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        ob_end_clean();
        $writer->save('php://output');

        foreach ($data["list"] as $row1) {
            $patha = "media/" . $row1["docno"] . "_A.jpeg";
            $pathb = "media/" . $row1["docno"] . "_B.jpeg";
            $pathc = "media/" . $row1["docno"] . "_C.jpeg";
            unlink($patha);
            unlink($pathb);
            unlink($pathc);
        }
        die();
    }

    $data["plant"] = $plnt->getList();
    require (TEMPLATE_PATH . "/t_rep_red.php");
}
?>