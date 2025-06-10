<?php
if ($action == "daily_production") {
  $template["group"] = "Report";
  $template["menu"] = "Daily Production";
  $template["submenu"] = "View Summary";
  $data["list"];
  $class = new Reporting();
  $class2 = new Production();
  $member = new Member();
  $dies = new Dies();
  $stop = new Stop();

  $date_from = date('Y-m-d');
  if (!empty($_GET["date_from"])) {
    $date_from = $_GET["date_from"];
  }

  $date_to = date('Y-m-d');
  if (!empty($_GET["date_to"])) {
    $date_to = $_GET["date_to"];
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
      $date = $_GET["prd_dt"];

      // $listMara = $class->getListBackno($line_id);
      $listMara1 = $class->getListMatnrPrd($date_from, $date_to, $line_id);

      require_once 'vendor/autoload.php';
      $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();
      try {
        $shift1Arr = [
          [
            "id" => "06:00.1",
            "hour" => "06:00"
          ],
          [
            "id" => "06:00.2",
            "hour" => "07:00"
          ],
          [
            "id" => "07:00.1",
            "hour" => "07:00"
          ],
          [
            "id" => "07:00.2",
            "hour" => "08:00"
          ],
          [
            "id" => "08:00.1",
            "hour" => "08:00"
          ],
          [
            "id" => "08:00.2",
            "hour" => "09:00"
          ],
          [
            "id" => "09:00.1",
            "hour" => "09:00"
          ],
          [
            "id" => "09:00.2",
            "hour" => "10:00"
          ],
          [
            "id" => "10:00.1",
            "hour" => "10:00"
          ],
          [
            "id" => "10:00.2",
            "hour" => "11:00"
          ],
          [
            "id" => "11:00.1",
            "hour" => "11:00"
          ],
          [
            "id" => "11:00.2",
            "hour" => "12:00"
          ],
          [
            "id" => "12:00.1",
            "hour" => "12:00"
          ],
          [
            "id" => "12:00.1",
            "hour" => "13:00"
          ],
          [
            "id" => "13:00.1",
            "hour" => "13:00"
          ],
          [
            "id" => "13:00.2",
            "hour" => "14:00"
          ],
          [
            "id" => "14:00.1",
            "hour" => "14:00"
          ],
          [
            "id" => "14:00.2",
            "hour" => "15:00"
          ],
          [
            "id" => "15:00.1",
            "hour" => "15:00"
          ],
          [
            "id" => "15:00.2",
            "hour" => "16:00"
          ],
          [
            "id" => "16:00.1",
            "hour" => "16:00"
          ],
          [
            "id" => "16:00.2",
            "hour" => "17:00"
          ],
          [
            "id" => "17:00.1",
            "hour" => "17:00"
          ],
          [
            "id" => "17:00.2",
            "hour" => "18:00"
          ],
        ];

        $shift2Arr = [
          [
            "id" => "14:00.1",
            "hour" => "14:00"
          ],
          [
            "id" => "14:00.2",
            "hour" => "15:00"
          ],
          [
            "id" => "15:00.1",
            "hour" => "15:00"
          ],
          [
            "id" => "15:00.2",
            "hour" => "16:00"
          ],
          [
            "id" => "16:00.1",
            "hour" => "16:00"
          ],
          [
            "id" => "16:00.2",
            "hour" => "17:00"
          ],
          [
            "id" => "17:00.1",
            "hour" => "17:00"
          ],
          [
            "id" => "17:00.2",
            "hour" => "18:00"
          ],
          [
            "id" => "18:00.1",
            "hour" => "18:00"
          ],
          [
            "id" => "18:00.2",
            "hour" => "19:00"
          ],
          [
            "id" => "19:00.1",
            "hour" => "19:00"
          ],
          [
            "id" => "19:00.2",
            "hour" => "20:00"
          ],
          [
            "id" => "20:00.1",
            "hour" => "20:00"
          ],
          [
            "id" => "20:00.2",
            "hour" => "21:00"
          ],
          [
            "id" => "21:00.1",
            "hour" => "21:00"
          ],
          [
            "id" => "21:00.2",
            "hour" => "22:00"
          ],
          [
            "id" => "22:00.1",
            "hour" => "22:00"
          ],
          [
            "id" => "22:00.2",
            "hour" => "23:00"
          ],
          [
            "id" => "23:00.1",
            "hour" => "23:00"
          ],
          [
            "id" => "23:00.2",
            "hour" => "00:00"
          ],
          [
            "id" => "00:00.1",
            "hour" => "00:00"
          ],
          [
            "id" => "00:00.2",
            "hour" => "01:00"
          ],
          [
            "id" => "01:00.1",
            "hour" => "01:00"
          ],
          [
            "id" => "01:00.2",
            "hour" => "02:00"
          ],
        ];

        $shift3Arr = [
          [
            "id" => "18:00.1",
            "hour" => "18:00"
          ],
          [
            "id" => "18:00.2",
            "hour" => "19:00"
          ],
          [
            "id" => "19:00.1",
            "hour" => "19:00"
          ],
          [
            "id" => "19:00.2",
            "hour" => "20:00"
          ],
          [
            "id" => "20:00.1",
            "hour" => "20:00"
          ],
          [
            "id" => "20:00.2",
            "hour" => "21:00"
          ],
          [
            "id" => "21:00.1",
            "hour" => "21:00"
          ],
          [
            "id" => "21:00.2",
            "hour" => "22:00"
          ],
          [
            "id" => "22:00.1",
            "hour" => "22:00"
          ],
          [
            "id" => "22:00.2",
            "hour" => "23:00"
          ],
          [
            "id" => "23:00.1",
            "hour" => "23:00"
          ],
          [
            "id" => "23:00.2",
            "hour" => "00:00"
          ],
          [
            "id" => "00:00.1",
            "hour" => "00:00"
          ],
          [
            "id" => "00:00.2",
            "hour" => "01:00"
          ],
          [
            "id" => "01:00.1",
            "hour" => "01:00"
          ],
          [
            "id" => "01:00.2",
            "hour" => "02:00"
          ],
          [
            "id" => "02:00.1",
            "hour" => "02:00"
          ],
          [
            "id" => "02:00.2",
            "hour" => "03:00"
          ],
          [
            "id" => "03:00.1",
            "hour" => "03:00"
          ],
          [
            "id" => "03:00.2",
            "hour" => "04:00"
          ],
          [
            "id" => "04:00.1",
            "hour" => "04:00"
          ],
          [
            "id" => "04:00.2",
            "hour" => "05:00"
          ],
          [
            "id" => "05:00.1",
            "hour" => "05:00"
          ],
          [
            "id" => "05:00.2",
            "hour" => "06:00"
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

        $sheet->mergeCells('A1:B1');
        $sheet->mergeCells('A2:C3');
        $sheet->mergeCells('A4:A5');
        $sheet->mergeCells('B4:B5');
        $sheet->mergeCells('C4:C5');
        $sheet->mergeCells('D2:D3');
        $sheet->mergeCells('D4:D5');

        $sheet->setCellValue('A1', $line_id);
        $sheet->setCellValue('A2', 'WAKTU');
        $sheet->setCellValue('A4', 'SHIFT 1');
        $sheet->setCellValue('B4', 'SHIFT 2');
        $sheet->setCellValue('C4', 'SHIFT 3');
        $sheet->setCellValue('D2', 'BACK NO.');
        $sheet->setCellValue('D4', 'CT');

        $col = 5;
        // echo '<pre>';
        // print_r($listMara1);
        // die();
        // echo '</pre>';
        // foreach ($listMara1 as $row) {
        //   $sheet->mergeCellsByColumnAndRow($col,2, $col, 3);
        //   $sheet->mergeCellsByColumnAndRow($col,4, $col, 5);
        //   $sheet->setCellValueByColumnAndRow($col, 2, $row['backno']);
        //   $sheet->setCellValueByColumnAndRow($col, 4, $row['cctime']);
        //   $col++;
        // }
        // Daftar jam dalam urutan yang konsisten
        $col = 6; // Kolom awal setelah header shift

        foreach ($listMara1 as $row) {
            // Merge dan isi header backno + cctime
            $sheet->mergeCellsByColumnAndRow($col, 2, $col, 3);
            $sheet->mergeCellsByColumnAndRow($col, 4, $col, 5);
            $sheet->setCellValueByColumnAndRow($col, 2, $row['backno']);
            $sheet->setCellValueByColumnAndRow($col, 4, $row['cctime']);

            $qty1 = (
                ($row['qty_06_07'] ?? 0) + ($row['qty_14_15'] ?? 0) + ($row['qty_18_19'] ?? 0)
            );
            $qty2 = (
                ($row['qty_07_08'] ?? 0) + ($row['qty_15_16'] ?? 0) + ($row['qty_19_20'] ?? 0)
            );
            $qty3 = (
                ($row['qty_08_09'] ?? 0) + ($row['qty_16_17'] ?? 0) + ($row['qty_20_21'] ?? 0)
            );
            $qty4 = (
                ($row['qty_09_10'] ?? 0) + ($row['qty_17_18'] ?? 0) + ($row['qty_21_22'] ?? 0)
            );
            $qty5 = (
                ($row['qty_10_11'] ?? 0) + ($row['qty_18_19'] ?? 0) + ($row['qty_22_23'] ?? 0)
            );
            $qty6 = (
                ($row['qty_11_12'] ?? 0) + ($row['qty_19_20'] ?? 0) + ($row['qty_23_00'] ?? 0)
            );
            $qty7 = (
                ($row['qty_12_13'] ?? 0) + ($row['qty_20_21'] ?? 0) + ($row['qty_00_01'] ?? 0)
            );
            $qty8 = (
                ($row['qty_13_14'] ?? 0) + ($row['qty_21_22'] ?? 0) + ($row['qty_01_02'] ?? 0)
            );
            $qty9 = (
                ($row['qty_14_15'] ?? 0) + ($row['qty_22_23'] ?? 0) + ($row['qty_02_03'] ?? 0)
            );
            $qty10 = (
                ($row['qty_15_16'] ?? 0) + ($row['qty_23_00'] ?? 0) + ($row['qty_03_04'] ?? 0)
            );
            $qty11 = (
                ($row['qty_16_17'] ?? 0) + ($row['qty_00_01'] ?? 0) + ($row['qty_04_05'] ?? 0)
            );
            $qty12 = (
                ($row['qty_17_18'] ?? 0) + ($row['qty_01_02'] ?? 0) + ($row['qty_05_06'] ?? 0)
            );
            // Tulis total per shift di baris 6 (Shift 1), 7 (Shift 2), 8 (Shift 3)
            $sheet->setCellValueByColumnAndRow($col, 6, $qty1); // Total per shift per matnr
            $sheet->setCellValueByColumnAndRow($col, 8, $qty2); // Total per shift per matnr
            $sheet->setCellValueByColumnAndRow($col, 10, $qty3); // Total per shift per matnr
            $sheet->setCellValueByColumnAndRow($col, 12, $qty4); // Total per shift per matnr
            $sheet->setCellValueByColumnAndRow($col, 14, $qty5); // Total per shift per matnr
            $sheet->setCellValueByColumnAndRow($col, 16, $qty6); // Total per shift per matnr
            $sheet->setCellValueByColumnAndRow($col, 18, $qty7); // Total per shift per matnr
            $sheet->setCellValueByColumnAndRow($col, 20, $qty8); // Total per shift per matnr
            $sheet->setCellValueByColumnAndRow($col, 22, $qty9); // Total per shift per matnr
            $sheet->setCellValueByColumnAndRow($col, 24, $qty10); // Total per shift per matnr
            $sheet->setCellValueByColumnAndRow($col, 26, $qty11); // Total per shift per matnr
            $sheet->setCellValueByColumnAndRow($col, 28, $qty12); // Total per shift per matnr


            $col++; // Pindah ke kolom produk berikutnya
        }

        $sheet->mergeCellsByColumnAndRow($col,2, $col+1, 3);
        $sheet->mergeCellsByColumnAndRow($col,4, $col, 5);
        $sheet->mergeCellsByColumnAndRow($col+1,4, $col+1, 5);

        $sheet->setCellValueByColumnAndRow($col, 2, 'TOTAL');
        $sheet->setCellValueByColumnAndRow($col, 4, 'OK');
        $sheet->setCellValueByColumnAndRow($col+1, 4, 'NG');

        $col = $col+2;
        foreach ($lossArr as $loss) {
          $sheet->mergeCellsByColumnAndRow($col,2, $col, 5);
          $sheet->setCellValueByColumnAndRow($col, 2, $loss);
          $col++;
        }

        for ($i = 1;$i < $col;$i++) {
          $sheet->getStyleByColumnAndRow(1,2,$col - 1,5)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
          $sheet->getStyleByColumnAndRow(1,2,$col - 1,5)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
          $sheet->getStyleByColumnAndRow(1,2,$col - 1,5)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        }

        $row1 = 6;
        for ($i = 0; $i < count($shift1Arr); $i++) {
          $sheet->getRowDimension($row1)->setRowHeight(30);
          $sheet->setCellValue('A' . $row1, $shift1Arr[$i]["hour"] );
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
          if ($row4 <= (count($shift3Arr) + 5)) {
            $sheet->getRowDimension($row4)->setRowHeight(30);
            $sheet->setCellValue('D' . $row4, 'QTY');
            $sheet->getStyle('D' . $row4)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('D' . $row4)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle('D' . $row4)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $row4++;
            $sheet->setCellValue('D' . $row4, 'TIME');
            $sheet->getStyle('D' . $row4)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('D' . $row4)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle('D' . $row4)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $row4++;
          }
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="daily_production_'.$line_id.'_'.$date.'.xlsx"');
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

    $data["list"] = $class->getListSum($date_from, $date_to);
    $line = $dies->getLineByType();
    $shiftlist = $class->getListShift();
    require(TEMPLATE_PATH . "/t_report_daily_production.php");
  }
}

if ($action == "report_detail") {
  $template["group"] = "Report";
  $template["menu"] = "Daily Production";
  $template["submenu"] = "View Details";
  $report = new Reporting();
  $dies = new Dies();

  $date_from = date('Ymd');
  if (!empty($_GET["date_from"])) {
    $date_from = $_GET["date_from"];
  }

  $date_to = date('Ymd');
  if (!empty($_GET["date_to"])) {
    $date_to = $_GET["date_to"];
  }


  $shift = $_GET["shift"];
  if (empty($shift)) {
    $shift = "*";
  }
  $line_id = $_GET["line_id"];
  if (empty($line_id)) {
    $line_id = "*";
  }
  $group_id = $_GET["group_id"];
  if (empty($group_id)) {
    $group_id = "*";
  }
  $model_id = $_GET["model_id"];
  if (empty($model_id)) {
    $model_id = "*";
  }
  $dies_no = $_GET["dies_id"];
  if (empty($dies_no)) {
    $dies_no = "*";
  }

  $group_list = $dies->getDiesGroup();
  $model_list = $dies->getDiesModel(null, $group_list[0]["pval1"]);
  $diesid_list = $dies->getListDies(null, "A", $group_list[0]["pval1"], $model_list[0]["model_id"]);

  $line = $dies->getLineByType();
  $shiftlist = $report->getListShift();
  $report_detail = $report->getReportDetail($date_from, $date_to, $shift, $line_id, $group_id, $model_id, $dies_no);
  // print_r($report_detail);
  // die();
  require(TEMPLATE_PATH . "/t_report_detail.php");
}

if ($action == "report_stop") {
  $template["group"] = "Report";
  $template["menu"] = "Daily Production";
  $template["submenu"] = "View Details Stop";
  $report = new Reporting();
  $dies = new Dies();
  $class = new Production();

  $date_from = date('Ymd');
  if (!empty($_GET["date_from"])) {
    $date_from = $_GET["date_from"];
  }

  $date_to = date('Ymd');
  if (!empty($_GET["date_to"])) {
    $date_to = $_GET["date_to"];
  }

  $shift = $_GET["shift"];
  if (empty($shift)) {
    $shift = "*";
  }
  $line_id = $_GET["line_id"];
  if (empty($line_id)) {
    $line_id = "*";
  }
  $group_id = $_GET["group_id"];
  if (empty($group_id)) {
    $group_id = "*";
  }
  $model_id = $_GET["model_id"];
  if (empty($model_id)) {
    $model_id = "*";
  }
  $dies_no = $_GET["dies_id"];
  if (empty($dies_no)) {
    $dies_no = "*";
  }

  $group_list = $dies->getDiesGroup();
  $model_list = $dies->getDiesModel(null, $group_list[0]["pval1"]);
  $diesid_list = $dies->getListDies(null, "A", $group_list[0]["pval1"], $model_list[0]["model_id"]);

  $line = $dies->getLineByType();
  $shiftlist = $report->getListShift();
  $data["list"] = $report->getReportStop($date_from, $date_to, $shift, $line_id, $group_id, $model_id, $dies_no);
  require(TEMPLATE_PATH . "/t_report_stop.php");
}