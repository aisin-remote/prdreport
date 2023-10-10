<?php
if ($action == "report") {
    $template["group"] = "Report";
    $template["menu"] = "Checksheet";
    $report = new Report();
    $check = new Checksheet();

    $date_from = date('Ymd');
    if (!empty($_GET["date_from"])) {
        $date_from = $_GET["date_from"];
    }

    $date_to = date('Ymd');
    if (!empty($_GET["date_to"])) {
        $date_to = $_GET["date_to"];
    }

    $shift = "*";
    if (!empty($_GET["shift"])) {
        $shift = $_GET["shift"];
    }

    $type = "*";
    if (!empty($_GET["type"])) {
        $type = $_GET["type"];
    }

    if (isset($_GET["date"])) {
        $template["menu"] = "Checksheet Detail";
        $data["list"] = $report->getListDtl($_GET["date"], $date_to, $_GET["shift"], $_GET["type"]);
        $data_type = $check->getTypeList();
        $data_shift = $check->getShiftList();
        if (isset($_GET["excel"])) {
            require_once 'vendor/autoload.php';
            $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();

            $fileName = 'Report Checksheet Detail';
            $spreadsheet->getActiveSheet()->setTitle("Report Checksheet Detail");

            $spreadsheet->getActiveSheet()->mergeCells('A1:L1');
            $spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal('center');
            $spreadsheet->getActiveSheet()->setCellValue('A1', 'Report Checksheet Detail ' . date_format(new DateTime($_GET["date"]), 'd-m-Y') . '');

            $spreadsheet->getActiveSheet()->setCellValue('A2', 'Date');
            $spreadsheet->getActiveSheet()->setCellValue('B2', 'Shift');
            $spreadsheet->getActiveSheet()->setCellValue('C2', 'Type');
            $spreadsheet->getActiveSheet()->setCellValue('D2', 'Part No.');
            $spreadsheet->getActiveSheet()->setCellValue('E2', 'Process Name');
            $spreadsheet->getActiveSheet()->setCellValue('F2', 'Check Item');
            $spreadsheet->getActiveSheet()->setCellValue('G2', 'Device');
            $spreadsheet->getActiveSheet()->setCellValue('H2', 'Min');
            $spreadsheet->getActiveSheet()->setCellValue('I2', 'Max');
            $spreadsheet->getActiveSheet()->setCellValue('J2', 'UOM');
            $spreadsheet->getActiveSheet()->setCellValue('K2', 'Value');
            $spreadsheet->getActiveSheet()->setCellValue('L2', 'Judgement');
            $spreadsheet->getActiveSheet()->getStyle('A2:L2')->getFont()->setBold(true);

            $i = 3;
            foreach ($data["list"] as $row) {
                $spreadsheet->getActiveSheet()->setCellValue('A' . $i, $row["date"]);
                $spreadsheet->getActiveSheet()->setCellValue('B' . $i, $row["shift_name"]);
                $spreadsheet->getActiveSheet()->setCellValue('C' . $i, $row["type_name"]);
                $spreadsheet->getActiveSheet()->setCellValue('D' . $i, $row["part_no"]);
                $spreadsheet->getActiveSheet()->setCellValue('E' . $i, $row["groups"]);
                $spreadsheet->getActiveSheet()->setCellValue('F' . $i, $row["items"]);
                $spreadsheet->getActiveSheet()->setCellValue('G' . $i, $row["device"]);
                $spreadsheet->getActiveSheet()->setCellValue('H' . $i, $row["std_min"]);
                $spreadsheet->getActiveSheet()->setCellValue('I' . $i, $row["std_max"]);
                $spreadsheet->getActiveSheet()->setCellValue('J' . $i, $row["std_uom"]);
                $spreadsheet->getActiveSheet()->setCellValue('K' . $i, $row["actual"]);
                $spreadsheet->getActiveSheet()->setCellValue('L' . $i, $row["result1"]);
                if ($row["result1"] == "OK") {
                    $spreadsheet
                        ->getActiveSheet()
                        ->getStyle('L' . $i)
                        ->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setARGB('28bd37');
                } else if ($row["result1"] == "NG") {
                    $spreadsheet
                        ->getActiveSheet()
                        ->getStyle('L' . $i)
                        ->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setARGB('bf2222');
                }
                $spreadsheet->getActiveSheet()
                    ->getStyle('L' . $i)
                    ->getFont()
                    ->getColor()
                    ->setRGB('ffffff');
                $i++;
            }

            $spreadsheet->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
            $spreadsheet->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
            $spreadsheet->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
            $spreadsheet->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
            $spreadsheet->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
            $spreadsheet->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
            $spreadsheet->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
            $spreadsheet->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
            $spreadsheet->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
            $spreadsheet->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
            $spreadsheet->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
            $spreadsheet->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . "_" . $_GET["date"] . '_' . $_GET["shift"] . '_' . $_GET["type"] . '.xlsx"');
            header('Cache-Control: max-age=0');
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            die();
        }
        require(TEMPLATE_PATH . "/t_report_detail.php");
    } else {
        $data["list"] = $report->getList($date_from, $date_to, $shift, $type);
        $data_type = $check->getTypeList();
        $data_shift = $check->getShiftList();
        require(TEMPLATE_PATH . "/t_report_list.php");
    }
}
?>