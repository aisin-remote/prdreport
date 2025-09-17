<?php
if ($action == "r_inspection") {
    $template["group"] = "Report";
    $template["menu"] = "Inspection";
    $tmpl = new TempModel();
    $report = new Report();
    $measure = new Measure();
    $param = new Param();
    $usr = new User();

    // $date_from = date('Ymd');
    if (!empty($_GET["date_from"])) {
        $date_from = $_GET["date_from"];
    }

    // $date_to = date('Ymd');
    if (!empty($_GET["date_to"])) {
        $date_to = $_GET["date_to"];
    }

    // $shift = "*";
    if (!empty($_GET["shift"])) {
        $shift = $_GET["shift"];
    }

    // $partid = "*";
    if (!empty($_GET["partname"])) {
        $partid = $_GET["partname"];
    }

    // $status = "*";
    if (!empty($_GET["status"])) {
        $status = $_GET["status"];
    }
    if (!empty($_GET["model"])) {
        $model = $_GET["model"];
    }

    if (isset($_GET["export"])) {
        $id = $_GET["id"];
        $date = $_GET["date"];
        $shift = $_GET["shift"];
        // $excel = $_POST["excel"];
        $header = $measure->getHeaderById($id);
        $cell = $measure->getListMap($id);
        $ttdString = $usr->getById($_SESSION[LOGIN_SESSION]);

        $decoded = base64_decode($header["tmpfl"]);
        $img = base64_decode($ttdString["ttd"]);
        $imgPath = "media/" . $id . "_" . $shift . ".jpeg";
        file_put_contents($imgPath, $img);

        // file_put_contents("media/" . $id . "_" . $shift . ".jpeg", $ttd);
        file_put_contents("media/" . $id . "_" . $shift . ".xlsx", $decoded);
        // imagejpeg($bin, "media/" . $id . "_" . $shift . ".jpeg");
        $fileName = "media/" . $id . "_" . $shift . ".xlsx";
        // $ttdName = "media/" . $id . "_" . $shift . ".jpeg";
        // die();
        require_once 'vendor/autoload.php';
        $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
        try {
            //code...
            $sheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($fileName);

            $sheet->getActiveSheet()->setCellValue('S1', 'Doc No    : ' . $id);
            $sheet->getActiveSheet()->setCellValue('S4', date_format(new DateTime($date), 'd-m-Y'));
            $sheet->getActiveSheet()->setCellValue('S5', $header["inspector"]);
            $sheet->getActiveSheet()->setCellValue('K4', $header["cavity"]);

            foreach ($cell as $row) {
                $sheet->getActiveSheet()->setCellValue($row["cell_map"], $row["deviasi"]);
            }

            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();

            $drawing->setName('Logo');
            $drawing->setDescription('Logo');
            $drawing->setPath($imgPath);
            $drawing->setCoordinates($header["sign_pos"]);
            $drawing->setHeight(55);
            $drawing->setWorksheet($sheet->getActiveSheet());

            $sheet->getActiveSheet()->getStyle($header["sign_pos"])->getAlignment()->setHorizontal('center');
            $sheet->getActiveSheet()->getStyle('T4')->getAlignment()->setHorizontal('left');
            $sheet->getActiveSheet()->getStyle('T5')->getAlignment()->setHorizontal('left');
            // $sheet->getActiveSheet()->getPageSetup()->setFitToPage(true);
            // $sheet->getActiveSheet()->getPageSetup()->setFitToWidth(1);
            // $sheet->getActiveSheet()->getPageSetup()->setFitToHeight(0);
            // $sheet->getActiveSheet()->getPageSetup()->setPrintArea("A1:Y65");
            $sheet->getActiveSheet()->getProtection()->setSheet(true);

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $id . '_' . $shift . '.xlsx"');
            header('Cache-Control: max-age=0');

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($sheet);
            // header('Content-Type: application/pdf');
            // header('Content-Disposition: attachment;filename="' . $id . '_' . $shift . '.pdf"');
            // header('Cache-Control: max-age=0');

            // // $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($sheet, "Tcpdf");
            // $writer = new \PhpOffice\PhpSpreadsheet\Writer\Pdf\Mpdf($sheet);
            // $writer->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A3);
            // $writer->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
            // $writer->setSheetIndex(0);
            ob_end_clean();
            $writer->save('php://output');
            unlink($fileName);
            // unlink($ttdName);
            die();
        } catch (\Throwable $th) {
            //throw $th;
            header("Location: ?action=" . $action . "&error=" . $th->getMessage());
        }
    } else {
        $data_part = $tmpl->getList();
        $data_shift = $param->getListShift();
        $data_header = $report->getListHeader($date_from, $date_to, $shift, $partid, 'Y', $model);
        $data_trans = $report->getListTrans($date_from, $date_to, $shift, $partid, 'Y');

        if (isset($_GET["download"])) {
            // print_r($data_trans);
            // die();
            foreach ($data_trans as $key => $value) {
                echo $value["doc_no"];
                die();
            }
        }
        $data["model"] = $tmpl->getListModel();
        require(TEMPLATE_PATH . "/t_report.php");
    }
}
