<?php
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

if ($action == "rep_monthly") {
    $template["group"] = "Report";
    $template["menu"] = "Monthly Production";
    $template["submenu"] = "View Summary";
    $data["list"];
    $class = new Reporting();
    $class2 = new Production();
    $member = new Member();
    $dies = new Dies();
    $stop = new Stop();
    $mara = new Material();

    $date_from = date('Ym');
    if (!empty($_GET["date_from"])) {
        $date_from = $_GET["date_from"];
    }

    if (isset($_GET["id"])) {
        $step = $_GET["step"];
        if (isset($_GET["step"])) {
            if ($step == "2") {
                if ($id == "0") {
                    $data["data"] = array();
                } else {
                    $line_id = $_GET["id"];
                    $prd_dt = $_GET["id2"];
                    $shift = $_GET["id3"];
                    $data["data"] = $class->getById($line_id, $prd_dt, $shift);
                }
                $line_id = $_GET["id"];
                $prd_dt = $_GET["id2"];
                $shift = $_GET["id3"];

                $date = str_replace("-", "", $prd_dt);

                $data["list"] = $class->getList2($line_id, $prd_dt, $shift);
                $data2["list"] = $class->getList3($line_id, $prd_dt, $shift);
                $data3["list"] = $class->getPrdTime($line_id, $prd_dt, $shift);

                $time_start = $data["list"][0]["time_start"];
                $time_end = $data["list"][7]["time_end"];

                // $start = DateTime::createFromFormat('H:i', $time_start);
                // $end = DateTime::createFromFormat('H:i', $time_end);

                // if ($end < $start) {
                //   $end->modify('+1 day');
                // }

                // $diff_in_minutes = ($end->getTimestamp() - $start->getTimestamp()) / 60;
                // $diff_in_hours = $diff_in_minutes / 60;

                $loss_time = $data2["list"][0]["loss_time"];
                $loss_tpln = ($total_waktu - floatval($loss_time));

                $tot_prd = $data["list"][7]["tot_prd_qty"];

                $tot_ng = $data["list"][7]["tot_ng2"];

                $qty_lastman = $tot_prd - $tot_ng;

                $nett_opr = $data3["list"][0]["nett_opr"];

                $data_header = $class2->getHeaderById($line_id, $date, $shift);

                $cctime = $data2["list"][0]["cctime"];

                $losstime_persen = $loss_time / $nett_opr * 100;
                $roundloss = round($losstime_persen, 2);

                $ril = $data2["list"][0]["ril"];
                $persen_ril = $ril * $cctime / 60 / $nett_opr * 100;
                $roundril = round($persen_ril, 2);

                $rol = $data2["list"][0]["rol"];
                $persen_rol = $rol * $cctime / 60 / $nett_opr * 100;
                $roundrol = round($persen_rol, 2);

                // echo $rol;
                // echo '<br>';
                // echo $loss_time;
                // die();

                $prd_time = array();
                foreach ($data["list"] as $list) {
                    $prd_time[] = $list["prd_time"];
                }
                $prdtime = array_sum($prd_time);
                $efficiency = (($tot_prd - $tot_ng) * $cctime / 60) / $prdtime * 100;
                $roundEff2 = round($efficiency, 2);
                // $totalEff2 = $roundEff2 * 100;

                $wip = $data2["list"][0]["wip"];
                $persen_wip = $wip * $cctime / 60 / $nett_opr * 100;
                $roundwip = round($persen_wip, 2);

                $total = $totalEff2 + $roundloss + $roundril + $roundrol + $roundwip;
                require(TEMPLATE_PATH . "/t_report_daily_production2.php");
            } elseif ($step == "detail") {
                $line = $_GET["id"];
                $date = $_GET["id2"];
                $shift = $_GET["id3"];
                $seq = $_GET["id4"];

                $prd_dt = str_replace("-", "", $date);

                $list_stop = $stop->getList('S', "U");
                $list_action = $stop->getList('A');
                $list_person = $class2->getPersonById($line, $prd_dt, $shift);
                $data_item_dtl = $class2->getItemById($line, $prd_dt, $shift, $seq);
                $data_stop = $class2->getStopList($line, $prd_dt, $shift, $seq);

                $list_ng_type = $class2->getNGType();
                $data_ng = $class2->getNGList($line, $prd_dt, $shift, $seq);
                $template["submenu"] = $data_item_dtl["line_name"];

                $dies_list = $dies->getListDies($line);
                $exe_stop = $class2->getStopExeReport($line, $date, $shift, $seq);

                require(TEMPLATE_PATH . "/t_report_daily_production_detail.php");
            }
        }
    } else {
        $prd_year = $_GET["prd_year"];
        $prd_month = $_GET["prd_month"];
        $shift = $_GET["shift"];
        $line_id = $_GET["line_id"];
        $ldid = $_GET["ldid"];
        $jpid = $_GET["jpid"];

        if (isset($_GET["print"])) {
            // $fileName = "media/template.xlsx";
            $line_id = $_GET["line_id"];
            $matnr = $_GET["matnr"];
            $date = $_GET["prd_dt"];

            $marafirst = $mara->getById($matnr);

            // $listMara = $class->getListBackno($line_id);

            require_once 'vendor/autoload.php';
            $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            try {
                $shift1Arr = 
                [
                    [
                        "id" => "06:00.1",
                        "hour" => "06:00 - 07:00"
                    ],
                    [
                        "id" => "07:00.1",
                        "hour" => "07:00 - 08:00"
                    ],
                    [
                        "id" => "08:00.1",
                        "hour" => "08:00 - 09:00"
                    ],
                    [
                        "id" => "09:00.1",
                        "hour" => "09:00 - 10:00"
                    ],
                    [
                        "id" => "10:00.1",
                        "hour" => "10:00 - 11:00"
                    ],
                    [
                        "id" => "11:00.1",
                        "hour" => "11:00 - 12:00"
                    ],
                    [
                        "id" => "12:00.1",
                        "hour" => "12:00 - 13:00"
                    ],
                    [
                        "id" => "13:00.1",
                        "hour" => "13:00 - 14:00"
                    ],
                    [
                        "id" => "14:00.1",
                        "hour" => "14:00 - 15:00"
                    ],
                    [
                        "id" => "15:00.1",
                        "hour" => "15:00 - 16:00"
                    ],
                    [
                        "id" => "16:00.1",
                        "hour" => "16:00 - 17:00"
                    ],
                    [
                        "id" => "17:00.1",
                        "hour" => "17:00 - 18:00"
                    ],
                ];

                $shift2Arr = 
                [
                    [
                        "id" => "10:00.2",
                        "hour" => "10:00 - 11:00"
                    ],
                    [
                        "id" => "11:00.2",
                        "hour" => "11:00 - 12:00"
                    ],
                    [
                        "id" => "12:00.2",
                        "hour" => "12:00 - 13:00"
                    ],
                    [
                        "id" => "13:00.2",
                        "hour" => "13:00 - 14:00"
                    ],
                    [
                        "id" => "14:00.1",
                        "hour" => "14:00 - 15:00"
                    ],
                    [
                        "id" => "15:00.2",
                        "hour" => "15:00 - 16:00"
                    ],
                    [
                        "id" => "16:00.2",
                        "hour" => "16:00 - 17:00"
                    ],
                    [
                        "id" => "17:00.2",
                        "hour" => "17:00 - 18:00"
                    ],
                    [
                        "id" => "18:00.1",
                        "hour" => "18:00 - 19:00"
                    ],
                    [
                        "id" => "19:00.1",
                        "hour" => "19:00 - 20:00"
                    ],
                    [
                        "id" => "20:00.1",
                        "hour" => "20:00 - 21:00"
                    ],
                    [
                        "id" => "21:00.1",
                        "hour" => "21:00 - 22:00"
                    ],
                ];

                $shift3Arr = 
                [
                    [
                        "id" => "18:00.2",
                        "hour" => "18:00 - 19:00"
                    ],
                    [
                        "id" => "19:00.2",
                        "hour" => "19:00 - 20:00"
                    ],
                    [
                        "id" => "20:00.2",
                        "hour" => "20:00 - 21:00"
                    ],
                    [
                        "id" => "21:00.2",
                        "hour" => "21:00 - 22:00"
                    ],
                    [
                        "id" => "22:00.1",
                        "hour" => "22:00 - 23:00"
                    ],
                    [
                        "id" => "23:00.1",
                        "hour" => "23:00 - 00:00"
                    ],
                    [
                        "id" => "00:00.1",
                        "hour" => "00:00 - 01:00"
                    ],
                    [
                        "id" => "01:00.1",
                        "hour" => "01:00 - 02:00"
                    ],
                    [
                        "id" => "02:00.1",
                        "hour" => "02:00 - 03:00"
                    ],
                    [
                        "id" => "03:00.1",
                        "hour" => "03:00 - 04:00"
                    ],
                    [
                        "id" => "04:00.1",
                        "hour" => "04:00 - 05:00"
                    ],
                    [
                        "id" => "05:00.1",
                        "hour" => "05:00 - 06:00"
                    ],
                ];

                $lossArr = [
                    "BRIEFING",
                    "CEK MESIN",
                    "5 S",
                    "DANDORY",
                    "CEK QA",
                    "NO MATERIAL",
                    "NO KANBAN",
                    "TROUBLE MESIN",
                    "TROUBLE JIG",
                    "QUALITY PROBLEM",
                    "TRIAL ENG",
                    "IMPROVE",
                    "OTHER",
                    "STOP TERENCANA",
                    "TOTAL"
                ];

                $dateArr = [
                    "01",
                    "02",
                    "03",
                    "04",
                    "05",
                    "06",
                    "07",
                    "08",
                    "09",
                    "10",
                    "11",
                    "12",
                    "13",
                    "14",
                    "15",
                    "16",
                    "17",
                    "18",
                    "19",
                    "20",
                    "21",
                    "22",
                    "23",
                    "24",
                    "25",
                    "26",
                    "27",
                    "28",
                    "29",
                    "30",
                    "01",
                    "TOTAL"
                ];
                $styleArray = [
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                    'borders' => [
                        'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                ];

                $sheet->mergeCells('B1:F1');
                $sheet->mergeCells('A2:C3');
                $sheet->mergeCells('A4:A5');
                $sheet->mergeCells('B4:B5');
                $sheet->mergeCells('C4:C5');
                $sheet->mergeCells('D4:D5');
                $headerStyle1 = [
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => '375623',
                        ],
                    ],
                    'font' => [
                        'color' => ['rgb' => 'FFFFFF'],
                        'bold' => true,
                        'size' => 14,
                    ],
                ];

                $sheet->setCellValue('A1', $line_id);
                $sheet->setCellValue('B1', $marafirst["name1"]);
                $sheet->setCellValue('G1', $marafirst["cctime"]);

                $sheet->getStyle('A1')->applyFromArray($headerStyle1);
                $sheet->getStyle('B1')->applyFromArray($headerStyle1);
                $sheet->getStyle('C1')->applyFromArray($headerStyle1);
                $sheet->getStyle('G1')->applyFromArray($headerStyle1);
                
                $sheet->setCellValue('A2', 'Rasio Produktivitas (%)');
                $sheet->setCellValue('A4', 'SHIFT 1');
                $sheet->setCellValue('B4', 'SHIFT 2');
                $sheet->setCellValue('C4', 'SHIFT 3');
                $sheet->setCellValue('D2', 'Target');
                $sheet->setCellValue('D3', '100%');
                $sheet->setCellValue('D4', 'SHIFT');

                $col = 5;
                // echo '<pre>';
                // print_r($listMara1);
                // die();
                // echo '</pre>';

                for ($i = 1; $i < $col; $i++) {
                    $sheet->getStyleByColumnAndRow(1, 2, $col - 1, 5)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyleByColumnAndRow(1, 2, $col - 1, 5)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $sheet->getStyleByColumnAndRow(1, 2, $col - 1, 5)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                }

                $row1 = 6;
                for ($i = 0; $i < count($shift1Arr); $i++) {
                    $sheet->getRowDimension($row1)->setRowHeight(30);
                    $sheet->setCellValue('A' . $row1, $shift1Arr[$i]["hour"]);
                    $sheet->getStyle('A' . $row1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('A' . $row1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $sheet->getStyle('A' . $row1)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $row1++;
                }
                $row2 = 6;
                for ($i = 0; $i < count($shift2Arr); $i++) {
                    $sheet->getRowDimension($row2)->setRowHeight(30);
                    $sheet->setCellValue('B' . $row2, $shift2Arr[$i]["hour"]);
                    $sheet->getStyle('B' . $row2)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('B' . $row2)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $sheet->getStyle('B' . $row2)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $row2++;
                }
                $row3 = 6;
                for ($i = 0; $i < count($shift3Arr); $i++) {
                    $sheet->getRowDimension($row3)->setRowHeight(30);
                    $sheet->setCellValue('C' . $row3, $shift3Arr[$i]["hour"]);
                    $sheet->getStyle('C' . $row3)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('C' . $row3)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $sheet->getStyle('C' . $row3)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $row3++;
                }
                $row4 = 6;
                for ($i = 0; $i < count($shift3Arr); $i++) {
                    $sheet->getRowDimension($row4)->setRowHeight(30);
                    $sheet->setCellValue('D' . $row4, '/');
                    $sheet->getStyle('D' . $row4)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('D' . $row4)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $sheet->getStyle('D' . $row4)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $row4++;
                }
                $sheet->mergeCells('A' . $row1 . ':B' . $row1);
                $sheet->getStyle('A' . $row1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A' . $row1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $sheet->getStyle('A' . $row1)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet->setCellValue('A' . $row1, 'Jumlah Produksi');
                $sheet->mergeCells('C' . $row1 . ':D' . $row1);
                $sheet->getStyle('C' . $row1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('C' . $row1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $sheet->getStyle('C' . $row1)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet->setCellValue('C' . $row1, 'Total per shift');
                $row1 += 1;
                $sheet->mergeCells('A' . $row1 . ':B' . $row1);
                $sheet->getStyle('A' . $row1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A' . $row1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $sheet->getStyle('A' . $row1)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet->setCellValue('A' . $row1, 'Jumlah NG');
                $sheet->mergeCells('C' . $row1 . ':D' . $row1);
                $sheet->getStyle('C' . $row1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('C' . $row1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $sheet->getStyle('C' . $row1)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet->setCellValue('C' . $row1, 'Total per shift');

                $row1 += 1;
                // Judul utama
                $sheet->mergeCells('A'.$row1.':D'.$row1);
                $sheet->setCellValue('A' . $row1, 'CT rata2 (produk variasi)');
                $row1 += 1;
                $sheet->mergeCells('A'.$row1.':D'.$row1);
                $sheet->setCellValue('A' . $row1, 'Jumlah MP');
                $row1 += 1;
                // Subjudul - Break Time
                $sheet->mergeCells('A'.$row1.':A'.($row1+1));
                $sheet->setCellValue('A'.$row1, 'Break Time (menit)');
                $sheet->mergeCells('B'.$row1.':D'.$row1);
                $sheet->setCellValue('B'.$row1, 'Break');
                $sheet->mergeCells('B'.($row1+1).':D'.($row1+1));
                $sheet->setCellValue('B'.($row1+1), 'Briefing + Senam');
                $row1 += 1;
                // Subjudul - Loss Time
                $sheet->mergeCells('A'.($row1+1).':A'.($row1+10));
                $sheet->setCellValue('A'.($row1+1), 'Loss-Time (menit)');
                $sheet->mergeCells('B'.($row1+1).':D'.($row1+1));
                $sheet->setCellValue('B'.($row1+1), '5S');
                $sheet->mergeCells('B'.($row1+2).':D'.($row1+2));
                $sheet->setCellValue('B'.($row1+2), 'Preventive mesin / Trial');
                $sheet->mergeCells('B'.($row1+3).':D'.($row1+3));
                $sheet->setCellValue('B'.($row1+3), 'Set-Up / Check Mesin');
                $sheet->mergeCells('B'.($row1+4).':D'.($row1+4));
                $sheet->setCellValue('B'.($row1+4), 'Quality Check');
                $sheet->mergeCells('B'.($row1+5).':D'.($row1+5));
                $sheet->setCellValue('B'.($row1+5), 'Dandori');
                $sheet->mergeCells('B'.($row1+6).':D'.($row1+6));
                $sheet->setCellValue('B'.($row1+6), 'Tidak Ada Kanban');
                $sheet->mergeCells('B'.($row1+7).':D'.($row1+7));
                $sheet->setCellValue('B'.($row1+7), 'Tidak Ada Material');
                $sheet->mergeCells('B'.($row1+8).':D'.($row1+8));
                $sheet->setCellValue('B'.($row1+8), 'Problem Mesin & Tools');
                $sheet->mergeCells('B'.($row1+9).':D'.($row1+9));
                $sheet->setCellValue('B'.($row1+9), 'dll');
                $sheet->mergeCells('B'.($row1+10).':D'.($row1+10));
                $sheet->setCellValue('B'.($row1+10), 'Sub-Total Loss-Time');
                $sheet->mergeCells('A'.($row1+11).':D'.($row1+11));
                $sheet->setCellValue('A'.($row1+11), 'Waktu Nett Operasi (menit)');
                $sheet->mergeCells('A'.($row1+12).':D'.($row1+12));
                $sheet->setCellValue('A'.($row1+12), 'Total Waktu Kerja per Shift (menit)');

                $tot_qty1 = 0;
                $tot_qty2 = 0;
                $tot_qty3 = 0;
                $tot_qty4 = 0;
                $tot_qty5 = 0;
                $tot_qty6 = 0;
                $tot_qty7 = 0;
                $tot_qty8 = 0;
                $tot_qty9 = 0;
                $tot_qty10 = 0;
                $tot_qty11 = 0;
                $tot_qty12 = 0;
                foreach ($dateArr as $dt) {
                    $totalsum = 0;
                    $sheet->setCellValueByColumnAndRow($col, 2, $dt);
                    $sheet->mergeCellsByColumnAndRow($col, 4, $col, 5);
                    $listMara1 = $class->getListMatnrPrd2($date_from, $dt, $line_id, $matnr);

                    foreach ($listMara1 as $list) {
                        $qty1 = (
                            ($list['qty_06_07'] ?? 0) + ($list['qty_10_11'] ?? 0) + ($list['qty_18_19'] ?? 0)
                        );
                        $qty2 = (
                            ($list['qty_07_08'] ?? 0) + ($list['qty_11_12'] ?? 0) + ($list['qty_19_20'] ?? 0)
                        );
                        $qty3 = (
                            ($list['qty_08_09'] ?? 0) + ($list['qty_12_13'] ?? 0) + ($list['qty_20_21'] ?? 0)
                        );
                        $qty4 = (
                            ($list['qty_09_10'] ?? 0) + ($list['qty_13_14'] ?? 0) + ($list['qty_21_22'] ?? 0)
                        );
                        $qty5 = (
                            ($list['qty_10_11'] ?? 0) + ($list['qty_14_15'] ?? 0) + ($list['qty_22_23'] ?? 0)
                        );
                        $qty6 = (
                            ($list['qty_11_12'] ?? 0) + ($list['qty_15_16'] ?? 0) + ($list['qty_23_00'] ?? 0)
                        );
                        $qty7 = (
                            ($list['qty_12_13'] ?? 0) + ($list['qty_16_17'] ?? 0) + ($list['qty_00_01'] ?? 0)
                        );
                        $qty8 = (
                            ($list['qty_13_14'] ?? 0) + ($list['qty_17_18'] ?? 0) + ($list['qty_01_02'] ?? 0)
                        );
                        $qty9 = (
                            ($list['qty_14_15'] ?? 0) + ($list['qty_18_19'] ?? 0) + ($list['qty_02_03'] ?? 0)
                        );
                        $qty10 = (
                            ($list['qty_15_16'] ?? 0) + ($list['qty_19_20'] ?? 0) + ($list['qty_03_04'] ?? 0)
                        );
                        $qty11 = (
                            ($list['qty_16_17'] ?? 0) + ($list['qty_20_21'] ?? 0) + ($list['qty_04_05'] ?? 0)
                        );
                        $qty12 = (
                            ($list['qty_17_18'] ?? 0) + ($list['qty_21_22'] ?? 0) + ($list['qty_05_06'] ?? 0)
                        );

                        $tot_qty1 += $qty1;
                        $tot_qty2 += $qty2;
                        $tot_qty3 += $qty3;
                        $tot_qty4 += $qty4;
                        $tot_qty5 += $qty5;
                        $tot_qty6 += $qty6;
                        $tot_qty7 += $qty7;
                        $tot_qty8 += $qty8;
                        $tot_qty9 += $qty9;
                        $tot_qty10 += $qty10;
                        $tot_qty11 += $qty11;
                        $tot_qty12 += $qty12;

                        $sheet->setCellValueByColumnAndRow($col, 6, $qty1); // Total per shift per matnr // Total per shift per matnr
                        $sheet->setCellValueByColumnAndRow($col, 7, $qty2); // Total per shift per matnr // Total per shift per matnr
                        $sheet->setCellValueByColumnAndRow($col, 8, $qty3); // Total per shift per matnr // Total per shift per matnr
                        $sheet->setCellValueByColumnAndRow($col, 9, $qty4); // Total per shift per matnr // Total per shift per matnr
                        $sheet->setCellValueByColumnAndRow($col, 10, $qty5); // Total per shift per matnr // Total per shift per matnr
                        $sheet->setCellValueByColumnAndRow($col, 11, $qty6); // Total per shift per matnr // Total per shift per matnr
                        $sheet->setCellValueByColumnAndRow($col, 12, $qty7); // Total per shift per matnr // Total per shift per matnr
                        $sheet->setCellValueByColumnAndRow($col, 13, $qty8); // Total per shift per matnr // Total per shift per matnr
                        $sheet->setCellValueByColumnAndRow($col, 14, $qty9); // Total per shift per matnr // Total per shift per matnr
                        $sheet->setCellValueByColumnAndRow($col, 15, $qty10); // Total per shift per matnr // Total per shift per matnr
                        $sheet->setCellValueByColumnAndRow($col, 16, $qty11); // Total per shift per matnr // Total per shift per matnr
                        $sheet->setCellValueByColumnAndRow($col, 17, $qty12); // Total per shift per matnr
                        $sheet->setCellValueByColumnAndRow($col, 18, $qty12); // Total per shift per matnr

                        $totalsum = $qty1 + $qty2 + $qty3 + $qty4 + $qty5 + $qty6 + $qty7 + $qty8 + $qty9 + $qty10 + $qty11 + $qty12;

                        $sheet->setCellValueByColumnAndRow($col, $row2, $totalsum);
                    }
                    $col++;
                }

                $sheet->setCellValueByColumnAndRow(($col - 1), 6, $tot_qty1); // Total per shift per matnr // Total per shift per matnr
                $sheet->setCellValueByColumnAndRow(($col - 1), 7, $tot_qty2); // Total per shift per matnr // Total per shift per matnr
                $sheet->setCellValueByColumnAndRow(($col - 1), 8, $tot_qty3); // Total per shift per matnr // Total per shift per matnr
                $sheet->setCellValueByColumnAndRow(($col - 1), 9, $tot_qty4); // Total per shift per matnr // Total per shift per matnr
                $sheet->setCellValueByColumnAndRow(($col - 1), 10, $tot_qty5); // Total per shift per matnr // Total per shift per matnr
                $sheet->setCellValueByColumnAndRow(($col - 1), 11, $tot_qty6); // Total per shift per matnr // Total per shift per matnr
                $sheet->setCellValueByColumnAndRow(($col - 1), 12, $tot_qty7); // Total per shift per matnr // Total per shift per matnr
                $sheet->setCellValueByColumnAndRow(($col - 1), 13, $tot_qty8); // Total per shift per matnr // Total per shift per matnr
                $sheet->setCellValueByColumnAndRow(($col - 1), 14, $tot_qty9); // Total per shift per matnr // Total per shift per matnr
                $sheet->setCellValueByColumnAndRow(($col - 1), 15, $tot_qty10); // Total per shift per matnr // Total per shift per matnr
                $sheet->setCellValueByColumnAndRow(($col - 1), 16, $tot_qty11); // Total per shift per matnr // Total per shift per matnr
                $sheet->setCellValueByColumnAndRow(($col - 1), 17, $tot_qty12); // Total per shift per matnr
                $sheet->setCellValueByColumnAndRow(($col - 1), 18, $tot_qty12);

                $totalsum2 = $tot_qty1 + $tot_qty2 + $tot_qty3 + $tot_qty4 + $tot_qty5 + $tot_qty6 + $tot_qty7 + $tot_qty8 + $tot_qty9 + $tot_qty10 + $tot_qty11 + $tot_qty12;

                $sheet->setCellValueByColumnAndRow(($col - 1), $row2, $totalsum2);

                $lastColLetter = Coordinate::stringFromColumnIndex($col - 1); // kolom terakhir
                $sheet->getStyle("A2:{$lastColLetter}35")->applyFromArray($styleArray);
                for ($row = 2; $row <= 36; $row++) {
                    $sheet->getRowDimension($row)->setRowHeight(15);
                }
                for ($c = 1; $c < $col; $c++) {
                    $columnLetter = Coordinate::stringFromColumnIndex($c);
                    $sheet->getColumnDimension($columnLetter)->setWidth(17.2);
                }
                

                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                header('Content-Disposition: attachment; filename="monthly_production_' . $line_id . '_' . $date . '.xlsx"');
                header('Cache-Control: max-age=0');
                ob_end_clean();
                $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                $writer->save('php://output');
                // $writer->save($fileName);
                die();
            } catch (\Throwable $th) {
                //throw $th;
                header("Location: ?action=" . $action . "&error=" . $th->getMessage());
            }
        }

        $data["list"] = $class->getListSum2($date_from);
        $line = $dies->getLineByType();
        $shiftlist = $class->getListShift();
        require(TEMPLATE_PATH . "/t_report_monthly_production.php");
    }
}