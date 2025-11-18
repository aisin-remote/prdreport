<?php
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

if ($action == "rep_monthly_model") {
    $template["group"] = "Report";
    $template["menu"] = "Monthly Production Model";
    $template["submenu"] = "View Summary";
    $data["list"];
    $class = new Reporting();
    $class2 = new Production();
    $member = new Member();
    $dies = new Dies();
    $stop = new Stop();
    $mara = new Material();
    $cModel = new Model();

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
                require(TEMPLATE_PATH . "/t_report_daily_production2_model.php");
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
            $mtart = $_GET["mtart"];
            $date = $_GET["prd_dt"];

            // $marafirst = $mara->getById($matnr);
            $marafirst = $cModel->getById($mtart);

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
                    "CEK MESIN",
                    "5 S",
                    // "BRIEFING", // Dihapus dari sini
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
                    "Subtotal Loss-Time"
                ];

                $lossKeys = [
                    "stop_cek_mesin",
                    "stop_5s",
                    "stop_dandory",
                    "stop_cek_qa",
                    "stop_no_material",
                    "stop_no_kanban",
                    "stop_trouble_mesin",
                    "stop_trouble_jig",
                    "stop_quality_problem",
                    "stop_trial_eng",
                    "stop_improve",
                    "stop_other",
                    "stop_terencana"
                ];

                $year = substr($date_from, 0, 4);
                $month = substr($date_from, 4, 2);
                $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int)$month, (int)$year);
                
                $dateArr = [];
                for ($d = 1; $d <= $daysInMonth; $d++) {
                    $dateArr[] = str_pad($d, 2, '0', STR_PAD_LEFT); // '01', '02', ...
                }
                $dateArr[] = "TOTAL";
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
                $sheet->mergeCells('A4:C5');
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
                // $sheet->setCellValue('G1', $marafirst["cctime"]);

                $sheet->getStyle('A1')->applyFromArray($headerStyle1);
                $sheet->getStyle('B1')->applyFromArray($headerStyle1);
                $sheet->getStyle('C1')->applyFromArray($headerStyle1);
                $sheet->getStyle('G1')->applyFromArray($headerStyle1);
                
                $sheet->setCellValue('A2', 'Rasio Produktivitas (%)');
                $sheet->getStyle('A2')->getFont()->setBold(true);
                $sheet->setCellValue('A4', 'SHIFT HOUR');
                $sheet->getStyle('A4')->getFont()->setBold(true);
                $sheet->setCellValue('D2', 'Target');
                $sheet->getStyle('D2')->getFont()->setBold(true);
                $sheet->setCellValue('D3', '100%');
                $sheet->getStyle('D3')->getFont()->setBold(true);
                $sheet->setCellValue('D4', 'SHIFT');
                $sheet->getStyle('D4')->getFont()->setBold(true);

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
                    $sheet->mergeCells('A'.$row1.':C'.$row1);
                    $sheet->getRowDimension($row1)->setRowHeight(30);
                    $sheet->setCellValue('A' . $row1, $shift1Arr[$i]["hour"]);
                    $sheet->getStyle('A' . $row1)->getFont()->setBold(true);
                    $sheet->getStyle('A' . $row1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('A' . $row1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $sheet->getStyle('A' . $row1)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $row1++;
                }
                $row2 = $row1;
                for ($i = 0; $i < count($shift2Arr); $i++) {
                    $sheet->mergeCells('A'.$row2.':C'.$row2);
                    $sheet->getRowDimension($row2)->setRowHeight(30);
                    $sheet->setCellValue('A' . $row2, $shift2Arr[$i]["hour"]);
                    $sheet->getStyle('A' . $row2)->getFont()->setBold(true);
                    $sheet->getStyle('A' . $row2)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('A' . $row2)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $sheet->getStyle('A' . $row2)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $row2++;
                }
                $row3 = $row2;
                for ($i = 0; $i < count($shift3Arr); $i++) {
                    $sheet->mergeCells('A'.$row3.':C'.$row3);
                    $sheet->getRowDimension($row3)->setRowHeight(30);
                    $sheet->setCellValue('A' . $row3, $shift3Arr[$i]["hour"]);
                    $sheet->getStyle('A' . $row3)->getFont()->setBold(true);
                    $sheet->getStyle('A' . $row3)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('A' . $row3)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $sheet->getStyle('A' . $row3)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $row3++;
                }
                $row4 = 6;
                for ($i = 0; $i < (count($shift3Arr) + count($shift2Arr) + count($shift1Arr)); $i++) {
                    $sheet->getRowDimension($row4)->setRowHeight(30);
                    $sheet->setCellValue('D' . $row4, '/');
                    $sheet->getStyle('D' . $row4)->getFont()->setBold(true);
                    $sheet->getStyle('D' . $row4)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('D' . $row4)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $sheet->getStyle('D' . $row4)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $row4++;
                }
                $sheet->mergeCells('A' . $row3 . ':B' . $row3);
                $sheet->getStyle('A' . $row3)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A' . $row3)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $sheet->getStyle('A' . $row3)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet->getStyle('A' . $row3)->getFont()->setBold(true);
                $sheet->setCellValue('A' . $row3, 'Jumlah Produksi');
                
                $sheet->mergeCells('C' . $row3 . ':D' . $row3);
                $sheet->getStyle('C' . $row3)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('C' . $row3)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $sheet->getStyle('C' . $row3)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet->getStyle('C' . $row3)->getFont()->setBold(true);
                $sheet->setCellValue('C' . $row3, 'Total per shift');
                $row3 += 1;
                $sheet->mergeCells('A' . $row3 . ':B' . $row3);
                $sheet->getStyle('A' . $row3)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A' . $row3)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $sheet->getStyle('A' . $row3)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet->getStyle('A' . $row3)->getFont()->setBold(true);
                $sheet->setCellValue('A' . $row3, 'Jumlah NG');
                $sheet->mergeCells('C' . $row3 . ':D' . $row3);
                $sheet->getStyle('C' . $row3)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('C' . $row3)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $sheet->getStyle('C' . $row3)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet->getStyle('C' . $row3)->getFont()->setBold(true);
                $sheet->setCellValue('C' . $row3, 'Total per shift');
                
                $row3 += 1;
                // Judul utama
                $sheet->mergeCells('A'.$row3.':D'.$row3);
                $sheet->getStyle('A' . $row3)->getFont()->setBold(true);
                $sheet->setCellValue('A' . $row3, 'CT rata2 (produk variasi)'); 
                $cctimeRow = $row3; // Simpan nomor baris untuk cctime (baris ke-20)
                $sheet->mergeCells('A'.$row3.':D'.$row3);
                $row3 += 1;
                $sheet->getStyle('A' . $row3)->getFont()->setBold(true);
                $sheet->setCellValue('A' . $row3, 'Jumlah MP');
                $sheet->mergeCells('A'.$row3.':D'.$row3);
                $row3 += 1;
                // Subjudul - Break Time
                $sheet->mergeCells('A'.$row3.':A'.($row3+1));
                $sheet->setCellValue('A'.$row3, 'Break Time (menit)');
                $sheet->getStyle('A' . $row3)->getFont()->setBold(true);
                $sheet->mergeCells('B'.$row3.':D'.$row3);
                $sheet->setCellValue('B'.$row3, 'Break');
                $sheet->getStyle('B' . $row3)->getFont()->setBold(true);
                $sheet->mergeCells('B'.($row3+1).':D'.($row3+1));
                $sheet->setCellValue('B'.($row3+1), 'Briefing + Senam');
                $sheet->getStyle('B' .($row3+1))->getFont()->setBold(true);
                $row3 += 1;
                $briefingRow = $row3; // Simpan baris untuk Briefing (baris 23)

                // Subjudul - Loss Time
                $sheet->mergeCells('A'.($row3+1).':A'.($row3+14));
                $sheet->setCellValue('A'.($row3+1), 'Loss-Time (menit)');
                $sheet->getStyle('A' .($row3+1))->getFont()->setBold(true);
                foreach ($lossArr as $index => $loss) {
                    $sheet->mergeCells('B'.($row3+1+$index).':D'.($row3+1+$index));
                    $sheet->setCellValue('B'.($row3+1+$index), $loss);
                    $sheet->getStyle('B' . ($row3+1+$index))->getFont()->setBold(true);
                    $currentRow = $row3 + 1 + $index;
                    $sheet->mergeCells('B'.$currentRow.':D'.$currentRow);
                    $sheet->setCellValue('B'.$currentRow, $loss);
                    $sheet->getStyle('B' . $currentRow)->getFont()->setBold(true);
                }
                $row3 += count($lossArr); // Pindahkan row3 ke akhir daftar loss
                $nettOperationRow = $row3 + 1;
                $sheet->mergeCells('A'.($row3+1).':D'.($row3+1));
                $sheet->setCellValue('A'.($row3+1), 'Waktu Nett Operasi (menit)');
                $sheet->getStyle('A' . ($row3+1))->getFont()->setBold(true);
                $sheet->mergeCells('A'.($row3+2).':D'.($row3+2));
                $sheet->setCellValue('A'.($row3+2), 'Total Waktu Kerja per Shift (menit)');
                $sheet->getStyle('A' . ($row3+2))->getFont()->setBold(true);
                $lastRow = $row3 + 2; // Simpan baris terakhir untuk border

                $tot_qty1 = 0; $tot_qty2 = 0; $tot_qty3 = 0; $tot_qty4 = 0;
                $tot_qty5 = 0; $tot_qty6 = 0; $tot_qty7 = 0; $tot_qty8 = 0;
                $tot_qty9 = 0; $tot_qty10 = 0; $tot_qty11 = 0; $tot_qty12 = 0;
                $tot_qty13 = 0; $tot_qty14 = 0; $tot_qty15 = 0; $tot_qty16 = 0;
                $tot_qty17 = 0; $tot_qty18 = 0; $tot_qty19 = 0; $tot_qty20 = 0;
                $tot_qty21 = 0; $tot_qty22 = 0; $tot_qty23 = 0; $tot_qty24 = 0;

                $total_NG1 = 0; $total_NG2 = 0; $total_NG3 = 0; $total_NG4 = 0;
                $total_NG5 = 0; $total_NG6 = 0; $total_NG7 = 0; $total_NG8 = 0;
                $total_NG9 = 0; $total_NG10 = 0; $total_NG11 = 0; $total_NG12 = 0;
                
                $totalsum2 = 0; // Inisialisasi Grand Total Qty
                $totalsumNg2 = 0; // Inisialisasi Grand Total NG

                $monthlyBriefingTotal = 0; // Inisialisasi total briefing bulanan
                // Inisialisasi array untuk total bulanan loss time
                $monthlyLossTotals = array_fill_keys($lossKeys, 0);
                $monthlyLossTotals['subtotal'] = 0;
                $monthlyIntervalTotal = 0;

                $lossRowStart = 24; // Baris pertama untuk data loss time ("CEK MESIN")
                $lossRowStart = $briefingRow + 1; // Baris pertama untuk data loss time ("CEK MESIN")

                $listMara1 = $class->getListMatnrPrd2Model($date_from, null, $line_id, $mtart);
                $list = $listMara1[0] ?? [];
                // echo "<pre>";
                // print_r($listMara1);
                // echo "</pre>";
                // die();
                $col = 5; // Kolom E
                foreach ($dateArr as $dt) {
                    $totalsum = 0;
                    $totalsumNg = 0;
                    $sheet->setCellValueByColumnAndRow($col, 2, $dt);
                    $sheet->mergeCellsByColumnAndRow($col, 4, $col, 5);
                    $sheet->getStyleByColumnAndRow($col, 2)->getFont()->setBold(true);
                    
                    // Inisialisasi total loss harian
                    $dailyLossSubtotal = 0;
                    $dailyBriefing = 0;
                    $dailyInterval = 0;

                    if ($dt !== "TOTAL") {
                        $qty1 = (
                            ($list["qty_06_07_". $dt .""] ?? 0)
                        );
                        $qty2 = (
                            ($list["qty_07_08_". $dt .""] ?? 0)
                        );
                        $qty3 = (
                            ($list["qty_08_09_". $dt .""] ?? 0)
                        );
                        $qty4 = (
                            ($list["qty_09_10_". $dt .""] ?? 0)
                        );
                        $qty5 = (
                            ($list["qty_10_11_". $dt .""] ?? 0)
                        );
                        $qty6 = (
                            ($list["qty_11_12_". $dt .""] ?? 0)
                        );
                        $qty7 = (
                            ($list["qty_12_13_". $dt .""] ?? 0)
                        );
                        $qty8 = (
                            ($list["qty_13_14_". $dt .""] ?? 0)
                        );
                        $qty9 = (
                            ($list["qty_14_15_". $dt .""] ?? 0)
                        );
                        $qty10 = (
                            ($list["qty_15_16_". $dt .""] ?? 0)
                        );
                        $qty11 = (
                            ($list["qty_16_17_". $dt .""] ?? 0)
                        );
                        $qty12 = (
                            ($list["qty_17_18_". $dt .""] ?? 0)// Bug fix: tambah $dt
                        );
                        $qty13 = (
                            ($list["qty_18_19_". $dt .""] ?? 0)
                        );
                        $qty14 = (
                            ($list["qty_19_20_". $dt .""] ?? 0)
                        );
                        $qty15 = (
                            ($list["qty_20_21_". $dt .""] ?? 0)
                        );
                        $qty16 = (
                            ($list["qty_21_22_". $dt .""] ?? 0)
                        );
                        $qty17 = (
                            ($list["qty_22_23_". $dt .""] ?? 0)
                        );
                        $qty18 = (
                            ($list["qty_23_00_". $dt .""] ?? 0)
                        );
                        $qty19 = (
                            ($list["qty_00_01_". $dt .""] ?? 0)
                        );
                        $qty20 = (
                            ($list["qty_01_02_". $dt .""] ?? 0)
                        );
                        $qty21 = (
                            ($list["qty_02_03_". $dt .""] ?? 0)
                        );
                        $qty22 = (
                            ($list["qty_03_04_". $dt .""] ?? 0)
                        );
                        $qty23 = (
                            ($list["qty_04_05_". $dt .""] ?? 0)
                        );
                        $qty24 = (
                            ($list['qty_05_06_'. $dt] ?? 0) // Bug fix: tambah $dt
                        );

                        // MEMPERBAIKI typo: $row -> $list
                        $ng1 = (
                            ($list["ng_06_07_". $dt .""] ?? 0) + ($list["ng_14_15_". $dt .""] ?? 0) + ($list["ng_18_19_". $dt .""] ?? 0)
                        );
                        $ng2 = (
                            ($list["ng_07_08_". $dt .""] ?? 0) + ($list["ng_15_16_". $dt .""] ?? 0) + ($list["ng_19_20_". $dt .""] ?? 0)
                        );
                        $ng3 = (
                            ($list["ng_08_09_". $dt .""] ?? 0) + ($list["ng_16_17_". $dt .""] ?? 0) + ($list["ng_20_21_". $dt .""] ?? 0)
                        );
                        $ng4 = (
                            ($list["ng_09_10_". $dt .""] ?? 0) + ($list["ng_17_18_". $dt .""] ?? 0) + ($list["ng_21_22_". $dt .""] ?? 0)
                        );
                        $ng5 = (
                            ($list["ng_10_11_". $dt .""] ?? 0) + ($list["ng_18_19_". $dt .""] ?? 0) + ($list["ng_22_23_". $dt .""] ?? 0)
                        );
                        $ng6 = (
                            ($list["ng_11_12_". $dt .""] ?? 0) + ($list["ng_19_20_". $dt .""] ?? 0) + ($list["ng_23_00_". $dt .""] ?? 0)
                        );
                        $ng7 = (
                            ($list["ng_12_13_". $dt .""] ?? 0) + ($list["ng_20_21_". $dt .""] ?? 0) + ($list["ng_00_01_". $dt .""] ?? 0)
                        );
                        $ng8 = (
                            ($list["ng_13_14_". $dt .""] ?? 0) + ($list["ng_21_22_". $dt .""] ?? 0) + ($list["ng_01_02_". $dt .""] ?? 0)
                        );
                        $ng9 = (
                            ($list["ng_14_15_". $dt .""] ?? 0) + ($list["ng_22_23_". $dt .""] ?? 0) + ($list["ng_02_03_". $dt .""] ?? 0)
                        );
                        $ng10 = (
                            ($list["ng_15_16_". $dt .""] ?? 0) + ($list["ng_23_00_". $dt .""] ?? 0) + ($list["ng_03_04_". $dt .""] ?? 0)
                        );
                        $ng11 = (
                            ($list["ng_16_17_". $dt .""] ?? 0) + ($list["ng_00_01_". $dt .""] ?? 0) + ($list["ng_04_05_". $dt .""] ?? 0)
                        );
                        $ng12 = (
                            ($list["ng_17_18_". $dt .""] ?? 0) + ($list["ng_01_02_". $dt .""] ?? 0) + ($list["ng_05_06_". $dt .""] ?? 0)
                        );

                        // Akumulasi total bulanan
                        $tot_qty1 += $qty1; $tot_qty2 += $qty2; $tot_qty3 += $qty3; $tot_qty4 += $qty4;
                        $tot_qty5 += $qty5; $tot_qty6 += $qty6; $tot_qty7 += $qty7; $tot_qty8 += $qty8;
                        $tot_qty9 += $qty9; $tot_qty10 += $qty10; $tot_qty11 += $qty11; $tot_qty12 += $qty12;
                        $tot_qty13 += $qty13; $tot_qty14 += $qty14; $tot_qty15 += $qty15; $tot_qty16 += $qty16;
                        $tot_qty17 += $qty17; $tot_qty18 += $qty18; $tot_qty19 += $qty19; $tot_qty20 += $qty20;
                        $tot_qty21 += $qty21; $tot_qty22 += $qty22; $tot_qty23 += $qty23; $tot_qty24 += $qty24;

                        $total_NG1 += $ng1; $total_NG2 += $ng2; $total_NG3 += $ng3; $total_NG4 += $ng4;
                        $total_NG5 += $ng5; $total_NG6 += $ng6; $total_NG7 += $ng7; $total_NG8 += $ng8;
                        $total_NG9 += $ng9; $total_NG10 += $ng10; $total_NG11 += $ng11; $total_NG12 += $ng12;

                        // Tulis Qty harian ke sel
                        $sheet->setCellValueByColumnAndRow($col, 6, $qty1);
                        $sheet->setCellValueByColumnAndRow($col, 7, $qty2);
                        $sheet->setCellValueByColumnAndRow($col, 8, $qty3);
                        $sheet->setCellValueByColumnAndRow($col, 9, $qty4);
                        $sheet->setCellValueByColumnAndRow($col, 10, $qty5);
                        $sheet->setCellValueByColumnAndRow($col, 11, $qty6);
                        $sheet->setCellValueByColumnAndRow($col, 12, $qty7);
                        $sheet->setCellValueByColumnAndRow($col, 13, $qty8);
                        $sheet->setCellValueByColumnAndRow($col, 14, $qty9);
                        $sheet->setCellValueByColumnAndRow($col, 15, $qty10);
                        $sheet->setCellValueByColumnAndRow($col, 16, $qty11);
                        $sheet->setCellValueByColumnAndRow($col, 17, $qty12); // <-- TUNGGU, ini baris ke 18, tapi data ke-12 di baris 17?
                        $sheet->setCellValueByColumnAndRow($col, 18, $qty13);
                        $sheet->setCellValueByColumnAndRow($col, 19, $qty14);
                        $sheet->setCellValueByColumnAndRow($col, 20, $qty15);
                        $sheet->setCellValueByColumnAndRow($col, 21, $qty16);
                        $sheet->setCellValueByColumnAndRow($col, 22, $qty17);
                        $sheet->setCellValueByColumnAndRow($col, 23, $qty18);
                        $sheet->setCellValueByColumnAndRow($col, 24, $qty19);
                        $sheet->setCellValueByColumnAndRow($col, 25, $qty20);
                        $sheet->setCellValueByColumnAndRow($col, 26, $qty21);
                        $sheet->setCellValueByColumnAndRow($col, 27, $qty22);
                        $sheet->setCellValueByColumnAndRow($col, 28, $qty23);
                        $sheet->setCellValueByColumnAndRow($col, 29, $qty24); // <-- TUNGGU, ini baris ke 18, tapi data ke-12 di baris 17?

                        // Tulis NG harian ke sel (Anda mengomentarinya, jadi saya ikuti)
                        // $sheet->setCellValueByColumnAndRow(($col), 19, $total_NG1);
                        // ... (dst)

                        // Hitung total harian
                        $totalsum = $qty1 + $qty2 + $qty3 + $qty4 + $qty5 + $qty6 + $qty7 + $qty8 + $qty9 + $qty10 + $qty11 + $qty12 
                        + $qty13 + $qty14 + $qty15 + $qty16 + $qty17 + $qty18 + $qty19 + $qty20 + $qty21 + $qty22 + $qty23 + $qty24;
                        $totalsumNg = $ng1 + $ng2 + $ng3 + $ng4 + $ng5 + $ng6 + $ng7 + $ng8 + $ng9 + $ng10 + $ng11 + $ng12;

                        // Hitung dan tampilkan total briefing harian
                        for ($h = 0; $h < 24; $h++) {
                            $hourStr = str_pad($h, 2, '0', STR_PAD_LEFT);
                            $nextHourStr = str_pad(($h + 1) % 24, 2, '0', STR_PAD_LEFT);
                            $slotKey = "{$hourStr}_{$nextHourStr}";
                            $fullKey = "stop_briefing_{$slotKey}_{$dt}";
                            $dailyBriefing += $list[$fullKey] ?? 0;

                            $fullKeyInterval = "interval_{$slotKey}_{$dt}";
                            $dailyInterval += $list[$fullKeyInterval] ?? 0;
                        }
                        $sheet->setCellValueByColumnAndRow($col, $briefingRow, number_format($dailyBriefing,1));
                        $monthlyBriefingTotal += $dailyBriefing;


                        // Hitung dan tampilkan total loss harian
                        foreach ($lossKeys as $index => $key) {
                            $dailyLoss = 0;
                            // Loop untuk setiap jam dalam sehari
                            for ($h = 0; $h < 24; $h++) {
                                $hourStr = str_pad($h, 2, '0', STR_PAD_LEFT);
                                $nextHourStr = str_pad(($h + 1) % 24, 2, '0', STR_PAD_LEFT);
                                $slotKey = "{$hourStr}_{$nextHourStr}";
                                $fullKey = "{$key}_{$slotKey}_{$dt}";
                                $dailyLoss += $list[$fullKey] ?? 0;
                            }
                            
                            $sheet->setCellValueByColumnAndRow($col, $lossRowStart + $index, number_format($dailyLoss,1));
                            $dailyLossSubtotal += $dailyLoss;
                            $monthlyLossTotals[$key] += $dailyLoss;
                        }

                        // Tampilkan subtotal loss harian
                        $sheet->setCellValueByColumnAndRow($col, $lossRowStart + count($lossKeys), number_format($dailyLossSubtotal,1));
                        $monthlyLossTotals['subtotal'] += $dailyLossSubtotal;

                        $sheet->setCellValueByColumnAndRow($col, $nettOperationRow, number_format(abs($dailyInterval),1));
                        $monthlyIntervalTotal += $dailyInterval;

                        $sheet->setCellValueByColumnAndRow($col, 30, $totalsum); // $row2 adalah 18
                        $sheet->setCellValueByColumnAndRow($col, 31, $totalsumNg); // Baris 19
                        $sheet->setCellValueByColumnAndRow($col, $cctimeRow, number_format($list['cctime'],1) ?? 0); // Baris 20
                        $sheet->setCellValueByColumnAndRow($col, 3, $totalsum > 0 ? ceil($totalsum * $list['cctime'] / abs($dailyInterval) / 60) : 0);
                    } else {
                        $sheet->setCellValueByColumnAndRow($col, 6, $tot_qty1);
                        $sheet->setCellValueByColumnAndRow($col, 7, $tot_qty2);
                        $sheet->setCellValueByColumnAndRow($col, 8, $tot_qty3);
                        $sheet->setCellValueByColumnAndRow($col, 9, $tot_qty4);
                        $sheet->setCellValueByColumnAndRow($col, 10, $tot_qty5);
                        $sheet->setCellValueByColumnAndRow($col, 11, $tot_qty6);
                        $sheet->setCellValueByColumnAndRow($col, 12, $tot_qty7);
                        $sheet->setCellValueByColumnAndRow($col, 13, $tot_qty8);
                        $sheet->setCellValueByColumnAndRow($col, 14, $tot_qty9);
                        $sheet->setCellValueByColumnAndRow($col, 15, $tot_qty10);
                        $sheet->setCellValueByColumnAndRow($col, 16, $tot_qty11);
                        $sheet->setCellValueByColumnAndRow($col, 17, $tot_qty12);
                        $sheet->setCellValueByColumnAndRow($col, 18, $tot_qty13);
                        $sheet->setCellValueByColumnAndRow($col, 19, $tot_qty14);
                        $sheet->setCellValueByColumnAndRow($col, 20, $tot_qty15);
                        $sheet->setCellValueByColumnAndRow($col, 21, $tot_qty16);
                        $sheet->setCellValueByColumnAndRow($col, 22, $tot_qty17);
                        $sheet->setCellValueByColumnAndRow($col, 23, $tot_qty18);
                        $sheet->setCellValueByColumnAndRow($col, 24, $tot_qty19);
                        $sheet->setCellValueByColumnAndRow($col, 25, $tot_qty20);
                        $sheet->setCellValueByColumnAndRow($col, 26, $tot_qty21);
                        $sheet->setCellValueByColumnAndRow($col, 27, $tot_qty22);
                        $sheet->setCellValueByColumnAndRow($col, 28, $tot_qty23);
                        $sheet->setCellValueByColumnAndRow($col, 29, $tot_qty24); // <-- Lagi, baris 18

                        // Tulis NG TOTAL bulanan ke sel
                        // $sheet->setCellValueByColumnAndRow(($col), 19, $total_NG1);
                        // ... (dst)

                        // Hitung grand total Qty
                        $totalsum2 = $tot_qty1 + $tot_qty2 + $tot_qty3 + $tot_qty4 + $tot_qty5 + $tot_qty6 + $tot_qty7 + $tot_qty8 + $tot_qty9 + $tot_qty10 + $tot_qty11 + $tot_qty12
                        + $tot_qty13 + $tot_qty14 + $tot_qty15 + $tot_qty16 + $tot_qty17 + $tot_qty18 + $tot_qty19 + $tot_qty20 + $tot_qty21 + $tot_qty22 + $tot_qty23 + $tot_qty24;
                        // Hitung grand total NG
                        $totalsumNg2 = $total_NG1 + $total_NG2 + $total_NG3 + $total_NG4 + $total_NG5 + $total_NG6 + $total_NG7 + $total_NG8 + $total_NG9 + $total_NG10 + $total_NG11 + $total_NG12;

                        // Tampilkan total briefing bulanan
                        $sheet->setCellValueByColumnAndRow($col, $briefingRow, number_format($monthlyBriefingTotal,1));

                        // Tampilkan total loss bulanan
                        foreach ($lossKeys as $index => $key) {
                            $sheet->setCellValueByColumnAndRow($col, $lossRowStart + $index, number_format($monthlyLossTotals[$key],1));
                        }

                        // Tampilkan subtotal loss bulanan
                        $sheet->setCellValueByColumnAndRow($col, $lossRowStart + count($lossKeys), number_format($monthlyLossTotals['subtotal'],1));

                        $sheet->setCellValueByColumnAndRow($col, $nettOperationRow, number_format(abs($monthlyIntervalTotal),1));

                        $sheet->setCellValueByColumnAndRow($col, 30, $totalsum2); // Baris 18
                        $sheet->setCellValueByColumnAndRow($col, 31, $totalsumNg2); // Baris 19
                        $sheet->setCellValueByColumnAndRow($col, $cctimeRow, number_format($list['cctime'],1) ?? 0); // Baris 20
                        $sheet->setCellValueByColumnAndRow($col, 3, $totalsum2 > 0 ? ceil($totalsum2 * $list['cctime'] / abs($monthlyIntervalTotal) / 60) : 0);
                    }
                    $col++;
                }

                $lastColLetter = Coordinate::stringFromColumnIndex($col - 1); // kolom terakhir
                $sheet->getStyle("A2:{$lastColLetter}{$lastRow}")->applyFromArray($styleArray);
                // $sheet->getStyle("E2:AI35")->setWidth(15);
                for ($row = 2; $row <= 36; $row++) {
                    $sheet->getRowDimension($row)->setRowHeight(15);
                }

                // for ($c = 1; $c < $col; $c++) {
                //     $columnLetter = Coordinate::stringFromColumnIndex($c);
                //     $sheet->getColumnDimension($columnLetter)->setWidth(15);
                // }
                $maxCol = Coordinate::columnIndexFromString('AI'); // konversi 'AI' jadi angka kolom (contoh: 35)
                
                for ($c = 1; $c <= $maxCol; $c++) {
                    $columnLetter = Coordinate::stringFromColumnIndex($c); // contoh: 1 = A, 2 = B, ..., 35 = AI
                    $sheet->getColumnDimension($columnLetter)->setWidth(7);
                }

                $maxCol2 = Coordinate::columnIndexFromString('D'); // konversi 'AI' jadi angka kolom (contoh: 35)
                
                for ($c2 = 1; $c2 <= $maxCol2; $c2++) {
                    $columnLetter2 = Coordinate::stringFromColumnIndex($c2); // contoh: 1 = A, 2 = B, ..., 35 = AI
                    $sheet->getColumnDimension($columnLetter2)->setWidth(16.5);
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

        $data["list"] = $class->getListSum2Model($date_from);
        $line = $dies->getLineByType();
        $shiftlist = $class->getListShift();
        require(TEMPLATE_PATH . "/t_report_monthly_production_model.php");
    }
}