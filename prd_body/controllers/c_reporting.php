<?php
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;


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

  $date_from = date('Ymd');
  if (!empty($_GET["date_from"])) {
    $date_from = date('Ymd', strtotime($_GET["date_from"]));
  }

  $date_to = date('Ymd');
  if (!empty($_GET["date_to"])) {
    $date_to = date('Ymd', strtotime($_GET["date_to"]));
  }

  $line_id = "";
  if (!empty($_GET["line_id"])) {
    $line_id = $_GET["line_id"];
  };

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
    $prd_dt = $_GET["prd_dt"];
    $backno = $_GET["backno"];
    $formatted_prddt = date('Ymd', strtotime($prd_dt));

    if (isset($_GET["print"])) {
      // $fileName = "media/template.xlsx";
      $line_id = $_GET["line_id"];
      $date = $_GET["prd_dt"];

      // $listMara = $class->getListBackno($line_id);
      $listMara1 = $class->getListMatnrPrd($date_from, $date_to, $line_id, $formatted_prddt, $backno);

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
          "TOTAL",
          "EFF"
        ];

        $highestRow = $sheet->getHighestDataRow();
        $highestColumn = $sheet->getHighestDataColumn();

        // Debug: lihat hasilnya
        
        // $sheet->getStyle("A1:{$highestColumn}{$highestRow}")->applyFromArray([
        //     'borders' => [
        //         'allBorders' => [
        //             'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        //         ],
        //     ],
        //     'alignment' => [
        //         'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        //         'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        //         'wrapText' => true,
        //     ],
        // ]);
        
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

        $sheet->mergeCells('A1:B1');
        $sheet->mergeCells('A2:C3');
        $sheet->mergeCells('A4:C5');
        $sheet->mergeCells('D2:D3');
        $sheet->mergeCells('D4:D5');

        $sheet->setCellValue('A1', $line_id);
        $sheet->getStyle('A1')->applyFromArray([
          'fill' => [
              'fillType' => Fill::FILL_SOLID,
              'startColor' => [
                  'rgb' => '375623',
              ],
          ],
          'font' => [
              'color' => ['rgb' => 'FFFFFF'],
              'bold' => true,
              'size' => 14,
          ],
        ]);

        $sheet->setCellValue('A2', 'WAKTU');
        $sheet->setCellValue('A4', 'SHIFT HOUR');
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
        // $col = 6; // Kolom awal setelah header shift

        $total_OK1 = 0;
        $total_OK2 = 0;
        $total_OK3 = 0;
        $total_OK4 = 0;
        $total_OK5 = 0;
        $total_OK6 = 0;
        $total_OK7 = 0;
        $total_OK8 = 0;
        $total_OK9 = 0;
        $total_OK10 = 0;
        $total_OK11 = 0;
        $total_OK12 = 0;
        $total_OK13 = 0;
        $total_OK14 = 0;
        $total_OK15 = 0;
        $total_OK16 = 0;
        $total_OK17 = 0;
        $total_OK18 = 0;
        $total_OK19 = 0;
        $total_OK20 = 0;
        $total_OK21 = 0;
        $total_OK22 = 0;
        $total_OK23 = 0;
        $total_OK24 = 0;

        $total_NG1 = 0;
        $total_NG2 = 0;
        $total_NG3 = 0;
        $total_NG4 = 0;
        $total_NG5 = 0;
        $total_NG6 = 0;
        $total_NG7 = 0;
        $total_NG8 = 0;
        $total_NG9 = 0;
        $total_NG10 = 0;
        $total_NG11 = 0;
        $total_NG12 = 0;
        $total_NG13 = 0;
        $total_NG14 = 0;
        $total_NG15 = 0;
        $total_NG16 = 0;
        $total_NG17 = 0;
        $total_NG18 = 0;
        $total_NG19 = 0;
        $total_NG20 = 0;
        $total_NG21 = 0;
        $total_NG22 = 0;
        $total_NG23 = 0;
        $total_NG24 = 0;

        foreach ($listMara1 as $row) {
          // Merge dan isi header backno + cctime
          $sheet->mergeCellsByColumnAndRow($col, 2, $col, 3);
          $sheet->mergeCellsByColumnAndRow($col, 4, $col, 5);
          $sheet->setCellValueByColumnAndRow($col, 2, $row['backno']);
          $sheet->setCellValueByColumnAndRow($col, 4, $row['cctime']);

          $qty1 = (
              ($row["qty_06_07"] ?? 0)
          );
          $qty2 = (
              ($row["qty_07_08"] ?? 0)
          );
          $qty3 = (
              ($row["qty_08_09"] ?? 0)
          );
          $qty4 = (
              ($row["qty_09_10"] ?? 0)
          );
          $qty5 = (
              ($row["qty_10_11"] ?? 0)
          );
          $qty6 = (
              ($row["qty_11_12"] ?? 0)
          );
          $qty7 = (
              ($row["qty_12_13"] ?? 0)
          );
          $qty8 = (
              ($row["qty_13_14"] ?? 0)
          );
          $qty9 = (
              ($row["qty_14_15"] ?? 0)
          );
          $qty10 = (
              ($row["qty_15_16"] ?? 0)
          );
          $qty11 = (
              ($row["qty_16_17"] ?? 0)
          );
          $qty12 = (
              ($row["qty_17_18"] ?? 0)// Bug fix: tambah $dt
          );
          $qty13 = (
              ($row["qty_18_19"] ?? 0)
          );
          $qty14 = (
              ($row["qty_19_20"] ?? 0)
          );
          $qty15 = (
              ($row["qty_20_21"] ?? 0)
          );
          $qty16 = (
              ($row["qty_21_22"] ?? 0)
          );
          $qty17 = (
              ($row["qty_22_23"] ?? 0)
          );
          $qty18 = (
              ($row["qty_23_00"] ?? 0)
          );
          $qty19 = (
              ($row["qty_00_01"] ?? 0)
          );
          $qty20 = (
              ($row["qty_01_02"] ?? 0)
          );
          $qty21 = (
              ($row["qty_02_03"] ?? 0)
          );
          $qty22 = (
              ($row["qty_03_04"] ?? 0)
          );
          $qty23 = (
              ($row["qty_04_05"] ?? 0)
          );
          $qty24 = (
              ($row['qty_05_06'] ?? 0) // Bug fix: tambah $dt
          );

          $intv1 = (
              abs($row["intv_06_07"] ?? 0)
          );
          $intv2 = (
              abs($row["intv_07_08"] ?? 0)
          );
          $intv3 = (
              abs($row["intv_08_09"] ?? 0)
          );
          $intv4 = (
              abs($row["intv_09_10"] ?? 0)
          );
          $intv5 = (
              abs($row["intv_10_11"] ?? 0)
          );
          $intv6 = (
              abs($row["intv_11_12"] ?? 0)
          );
          $intv7 = (
              abs($row["intv_12_13"] ?? 0)
          );
          $intv8 = (
              abs($row["intv_13_14"] ?? 0)
          );
          $intv9 = (
              abs($row["intv_14_15"] ?? 0)
          );
          $intv10 = (
              abs($row["intv_15_16"] ?? 0)
          );
          $intv11 = (
              abs($row["intv_16_17"] ?? 0)
          );
          $intv12 = (
              abs($row["intv_17_18"] ?? 0)// Bug fix: tambah $dt
          );
          $intv13 = (
              abs($row["intv_18_19"] ?? 0)
          );
          $intv14 = (
              abs($row["intv_19_20"] ?? 0)
          );
          $intv15 = (
              abs($row["intv_20_21"] ?? 0)
          );
          $intv16 = (
              abs($row["intv_21_22"] ?? 0)
          );
          $intv17 = (
              abs($row["intv_22_23"] ?? 0)
          );
          $intv18 = (
              abs($row["intv_23_00"] ?? 0)
          );
          $intv19 = (
              abs($row["intv_00_01"] ?? 0)
          );
          $intv20 = (
              abs($row["intv_01_02"] ?? 0)
          );
          $intv21 = (
              abs($row["intv_02_03"] ?? 0)
          );
          $intv22 = (
              abs($row["intv_03_04"] ?? 0)
          );
          $intv23 = (
              abs($row["intv_04_05"] ?? 0)
          );
          $intv24 = (
              ($row['intv_05_06'] ?? 0) // Bug fix: tambah $dt
          );

          $ng1 = (
              ($row['ng_06_07'] ?? 0)
          );
          $ng2 = (
              ($row['ng_07_08'] ?? 0)
          );
          $ng3 = (
              ($row['ng_08_09'] ?? 0)
          );
          $ng4 = (
              ($row['ng_09_10'] ?? 0)
          );
          $ng5 = (
              ($row['ng_10_11'] ?? 0)
          );
          $ng6 = (
              ($row['ng_11_12'] ?? 0)
          );
          $ng7 = (
              ($row['ng_12_13'] ?? 0)
          );
          $ng8 = (
              ($row['ng_13_14'] ?? 0)
          );
          $ng9 = (
              ($row['ng_14_15'] ?? 0)
          );
          $ng10 = (
              ($row['ng_15_16'] ?? 0)
          );
          $ng11 = (
              ($row['ng_16_17'] ?? 0)
          );
          $ng12 = (
              ($row['ng_17_18'] ?? 0)
          );
          $ng13 = (
              ($row['ng_18_19'] ?? 0)
          );
          $ng14 = (
              ($row['ng_19_20'] ?? 0)
          );
          $ng15 = (
              ($row['ng_20_21'] ?? 0)
          );
          $ng16 = (
              ($row['ng_21_22'] ?? 0)
          );
          $ng17 = (
              ($row['ng_22_23'] ?? 0)
          );
          $ng18 = (
              ($row['ng_23_00'] ?? 0)
          );
          $ng19 = (
              ($row['ng_00_01'] ?? 0)
          );
          $ng20 = (
              ($row['ng_01_02'] ?? 0)
          );
          $ng21 = (
              ($row['ng_02_03'] ?? 0)
          );
          $ng22 = (
              ($row['ng_03_04'] ?? 0)
          );
          $ng23 = (
              ($row['ng_04_05'] ?? 0)
          );
          $ng24 = (
              ($row['ng_05_06'] ?? 0)
          );

          $ok1 = (
              ($row['qty_06_07'] ?? 0)
          );
          $ok2 = (
              ($row['qty_07_08'] ?? 0)
          );
          $ok3 = (
              ($row['qty_08_09'] ?? 0)
          );
          $ok4 = (
              ($row['qty_09_10'] ?? 0)
          );
          $ok5 = (
              ($row['qty_10_11'] ?? 0)
          );
          $ok6 = (
              ($row['qty_11_12'] ?? 0)
          );
          $ok7 = (
              ($row['qty_12_13'] ?? 0)
          );
          $ok8 = (
              ($row['qty_13_14'] ?? 0)
          );
          $ok9 = (
              ($row['qty_14_15'] ?? 0)
          );
          $ok10 = (
              ($row['qty_15_16'] ?? 0)
          );
          $ok11 = (
              ($row['qty_16_17'] ?? 0)
          );
          $ok12 = (
              ($row['qty_17_18'] ?? 0)
          );
          $ok13 = (
              ($row['qty_18_19'] ?? 0)
          );
          $ok14 = (
              ($row['qty_19_20'] ?? 0)
          );
          $ok15 = (
              ($row['qty_20_21'] ?? 0)
          );
          $ok16 = (
              ($row['qty_21_22'] ?? 0)
          );
          $ok17 = (
              ($row['qty_22_23'] ?? 0)
          );
          $ok18 = (
              ($row['qty_23_00'] ?? 0)
          );
          $ok19 = (
              ($row['qty_00_01'] ?? 0)
          );
          $ok20 = (
              ($row['qty_01_02'] ?? 0)
          );
          $ok21 = (
              ($row['qty_02_03'] ?? 0)
          );
          $ok22 = (
              ($row['qty_03_04'] ?? 0)
          );
          $ok23 = (
              ($row['qty_04_05'] ?? 0)
          );
          $ok24 = (
              ($row['qty_05_06'] ?? 0)
          );

          // Kategori: BRIEFING
          $stop_BRIEFING_1 = (abs($row['stop_BRIEFING_06_07'] ?? 0));
          $stop_BRIEFING_2 = (abs($row['stop_BRIEFING_07_08'] ?? 0));
          $stop_BRIEFING_3 = (abs($row['stop_BRIEFING_08_09'] ?? 0));
          $stop_BRIEFING_4 = (abs($row['stop_BRIEFING_09_10'] ?? 0));
          $stop_BRIEFING_5 = (abs($row['stop_BRIEFING_10_11'] ?? 0));
          $stop_BRIEFING_6 = (abs($row['stop_BRIEFING_11_12'] ?? 0));
          $stop_BRIEFING_7 = (abs($row['stop_BRIEFING_12_13'] ?? 0));
          $stop_BRIEFING_8 = (abs($row['stop_BRIEFING_13_14'] ?? 0));
          $stop_BRIEFING_9 = (abs($row['stop_BRIEFING_14_15'] ?? 0));
          $stop_BRIEFING_10 = (abs($row['stop_BRIEFING_15_16'] ?? 0));
          $stop_BRIEFING_11 = (abs($row['stop_BRIEFING_16_17'] ?? 0));
          $stop_BRIEFING_12 = (abs($row['stop_BRIEFING_17_18'] ?? 0));
          $stop_BRIEFING_13 = (abs($row['stop_BRIEFING_18_19'] ?? 0));
          $stop_BRIEFING_14 = (abs($row['stop_BRIEFING_19_20'] ?? 0));
          $stop_BRIEFING_15 = (abs($row['stop_BRIEFING_20_21'] ?? 0));
          $stop_BRIEFING_16 = (abs($row['stop_BRIEFING_21_22'] ?? 0));
          $stop_BRIEFING_17 = (abs($row['stop_BRIEFING_22_23'] ?? 0));
          $stop_BRIEFING_18 = (abs($row['stop_BRIEFING_23_00'] ?? 0));
          $stop_BRIEFING_19 = (abs($row['stop_BRIEFING_00_01'] ?? 0));
          $stop_BRIEFING_20 = (abs($row['stop_BRIEFING_01_02'] ?? 0));
          $stop_BRIEFING_21 = (abs($row['stop_BRIEFING_02_03'] ?? 0));
          $stop_BRIEFING_22 = (abs($row['stop_BRIEFING_03_04'] ?? 0));
          $stop_BRIEFING_23 = (abs($row['stop_BRIEFING_04_05'] ?? 0));
          $stop_BRIEFING_24 = (abs($row['stop_BRIEFING_05_06'] ?? 0));

          // Kategori: CEK MESIN (alias: stop_CEK_MESIN)
          $stop_CEK_MESIN_1 = (abs($row['stop_CEK_MESIN_06_07'] ?? 0));
          $stop_CEK_MESIN_2 = (abs($row['stop_CEK_MESIN_07_08'] ?? 0));
          $stop_CEK_MESIN_3 = (abs($row['stop_CEK_MESIN_08_09'] ?? 0));
          $stop_CEK_MESIN_4 = (abs($row['stop_CEK_MESIN_09_10'] ?? 0));
          $stop_CEK_MESIN_5 = (abs($row['stop_CEK_MESIN_10_11'] ?? 0));
          $stop_CEK_MESIN_6 = (abs($row['stop_CEK_MESIN_11_12'] ?? 0));
          $stop_CEK_MESIN_7 = (abs($row['stop_CEK_MESIN_12_13'] ?? 0));
          $stop_CEK_MESIN_8 = (abs($row['stop_CEK_MESIN_13_14'] ?? 0));
          $stop_CEK_MESIN_9 = (abs($row['stop_CEK_MESIN_14_15'] ?? 0));
          $stop_CEK_MESIN_10 = (abs($row['stop_CEK_MESIN_15_16'] ?? 0));
          $stop_CEK_MESIN_11 = (abs($row['stop_CEK_MESIN_16_17'] ?? 0));
          $stop_CEK_MESIN_12 = (abs($row['stop_CEK_MESIN_17_18'] ?? 0));
          $stop_CEK_MESIN_13 = (abs($row['stop_CEK_MESIN_18_19'] ?? 0));
          $stop_CEK_MESIN_14 = (abs($row['stop_CEK_MESIN_19_20'] ?? 0));
          $stop_CEK_MESIN_15 = (abs($row['stop_CEK_MESIN_20_21'] ?? 0));
          $stop_CEK_MESIN_16 = (abs($row['stop_CEK_MESIN_21_22'] ?? 0));
          $stop_CEK_MESIN_17 = (abs($row['stop_CEK_MESIN_22_23'] ?? 0));
          $stop_CEK_MESIN_18 = (abs($row['stop_CEK_MESIN_23_00'] ?? 0));
          $stop_CEK_MESIN_19 = (abs($row['stop_CEK_MESIN_00_01'] ?? 0));
          $stop_CEK_MESIN_20 = (abs($row['stop_CEK_MESIN_01_02'] ?? 0));
          $stop_CEK_MESIN_21 = (abs($row['stop_CEK_MESIN_02_03'] ?? 0));
          $stop_CEK_MESIN_22 = (abs($row['stop_CEK_MESIN_03_04'] ?? 0));
          $stop_CEK_MESIN_23 = (abs($row['stop_CEK_MESIN_04_05'] ?? 0));
          $stop_CEK_MESIN_24 = (abs($row['stop_CEK_MESIN_05_06'] ?? 0));

          // Kategori: 5S (alias: stop_5S)
          $stop_5S_1 = (abs($row['stop_5S_06_07'] ?? 0));
          $stop_5S_2 = (abs($row['stop_5S_07_08'] ?? 0));
          $stop_5S_3 = (abs($row['stop_5S_08_09'] ?? 0));
          $stop_5S_4 = (abs($row['stop_5S_09_10'] ?? 0));
          $stop_5S_5 = (abs($row['stop_5S_10_11'] ?? 0));
          $stop_5S_6 = (abs($row['stop_5S_11_12'] ?? 0));
          $stop_5S_7 = (abs($row['stop_5S_12_13'] ?? 0));
          $stop_5S_8 = (abs($row['stop_5S_13_14'] ?? 0));
          $stop_5S_9 = (abs($row['stop_5S_14_15'] ?? 0));
          $stop_5S_10 = (abs($row['stop_5S_15_16'] ?? 0));
          $stop_5S_11 = (abs($row['stop_5S_16_17'] ?? 0));
          $stop_5S_12 = (abs($row['stop_5S_17_18'] ?? 0));
          $stop_5S_13 = (abs($row['stop_5S_18_19'] ?? 0));
          $stop_5S_14 = (abs($row['stop_5S_19_20'] ?? 0));
          $stop_5S_15 = (abs($row['stop_5S_20_21'] ?? 0));
          $stop_5S_16 = (abs($row['stop_5S_21_22'] ?? 0));
          $stop_5S_17 = (abs($row['stop_5S_22_23'] ?? 0));
          $stop_5S_18 = (abs($row['stop_5S_23_00'] ?? 0));
          $stop_5S_19 = (abs($row['stop_5S_00_01'] ?? 0));
          $stop_5S_20 = (abs($row['stop_5S_01_02'] ?? 0));
          $stop_5S_21 = (abs($row['stop_5S_02_03'] ?? 0));
          $stop_5S_22 = (abs($row['stop_5S_03_04'] ?? 0));
          $stop_5S_23 = (abs($row['stop_5S_04_05'] ?? 0));
          $stop_5S_24 = (abs($row['stop_5S_05_06'] ?? 0));

          // Kategori: DANDORY (alias: stop_DANDORY)
          $stop_DANDORY_1 = (abs($row['stop_DANDORY_06_07'] ?? 0));
          $stop_DANDORY_2 = (abs($row['stop_DANDORY_07_08'] ?? 0));
          $stop_DANDORY_3 = (abs($row['stop_DANDORY_08_09'] ?? 0));
          $stop_DANDORY_4 = (abs($row['stop_DANDORY_09_10'] ?? 0));
          $stop_DANDORY_5 = (abs($row['stop_DANDORY_10_11'] ?? 0));
          $stop_DANDORY_6 = (abs($row['stop_DANDORY_11_12'] ?? 0));
          $stop_DANDORY_7 = (abs($row['stop_DANDORY_12_13'] ?? 0));
          $stop_DANDORY_8 = (abs($row['stop_DANDORY_13_14'] ?? 0));
          $stop_DANDORY_9 = (abs($row['stop_DANDORY_14_15'] ?? 0));
          $stop_DANDORY_10 = (abs($row['stop_DANDORY_15_16'] ?? 0));
          $stop_DANDORY_11 = (abs($row['stop_DANDORY_16_17'] ?? 0));
          $stop_DANDORY_12 = (abs($row['stop_DANDORY_17_18'] ?? 0));
          $stop_DANDORY_13 = (abs($row['stop_DANDORY_18_19'] ?? 0));
          $stop_DANDORY_14 = (abs($row['stop_DANDORY_19_20'] ?? 0));
          $stop_DANDORY_15 = (abs($row['stop_DANDORY_20_21'] ?? 0));
          $stop_DANDORY_16 = (abs($row['stop_DANDORY_21_22'] ?? 0));
          $stop_DANDORY_17 = (abs($row['stop_DANDORY_22_23'] ?? 0));
          $stop_DANDORY_18 = (abs($row['stop_DANDORY_23_00'] ?? 0));
          $stop_DANDORY_19 = (abs($row['stop_DANDORY_00_01'] ?? 0));
          $stop_DANDORY_20 = (abs($row['stop_DANDORY_01_02'] ?? 0));
          $stop_DANDORY_21 = (abs($row['stop_DANDORY_02_03'] ?? 0));
          $stop_DANDORY_22 = (abs($row['stop_DANDORY_03_04'] ?? 0));
          $stop_DANDORY_23 = (abs($row['stop_DANDORY_04_05'] ?? 0));
          $stop_DANDORY_24 = (abs($row['stop_DANDORY_05_06'] ?? 0));

          // Kategori: CEK QA (alias: stop_CEK_QA)
          $stop_CEK_QA_1 = (abs($row['stop_CEK_QA_06_07'] ?? 0));
          $stop_CEK_QA_2 = (abs($row['stop_CEK_QA_07_08'] ?? 0));
          $stop_CEK_QA_3 = (abs($row['stop_CEK_QA_08_09'] ?? 0));
          $stop_CEK_QA_4 = (abs($row['stop_CEK_QA_09_10'] ?? 0));
          $stop_CEK_QA_5 = (abs($row['stop_CEK_QA_10_11'] ?? 0));
          $stop_CEK_QA_6 = (abs($row['stop_CEK_QA_11_12'] ?? 0));
          $stop_CEK_QA_7 = (abs($row['stop_CEK_QA_12_13'] ?? 0));
          $stop_CEK_QA_8 = (abs($row['stop_CEK_QA_13_14'] ?? 0));
          $stop_CEK_QA_9 = (abs($row['stop_CEK_QA_14_15'] ?? 0));
          $stop_CEK_QA_10 = (abs($row['stop_CEK_QA_15_16'] ?? 0));
          $stop_CEK_QA_11 = (abs($row['stop_CEK_QA_16_17'] ?? 0));
          $stop_CEK_QA_12 = (abs($row['stop_CEK_QA_17_18'] ?? 0));
          $stop_CEK_QA_13 = (abs($row['stop_CEK_QA_18_19'] ?? 0));
          $stop_CEK_QA_14 = (abs($row['stop_CEK_QA_19_20'] ?? 0));
          $stop_CEK_QA_15 = (abs($row['stop_CEK_QA_20_21'] ?? 0));
          $stop_CEK_QA_16 = (abs($row['stop_CEK_QA_21_22'] ?? 0));
          $stop_CEK_QA_17 = (abs($row['stop_CEK_QA_22_23'] ?? 0));
          $stop_CEK_QA_18 = (abs($row['stop_CEK_QA_23_00'] ?? 0));
          $stop_CEK_QA_19 = (abs($row['stop_CEK_QA_00_01'] ?? 0));
          $stop_CEK_QA_20 = (abs($row['stop_CEK_QA_01_02'] ?? 0));
          $stop_CEK_QA_21 = (abs($row['stop_CEK_QA_02_03'] ?? 0));
          $stop_CEK_QA_22 = (abs($row['stop_CEK_QA_03_04'] ?? 0));
          $stop_CEK_QA_23 = (abs($row['stop_CEK_QA_04_05'] ?? 0));
          $stop_CEK_QA_24 = (abs($row['stop_CEK_QA_05_06'] ?? 0));

          // Kategori: NO MATERIAL (alias: stop_NO_MATERIAL)
          $stop_NO_MATERIAL_1 = (abs($row['stop_NO_MATERIAL_06_07'] ?? 0));
          $stop_NO_MATERIAL_2 = (abs($row['stop_NO_MATERIAL_07_08'] ?? 0));
          $stop_NO_MATERIAL_3 = (abs($row['stop_NO_MATERIAL_08_09'] ?? 0));
          $stop_NO_MATERIAL_4 = (abs($row['stop_NO_MATERIAL_09_10'] ?? 0));
          $stop_NO_MATERIAL_5 = (abs($row['stop_NO_MATERIAL_10_11'] ?? 0));
          $stop_NO_MATERIAL_6 = (abs($row['stop_NO_MATERIAL_11_12'] ?? 0));
          $stop_NO_MATERIAL_7 = (abs($row['stop_NO_MATERIAL_12_13'] ?? 0));
          $stop_NO_MATERIAL_8 = (abs($row['stop_NO_MATERIAL_13_14'] ?? 0));
          $stop_NO_MATERIAL_9 = (abs($row['stop_NO_MATERIAL_14_15'] ?? 0));
          $stop_NO_MATERIAL_10 = (abs($row['stop_NO_MATERIAL_15_16'] ?? 0));
          $stop_NO_MATERIAL_11 = (abs($row['stop_NO_MATERIAL_16_17'] ?? 0));
          $stop_NO_MATERIAL_12 = (abs($row['stop_NO_MATERIAL_17_18'] ?? 0));
          $stop_NO_MATERIAL_13 = (abs($row['stop_NO_MATERIAL_18_19'] ?? 0));
          $stop_NO_MATERIAL_14 = (abs($row['stop_NO_MATERIAL_19_20'] ?? 0));
          $stop_NO_MATERIAL_15 = (abs($row['stop_NO_MATERIAL_20_21'] ?? 0));
          $stop_NO_MATERIAL_16 = (abs($row['stop_NO_MATERIAL_21_22'] ?? 0));
          $stop_NO_MATERIAL_17 = (abs($row['stop_NO_MATERIAL_22_23'] ?? 0));
          $stop_NO_MATERIAL_18 = (abs($row['stop_NO_MATERIAL_23_00'] ?? 0));
          $stop_NO_MATERIAL_19 = (abs($row['stop_NO_MATERIAL_00_01'] ?? 0));
          $stop_NO_MATERIAL_20 = (abs($row['stop_NO_MATERIAL_01_02'] ?? 0));
          $stop_NO_MATERIAL_21 = (abs($row['stop_NO_MATERIAL_02_03'] ?? 0));
          $stop_NO_MATERIAL_22 = (abs($row['stop_NO_MATERIAL_03_04'] ?? 0));
          $stop_NO_MATERIAL_23 = (abs($row['stop_NO_MATERIAL_04_05'] ?? 0));
          $stop_NO_MATERIAL_24 = (abs($row['stop_NO_MATERIAL_05_06'] ?? 0));

          // Kategori: NO KANBAN (alias: stop_NO_KANBAN)
          $stop_NO_KANBAN_1 = (abs($row['stop_NO_KANBAN_06_07'] ?? 0));
          $stop_NO_KANBAN_2 = (abs($row['stop_NO_KANBAN_07_08'] ?? 0));
          $stop_NO_KANBAN_3 = (abs($row['stop_NO_KANBAN_08_09'] ?? 0));
          $stop_NO_KANBAN_4 = (abs($row['stop_NO_KANBAN_09_10'] ?? 0));
          $stop_NO_KANBAN_5 = (abs($row['stop_NO_KANBAN_10_11'] ?? 0));
          $stop_NO_KANBAN_6 = (abs($row['stop_NO_KANBAN_11_12'] ?? 0));
          $stop_NO_KANBAN_7 = (abs($row['stop_NO_KANBAN_12_13'] ?? 0));
          $stop_NO_KANBAN_8 = (abs($row['stop_NO_KANBAN_13_14'] ?? 0));
          $stop_NO_KANBAN_9 = (abs($row['stop_NO_KANBAN_14_15'] ?? 0));
          $stop_NO_KANBAN_10 = (abs($row['stop_NO_KANBAN_15_16'] ?? 0));
          $stop_NO_KANBAN_11 = (abs($row['stop_NO_KANBAN_16_17'] ?? 0));
          $stop_NO_KANBAN_12 = (abs($row['stop_NO_KANBAN_17_18'] ?? 0));
          $stop_NO_KANBAN_13 = (abs($row['stop_NO_KANBAN_18_19'] ?? 0));
          $stop_NO_KANBAN_14 = (abs($row['stop_NO_KANBAN_19_20'] ?? 0));
          $stop_NO_KANBAN_15 = (abs($row['stop_NO_KANBAN_20_21'] ?? 0));
          $stop_NO_KANBAN_16 = (abs($row['stop_NO_KANBAN_21_22'] ?? 0));
          $stop_NO_KANBAN_17 = (abs($row['stop_NO_KANBAN_22_23'] ?? 0));
          $stop_NO_KANBAN_18 = (abs($row['stop_NO_KANBAN_23_00'] ?? 0));
          $stop_NO_KANBAN_19 = (abs($row['stop_NO_KANBAN_00_01'] ?? 0));
          $stop_NO_KANBAN_20 = (abs($row['stop_NO_KANBAN_01_02'] ?? 0));
          $stop_NO_KANBAN_21 = (abs($row['stop_NO_KANBAN_02_03'] ?? 0));
          $stop_NO_KANBAN_22 = (abs($row['stop_NO_KANBAN_03_04'] ?? 0));
          $stop_NO_KANBAN_23 = (abs($row['stop_NO_KANBAN_04_05'] ?? 0));
          $stop_NO_KANBAN_24 = (abs($row['stop_NO_KANBAN_05_06'] ?? 0));

          // Kategori: TROUBLE MESIN (alias: stop_TROUBLE_MESIN)
          $stop_TROUBLE_MESIN_1 = (abs($row['stop_TROUBLE_MESIN_06_07'] ?? 0));
          $stop_TROUBLE_MESIN_2 = (abs($row['stop_TROUBLE_MESIN_07_08'] ?? 0));
          $stop_TROUBLE_MESIN_3 = (abs($row['stop_TROUBLE_MESIN_08_09'] ?? 0));
          $stop_TROUBLE_MESIN_4 = (abs($row['stop_TROUBLE_MESIN_09_10'] ?? 0));
          $stop_TROUBLE_MESIN_5 = (abs($row['stop_TROUBLE_MESIN_10_11'] ?? 0));
          $stop_TROUBLE_MESIN_6 = (abs($row['stop_TROUBLE_MESIN_11_12'] ?? 0));
          $stop_TROUBLE_MESIN_7 = (abs($row['stop_TROUBLE_MESIN_12_13'] ?? 0));
          $stop_TROUBLE_MESIN_8 = (abs($row['stop_TROUBLE_MESIN_13_14'] ?? 0));
          $stop_TROUBLE_MESIN_9 = (abs($row['stop_TROUBLE_MESIN_14_15'] ?? 0));
          $stop_TROUBLE_MESIN_10 = (abs($row['stop_TROUBLE_MESIN_15_16'] ?? 0));
          $stop_TROUBLE_MESIN_11 = (abs($row['stop_TROUBLE_MESIN_16_17'] ?? 0));
          $stop_TROUBLE_MESIN_12 = (abs($row['stop_TROUBLE_MESIN_17_18'] ?? 0));
          $stop_TROUBLE_MESIN_13 = (abs($row['stop_TROUBLE_MESIN_18_19'] ?? 0));
          $stop_TROUBLE_MESIN_14 = (abs($row['stop_TROUBLE_MESIN_19_20'] ?? 0));
          $stop_TROUBLE_MESIN_15 = (abs($row['stop_TROUBLE_MESIN_20_21'] ?? 0));
          $stop_TROUBLE_MESIN_16 = (abs($row['stop_TROUBLE_MESIN_21_22'] ?? 0));
          $stop_TROUBLE_MESIN_17 = (abs($row['stop_TROUBLE_MESIN_22_23'] ?? 0));
          $stop_TROUBLE_MESIN_18 = (abs($row['stop_TROUBLE_MESIN_23_00'] ?? 0));
          $stop_TROUBLE_MESIN_19 = (abs($row['stop_TROUBLE_MESIN_00_01'] ?? 0));
          $stop_TROUBLE_MESIN_20 = (abs($row['stop_TROUBLE_MESIN_01_02'] ?? 0));
          $stop_TROUBLE_MESIN_21 = (abs($row['stop_TROUBLE_MESIN_02_03'] ?? 0));
          $stop_TROUBLE_MESIN_22 = (abs($row['stop_TROUBLE_MESIN_03_04'] ?? 0));
          $stop_TROUBLE_MESIN_23 = (abs($row['stop_TROUBLE_MESIN_04_05'] ?? 0));
          $stop_TROUBLE_MESIN_24 = (abs($row['stop_TROUBLE_MESIN_05_06'] ?? 0));

          // Kategori: TROUBLE JIG (alias: stop_TROUBLE_JIG)
          $stop_TROUBLE_JIG_1 = (abs($row['stop_TROUBLE_JIG_06_07'] ?? 0));
          $stop_TROUBLE_JIG_2 = (abs($row['stop_TROUBLE_JIG_07_08'] ?? 0));
          $stop_TROUBLE_JIG_3 = (abs($row['stop_TROUBLE_JIG_08_09'] ?? 0));
          $stop_TROUBLE_JIG_4 = (abs($row['stop_TROUBLE_JIG_09_10'] ?? 0));
          $stop_TROUBLE_JIG_5 = (abs($row['stop_TROUBLE_JIG_10_11'] ?? 0));
          $stop_TROUBLE_JIG_6 = (abs($row['stop_TROUBLE_JIG_11_12'] ?? 0));
          $stop_TROUBLE_JIG_7 = (abs($row['stop_TROUBLE_JIG_12_13'] ?? 0));
          $stop_TROUBLE_JIG_8 = (abs($row['stop_TROUBLE_JIG_13_14'] ?? 0));
          $stop_TROUBLE_JIG_9 = (abs($row['stop_TROUBLE_JIG_14_15'] ?? 0));
          $stop_TROUBLE_JIG_10 = (abs($row['stop_TROUBLE_JIG_15_16'] ?? 0));
          $stop_TROUBLE_JIG_11 = (abs($row['stop_TROUBLE_JIG_16_17'] ?? 0));
          $stop_TROUBLE_JIG_12 = (abs($row['stop_TROUBLE_JIG_17_18'] ?? 0));
          $stop_TROUBLE_JIG_13 = (abs($row['stop_TROUBLE_JIG_18_19'] ?? 0));
          $stop_TROUBLE_JIG_14 = (abs($row['stop_TROUBLE_JIG_19_20'] ?? 0));
          $stop_TROUBLE_JIG_15 = (abs($row['stop_TROUBLE_JIG_20_21'] ?? 0));
          $stop_TROUBLE_JIG_16 = (abs($row['stop_TROUBLE_JIG_21_22'] ?? 0));
          $stop_TROUBLE_JIG_17 = (abs($row['stop_TROUBLE_JIG_22_23'] ?? 0));
          $stop_TROUBLE_JIG_18 = (abs($row['stop_TROUBLE_JIG_23_00'] ?? 0));
          $stop_TROUBLE_JIG_19 = (abs($row['stop_TROUBLE_JIG_00_01'] ?? 0));
          $stop_TROUBLE_JIG_20 = (abs($row['stop_TROUBLE_JIG_01_02'] ?? 0));
          $stop_TROUBLE_JIG_21 = (abs($row['stop_TROUBLE_JIG_02_03'] ?? 0));
          $stop_TROUBLE_JIG_22 = (abs($row['stop_TROUBLE_JIG_03_04'] ?? 0));
          $stop_TROUBLE_JIG_23 = (abs($row['stop_TROUBLE_JIG_04_05'] ?? 0));
          $stop_TROUBLE_JIG_24 = (abs($row['stop_TROUBLE_JIG_05_06'] ?? 0));

          // Kategori: QUALITY PROBLEM (alias: stop_QUALITY_PROBLEM)
          $stop_QUALITY_PROBLEM_1 = (abs($row['stop_QUALITY_PROBLEM_06_07'] ?? 0));
          $stop_QUALITY_PROBLEM_2 = (abs($row['stop_QUALITY_PROBLEM_07_08'] ?? 0));
          $stop_QUALITY_PROBLEM_3 = (abs($row['stop_QUALITY_PROBLEM_08_09'] ?? 0));
          $stop_QUALITY_PROBLEM_4 = (abs($row['stop_QUALITY_PROBLEM_09_10'] ?? 0));
          $stop_QUALITY_PROBLEM_5 = (abs($row['stop_QUALITY_PROBLEM_10_11'] ?? 0));
          $stop_QUALITY_PROBLEM_6 = (abs($row['stop_QUALITY_PROBLEM_11_12'] ?? 0));
          $stop_QUALITY_PROBLEM_7 = (abs($row['stop_QUALITY_PROBLEM_12_13'] ?? 0));
          $stop_QUALITY_PROBLEM_8 = (abs($row['stop_QUALITY_PROBLEM_13_14'] ?? 0));
          $stop_QUALITY_PROBLEM_9 = (abs($row['stop_QUALITY_PROBLEM_14_15'] ?? 0));
          $stop_QUALITY_PROBLEM_10 = (abs($row['stop_QUALITY_PROBLEM_15_16'] ?? 0));
          $stop_QUALITY_PROBLEM_11 = (abs($row['stop_QUALITY_PROBLEM_16_17'] ?? 0));
          $stop_QUALITY_PROBLEM_12 = (abs($row['stop_QUALITY_PROBLEM_17_18'] ?? 0));
          $stop_QUALITY_PROBLEM_13 = (abs($row['stop_QUALITY_PROBLEM_18_19'] ?? 0));
          $stop_QUALITY_PROBLEM_14 = (abs($row['stop_QUALITY_PROBLEM_19_20'] ?? 0));
          $stop_QUALITY_PROBLEM_15 = (abs($row['stop_QUALITY_PROBLEM_20_21'] ?? 0));
          $stop_QUALITY_PROBLEM_16 = (abs($row['stop_QUALITY_PROBLEM_21_22'] ?? 0));
          $stop_QUALITY_PROBLEM_17 = (abs($row['stop_QUALITY_PROBLEM_22_23'] ?? 0));
          $stop_QUALITY_PROBLEM_18 = (abs($row['stop_QUALITY_PROBLEM_23_00'] ?? 0));
          $stop_QUALITY_PROBLEM_19 = (abs($row['stop_QUALITY_PROBLEM_00_01'] ?? 0));
          $stop_QUALITY_PROBLEM_20 = (abs($row['stop_QUALITY_PROBLEM_01_02'] ?? 0));
          $stop_QUALITY_PROBLEM_21 = (abs($row['stop_QUALITY_PROBLEM_02_03'] ?? 0));
          $stop_QUALITY_PROBLEM_22 = (abs($row['stop_QUALITY_PROBLEM_03_04'] ?? 0));
          $stop_QUALITY_PROBLEM_23 = (abs($row['stop_QUALITY_PROBLEM_04_05'] ?? 0));
          $stop_QUALITY_PROBLEM_24 = (abs($row['stop_QUALITY_PROBLEM_05_06'] ?? 0));

          // Kategori: TRIAL ENG (alias: stop_TRIAL_ENG)
          $stop_TRIAL_ENG_1 = (abs($row['stop_TRIAL_ENG_06_07'] ?? 0));
          $stop_TRIAL_ENG_2 = (abs($row['stop_TRIAL_ENG_07_08'] ?? 0));
          $stop_TRIAL_ENG_3 = (abs($row['stop_TRIAL_ENG_08_09'] ?? 0));
          $stop_TRIAL_ENG_4 = (abs($row['stop_TRIAL_ENG_09_10'] ?? 0));
          $stop_TRIAL_ENG_5 = (abs($row['stop_TRIAL_ENG_10_11'] ?? 0));
          $stop_TRIAL_ENG_6 = (abs($row['stop_TRIAL_ENG_11_12'] ?? 0));
          $stop_TRIAL_ENG_7 = (abs($row['stop_TRIAL_ENG_12_13'] ?? 0));
          $stop_TRIAL_ENG_8 = (abs($row['stop_TRIAL_ENG_13_14'] ?? 0));
          $stop_TRIAL_ENG_9 = (abs($row['stop_TRIAL_ENG_14_15'] ?? 0));
          $stop_TRIAL_ENG_10 = (abs($row['stop_TRIAL_ENG_15_16'] ?? 0));
          $stop_TRIAL_ENG_11 = (abs($row['stop_TRIAL_ENG_16_17'] ?? 0));
          $stop_TRIAL_ENG_12 = (abs($row['stop_TRIAL_ENG_17_18'] ?? 0));
          $stop_TRIAL_ENG_13 = (abs($row['stop_TRIAL_ENG_18_19'] ?? 0));
          $stop_TRIAL_ENG_14 = (abs($row['stop_TRIAL_ENG_19_20'] ?? 0));
          $stop_TRIAL_ENG_15 = (abs($row['stop_TRIAL_ENG_20_21'] ?? 0));
          $stop_TRIAL_ENG_16 = (abs($row['stop_TRIAL_ENG_21_22'] ?? 0));
          $stop_TRIAL_ENG_17 = (abs($row['stop_TRIAL_ENG_22_23'] ?? 0));
          $stop_TRIAL_ENG_18 = (abs($row['stop_TRIAL_ENG_23_00'] ?? 0));
          $stop_TRIAL_ENG_19 = (abs($row['stop_TRIAL_ENG_00_01'] ?? 0));
          $stop_TRIAL_ENG_20 = (abs($row['stop_TRIAL_ENG_01_02'] ?? 0));
          $stop_TRIAL_ENG_21 = (abs($row['stop_TRIAL_ENG_02_03'] ?? 0));
          $stop_TRIAL_ENG_22 = (abs($row['stop_TRIAL_ENG_03_04'] ?? 0));
          $stop_TRIAL_ENG_23 = (abs($row['stop_TRIAL_ENG_04_05'] ?? 0));
          $stop_TRIAL_ENG_24 = (abs($row['stop_TRIAL_ENG_05_06'] ?? 0));

          // Kategori: IMPROVE (alias: stop_IMPROVE)
          $stop_IMPROVE_1 = (abs($row['stop_IMPROVE_06_07'] ?? 0));
          $stop_IMPROVE_2 = (abs($row['stop_IMPROVE_07_08'] ?? 0));
          $stop_IMPROVE_3 = (abs($row['stop_IMPROVE_08_09'] ?? 0));
          $stop_IMPROVE_4 = (abs($row['stop_IMPROVE_09_10'] ?? 0));
          $stop_IMPROVE_5 = (abs($row['stop_IMPROVE_10_11'] ?? 0));
          $stop_IMPROVE_6 = (abs($row['stop_IMPROVE_11_12'] ?? 0));
          $stop_IMPROVE_7 = (abs($row['stop_IMPROVE_12_13'] ?? 0));
          $stop_IMPROVE_8 = (abs($row['stop_IMPROVE_13_14'] ?? 0));
          $stop_IMPROVE_9 = (abs($row['stop_IMPROVE_14_15'] ?? 0));
          $stop_IMPROVE_10 = (abs($row['stop_IMPROVE_15_16'] ?? 0));
          $stop_IMPROVE_11 = (abs($row['stop_IMPROVE_16_17'] ?? 0));
          $stop_IMPROVE_12 = (abs($row['stop_IMPROVE_17_18'] ?? 0));
          $stop_IMPROVE_13 = (abs($row['stop_IMPROVE_18_19'] ?? 0));
          $stop_IMPROVE_14 = (abs($row['stop_IMPROVE_19_20'] ?? 0));
          $stop_IMPROVE_15 = (abs($row['stop_IMPROVE_20_21'] ?? 0));
          $stop_IMPROVE_16 = (abs($row['stop_IMPROVE_21_22'] ?? 0));
          $stop_IMPROVE_17 = (abs($row['stop_IMPROVE_22_23'] ?? 0));
          $stop_IMPROVE_18 = (abs($row['stop_IMPROVE_23_00'] ?? 0));
          $stop_IMPROVE_19 = (abs($row['stop_IMPROVE_00_01'] ?? 0));
          $stop_IMPROVE_20 = (abs($row['stop_IMPROVE_01_02'] ?? 0));
          $stop_IMPROVE_21 = (abs($row['stop_IMPROVE_02_03'] ?? 0));
          $stop_IMPROVE_22 = (abs($row['stop_IMPROVE_03_04'] ?? 0));
          $stop_IMPROVE_23 = (abs($row['stop_IMPROVE_04_05'] ?? 0));
          $stop_IMPROVE_24 = (abs($row['stop_IMPROVE_05_06'] ?? 0));

          // Kategori: STOP TERENCANA (alias: stop_STOP_TERENCANA)
          $stop_STOP_TERENCANA_1 = (abs($row['stop_STOP_TERENCANA_06_07'] ?? 0));
          $stop_STOP_TERENCANA_2 = (abs($row['stop_STOP_TERENCANA_07_08'] ?? 0));
          $stop_STOP_TERENCANA_3 = (abs($row['stop_STOP_TERENCANA_08_09'] ?? 0));
          $stop_STOP_TERENCANA_4 = (abs($row['stop_STOP_TERENCANA_09_10'] ?? 0));
          $stop_STOP_TERENCANA_5 = (abs($row['stop_STOP_TERENCANA_10_11'] ?? 0));
          $stop_STOP_TERENCANA_6 = (abs($row['stop_STOP_TERENCANA_11_12'] ?? 0));
          $stop_STOP_TERENCANA_7 = (abs($row['stop_STOP_TERENCANA_12_13'] ?? 0));
          $stop_STOP_TERENCANA_8 = (abs($row['stop_STOP_TERENCANA_13_14'] ?? 0));
          $stop_STOP_TERENCANA_9 = (abs($row['stop_STOP_TERENCANA_14_15'] ?? 0));
          $stop_STOP_TERENCANA_10 = (abs($row['stop_STOP_TERENCANA_15_16'] ?? 0));
          $stop_STOP_TERENCANA_11 = (abs($row['stop_STOP_TERENCANA_16_17'] ?? 0));
          $stop_STOP_TERENCANA_12 = (abs($row['stop_STOP_TERENCANA_17_18'] ?? 0));
          $stop_STOP_TERENCANA_13 = (abs($row['stop_STOP_TERENCANA_18_19'] ?? 0));
          $stop_STOP_TERENCANA_14 = (abs($row['stop_STOP_TERENCANA_19_20'] ?? 0));
          $stop_STOP_TERENCANA_15 = (abs($row['stop_STOP_TERENCANA_20_21'] ?? 0));
          $stop_STOP_TERENCANA_16 = (abs($row['stop_STOP_TERENCANA_21_22'] ?? 0));
          $stop_STOP_TERENCANA_17 = (abs($row['stop_STOP_TERENCANA_22_23'] ?? 0));
          $stop_STOP_TERENCANA_18 = (abs($row['stop_STOP_TERENCANA_23_00'] ?? 0));
          $stop_STOP_TERENCANA_19 = (abs($row['stop_STOP_TERENCANA_00_01'] ?? 0));
          $stop_STOP_TERENCANA_20 = (abs($row['stop_STOP_TERENCANA_01_02'] ?? 0));
          $stop_STOP_TERENCANA_21 = (abs($row['stop_STOP_TERENCANA_02_03'] ?? 0));
          $stop_STOP_TERENCANA_22 = (abs($row['stop_STOP_TERENCANA_03_04'] ?? 0));
          $stop_STOP_TERENCANA_23 = (abs($row['stop_STOP_TERENCANA_04_05'] ?? 0));
          $stop_STOP_TERENCANA_24 = (abs($row['stop_STOP_TERENCANA_05_06'] ?? 0));

          // Kategori: OTHER (alias: stop_OTHER)
          $stop_OTHER_1 = (abs($row['stop_OTHER_06_07'] ?? 0));
          $stop_OTHER_2 = (abs($row['stop_OTHER_07_08'] ?? 0));
          $stop_OTHER_3 = (abs($row['stop_OTHER_08_09'] ?? 0));
          $stop_OTHER_4 = (abs($row['stop_OTHER_09_10'] ?? 0));
          $stop_OTHER_5 = (abs($row['stop_OTHER_10_11'] ?? 0));
          $stop_OTHER_6 = (abs($row['stop_OTHER_11_12'] ?? 0));
          $stop_OTHER_7 = (abs($row['stop_OTHER_12_13'] ?? 0));
          $stop_OTHER_8 = (abs($row['stop_OTHER_13_14'] ?? 0));
          $stop_OTHER_9 = (abs($row['stop_OTHER_14_15'] ?? 0));
          $stop_OTHER_10 = (abs($row['stop_OTHER_15_16'] ?? 0));
          $stop_OTHER_11 = (abs($row['stop_OTHER_16_17'] ?? 0));
          $stop_OTHER_12 = (abs($row['stop_OTHER_17_18'] ?? 0));
          $stop_OTHER_13 = (abs($row['stop_OTHER_18_19'] ?? 0));
          $stop_OTHER_14 = (abs($row['stop_OTHER_19_20'] ?? 0));
          $stop_OTHER_15 = (abs($row['stop_OTHER_20_21'] ?? 0));
          $stop_OTHER_16 = (abs($row['stop_OTHER_21_22'] ?? 0));
          $stop_OTHER_17 = (abs($row['stop_OTHER_22_23'] ?? 0));
          $stop_OTHER_18 = (abs($row['stop_OTHER_23_00'] ?? 0));
          $stop_OTHER_19 = (abs($row['stop_OTHER_00_01'] ?? 0));
          $stop_OTHER_20 = (abs($row['stop_OTHER_01_02'] ?? 0));
          $stop_OTHER_21 = (abs($row['stop_OTHER_02_03'] ?? 0));
          $stop_OTHER_22 = (abs($row['stop_OTHER_03_04'] ?? 0));
          $stop_OTHER_23 = (abs($row['stop_OTHER_04_05'] ?? 0));
          $stop_OTHER_24 = (abs($row['stop_OTHER_05_06'] ?? 0));

          // TOTAL STOP
          $total_stop_1 = $stop_BRIEFING_1 + $stop_CEK_MESIN_1 + $stop_5S_1 + $stop_DANDORY_1 + $stop_CEK_QA_1 + $stop_NO_MATERIAL_1 + $stop_NO_KANBAN_1 + $stop_TROUBLE_MESIN_1 + $stop_TROUBLE_JIG_1 + $stop_QUALITY_PROBLEM_1 + $stop_TRIAL_ENG_1 + $stop_IMPROVE_1 + $stop_OTHER_1 + $stop_STOP_TERENCANA_1;
          $total_stop_2 = $stop_BRIEFING_2 + $stop_CEK_MESIN_2 + $stop_5S_2 + $stop_DANDORY_2 + $stop_CEK_QA_2 + $stop_NO_MATERIAL_2 + $stop_NO_KANBAN_2 + $stop_TROUBLE_MESIN_2 + $stop_TROUBLE_JIG_2 + $stop_QUALITY_PROBLEM_2 + $stop_TRIAL_ENG_2 + $stop_IMPROVE_2 + $stop_OTHER_2 + $stop_STOP_TERENCANA_2;
          $total_stop_3 = $stop_BRIEFING_3 + $stop_CEK_MESIN_3 + $stop_5S_3 + $stop_DANDORY_3 + $stop_CEK_QA_3 + $stop_NO_MATERIAL_3 + $stop_NO_KANBAN_3 + $stop_TROUBLE_MESIN_3 + $stop_TROUBLE_JIG_3 + $stop_QUALITY_PROBLEM_3 + $stop_TRIAL_ENG_3 + $stop_IMPROVE_3 + $stop_OTHER_3 + $stop_STOP_TERENCANA_3;
          $total_stop_4 = $stop_BRIEFING_4 + $stop_CEK_MESIN_4 + $stop_5S_4 + $stop_DANDORY_4 + $stop_CEK_QA_4 + $stop_NO_MATERIAL_4 + $stop_NO_KANBAN_4 + $stop_TROUBLE_MESIN_4 + $stop_TROUBLE_JIG_4 + $stop_QUALITY_PROBLEM_4 + $stop_TRIAL_ENG_4 + $stop_IMPROVE_4 + $stop_OTHER_4 + $stop_STOP_TERENCANA_4;
          $total_stop_5 = $stop_BRIEFING_5 + $stop_CEK_MESIN_5 + $stop_5S_5 + $stop_DANDORY_5 + $stop_CEK_QA_5 + $stop_NO_MATERIAL_5 + $stop_NO_KANBAN_5 + $stop_TROUBLE_MESIN_5 + $stop_TROUBLE_JIG_5 + $stop_QUALITY_PROBLEM_5 + $stop_TRIAL_ENG_5 + $stop_IMPROVE_5 + $stop_OTHER_5 + $stop_STOP_TERENCANA_5;
          $total_stop_6 = $stop_BRIEFING_6 + $stop_CEK_MESIN_6 + $stop_5S_6 + $stop_DANDORY_6 + $stop_CEK_QA_6 + $stop_NO_MATERIAL_6 + $stop_NO_KANBAN_6 + $stop_TROUBLE_MESIN_6 + $stop_TROUBLE_JIG_6 + $stop_QUALITY_PROBLEM_6 + $stop_TRIAL_ENG_6 + $stop_IMPROVE_6 + $stop_OTHER_6 + $stop_STOP_TERENCANA_6;
          $total_stop_7 = $stop_BRIEFING_7 + $stop_CEK_MESIN_7 + $stop_5S_7 + $stop_DANDORY_7 + $stop_CEK_QA_7 + $stop_NO_MATERIAL_7 + $stop_NO_KANBAN_7 + $stop_TROUBLE_MESIN_7 + $stop_TROUBLE_JIG_7 + $stop_QUALITY_PROBLEM_7 + $stop_TRIAL_ENG_7 + $stop_IMPROVE_7 + $stop_OTHER_7 + $stop_STOP_TERENCANA_7;
          $total_stop_8 = $stop_BRIEFING_8 + $stop_CEK_MESIN_8 + $stop_5S_8 + $stop_DANDORY_8 + $stop_CEK_QA_8 + $stop_NO_MATERIAL_8 + $stop_NO_KANBAN_8 + $stop_TROUBLE_MESIN_8 + $stop_TROUBLE_JIG_8 + $stop_QUALITY_PROBLEM_8 + $stop_TRIAL_ENG_8 + $stop_IMPROVE_8 + $stop_OTHER_8 + $stop_STOP_TERENCANA_8;
          $total_stop_9 = $stop_BRIEFING_9 + $stop_CEK_MESIN_9 + $stop_5S_9 + $stop_DANDORY_9 + $stop_CEK_QA_9 + $stop_NO_MATERIAL_9 + $stop_NO_KANBAN_9 + $stop_TROUBLE_MESIN_9 + $stop_TROUBLE_JIG_9 + $stop_QUALITY_PROBLEM_9 + $stop_TRIAL_ENG_9 + $stop_IMPROVE_9 + $stop_OTHER_9 + $stop_STOP_TERENCANA_9;
          $total_stop_10 = $stop_BRIEFING_10 + $stop_CEK_MESIN_10 + $stop_5S_10 + $stop_DANDORY_10 + $stop_CEK_QA_10 + $stop_NO_MATERIAL_10 + $stop_NO_KANBAN_10 + $stop_TROUBLE_MESIN_10 + $stop_TROUBLE_JIG_10 + $stop_QUALITY_PROBLEM_10 + $stop_TRIAL_ENG_10 + $stop_IMPROVE_10 + $stop_OTHER_10 + $stop_STOP_TERENCANA_10;
          $total_stop_11 = $stop_BRIEFING_11 + $stop_CEK_MESIN_11 + $stop_5S_11 + $stop_DANDORY_11 + $stop_CEK_QA_11 + $stop_NO_MATERIAL_11 + $stop_NO_KANBAN_11 + $stop_TROUBLE_MESIN_11 + $stop_TROUBLE_JIG_11 + $stop_QUALITY_PROBLEM_11 + $stop_TRIAL_ENG_11 + $stop_IMPROVE_11 + $stop_OTHER_11 + $stop_STOP_TERENCANA_11;
          $total_stop_12 = $stop_BRIEFING_12 + $stop_CEK_MESIN_12 + $stop_5S_12 + $stop_DANDORY_12 + $stop_CEK_QA_12 + $stop_NO_MATERIAL_12 + $stop_NO_KANBAN_12 + $stop_TROUBLE_MESIN_12 + $stop_TROUBLE_JIG_12 + $stop_QUALITY_PROBLEM_12 + $stop_TRIAL_ENG_12 + $stop_IMPROVE_12 + $stop_OTHER_12 + $stop_STOP_TERENCANA_12;
          $total_stop_13 = $stop_BRIEFING_13 + $stop_CEK_MESIN_13 + $stop_5S_13 + $stop_DANDORY_13 + $stop_CEK_QA_13 + $stop_NO_MATERIAL_13 + $stop_NO_KANBAN_13 + $stop_TROUBLE_MESIN_13 + $stop_TROUBLE_JIG_13 + $stop_QUALITY_PROBLEM_13 + $stop_TRIAL_ENG_13 + $stop_IMPROVE_13 + $stop_OTHER_13 + $stop_STOP_TERENCANA_13;
          $total_stop_14 = $stop_BRIEFING_14 + $stop_CEK_MESIN_14 + $stop_5S_14 + $stop_DANDORY_14 + $stop_CEK_QA_14 + $stop_NO_MATERIAL_14 + $stop_NO_KANBAN_14 + $stop_TROUBLE_MESIN_14 + $stop_TROUBLE_JIG_14 + $stop_QUALITY_PROBLEM_14 + $stop_TRIAL_ENG_14 + $stop_IMPROVE_14 + $stop_OTHER_14 + $stop_STOP_TERENCANA_14;
          $total_stop_15 = $stop_BRIEFING_15 + $stop_CEK_MESIN_15 + $stop_5S_15 + $stop_DANDORY_15 + $stop_CEK_QA_15 + $stop_NO_MATERIAL_15 + $stop_NO_KANBAN_15 + $stop_TROUBLE_MESIN_15 + $stop_TROUBLE_JIG_15 + $stop_QUALITY_PROBLEM_15 + $stop_TRIAL_ENG_15 + $stop_IMPROVE_15 + $stop_OTHER_15 + $stop_STOP_TERENCANA_15;
          $total_stop_16 = $stop_BRIEFING_16 + $stop_CEK_MESIN_16 + $stop_5S_16 + $stop_DANDORY_16 + $stop_CEK_QA_16 + $stop_NO_MATERIAL_16 + $stop_NO_KANBAN_16 + $stop_TROUBLE_MESIN_16 + $stop_TROUBLE_JIG_16 + $stop_QUALITY_PROBLEM_16 + $stop_TRIAL_ENG_16 + $stop_IMPROVE_16 + $stop_OTHER_16 + $stop_STOP_TERENCANA_16;
          $total_stop_17 = $stop_BRIEFING_17 + $stop_CEK_MESIN_17 + $stop_5S_17 + $stop_DANDORY_17 + $stop_CEK_QA_17 + $stop_NO_MATERIAL_17 + $stop_NO_KANBAN_17 + $stop_TROUBLE_MESIN_17 + $stop_TROUBLE_JIG_17 + $stop_QUALITY_PROBLEM_17 + $stop_TRIAL_ENG_17 + $stop_IMPROVE_17 + $stop_OTHER_17 + $stop_STOP_TERENCANA_17;
          $total_stop_18 = $stop_BRIEFING_18 + $stop_CEK_MESIN_18 + $stop_5S_18 + $stop_DANDORY_18 + $stop_CEK_QA_18 + $stop_NO_MATERIAL_18 + $stop_NO_KANBAN_18 + $stop_TROUBLE_MESIN_18 + $stop_TROUBLE_JIG_18 + $stop_QUALITY_PROBLEM_18 + $stop_TRIAL_ENG_18 + $stop_IMPROVE_18 + $stop_OTHER_18 + $stop_STOP_TERENCANA_18;
          $total_stop_19 = $stop_BRIEFING_19 + $stop_CEK_MESIN_19 + $stop_5S_19 + $stop_DANDORY_19 + $stop_CEK_QA_19 + $stop_NO_MATERIAL_19 + $stop_NO_KANBAN_19 + $stop_TROUBLE_MESIN_19 + $stop_TROUBLE_JIG_19 + $stop_QUALITY_PROBLEM_19 + $stop_TRIAL_ENG_19 + $stop_IMPROVE_19 + $stop_OTHER_19 + $stop_STOP_TERENCANA_19;
          $total_stop_20 = $stop_BRIEFING_20 + $stop_CEK_MESIN_20 + $stop_5S_20 + $stop_DANDORY_20 + $stop_CEK_QA_20 + $stop_NO_MATERIAL_20 + $stop_NO_KANBAN_20 + $stop_TROUBLE_MESIN_20 + $stop_TROUBLE_JIG_20 + $stop_QUALITY_PROBLEM_20 + $stop_TRIAL_ENG_20 + $stop_IMPROVE_20 + $stop_OTHER_20 + $stop_STOP_TERENCANA_20;
          $total_stop_21 = $stop_BRIEFING_21 + $stop_CEK_MESIN_21 + $stop_5S_21 + $stop_DANDORY_21 + $stop_CEK_QA_21 + $stop_NO_MATERIAL_21 + $stop_NO_KANBAN_21 + $stop_TROUBLE_MESIN_21 + $stop_TROUBLE_JIG_21 + $stop_QUALITY_PROBLEM_21 + $stop_TRIAL_ENG_21 + $stop_IMPROVE_21 + $stop_OTHER_21 + $stop_STOP_TERENCANA_21;
          $total_stop_22 = $stop_BRIEFING_22 + $stop_CEK_MESIN_22 + $stop_5S_22 + $stop_DANDORY_22 + $stop_CEK_QA_22 + $stop_NO_MATERIAL_22 + $stop_NO_KANBAN_22 + $stop_TROUBLE_MESIN_22 + $stop_TROUBLE_JIG_22 + $stop_QUALITY_PROBLEM_22 + $stop_TRIAL_ENG_22 + $stop_IMPROVE_22 + $stop_OTHER_22 + $stop_STOP_TERENCANA_22;
          $total_stop_23 = $stop_BRIEFING_23 + $stop_CEK_MESIN_23 + $stop_5S_23 + $stop_DANDORY_23 + $stop_CEK_QA_23 + $stop_NO_MATERIAL_23 + $stop_NO_KANBAN_23 + $stop_TROUBLE_MESIN_23 + $stop_TROUBLE_JIG_23 + $stop_QUALITY_PROBLEM_23 + $stop_TRIAL_ENG_23 + $stop_IMPROVE_23 + $stop_OTHER_23 + $stop_STOP_TERENCANA_23;
          $total_stop_24 = $stop_BRIEFING_24 + $stop_CEK_MESIN_24 + $stop_5S_24 + $stop_DANDORY_24 + $stop_CEK_QA_24 + $stop_NO_MATERIAL_24 + $stop_NO_KANBAN_24 + $stop_TROUBLE_MESIN_24 + $stop_TROUBLE_JIG_24 + $stop_QUALITY_PROBLEM_24 + $stop_TRIAL_ENG_24 + $stop_IMPROVE_24 + $stop_OTHER_24 + $stop_STOP_TERENCANA_24;

          // Tulis total per shift di baris 6 (Shift 1), 7 (Shift 2), 8 (Shift 3)
          $sheet->setCellValueByColumnAndRow($col, 6, $qty1); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 7, floor($intv1)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 8, $qty2); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 9, floor($intv2)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 10, $qty3); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 11, floor($intv3)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 12, $qty4); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 13, floor($intv4)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 14, $qty5); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 15, floor($intv5)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 16, $qty6); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 17, floor($intv6)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 18, $qty7); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 19, floor($intv7)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 20, $qty8); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 21, floor($intv8)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 22, $qty9); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 23, floor($intv9)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 24, $qty10); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 25, floor($intv10)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 26, $qty11); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 27, floor($intv11)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 28, $qty12); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 29, floor($intv12)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 30, $qty13); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 31, floor($intv13)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 32, $qty14); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 33, floor($intv14)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 34, $qty15); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 35, floor($intv15)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 36, $qty16); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 37, floor($intv16)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 38, $qty17); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 39, floor($intv17)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 40, $qty18); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 41, floor($intv18)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 42, $qty19); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 43, floor($intv19)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 44, $qty20); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 45, floor($intv20)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 46, $qty21); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 47, floor($intv21)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 48, $qty22); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 49, floor($intv22)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 50, $qty23); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 51, floor($intv23)); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 52, $qty24); // Total per shift per matnr
          $sheet->setCellValueByColumnAndRow($col, 53, floor($intv24)); // Total per shift per matnr

          $total_per_backno = $qty1 + $qty2 + $qty3 + $qty4 + $qty5 + $qty6 + $qty7 + $qty8 + $qty9 + $qty10 + $qty11 + $qty12
          + $qty13 + $qty14 + $qty15 + $qty16 + $qty17 + $qty18 + $qty19 + $qty20 + $qty21 + $qty22 + $qty23 + $qty24;
          $total_per_intv = $intv1 + $intv2 + $intv3 + $intv4 + $intv5 + $intv6 + $intv7 + $intv8 + $intv9 + $intv10 + $intv11 + $intv12
          + $intv13 + $intv14 + $intv15 + $intv16 + $intv17 + $intv18 + $intv19 + $intv20 + $intv21 + $intv22 + $intv23 + $intv24;
          $sheet->setCellValueByColumnAndRow($col, 54, $total_per_backno);
          $sheet->setCellValueByColumnAndRow($col, 55, floor($total_per_intv));

          $total_OK1 += $ok1;
          $total_OK2 += $ok2;
          $total_OK3 += $ok3;
          $total_OK4 += $ok4;
          $total_OK5 += $ok5;
          $total_OK6 += $ok6;
          $total_OK7 += $ok7;
          $total_OK8 += $ok8;
          $total_OK9 += $ok9;
          $total_OK10 += $ok10;
          $total_OK11 += $ok11;
          $total_OK12 += $ok12;
          $total_OK13 += $ok13;
          $total_OK14 += $ok14;
          $total_OK15 += $ok15;
          $total_OK16 += $ok16;
          $total_OK17 += $ok17;
          $total_OK18 += $ok18;
          $total_OK19 += $ok19;
          $total_OK20 += $ok20;
          $total_OK21 += $ok21;
          $total_OK22 += $ok22;
          $total_OK23 += $ok23;
          $total_OK24 += $ok24;

          $total_intv1 += $intv1;
          $total_intv2 += $intv2;
          $total_intv3 += $intv3;
          $total_intv4 += $intv4;
          $total_intv5 += $intv5;
          $total_intv6 += $intv6;
          $total_intv7 += $intv7;
          $total_intv8 += $intv8;
          $total_intv9 += $intv9;
          $total_intv10 += $intv10;
          $total_intv11 += $intv11;
          $total_intv12 += $intv12;
          $total_intv13 += $intv13;
          $total_intv14 += $intv14;
          $total_intv15 += $intv15;
          $total_intv16 += $intv16;
          $total_intv17 += $intv17;
          $total_intv18 += $intv18;
          $total_intv19 += $intv19;
          $total_intv20 += $intv20;
          $total_intv21 += $intv21;
          $total_intv22 += $intv22;
          $total_intv23 += $intv23;
          $total_intv24 += $intv24;

          $total_NG1 += $ng1;
          $total_NG2 += $ng2;
          $total_NG3 += $ng3;
          $total_NG4 += $ng4;
          $total_NG5 += $ng5;
          $total_NG6 += $ng6;
          $total_NG7 += $ng7;
          $total_NG8 += $ng8;
          $total_NG9 += $ng9;
          $total_NG10 += $ng10;
          $total_NG11 += $ng11;
          $total_NG12 += $ng12;
          $total_NG13 += $ng13;
          $total_NG14 += $ng14;
          $total_NG15 += $ng15;
          $total_NG16 += $ng16;
          $total_NG17 += $ng17;
          $total_NG18 += $ng18;
          $total_NG19 += $ng19;
          $total_NG20 += $ng20;
          $total_NG21 += $ng21;
          $total_NG22 += $ng22;
          $total_NG23 += $ng23;
          $total_NG24 += $ng24;

          $col++; // Pindah ke kolom produk berikutnya
        }

        // echo '<pre>';
        // print_r("Total OK1: $total_OK1, Total OK2: $total_OK2, Total OK3: $total_OK3, Total OK4: $total_OK4, Total OK5: $total_OK5, Total OK6: $total_OK6, Total OK7: $total_OK7, Total OK8: $total_OK8, Total OK9: $total_OK9, Total OK10: $total_OK10, Total OK11: $total_OK11, Total OK12: $total_OK12");
        // echo '</pre>';
        // die();
        $sheet->mergeCellsByColumnAndRow($col,2, $col+1, 3);
        $sheet->mergeCellsByColumnAndRow($col,4, $col, 5);
        $sheet->mergeCellsByColumnAndRow($col+1,4, $col+1, 5);
        
        $sheet->setCellValueByColumnAndRow($col, 2, 'TOTAL');
        $sheet->setCellValueByColumnAndRow($col, 4, 'OK');
        $sheet->setCellValueByColumnAndRow($col+1, 4, 'NG');
        // OK -> hijau
        $okCell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . '4';
        $sheet->getStyle($okCell)->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '00B050'],
            ],
            'font' => [
                'color' => ['rgb' => 'FFFFFF'],
                'bold' => true,
                'size' => 14,
            ],
        ]);

        // NG -> merah
        $ngCell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . '4';
        $sheet->getStyle($ngCell)->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FF0000'],
            ],
            'font' => [
                'color' => ['rgb' => 'FFFFFF'],
                'bold' => true,
                'size' => 14,
            ],
        ]);
        $total_allOK = $total_OK1 + $total_OK2 + $total_OK3 + $total_OK4 + $total_OK5 + $total_OK6 + $total_OK7 + $total_OK8 + $total_OK9 + $total_OK10 + $total_OK11 + $total_OK12
        + $total_OK13 + $total_OK14 + $total_OK15 + $total_OK16 + $total_OK17 + $total_OK18 + $total_OK19 + $total_OK20 + $total_OK21 + $total_OK22 + $total_OK23 + $total_OK24;
        $total_allIntv = $total_intv1 + $total_intv2 + $total_intv3 + $total_intv4 + $total_intv5 + $total_intv6 + $total_intv7 + $total_intv8 + $total_intv9 + $total_intv10 + $total_intv11 + $total_intv12
        + $total_intv13 + $total_intv14 + $total_intv15 + $total_intv16 + $total_intv17 + $total_intv18 + $total_intv19 + $total_intv20 + $total_intv21 + $total_intv22 + $total_intv23 + $total_intv24;
        $total_allNg = $total_NG1 + $total_NG2 + $total_NG3 + $total_NG4 + $total_NG5 + $total_NG6 + $total_NG7 + $total_NG8 + $total_NG9 + $total_NG10 + $total_NG11 + $total_NG12
        + $total_NG13 + $total_NG14 + $total_NG15 + $total_NG16 + $total_NG17 + $total_NG18 + $total_NG19 + $total_NG20 + $total_NG21 + $total_NG22 + $total_NG23 + $total_NG24;
        $sheet->setCellValueByColumnAndRow($col, 6, $total_OK1); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 7, floor($total_intv1)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 8, $total_OK2); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 9, floor($total_intv2)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 10, $total_OK3); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 11, floor($total_intv3)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 12, $total_OK4); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 13, floor($total_intv4)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 14, $total_OK5); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 15, floor($total_intv5)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 16, $total_OK6); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 17, floor($total_intv6)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 18, $total_OK7); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 19, floor($total_intv7)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 20, $total_OK8); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 21, floor($total_intv8)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 22, $total_OK9); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 23, floor($total_intv9)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 24, $total_OK10); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 25, floor($total_intv10));
        $sheet->setCellValueByColumnAndRow($col, 26, $total_OK11); 
        $sheet->setCellValueByColumnAndRow($col, 27, floor($total_intv11)); 
        $sheet->setCellValueByColumnAndRow($col, 28, $total_OK12); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 29, floor($total_intv12));
        $sheet->setCellValueByColumnAndRow($col, 30, $total_OK13); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 31, floor($total_intv13)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 32, $total_OK14); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 33, floor($total_intv14)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 34, $total_OK15); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 35, floor($total_intv15)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 36, $total_OK16); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 37, floor($total_intv16)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 38, $total_OK17); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 39, floor($total_intv17)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 40, $total_OK18); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 41, floor($total_intv18)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 42, $total_OK19); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 43, floor($total_intv19)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 44, $total_OK20); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 45, floor($total_intv20)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 46, $total_OK21); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 47, floor($total_intv21)); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 48, $total_OK22); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 49, floor($total_intv22));
        $sheet->setCellValueByColumnAndRow($col, 50, $total_OK23); 
        $sheet->setCellValueByColumnAndRow($col, 51, floor($total_intv23)); 
        $sheet->setCellValueByColumnAndRow($col, 52, $total_OK24); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 53, floor($total_intv24));
        $sheet->setCellValueByColumnAndRow($col, 54, $total_allOK); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col, 55, floor($total_allIntv));
        
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 1, $row, $col + 1, $row + 1);
        }
        $sheet->setCellValueByColumnAndRow($col+1, 6, $total_NG1); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 8, $total_NG2); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 10, $total_NG3); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 12, $total_NG4); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 14, $total_NG5); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 16, $total_NG6); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 18, $total_NG7); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 20, $total_NG8); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 22, $total_NG9); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 24, $total_NG10); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 26, $total_NG11); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 28, $total_NG12); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 30, $total_NG13); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 32, $total_NG14); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 34, $total_NG15); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 36, $total_NG16); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 38, $total_NG17); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 40, $total_NG18); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 42, $total_NG19); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 44, $total_NG20); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 46, $total_NG21); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 48, $total_NG22); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 50, $total_NG23); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 52, $total_NG24); // Total per shift per matnr
        $sheet->setCellValueByColumnAndRow($col+1, 54, $total_allNg); // Total per shift per matnr
        $sheet->mergeCellsByColumnAndRow($col + 1, 54, $col + 1, 55);

        // Kategori: BRIEFING - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 2, $row, $col + 2, $row + 1);
        }

        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        $sheet->setCellValueByColumnAndRow($col + 2, 6, $stop_BRIEFING_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 2, 8, $stop_BRIEFING_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 2, 10, $stop_BRIEFING_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 2, 12, $stop_BRIEFING_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 2, 14, $stop_BRIEFING_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 2, 16, $stop_BRIEFING_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 2, 18, $stop_BRIEFING_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 2, 20, $stop_BRIEFING_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 2, 22, $stop_BRIEFING_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 2, 24, $stop_BRIEFING_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 2, 26, $stop_BRIEFING_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 2, 28, $stop_BRIEFING_12); // Baris 28
        $sheet->setCellValueByColumnAndRow($col + 2, 30, $stop_BRIEFING_13); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 2, 32, $stop_BRIEFING_14); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 2, 34, $stop_BRIEFING_15); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 2, 36, $stop_BRIEFING_16); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 2, 38, $stop_BRIEFING_17); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 2, 40, $stop_BRIEFING_18); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 2, 42, $stop_BRIEFING_19); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 2, 44, $stop_BRIEFING_20); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 2, 46, $stop_BRIEFING_21); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 2, 48, $stop_BRIEFING_22); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 2, 50, $stop_BRIEFING_23); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 2, 52, $stop_BRIEFING_24); // Baris 28
        $total_briefing = $stop_BRIEFING_1 + $stop_BRIEFING_2 + $stop_BRIEFING_3 + $stop_BRIEFING_4 + $stop_BRIEFING_5 + $stop_BRIEFING_6 + $stop_BRIEFING_7 + $stop_BRIEFING_8 + $stop_BRIEFING_9 + $stop_BRIEFING_10 + $stop_BRIEFING_11 + $stop_BRIEFING_12
        + $stop_BRIEFING_13 + $stop_BRIEFING_14 + $stop_BRIEFING_15 + $stop_BRIEFING_16 + $stop_BRIEFING_17 + $stop_BRIEFING_18 + $stop_BRIEFING_19 + $stop_BRIEFING_20 + $stop_BRIEFING_21 + $stop_BRIEFING_22 + $stop_BRIEFING_23 + $stop_BRIEFING_24;
        $sheet->setCellValueByColumnAndRow($col + 2, 54, $total_briefing);
        $sheet->mergeCellsByColumnAndRow($col + 2, 54, $col + 2, 55);
        
        // Kategori: CEK MESIN - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 3, $row, $col + 3, $row + 1);
        }

        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        $sheet->setCellValueByColumnAndRow($col + 3, 6, $stop_CEK_MESIN_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 3, 8, $stop_CEK_MESIN_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 3, 10, $stop_CEK_MESIN_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 3, 12, $stop_CEK_MESIN_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 3, 14, $stop_CEK_MESIN_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 3, 16, $stop_CEK_MESIN_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 3, 18, $stop_CEK_MESIN_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 3, 20, $stop_CEK_MESIN_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 3, 22, $stop_CEK_MESIN_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 3, 24, $stop_CEK_MESIN_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 3, 26, $stop_CEK_MESIN_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 3, 28, $stop_CEK_MESIN_12); // Baris 28
        $sheet->setCellValueByColumnAndRow($col + 3, 30, $stop_CEK_MESIN_13); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 3, 32, $stop_CEK_MESIN_14); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 3, 34, $stop_CEK_MESIN_15); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 3, 36, $stop_CEK_MESIN_16); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 3, 38, $stop_CEK_MESIN_17); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 3, 40, $stop_CEK_MESIN_18); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 3, 42, $stop_CEK_MESIN_19); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 3, 44, $stop_CEK_MESIN_20); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 3, 46, $stop_CEK_MESIN_21); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 3, 48, $stop_CEK_MESIN_22); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 3, 50, $stop_CEK_MESIN_23); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 3, 52, $stop_CEK_MESIN_24); // Baris 28
        $total_cek_mesin = $stop_CEK_MESIN_1 + $stop_CEK_MESIN_2 + $stop_CEK_MESIN_3 + $stop_CEK_MESIN_4 + $stop_CEK_MESIN_5 + $stop_CEK_MESIN_6 + $stop_CEK_MESIN_7 + $stop_CEK_MESIN_8 + $stop_CEK_MESIN_9 + $stop_CEK_MESIN_10 + $stop_CEK_MESIN_11 + $stop_CEK_MESIN_12
        + $stop_CEK_MESIN_13 + $stop_CEK_MESIN_14 + $stop_CEK_MESIN_15 + $stop_CEK_MESIN_16 + $stop_CEK_MESIN_17 + $stop_CEK_MESIN_18 + $stop_CEK_MESIN_19 + $stop_CEK_MESIN_20 + $stop_CEK_MESIN_21 + $stop_CEK_MESIN_22 + $stop_CEK_MESIN_23 + $stop_CEK_MESIN_24;
        $sheet->setCellValueByColumnAndRow($col + 3, 54, $total_cek_mesin);
        $sheet->mergeCellsByColumnAndRow($col + 3, 54, $col + 3, 55);
        
        // Kategori: 5S - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 4, $row, $col + 4, $row + 1);
        }

        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        $sheet->setCellValueByColumnAndRow($col + 4, 6, $stop_5S_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 4, 8, $stop_5S_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 4, 10, $stop_5S_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 4, 12, $stop_5S_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 4, 14, $stop_5S_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 4, 16, $stop_5S_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 4, 18, $stop_5S_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 4, 20, $stop_5S_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 4, 22, $stop_5S_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 4, 24, $stop_5S_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 4, 26, $stop_5S_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 4, 28, $stop_5S_12); // Baris 28
        $sheet->setCellValueByColumnAndRow($col + 4, 30, $stop_5S_13); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 4, 32, $stop_5S_14); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 4, 34, $stop_5S_15); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 4, 36, $stop_5S_16); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 4, 38, $stop_5S_17); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 4, 40, $stop_5S_18); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 4, 42, $stop_5S_19); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 4, 44, $stop_5S_20); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 4, 46, $stop_5S_21); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 4, 48, $stop_5S_22); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 4, 50, $stop_5S_23); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 4, 52, $stop_5S_24); // Baris 28
        $total_5s = $stop_5S_1 + $stop_5S_2 + $stop_5S_3 + $stop_5S_4 + $stop_5S_5 + $stop_5S_6 + $stop_5S_7 + $stop_5S_8 + $stop_5S_9 + $stop_5S_10 + $stop_5S_11 + $stop_5S_12
        + $stop_5S_13 + $stop_5S_14 + $stop_5S_15 + $stop_5S_16 + $stop_5S_17 + $stop_5S_18 + $stop_5S_19 + $stop_5S_20 + $stop_5S_21 + $stop_5S_22 + $stop_5S_23 + $stop_5S_24;
        $sheet->setCellValueByColumnAndRow($col + 4, 54, $total_5s);
        $sheet->mergeCellsByColumnAndRow($col + 4, 54, $col + 4, 55);
        
        // Kategori: DANDORY - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 5, $row, $col + 5, $row + 1);
        }
        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        $sheet->setCellValueByColumnAndRow($col + 5, 6, $stop_DANDORY_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 5, 8, $stop_DANDORY_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 5, 10, $stop_DANDORY_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 5, 12, $stop_DANDORY_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 5, 14, $stop_DANDORY_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 5, 16, $stop_DANDORY_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 5, 18, $stop_DANDORY_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 5, 20, $stop_DANDORY_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 5, 22, $stop_DANDORY_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 5, 24, $stop_DANDORY_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 5, 26, $stop_DANDORY_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 5, 28, $stop_DANDORY_12); // Baris 28
        $sheet->setCellValueByColumnAndRow($col + 5, 30, $stop_DANDORY_13); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 5, 32, $stop_DANDORY_14); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 5, 34, $stop_DANDORY_15); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 5, 36, $stop_DANDORY_16); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 5, 38, $stop_DANDORY_17); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 5, 40, $stop_DANDORY_18); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 5, 42, $stop_DANDORY_19); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 5, 44, $stop_DANDORY_20); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 5, 46, $stop_DANDORY_21); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 5, 48, $stop_DANDORY_22); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 5, 50, $stop_DANDORY_23); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 5, 52, $stop_DANDORY_24); // Baris 28
        $total_dandory = $stop_DANDORY_1 + $stop_DANDORY_2 + $stop_DANDORY_3 + $stop_DANDORY_4 + $stop_DANDORY_5 + $stop_DANDORY_6 + $stop_DANDORY_7 + $stop_DANDORY_8 + $stop_DANDORY_9 + $stop_DANDORY_10 + $stop_DANDORY_11 + $stop_DANDORY_12
        + $stop_DANDORY_13 + $stop_DANDORY_14 + $stop_DANDORY_15 + $stop_DANDORY_16 + $stop_DANDORY_17 + $stop_DANDORY_18 + $stop_DANDORY_19 + $stop_DANDORY_20 + $stop_DANDORY_21 + $stop_DANDORY_22 + $stop_DANDORY_23 + $stop_DANDORY_24;
        $sheet->setCellValueByColumnAndRow($col + 5, 54, $total_dandory);
        $sheet->mergeCellsByColumnAndRow($col + 5, 54, $col + 5, 55);
        
        // Kategori: CEK QA - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 6, $row, $col + 6, $row + 1);
        }
        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        $sheet->setCellValueByColumnAndRow($col + 6, 6, $stop_CEK_QA_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 6, 8, $stop_CEK_QA_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 6, 10, $stop_CEK_QA_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 6, 12, $stop_CEK_QA_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 6, 14, $stop_CEK_QA_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 6, 16, $stop_CEK_QA_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 6, 18, $stop_CEK_QA_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 6, 20, $stop_CEK_QA_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 6, 22, $stop_CEK_QA_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 6, 24, $stop_CEK_QA_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 6, 26, $stop_CEK_QA_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 6, 28, $stop_CEK_QA_12); // Baris 28
        $sheet->setCellValueByColumnAndRow($col + 6, 30, $stop_CEK_QA_13); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 6, 32, $stop_CEK_QA_14); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 6, 34, $stop_CEK_QA_15); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 6, 36, $stop_CEK_QA_16); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 6, 38, $stop_CEK_QA_17); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 6, 40, $stop_CEK_QA_18); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 6, 42, $stop_CEK_QA_19); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 6, 44, $stop_CEK_QA_20); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 6, 46, $stop_CEK_QA_21); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 6, 48, $stop_CEK_QA_22); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 6, 50, $stop_CEK_QA_23); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 6, 52, $stop_CEK_QA_24); // Baris 28
        $total_cek_qa = $stop_CEK_QA_1 + $stop_CEK_QA_2 + $stop_CEK_QA_3 + $stop_CEK_QA_4 + $stop_CEK_QA_5 + $stop_CEK_QA_6 + $stop_CEK_QA_7 + $stop_CEK_QA_8 + $stop_CEK_QA_9 + $stop_CEK_QA_10 + $stop_CEK_QA_11 + $stop_CEK_QA_12
        + $stop_CEK_QA_13 + $stop_CEK_QA_14 + $stop_CEK_QA_15 + $stop_CEK_QA_16 + $stop_CEK_QA_17 + $stop_CEK_QA_18 + $stop_CEK_QA_19 + $stop_CEK_QA_20 + $stop_CEK_QA_21 + $stop_CEK_QA_22 + $stop_CEK_QA_23 + $stop_CEK_QA_24;
        $sheet->setCellValueByColumnAndRow($col + 6, 54, $total_cek_qa);
        $sheet->mergeCellsByColumnAndRow($col + 6, 54, $col + 6, 55);
        
        // Kategori: NO MATERIAL - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 7, $row, $col + 7, $row + 1);
        }
        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        $sheet->setCellValueByColumnAndRow($col + 7, 6, $stop_NO_MATERIAL_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 7, 8, $stop_NO_MATERIAL_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 7, 10, $stop_NO_MATERIAL_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 7, 12, $stop_NO_MATERIAL_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 7, 14, $stop_NO_MATERIAL_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 7, 16, $stop_NO_MATERIAL_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 7, 18, $stop_NO_MATERIAL_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 7, 20, $stop_NO_MATERIAL_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 7, 22, $stop_NO_MATERIAL_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 7, 24, $stop_NO_MATERIAL_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 7, 26, $stop_NO_MATERIAL_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 7, 28, $stop_NO_MATERIAL_12); // Baris 28
        $sheet->setCellValueByColumnAndRow($col + 7, 30, $stop_NO_MATERIAL_13); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 7, 32, $stop_NO_MATERIAL_14); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 7, 34, $stop_NO_MATERIAL_15); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 7, 36, $stop_NO_MATERIAL_16); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 7, 38, $stop_NO_MATERIAL_17); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 7, 40, $stop_NO_MATERIAL_18); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 7, 42, $stop_NO_MATERIAL_19); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 7, 44, $stop_NO_MATERIAL_20); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 7, 46, $stop_NO_MATERIAL_21); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 7, 48, $stop_NO_MATERIAL_22); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 7, 50, $stop_NO_MATERIAL_23); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 7, 52, $stop_NO_MATERIAL_24); // Baris 28
        $total_no_material = $stop_NO_MATERIAL_1 + $stop_NO_MATERIAL_2 + $stop_NO_MATERIAL_3 + $stop_NO_MATERIAL_4 + $stop_NO_MATERIAL_5 + $stop_NO_MATERIAL_6 + $stop_NO_MATERIAL_7 + $stop_NO_MATERIAL_8 + $stop_NO_MATERIAL_9 + $stop_NO_MATERIAL_10 + $stop_NO_MATERIAL_11 + $stop_NO_MATERIAL_12
        + $stop_NO_MATERIAL_13 + $stop_NO_MATERIAL_14 + $stop_NO_MATERIAL_15 + $stop_NO_MATERIAL_16 + $stop_NO_MATERIAL_17 + $stop_NO_MATERIAL_18 + $stop_NO_MATERIAL_19 + $stop_NO_MATERIAL_20 + $stop_NO_MATERIAL_21 + $stop_NO_MATERIAL_22 + $stop_NO_MATERIAL_23 + $stop_NO_MATERIAL_24;
        $sheet->setCellValueByColumnAndRow($col + 7, 54, $total_no_material);
        $sheet->mergeCellsByColumnAndRow($col + 7, 54, $col + 7, 55);
        
        // Kategori: NO KANBAN - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 8, $row, $col + 8, $row + 1);
        }
        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        $sheet->setCellValueByColumnAndRow($col + 8, 6, $stop_NO_KANBAN_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 8, 8, $stop_NO_KANBAN_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 8, 10, $stop_NO_KANBAN_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 8, 12, $stop_NO_KANBAN_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 8, 14, $stop_NO_KANBAN_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 8, 16, $stop_NO_KANBAN_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 8, 18, $stop_NO_KANBAN_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 8, 20, $stop_NO_KANBAN_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 8, 22, $stop_NO_KANBAN_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 8, 24, $stop_NO_KANBAN_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 8, 26, $stop_NO_KANBAN_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 8, 28, $stop_NO_KANBAN_12); // Baris 28
        $sheet->setCellValueByColumnAndRow($col + 8, 30, $stop_NO_KANBAN_13); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 8, 32, $stop_NO_KANBAN_14); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 8, 34, $stop_NO_KANBAN_15); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 8, 36, $stop_NO_KANBAN_16); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 8, 38, $stop_NO_KANBAN_17); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 8, 40, $stop_NO_KANBAN_18); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 8, 42, $stop_NO_KANBAN_19); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 8, 44, $stop_NO_KANBAN_20); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 8, 46, $stop_NO_KANBAN_21); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 8, 48, $stop_NO_KANBAN_22); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 8, 50, $stop_NO_KANBAN_23); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 8, 52, $stop_NO_KANBAN_24); // Baris 28
        $total_no_kanban = $stop_NO_KANBAN_1 + $stop_NO_KANBAN_2 + $stop_NO_KANBAN_3 + $stop_NO_KANBAN_4 + $stop_NO_KANBAN_5 + $stop_NO_KANBAN_6 + $stop_NO_KANBAN_7 + $stop_NO_KANBAN_8 + $stop_NO_KANBAN_9 + $stop_NO_KANBAN_10 + $stop_NO_KANBAN_11 + $stop_NO_KANBAN_12
        + $stop_NO_KANBAN_13 + $stop_NO_KANBAN_14 + $stop_NO_KANBAN_15 + $stop_NO_KANBAN_16 + $stop_NO_KANBAN_17 + $stop_NO_KANBAN_18 + $stop_NO_KANBAN_19 + $stop_NO_KANBAN_20 + $stop_NO_KANBAN_21 + $stop_NO_KANBAN_22 + $stop_NO_KANBAN_23 + $stop_NO_KANBAN_24;
        $sheet->setCellValueByColumnAndRow($col + 8, 54, $total_no_kanban);
        $sheet->mergeCellsByColumnAndRow($col + 8, 54, $col + 8, 55);
        
        // Kategori: TROUBLE MESIN - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 9, $row, $col + 9, $row + 1);
        }
        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        $sheet->setCellValueByColumnAndRow($col + 9, 6, $stop_TROUBLE_MESIN_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 9, 8, $stop_TROUBLE_MESIN_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 9, 10, $stop_TROUBLE_MESIN_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 9, 12, $stop_TROUBLE_MESIN_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 9, 14, $stop_TROUBLE_MESIN_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 9, 16, $stop_TROUBLE_MESIN_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 9, 18, $stop_TROUBLE_MESIN_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 9, 20, $stop_TROUBLE_MESIN_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 9, 22, $stop_TROUBLE_MESIN_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 9, 24, $stop_TROUBLE_MESIN_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 9, 26, $stop_TROUBLE_MESIN_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 9, 28, $stop_TROUBLE_MESIN_12); // Baris 28
        $sheet->setCellValueByColumnAndRow($col + 9, 30, $stop_TROUBLE_MESIN_13); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 9, 32, $stop_TROUBLE_MESIN_14); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 9, 34, $stop_TROUBLE_MESIN_15); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 9, 36, $stop_TROUBLE_MESIN_16); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 9, 38, $stop_TROUBLE_MESIN_17); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 9, 40, $stop_TROUBLE_MESIN_18); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 9, 42, $stop_TROUBLE_MESIN_19); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 9, 44, $stop_TROUBLE_MESIN_20); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 9, 46, $stop_TROUBLE_MESIN_21); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 9, 48, $stop_TROUBLE_MESIN_22); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 9, 50, $stop_TROUBLE_MESIN_23); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 9, 52, $stop_TROUBLE_MESIN_24); // Baris 28
        $total_trouble_mesin = $stop_TROUBLE_MESIN_1 + $stop_TROUBLE_MESIN_2 + $stop_TROUBLE_MESIN_3 + $stop_TROUBLE_MESIN_4 + $stop_TROUBLE_MESIN_5 + $stop_TROUBLE_MESIN_6 + $stop_TROUBLE_MESIN_7 + $stop_TROUBLE_MESIN_8 + $stop_TROUBLE_MESIN_9 + $stop_TROUBLE_MESIN_10 + $stop_TROUBLE_MESIN_11 + $stop_TROUBLE_MESIN_12
        + $stop_TROUBLE_MESIN_13 + $stop_TROUBLE_MESIN_14 + $stop_TROUBLE_MESIN_15 + $stop_TROUBLE_MESIN_16 + $stop_TROUBLE_MESIN_17 + $stop_TROUBLE_MESIN_18 + $stop_TROUBLE_MESIN_19 + $stop_TROUBLE_MESIN_20 + $stop_TROUBLE_MESIN_21 + $stop_TROUBLE_MESIN_22 + $stop_TROUBLE_MESIN_23 + $stop_TROUBLE_MESIN_24;
        $sheet->setCellValueByColumnAndRow($col + 9, 54, $total_trouble_mesin);
        $sheet->mergeCellsByColumnAndRow($col + 9, 54, $col + 9, 55);
        
        
        // Kategori: TROUBLE JIG - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 10, $row, $col + 10, $row + 1);
        }
        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        $sheet->setCellValueByColumnAndRow($col + 10, 6, $stop_TROUBLE_JIG_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 10, 8, $stop_TROUBLE_JIG_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 10, 10, $stop_TROUBLE_JIG_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 10, 12, $stop_TROUBLE_JIG_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 10, 14, $stop_TROUBLE_JIG_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 10, 16, $stop_TROUBLE_JIG_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 10, 18, $stop_TROUBLE_JIG_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 10, 20, $stop_TROUBLE_JIG_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 10, 22, $stop_TROUBLE_JIG_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 10, 24, $stop_TROUBLE_JIG_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 10, 26, $stop_TROUBLE_JIG_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 10, 28, $stop_TROUBLE_JIG_12); // Baris 28
        $sheet->setCellValueByColumnAndRow($col + 10, 30, $stop_TROUBLE_JIG_13); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 10, 32, $stop_TROUBLE_JIG_14); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 10, 34, $stop_TROUBLE_JIG_15); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 10, 36, $stop_TROUBLE_JIG_16); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 10, 38, $stop_TROUBLE_JIG_17); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 10, 40, $stop_TROUBLE_JIG_18); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 10, 42, $stop_TROUBLE_JIG_19); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 10, 44, $stop_TROUBLE_JIG_20); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 10, 46, $stop_TROUBLE_JIG_21); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 10, 48, $stop_TROUBLE_JIG_22); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 10, 50, $stop_TROUBLE_JIG_23); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 10, 52, $stop_TROUBLE_JIG_24); // Baris 28
        $total_trouble_jig = $stop_TROUBLE_JIG_1 + $stop_TROUBLE_JIG_2 + $stop_TROUBLE_JIG_3 + $stop_TROUBLE_JIG_4 + $stop_TROUBLE_JIG_5 + $stop_TROUBLE_JIG_6 + $stop_TROUBLE_JIG_7 + $stop_TROUBLE_JIG_8 + $stop_TROUBLE_JIG_9 + $stop_TROUBLE_JIG_10 + $stop_TROUBLE_JIG_11 + $stop_TROUBLE_JIG_12
        + $stop_TROUBLE_JIG_13 + $stop_TROUBLE_JIG_14 + $stop_TROUBLE_JIG_15 + $stop_TROUBLE_JIG_16 + $stop_TROUBLE_JIG_17 + $stop_TROUBLE_JIG_18 + $stop_TROUBLE_JIG_19 + $stop_TROUBLE_JIG_20 + $stop_TROUBLE_JIG_21 + $stop_TROUBLE_JIG_22 + $stop_TROUBLE_JIG_23 + $stop_TROUBLE_JIG_24;
        $sheet->setCellValueByColumnAndRow($col + 10, 54, $total_trouble_jig);
        $sheet->mergeCellsByColumnAndRow($col + 10, 54, $col + 10, 55);
        
        // Kategori: QUALITY PROBLEM - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 11, $row, $col + 11, $row + 1);
        }
        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        $sheet->setCellValueByColumnAndRow($col + 11, 6, $stop_QUALITY_PROBLEM_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 11, 8, $stop_QUALITY_PROBLEM_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 11, 10, $stop_QUALITY_PROBLEM_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 11, 12, $stop_QUALITY_PROBLEM_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 11, 14, $stop_QUALITY_PROBLEM_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 11, 16, $stop_QUALITY_PROBLEM_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 11, 18, $stop_QUALITY_PROBLEM_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 11, 20, $stop_QUALITY_PROBLEM_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 11, 22, $stop_QUALITY_PROBLEM_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 11, 24, $stop_QUALITY_PROBLEM_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 11, 26, $stop_QUALITY_PROBLEM_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 11, 28, $stop_QUALITY_PROBLEM_12); // Baris 28
        $sheet->setCellValueByColumnAndRow($col + 11, 30, $stop_QUALITY_PROBLEM_13); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 11, 32, $stop_QUALITY_PROBLEM_14); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 11, 34, $stop_QUALITY_PROBLEM_15); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 11, 36, $stop_QUALITY_PROBLEM_16); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 11, 38, $stop_QUALITY_PROBLEM_17); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 11, 40, $stop_QUALITY_PROBLEM_18); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 11, 42, $stop_QUALITY_PROBLEM_19); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 11, 44, $stop_QUALITY_PROBLEM_20); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 11, 46, $stop_QUALITY_PROBLEM_21); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 11, 48, $stop_QUALITY_PROBLEM_22); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 11, 50, $stop_QUALITY_PROBLEM_23); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 11, 52, $stop_QUALITY_PROBLEM_24); // Baris 28
        $total_quality_problem = $stop_QUALITY_PROBLEM_1 + $stop_QUALITY_PROBLEM_2 + $stop_QUALITY_PROBLEM_3 + $stop_QUALITY_PROBLEM_4 + $stop_QUALITY_PROBLEM_5 + $stop_QUALITY_PROBLEM_6 + $stop_QUALITY_PROBLEM_7 + $stop_QUALITY_PROBLEM_8 + $stop_QUALITY_PROBLEM_9 + $stop_QUALITY_PROBLEM_10 + $stop_QUALITY_PROBLEM_11 + $stop_QUALITY_PROBLEM_12
        + $stop_QUALITY_PROBLEM_13 + $stop_QUALITY_PROBLEM_14 + $stop_QUALITY_PROBLEM_15 + $stop_QUALITY_PROBLEM_16 + $stop_QUALITY_PROBLEM_17 + $stop_QUALITY_PROBLEM_18 + $stop_QUALITY_PROBLEM_19 + $stop_QUALITY_PROBLEM_20 + $stop_QUALITY_PROBLEM_21 + $stop_QUALITY_PROBLEM_22 + $stop_QUALITY_PROBLEM_23 + $stop_QUALITY_PROBLEM_24;
        $sheet->setCellValueByColumnAndRow($col + 11, 54, $total_quality_problem);
        $sheet->mergeCellsByColumnAndRow($col + 11, 54, $col + 11, 55);
        
        // Kategori: TRIAL ENG - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 12, $row, $col + 12, $row + 1);
        }
        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        $sheet->setCellValueByColumnAndRow($col + 12, 6, $stop_TRIAL_ENG_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 12, 8, $stop_TRIAL_ENG_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 12, 10, $stop_TRIAL_ENG_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 12, 12, $stop_TRIAL_ENG_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 12, 14, $stop_TRIAL_ENG_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 12, 16, $stop_TRIAL_ENG_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 12, 18, $stop_TRIAL_ENG_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 12, 20, $stop_TRIAL_ENG_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 12, 22, $stop_TRIAL_ENG_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 12, 24, $stop_TRIAL_ENG_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 12, 26, $stop_TRIAL_ENG_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 12, 28, $stop_TRIAL_ENG_12); // Baris 28
        $sheet->setCellValueByColumnAndRow($col + 12, 30, $stop_TRIAL_ENG_13); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 12, 32, $stop_TRIAL_ENG_14); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 12, 34, $stop_TRIAL_ENG_15); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 12, 36, $stop_TRIAL_ENG_16); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 12, 38, $stop_TRIAL_ENG_17); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 12, 40, $stop_TRIAL_ENG_18); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 12, 42, $stop_TRIAL_ENG_19); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 12, 44, $stop_TRIAL_ENG_20); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 12, 46, $stop_TRIAL_ENG_21); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 12, 48, $stop_TRIAL_ENG_22); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 12, 50, $stop_TRIAL_ENG_23); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 12, 52, $stop_TRIAL_ENG_24); // Baris 28
        $total_trial_eng = $stop_TRIAL_ENG_1 + $stop_TRIAL_ENG_2 + $stop_TRIAL_ENG_3 + $stop_TRIAL_ENG_4 + $stop_TRIAL_ENG_5 + $stop_TRIAL_ENG_6 + $stop_TRIAL_ENG_7 + $stop_TRIAL_ENG_8 + $stop_TRIAL_ENG_9 + $stop_TRIAL_ENG_10 + $stop_TRIAL_ENG_11 + $stop_TRIAL_ENG_12
        + $stop_TRIAL_ENG_13 + $stop_TRIAL_ENG_14 + $stop_TRIAL_ENG_15 + $stop_TRIAL_ENG_16 + $stop_TRIAL_ENG_17 + $stop_TRIAL_ENG_18 + $stop_TRIAL_ENG_19 + $stop_TRIAL_ENG_20 + $stop_TRIAL_ENG_21 + $stop_TRIAL_ENG_22 + $stop_TRIAL_ENG_23 + $stop_TRIAL_ENG_24;
        $sheet->setCellValueByColumnAndRow($col + 12, 54, $total_trial_eng);
        $sheet->mergeCellsByColumnAndRow($col + 12, 54, $col + 12, 55);
        
        // Kategori: IMPROVE - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 13, $row, $col + 13, $row + 1);
        }
        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        $sheet->setCellValueByColumnAndRow($col + 13, 6, $stop_IMPROVE_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 13, 8, $stop_IMPROVE_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 13, 10, $stop_IMPROVE_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 13, 12, $stop_IMPROVE_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 13, 14, $stop_IMPROVE_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 13, 16, $stop_IMPROVE_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 13, 18, $stop_IMPROVE_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 13, 20, $stop_IMPROVE_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 13, 22, $stop_IMPROVE_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 13, 24, $stop_IMPROVE_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 13, 26, $stop_IMPROVE_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 13, 28, $stop_IMPROVE_12); // Baris 28
        $sheet->setCellValueByColumnAndRow($col + 13, 30, $stop_IMPROVE_13); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 13, 32, $stop_IMPROVE_14); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 13, 34, $stop_IMPROVE_15); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 13, 36, $stop_IMPROVE_16); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 13, 38, $stop_IMPROVE_17); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 13, 40, $stop_IMPROVE_18); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 13, 42, $stop_IMPROVE_19); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 13, 44, $stop_IMPROVE_20); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 13, 46, $stop_IMPROVE_21); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 13, 48, $stop_IMPROVE_22); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 13, 50, $stop_IMPROVE_23); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 13, 52, $stop_IMPROVE_24); // Baris 28
        $total_improve = $stop_IMPROVE_1 + $stop_IMPROVE_2 + $stop_IMPROVE_3 + $stop_IMPROVE_4 + $stop_IMPROVE_5 + $stop_IMPROVE_6 + $stop_IMPROVE_7 + $stop_IMPROVE_8 + $stop_IMPROVE_9 + $stop_IMPROVE_10 + $stop_IMPROVE_11 + $stop_IMPROVE_12
        + $stop_IMPROVE_13 + $stop_IMPROVE_14 + $stop_IMPROVE_15 + $stop_IMPROVE_16 + $stop_IMPROVE_17 + $stop_IMPROVE_18 + $stop_IMPROVE_19 + $stop_IMPROVE_20 + $stop_IMPROVE_21 + $stop_IMPROVE_22 + $stop_IMPROVE_23 + $stop_IMPROVE_24;
        $sheet->setCellValueByColumnAndRow($col + 13, 54, $total_improve);
        $sheet->mergeCellsByColumnAndRow($col + 13, 54, $col + 13, 55);
        
        // Kategori: OTHER - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 14, $row, $col + 14, $row + 1);
        }
        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        $sheet->setCellValueByColumnAndRow($col + 14, 6, $stop_OTHER_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 14, 8, $stop_OTHER_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 14, 10, $stop_OTHER_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 14, 12, $stop_OTHER_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 14, 14, $stop_OTHER_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 14, 16, $stop_OTHER_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 14, 18, $stop_OTHER_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 14, 20, $stop_OTHER_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 14, 22, $stop_OTHER_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 14, 24, $stop_OTHER_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 14, 26, $stop_OTHER_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 14, 28, $stop_OTHER_12); // Baris 28
        $sheet->setCellValueByColumnAndRow($col + 14, 30, $stop_OTHER_13); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 14, 32, $stop_OTHER_14); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 14, 34, $stop_OTHER_15); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 14, 36, $stop_OTHER_16); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 14, 38, $stop_OTHER_17); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 14, 40, $stop_OTHER_18); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 14, 42, $stop_OTHER_19); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 14, 44, $stop_OTHER_20); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 14, 46, $stop_OTHER_21); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 14, 48, $stop_OTHER_22); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 14, 50, $stop_OTHER_23); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 14, 52, $stop_OTHER_24); // Baris 28
        $total_other = $stop_OTHER_1 + $stop_OTHER_2 + $stop_OTHER_3 + $stop_OTHER_4 + $stop_OTHER_5 + $stop_OTHER_6 + $stop_OTHER_7 + $stop_OTHER_8 + $stop_OTHER_9 + $stop_OTHER_10 + $stop_OTHER_11 + $stop_OTHER_12
        + $stop_OTHER_13 + $stop_OTHER_14 + $stop_OTHER_15 + $stop_OTHER_16 + $stop_OTHER_17 + $stop_OTHER_18 + $stop_OTHER_19 + $stop_OTHER_20 + $stop_OTHER_21 + $stop_OTHER_22 + $stop_OTHER_23 + $stop_OTHER_24;
        $sheet->setCellValueByColumnAndRow($col + 14, 54, $total_other);
        $sheet->mergeCellsByColumnAndRow($col + 14, 54, $col + 14, 55);
        
        // Kategori: STOP TERENCANA - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 15, $row, $col + 15, $row + 1);
        }
        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        $sheet->setCellValueByColumnAndRow($col + 15, 6, $stop_STOP_TERENCANA_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 15, 8, $stop_STOP_TERENCANA_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 15, 10, $stop_STOP_TERENCANA_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 15, 12, $stop_STOP_TERENCANA_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 15, 14, $stop_STOP_TERENCANA_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 15, 16, $stop_STOP_TERENCANA_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 15, 18, $stop_STOP_TERENCANA_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 15, 20, $stop_STOP_TERENCANA_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 15, 22, $stop_STOP_TERENCANA_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 15, 24, $stop_STOP_TERENCANA_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 15, 26, $stop_STOP_TERENCANA_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 15, 28, $stop_STOP_TERENCANA_12); // Baris 28
        $sheet->setCellValueByColumnAndRow($col + 15, 30, $stop_STOP_TERENCANA_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 15, 32, $stop_STOP_TERENCANA_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 15, 34, $stop_STOP_TERENCANA_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 15, 36, $stop_STOP_TERENCANA_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 15, 38, $stop_STOP_TERENCANA_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 15, 40, $stop_STOP_TERENCANA_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 15, 42, $stop_STOP_TERENCANA_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 15, 44, $stop_STOP_TERENCANA_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 15, 46, $stop_STOP_TERENCANA_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 15, 48, $stop_STOP_TERENCANA_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 15, 50, $stop_STOP_TERENCANA_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 15, 52, $stop_STOP_TERENCANA_12); // Baris 28
        $total_stop_terencana = $stop_STOP_TERENCANA_1 + $stop_STOP_TERENCANA_2 + $stop_STOP_TERENCANA_3 + $stop_STOP_TERENCANA_4 + $stop_STOP_TERENCANA_5 + $stop_STOP_TERENCANA_6 + $stop_STOP_TERENCANA_7 + $stop_STOP_TERENCANA_8 + $stop_STOP_TERENCANA_9 + $stop_STOP_TERENCANA_10 + $stop_STOP_TERENCANA_11 + $stop_STOP_TERENCANA_12
        + $stop_STOP_TERENCANA_13 + $stop_STOP_TERENCANA_14 + $stop_STOP_TERENCANA_15 + $stop_STOP_TERENCANA_16 + $stop_STOP_TERENCANA_17 + $stop_STOP_TERENCANA_18 + $stop_STOP_TERENCANA_19 + $stop_STOP_TERENCANA_20 + $stop_STOP_TERENCANA_21 + $stop_STOP_TERENCANA_22 + $stop_STOP_TERENCANA_23 + $stop_STOP_TERENCANA_24;
        $sheet->setCellValueByColumnAndRow($col + 15, 54, $total_stop_terencana);
        $sheet->mergeCellsByColumnAndRow($col + 15, 54, $col + 15, 55);

        // Kategori: TOTAL - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 16, $row, $col + 16, $row + 1);
        }
        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        $sheet->setCellValueByColumnAndRow($col + 16, 6, $total_stop_1); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 16, 8, $total_stop_2); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 16, 10, $total_stop_3); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 16, 12, $total_stop_4); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 16, 14, $total_stop_5); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 16, 16, $total_stop_6); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 16, 18, $total_stop_7); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 16, 20, $total_stop_8); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 16, 22, $total_stop_9); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 16, 24, $total_stop_10); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 16, 26, $total_stop_11); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 16, 28, $total_stop_12); // Baris 28
        $sheet->setCellValueByColumnAndRow($col + 16, 30, $total_stop_13); // Baris 6
        $sheet->setCellValueByColumnAndRow($col + 16, 32, $total_stop_14); // Baris 8
        $sheet->setCellValueByColumnAndRow($col + 16, 34, $total_stop_15); // Baris 10
        $sheet->setCellValueByColumnAndRow($col + 16, 36, $total_stop_16); // Baris 12
        $sheet->setCellValueByColumnAndRow($col + 16, 38, $total_stop_17); // Baris 14
        $sheet->setCellValueByColumnAndRow($col + 16, 40, $total_stop_18); // Baris 16
        $sheet->setCellValueByColumnAndRow($col + 16, 42, $total_stop_19); // Baris 18
        $sheet->setCellValueByColumnAndRow($col + 16, 44, $total_stop_20); // Baris 20
        $sheet->setCellValueByColumnAndRow($col + 16, 46, $total_stop_21); // Baris 22
        $sheet->setCellValueByColumnAndRow($col + 16, 48, $total_stop_22); // Baris 24
        $sheet->setCellValueByColumnAndRow($col + 16, 50, $total_stop_23); // Baris 26
        $sheet->setCellValueByColumnAndRow($col + 16, 52, $total_stop_24); // Baris 28
        $total_all_stop = $total_stop_1 + $total_stop_2 + $total_stop_3 + $total_stop_4 + $total_stop_5 + $total_stop_6 + $total_stop_7 + $total_stop_8 + $total_stop_9 + $total_stop_10 + $total_stop_11 + $total_stop_12
        + $total_stop_13 + $total_stop_14 + $total_stop_15 + $total_stop_16 + $total_stop_17 + $total_stop_18 + $total_stop_19 + $total_stop_20 + $total_stop_21 + $total_stop_22 + $total_stop_23 + $total_stop_24;
        $sheet->setCellValueByColumnAndRow($col + 16, 54, $total_all_stop);
        $sheet->mergeCellsByColumnAndRow($col + 16, 54, $col + 16, 55);

        // Hitung avg cctime
        $total_cctime_sum = 0;
        $product_count = count($listMara1);
        foreach ($listMara1 as $row) {
          $total_cctime_sum += $row['cctime'] ?? 0;
        }
        $avg_cctime = $product_count > 0 ? $total_cctime_sum / $product_count : 0;

        // Inisialisasi array untuk efisiensi
        $eff = [];
        $total_stops_per_interval = [];
        $total_briefing_per_interval = [];
        $total_5s_per_interval = [];

        // Akumulasi total stop dari semua produk untuk setiap interval
        for ($i = 1; $i <= 24; $i++) {
            $total_stops_per_interval[$i] = 0;
            $total_briefing_per_interval[$i] = 0;
            $total_5s_per_interval[$i] = 0;
        }

        foreach ($listMara1 as $row) {
            for ($i = 1; $i <= 24; $i++) {
                $total_stops_per_interval[$i] += ${'total_stop_' . $i};
                $total_briefing_per_interval[$i] += ${'stop_BRIEFING_' . $i};
                $total_5s_per_interval[$i] += ${'stop_5S_' . $i};
            }
        }

        for ($i = 1; $i <= 24; $i++) {
            $total_ok_interval = ${'total_OK' . $i};
            $total_intv_interval = ${'total_intv' . $i};
            $total_stop_interval = $total_stops_per_interval[$i];
            $stop_briefing_interval = $total_briefing_per_interval[$i];
            $stop_5s_interval = $total_5s_per_interval[$i];

            $numerator = (($total_ok_interval * $avg_cctime) / 60);
            $denominator = ($total_intv_interval + ($total_stop_interval - $stop_briefing_interval - $stop_5s_interval));

            if ($denominator != 0) {
                $eff[$i] = ($numerator / $denominator) * 100;
            } else {
                $eff[$i] = 0;
            }
        }

        // Kategori: EFF - Menggabungkan sel per 2 baris
        for ($row = 6; $row <= 52; $row += 2) {
            $sheet->mergeCellsByColumnAndRow($col + 17, $row, $col + 17, $row + 1);
        }
        // Menulis data hanya di sel awal dari area yang digabungkan (baris genap)
        for ($i = 1; $i <= 24; $i++) {
            $sheet->setCellValueByColumnAndRow($col + 17, 4 + ($i * 2), number_format($eff[$i], 1) . '%');
        }
        
        // Hitung Total EFF
        $total_eff_numerator = (($total_allOK * $avg_cctime) / 60);
        $total_eff_denominator = ($total_allIntv + ($total_all_stop - $total_briefing - $total_5s));
        
        $total_eff = 0;
        if ($total_eff_denominator != 0) {
            $total_eff = ($total_eff_numerator / $total_eff_denominator) * 100;
        }
        
        // Menulis Total EFF di baris 30
        $sheet->setCellValueByColumnAndRow($col + 17, 54, number_format($total_eff, 1) . '%');
        $sheet->mergeCellsByColumnAndRow($col + 17, 54, $col + 17, 55);

        $col = $col+2;
        foreach ($lossArr as $loss) {
          $sheet->mergeCellsByColumnAndRow($col,2, $col, 5);
          $sheet->setCellValueByColumnAndRow($col, 2, $loss);
          // Ambil style dari kolom dan baris tersebut
          $style = $sheet->getStyleByColumnAndRow($col, 2)->getAlignment();
          $style->setTextRotation(90);
          $style->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
          $style->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
          $style->setWrapText(true);

          $col++;
        }

        for ($i = 1;$i < $col;$i++) {
          $sheet->getStyleByColumnAndRow(1,2,$col - 1,5)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
          $sheet->getStyleByColumnAndRow(1,2,$col - 1,5)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
          $sheet->getStyleByColumnAndRow(1,2,$col - 1,5)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        }

        $row1 = 6;
        for ($i = 0; $i < count($shift1Arr); $i++) {
          $sheet->mergeCells('A'.$row1.':C'.$row1);
          $sheet->getRowDimension($row1)->setRowHeight(30);
          $sheet->setCellValue('A' . $row1, $shift1Arr[$i]["hour"] );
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
          $sheet->getStyle('A' . $row3)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
          $sheet->getStyle('A' . $row3)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
          $sheet->getStyle('A' . $row3)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
          $row3++;
        }
        $sheet->mergeCells('A' . $row3 . ':C' . $row3 + 1);
        $sheet->setCellValue('A' . $row3, 'TOTAL');
        $sheet->getStyle('A' . $row3)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row3)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A' . $row3)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A' . $row3)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $row3++;

        $row4 = 6;
        for ($i = 0; $i < (count($shift3Arr) + count($shift2Arr) + count($shift1Arr)); $i++) {
          if ($row4 <= ((count($shift3Arr) + count($shift2Arr) + count($shift1Arr)) + 6)) {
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

        // Hitung kolom terakhir dan ubah ke huruf Excel
        $lastColLetter = Coordinate::stringFromColumnIndex($col - 1); // kolom terakhir
        $sheet->mergeCells("A1:{$lastColLetter}1");
        $sheet->getStyle("A2:{$lastColLetter}55")->applyFromArray($styleArray);
        // $sheet->getStyle("A2:AS50")->applyFromArray($styleArray);
        for ($row = 2; $row <= 55; $row++) {
          $sheet->getRowDimension($row)->setRowHeight(15);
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

    if (isset($_GET["printTotal"])) {
      $line_id = $_GET["line_id"];
      $date = $_GET["prd_dt"];

      $listMara1 = $class->getListMatnrPrdTotal($date_from, $date_to, $line_id, $formatted_prddt, $backno);

      require_once 'vendor/autoload.php';
      $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();

      try {
          // Merge untuk header
          $sheet->mergeCells('A1:F1'); // LINE ID
          $sheet->mergeCells('A2:A4'); // NO
          $sheet->mergeCells('B2:B4'); // PART NO
          $sheet->mergeCells('C2:C4'); // BACK NO
          $sheet->mergeCells('D2:D4'); // CT
          $sheet->mergeCells('E2:F2'); // TOTAL
          $sheet->mergeCells('E3:E4'); // QTY
          $sheet->mergeCells('F3:F4'); // TIME

          // Set header
          $sheet->setCellValue('A1', $line_id);
          $sheet->getStyle('A1')->applyFromArray([
          'fill' => [
              'fillType' => Fill::FILL_SOLID,
              'startColor' => [
                  'rgb' => '375623',
              ],
          ],
          'font' => [
              'color' => ['rgb' => 'FFFFFF'],
              'bold' => true,
              'size' => 14,
          ],
        ]);
          $sheet->setCellValue('A2', 'No.');
          $sheet->setCellValue('B2', 'Part No.');
          $sheet->setCellValue('C2', 'BACK NO.');
          $sheet->setCellValue('D2', 'CT');
          $sheet->setCellValue('E2', 'TOTAL');
          $sheet->setCellValue('E3', 'QTY');
          $sheet->setCellValue('F3', 'TIME');

          // Style center untuk header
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
          $sheet->getStyle('A2:F4')->applyFromArray($styleArray);

          // Data mulai dari baris ke-4
          $rowIndex = 5;
          $totalQty = 0;
          $totalTime = 0;
          $no = 1;
          foreach ($listMara1 as $row) {
              $sheet->setCellValue("A$rowIndex", $no++);
              $sheet->setCellValue("B$rowIndex", "");
              $sheet->setCellValue("C$rowIndex", $row['backno']);
              $sheet->setCellValue("D$rowIndex", $row['cctime']);
              $sheet->setCellValue("E$rowIndex", $row['qty']);
              $sheet->setCellValue("F$rowIndex", floor($row['intv']));
              $rowIndex++;
              $totalQty+= $row['qty'];
              $totalTime+= floor($row['intv']);
          }

          // Setelah looping $listMara1 selesai
          $sheet->mergeCells("A{$rowIndex}:F{$rowIndex}");
          $rowIndex += 1; // Jeda 1 baris

          // AKTUAL PRODUKSI/JAM
          $sheet->mergeCells("A{$rowIndex}:D{$rowIndex}");
          $sheet->setCellValue("A{$rowIndex}", 'AKTUAL PRODUKSI/JAM');
          $sheet->getStyle("A{$rowIndex}:F{$rowIndex}")->applyFromArray([
              'fill' => [
                  'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                  'startColor' => ['rgb' => 'E2EFDA'],
              ],
          ]);

          $sheet->setCellValue("E{$rowIndex}", $totalQty);
          $sheet->setCellValue("F{$rowIndex}", $totalTime);
          $rowIndex++;
          
          // TOTAL MP
          $sheet->mergeCells("A{$rowIndex}:D{$rowIndex}");
          $sheet->setCellValue("A{$rowIndex}", 'TOTAL MP');
          $sheet->getStyle("A{$rowIndex}:F{$rowIndex}")->applyFromArray([
              'fill' => [
                  'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                  'startColor' => ['rgb' => 'E2EFDA'],
              ],
          ]);
          $sheet->mergeCells("E{$rowIndex}:F{$rowIndex}");
          $sheet->setCellValue("E{$rowIndex}", 0);
          $rowIndex++;

          // NG PART
          $sheet->mergeCells("A{$rowIndex}:D{$rowIndex}");
          $sheet->setCellValue("A{$rowIndex}", 'NG PART');
          $sheet->getStyle("A{$rowIndex}:F{$rowIndex}")->applyFromArray([
              'fill' => [
                  'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                  'startColor' => ['rgb' => 'E2EFDA'],
              ],
          ]);
          $sheet->mergeCells("E{$rowIndex}:F{$rowIndex}");
          $sheet->setCellValue("E{$rowIndex}", 0);
          $rowIndex++;


          // LINE STOP HEADER
          $sheet->mergeCells("A{$rowIndex}:A" . ($rowIndex + 13));
          $sheet->setCellValue("A{$rowIndex}", 'LINE STOP');
          $sheet->getStyle("A{$rowIndex}")->getAlignment()->setTextRotation(90);
          $sheet->getStyle("A{$rowIndex}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
          $sheet->getStyle("A{$rowIndex}")->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

          // Line Stop Items
          $lineStops = [
              'BRIEFING', 'CHECK MESIN', '5S', 'DANDORY', 'CHECK QA',
              'NO. MATERIAL', 'NO. KANBAN', 'TROUBLE MESIN', 'TROUBLE JIG',
              'QUALITY PROBLEM', 'TRIAL ENG/TS (SET UP)', 'IMPROVE', 'OTHER'
          ];

          $startLineStopRow = $rowIndex;
          foreach ($lineStops as $item) {
              $sheet->mergeCells("B{$rowIndex}:D{$rowIndex}");
              $sheet->mergeCells("E{$rowIndex}:F{$rowIndex}");
              $sheet->setCellValue("B{$rowIndex}", $item);
              $sheet->setCellValue("E{$rowIndex}", 0); // Set 0 atau isi jika ada data
              $rowIndex++;
          }

          // TOTAL LINE STOP
          $sheet->mergeCells("B{$rowIndex}:D{$rowIndex}");
          $sheet->setCellValue("B{$rowIndex}", 'TOTAL');
          $sheet->mergeCells("E{$rowIndex}:F{$rowIndex}");
          $sheet->setCellValue("E{$rowIndex}", 0);
          $rowIndex++;

          // TOTAL WH
          $sheet->mergeCells("A{$rowIndex}:D{$rowIndex}");
          $sheet->setCellValue("A{$rowIndex}", 'TOTAL WH');
          $sheet->mergeCells("E{$rowIndex}:F{$rowIndex}");
          $sheet->setCellValue("E{$rowIndex}", 0);

          // Styling (opsional)
          $sheet->getStyle("A{$startLineStopRow}:F{$rowIndex}")->applyFromArray($styleArray);


          // Apply border and alignment to all data rows
          $sheet->getStyle("A4:F" . ($rowIndex - 1))->applyFromArray($styleArray);

          header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
          header("Content-Disposition: attachment; filename=\"daily_production_total_{$line_id}_{$date}.xlsx\"");
          header('Cache-Control: max-age=0');
          ob_end_clean();
          $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
          $writer->save('php://output');
          die();
      } catch (\Throwable $th) {
          header("Location: ?action=" . $action . "&error=" . $th->getMessage());
      }
  }

    $data["list"] = $class->getListSum($date_from, $date_to, $line_id);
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