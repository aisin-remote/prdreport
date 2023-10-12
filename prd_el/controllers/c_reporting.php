<?php
if ($action == "daily_production") {
  $template["group"] = "Report";
  $template["menu"] = "Daily Production";
  $template["submenu"] = "View Summary";
  $data["list"];
  $class = new Reporting();
  $param = new Param();
  $class2 = new Production();
  $member = new Member();
  $dies = new Dies();
  $stop = new Stop();
  $material = new Material();

  $date_from = date('Ymd');
  if (!empty($_GET["date_from"])) {
    $date_from = $_GET["date_from"];
  }

  $date_to = date('Ymd');
  if (!empty($_GET["date_to"])) {
    $date_to = $_GET["date_to"];
  }

  if (isset($_GET["print"])) {
    $line_id = $_GET["id"];
    $prd_dt = $_GET["id2"];
    $shift = $_GET["id3"];

    $data_header = $class2->getHeaderById($line_id, $prd_dt, $shift);
    $data["list"] = $class->getList2($line_id, $prd_dt, $shift);
    $data2["list"] = $class->getList3($line_id, $prd_dt, $shift);
    $data3["list"] = $class->getPrdTime($line_id, $prd_dt, $shift);
    $mats_list = $class->getMatsExcel($line_id, $prd_dt, $shift);

    require_once 'vendor/autoload.php';
    $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();

    $spreadsheet->getActiveSheet()->mergeCells('A1:AO1');
    $spreadsheet->getActiveSheet()->mergeCells('A2:AO2');
    $spreadsheet->getActiveSheet()->mergeCells('B4:C6');
    $spreadsheet->getActiveSheet()->mergeCells('D4:E6');
    $spreadsheet->getActiveSheet()->mergeCells('F4:F6');
    $spreadsheet->getActiveSheet()->mergeCells('G4:G6');
    $spreadsheet->getActiveSheet()->mergeCells('H4:I6');
    $spreadsheet->getActiveSheet()->mergeCells('J4:J6');
    $spreadsheet->getActiveSheet()->mergeCells('J4:J6');
    $spreadsheet->getActiveSheet()->mergeCells('K4:K6');
    $spreadsheet->getActiveSheet()->mergeCells('L4:L6');
    $spreadsheet->getActiveSheet()->mergeCells('M4:M6');
    $spreadsheet->getActiveSheet()->mergeCells('M4:M6');
    $spreadsheet->getActiveSheet()->mergeCells('N4:Q4');
    $spreadsheet->getActiveSheet()->mergeCells('N5:N6');
    $spreadsheet->getActiveSheet()->mergeCells('N5:N6');
    $spreadsheet->getActiveSheet()->mergeCells('O5:Q5');
    $spreadsheet->getActiveSheet()->mergeCells('R4:R6');
    $spreadsheet->getActiveSheet()->mergeCells('S4:S6');
    $spreadsheet->getActiveSheet()->mergeCells('T4:T6');
    $spreadsheet->getActiveSheet()->mergeCells('U4:AB6');
    $spreadsheet->getActiveSheet()->mergeCells('AC4:AC6');
    $spreadsheet->getActiveSheet()->mergeCells('AD4:AJ6');
    $spreadsheet->getActiveSheet()->mergeCells('AK4:AK6');
    $spreadsheet->getActiveSheet()->mergeCells('AL4:AL6');
    $spreadsheet->getActiveSheet()->mergeCells('AM4:AM6');
    $spreadsheet->getActiveSheet()->mergeCells('AN4:AN6');
    $spreadsheet->getActiveSheet()->mergeCells('AO4:AO6');

    // Column
    $spreadsheet->getActiveSheet()->setCellValue('A1', "DAILY PRODUCTION REPORT");
    $spreadsheet->getActiveSheet()->setCellValue('A2', date_format(new DateTime($prd_dt), 'd-m-Y'));
    $spreadsheet->getActiveSheet()->setCellValue('B4', "NO BOARD");
    $spreadsheet->getActiveSheet()->setCellValue('D4', "MODEL");
    $spreadsheet->getActiveSheet()->setCellValue('F4', "JML\r BOARD");
    $spreadsheet->getActiveSheet()->setCellValue('G4', "CYCLE\r TIME");
    $spreadsheet->getActiveSheet()->setCellValue('H4', "TIME");
    $spreadsheet->getActiveSheet()->setCellValue('J4', "PROD\r TIME");
    $spreadsheet->getActiveSheet()->setCellValue('K4', "NETT\r TIME");
    $spreadsheet->getActiveSheet()->setCellValue('L4', "TARGET");
    $spreadsheet->getActiveSheet()->setCellValue('M4', "ACTUAL");
    $spreadsheet->getActiveSheet()->setCellValue('N4', "NG QUANTITY");
    $spreadsheet->getActiveSheet()->setCellValue('N5', "PROCESS");
    $spreadsheet->getActiveSheet()->setCellValue('O5', "IVS");
    $spreadsheet->getActiveSheet()->setCellValue('O6', "MISSJUDGE");
    $spreadsheet->getActiveSheet()->setCellValue('P6', "REPAIR");
    $spreadsheet->getActiveSheet()->setCellValue('Q6', "NG");
    $spreadsheet->getActiveSheet()->setCellValue('R4', "MISS\r JUDGE");
    $spreadsheet->getActiveSheet()->setCellValue('S4', "EFF\r PER\r JAM");
    $spreadsheet->getActiveSheet()->setCellValue('T4', "JUDGE");
    $spreadsheet->getActiveSheet()->setCellValue('U4', "ABNORMAL CONTENT");
    $spreadsheet->getActiveSheet()->setCellValue('AC4', "STOP\rDURATION");
    $spreadsheet->getActiveSheet()->setCellValue('AD4', "COUNTERMEASURES");
    $spreadsheet->getActiveSheet()->setCellValue('AK4', "PIC");
    $spreadsheet->getActiveSheet()->setCellValue('AL4', "JUDGE");
    $spreadsheet->getActiveSheet()->setCellValue('AM4', "JP SIGN");
    $spreadsheet->getActiveSheet()->setCellValue('AN4', "LDR SIGN");
    $spreadsheet->getActiveSheet()->setCellValue('AO4', "SPV SIGN");

    // List Data
    $i = 7;
    $stop = array();
    $stop_p = array();
    $prdtime = array();
    foreach ($data["list"] as $head) {
      $spreadsheet->getActiveSheet()->mergeCells('B' . $i . ':C' . $i);
      $spreadsheet->getActiveSheet()->mergeCells('D' . $i . ':E' . $i);
      $spreadsheet->getActiveSheet()->mergeCells('H' . $i . ':I' . $i);
      $spreadsheet->getActiveSheet()->mergeCells('AD' . $i . ':AJ' . $i);

      if (!empty($head["backno"])) {
        $backno = " (" . $head["backno"] . ")";
      } else {
        $backno = "";
      }

      $prdtime[] = $head["prd_time"];

      $spreadsheet->getActiveSheet()->setCellValue('B' . $i, $head["noboard"]);
      $spreadsheet->getActiveSheet()->setCellValue('D' . $i, $head["matnr"] . $backno);
      $spreadsheet->getActiveSheet()->setCellValue('G' . $i, $head["cctime"]);
      $spreadsheet->getActiveSheet()->setCellValue('H' . $i, $head["time_start"] . " - " . $head["time_end"]);
      $spreadsheet->getActiveSheet()->setCellValue('J' . $i, $head["prdtime"]);
      $spreadsheet->getActiveSheet()->setCellValue('K' . $i, $head["prd_time"]);
      $spreadsheet->getActiveSheet()->setCellValue('L' . $i, $head["pln_qty"]);
      $spreadsheet->getActiveSheet()->setCellValue('M' . $i, $head["prd_qty"]);
      $spreadsheet->getActiveSheet()->setCellValue('N' . $i, $head["tot_ng"]);
      $spreadsheet->getActiveSheet()->setCellValue('Q' . $i, $head["tot_ng"]);
      $spreadsheet->getActiveSheet()->setCellValue('S' . $i, $head["eff"] . " %");
      $spreadsheet->getActiveSheet()->setCellValue('AM' . $i, $head["apr_by"]);
      // $seq1 = $i + 100;
      $data_stop = $class2->getStopList($line_id, $prd_dt, $shift, $head["prd_seq"]);
      $stop_exe = $class2->getStopExeReport($line_id, $prd_dt, $shift, $head["prd_seq"]);

      foreach ($data_stop as $detail) {
        $spreadsheet->getActiveSheet()->mergeCells('U' . $i . ':AB' . $i);
        $exec = array();
        $spreadsheet->getActiveSheet()->setCellValue('U' . $i, $detail["start_time"] . " - " . $detail["stop_name"]);
        $stop[] = intval($detail["stop_time"]);
        if ($detail["stop_type"] == "P") {
          $stop_p[] = intval($detail["stop_time"]);
          $spreadsheet->getActiveSheet()->setCellValue('AC' . $i, "(" . $detail["stop_time"] . ")");
        } else {
          $spreadsheet->getActiveSheet()->setCellValue('AC' . $i, $detail["stop_time"]);
        }
        // $spreadsheet->getActiveSheet()->setCellValue('G' . ($i + 11), $detail["stop_time"]);
        $spreadsheet->getActiveSheet()->setCellValue('AD' . $i, (!empty($detail["remarks"])) ? $detail["remarks"] : $detail["action_name"]);
        foreach ($stop_exe as $exe) {
          if ($exe["stop_seq"] == $detail["stop_seq"] && $exe["prd_seq"] == $detail["prd_seq"]) {
            $exec[] = $exe["name1"];
            // $spreadsheet->getActiveSheet()->setCellValue('J' . ($i + 11), $detail["stop_name"] . " - " . $exe["member_name"]);
          }
        }
        $spreadsheet->getActiveSheet()->setCellValue('AK' . $i, implode(", ", $exec));
        $i++;
      }
      $i++;
    }

    $spreadsheet->getActiveSheet()->mergeCells('B' . $i . ':I' . $i);
    $spreadsheet->getActiveSheet()->setCellValue('B' . $i, 'TOTAL');
    $spreadsheet->getActiveSheet()->setCellValue('J' . $i, (array_sum($prdtime) + array_sum($stop_p)));
    $spreadsheet->getActiveSheet()->setCellValue('K' . $i, array_sum($prdtime));
    $spreadsheet->getActiveSheet()->setCellValue('L' . $i, $data["list"][count($data["list"]) - 1]["tot_pln_qty"]);
    $spreadsheet->getActiveSheet()->setCellValue('M' . $i, $data["list"][count($data["list"]) - 1]["tot_prd_qty"]);
    $spreadsheet->getActiveSheet()->setCellValue('N' . $i, $data["list"][count($data["list"]) - 1]["tot_ng_qty"]);
    $spreadsheet->getActiveSheet()->setCellValue('Q' . $i, $data["list"][count($data["list"]) - 1]["tot_ng_qty"]);
    $spreadsheet->getActiveSheet()->setCellValue('S' . $i, $data2["list"][0]["eff"] . " %");
    $spreadsheet->getActiveSheet()->setCellValue('AC' . $i, array_sum($stop));

    foreach ($data2["list"] as $row) {
      $spreadsheet->getActiveSheet()->mergeCells('C' . ($i + 2) . ':D' . ($i + 2));
      $spreadsheet->getActiveSheet()->mergeCells('C' . ($i + 3) . ':D' . ($i + 3));
      $spreadsheet->getActiveSheet()->mergeCells('C' . ($i + 4) . ':D' . ($i + 4));
      $spreadsheet->getActiveSheet()->mergeCells('C' . ($i + 5) . ':D' . ($i + 7));
      $spreadsheet->getActiveSheet()->mergeCells('C' . ($i + 8) . ':D' . ($i + 8));
      $spreadsheet->getActiveSheet()->mergeCells('E' . ($i + 2) . ':H' . ($i + 2));
      $spreadsheet->getActiveSheet()->mergeCells('E' . ($i + 3) . ':H' . ($i + 3));
      $spreadsheet->getActiveSheet()->mergeCells('E' . ($i + 4) . ':H' . ($i + 4));
      $spreadsheet->getActiveSheet()->mergeCells('E' . ($i + 5) . ':E' . ($i + 6));
      $spreadsheet->getActiveSheet()->mergeCells('F' . ($i + 5) . ':H' . ($i + 5));
      $spreadsheet->getActiveSheet()->mergeCells('I' . ($i + 6) . ':I' . ($i + 7));
      $spreadsheet->getActiveSheet()->getStyle('C' . ($i + 3))->getAlignment()->setWrapText(true);
      $spreadsheet->getActiveSheet()->getStyle('C' . ($i + 5))->getAlignment()->setWrapText(true);
      $spreadsheet->getActiveSheet()->getStyle('C' . ($i + 8))->getAlignment()->setWrapText(true);
      $spreadsheet->getActiveSheet()->getStyle('C' . ($i + 2) . ':H' . ($i + 7))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
      $spreadsheet->getActiveSheet()->getStyle('C' . ($i + 8) . ':E' . ($i + 8))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
      $spreadsheet->getActiveSheet()->getStyle('I' . ($i + 5) . ':I' . ($i + 7))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

      $spreadsheet->getActiveSheet()->setCellValue('C' . ($i + 2), "EFF");
      $spreadsheet->getActiveSheet()->setCellValue('C' . ($i + 3), "TOTAL STOP");
      $spreadsheet->getActiveSheet()->setCellValue('C' . ($i + 4), "CHOKOTEI");
      $spreadsheet->getActiveSheet()->setCellValue('C' . ($i + 5), "PRESENTASE NG");
      $spreadsheet->getActiveSheet()->setCellValue('C' . ($i + 8), "MISSJUDGEMENT");
      $spreadsheet->getActiveSheet()->setCellValue('E' . ($i + 5), "PROCESS");
      $spreadsheet->getActiveSheet()->setCellValue('F' . ($i + 5), "IVS");
      $spreadsheet->getActiveSheet()->setCellValue('F' . ($i + 6), "MISS >5");
      $spreadsheet->getActiveSheet()->setCellValue('G' . ($i + 6), "REPAIR");
      $spreadsheet->getActiveSheet()->setCellValue('H' . ($i + 6), "NG");
      $spreadsheet->getActiveSheet()->setCellValue('I' . ($i + 5), "TOTAL");

      $spreadsheet->getActiveSheet()->setCellValue('E' . ($i + 2), $row["eff"] . " %");
      $spreadsheet->getActiveSheet()->setCellValue('E' . ($i + 3), $row["loss%"] . " %");
      $spreadsheet->getActiveSheet()->setCellValue('E' . ($i + 7), $row["ril%"] . " %");
      $spreadsheet->getActiveSheet()->setCellValue('H' . ($i + 7), $row["ril%"] . " %");
      $spreadsheet->getActiveSheet()->setCellValue('I' . ($i + 6), $row["total%"] . " %");

      // Loss Detail
      $stop_u = $class->getReportStop($prd_dt, $prd_dt, $shift, $line, null, null, "U");
      $spreadsheet->getActiveSheet()->mergeCells('K' . ($i + 2) . ':K' . ($i + count($stop_u) + 1));
      $spreadsheet->getActiveSheet()->getStyle('K' . ($i + 2))->getAlignment()->setTextRotation(90);
      $spreadsheet->getActiveSheet()->getStyle('K' . ($i + 2) . ':P' . ($i + count($stop_u) + 1))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
      $spreadsheet->getActiveSheet()->setCellValue('K' . ($i + 2), "LOSS DETAIL");
      foreach ($stop_u as $key => $sp) {
        if ($sp["type2"] == "U") {
          $spreadsheet->getActiveSheet()->mergeCells('L' . ($i + 2 + $key) . ':N' . ($i + 2 + $key));
  
          $spreadsheet->getActiveSheet()->setCellValue('L' . ($i + 2 + $key), $sp["stop"]);
          $spreadsheet->getActiveSheet()->setCellValue('O' . ($i + 2 + $key), $sp["stop_time"] . " '");
          $spreadsheet->getActiveSheet()->setCellValue('P' . ($i + 2 + $key), round($sp["stop_time"] / $sp["prd_time"], 2) . " %");
        }
      }
      // $spreadsheet->getActiveSheet()->mergeCells('K' . ($i + 2) . ':K' . ($i + 6));
      // $spreadsheet->getActiveSheet()->mergeCells('L' . ($i + 2) . ':N' . ($i + 2));
      // $spreadsheet->getActiveSheet()->mergeCells('L' . ($i + 3) . ':N' . ($i + 3));
      // $spreadsheet->getActiveSheet()->mergeCells('L' . ($i + 4) . ':N' . ($i + 4));
      // $spreadsheet->getActiveSheet()->mergeCells('L' . ($i + 5) . ':N' . ($i + 5));
      // $spreadsheet->getActiveSheet()->mergeCells('L' . ($i + 6) . ':N' . ($i + 6));
      // $spreadsheet->getActiveSheet()->getStyle('K' . ($i + 2))->getAlignment()->setTextRotation(90);
      // $spreadsheet->getActiveSheet()->getStyle('L' . ($i + 6))->getAlignment()->setWrapText(true);
      // $spreadsheet->getActiveSheet()->getStyle('K' . ($i + 2) . ':P' . ($i + 6))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

      // $spreadsheet->getActiveSheet()->setCellValue('K' . ($i + 2), "LOSS DETAIL");
      // $spreadsheet->getActiveSheet()->setCellValue('L' . ($i + 2), "CHECK M/C & SETUP");
      // $spreadsheet->getActiveSheet()->setCellValue('L' . ($i + 3), "DANDORI");
      // $spreadsheet->getActiveSheet()->setCellValue('L' . ($i + 4), "CHANGE TOOLS");
      // $spreadsheet->getActiveSheet()->setCellValue('L' . ($i + 5), "QC CHECK");
      // $spreadsheet->getActiveSheet()->setCellValue('L' . ($i + 6), "SHORTAGE\r KOMPONEN");

      // On Planning
      $stop_p = $class->getReportStop($prd_dt, $prd_dt, $shift, $line, null, null, "P");
      $spreadsheet->getActiveSheet()->mergeCells('R' . ($i + 2) . ':R' . ($i + count($stop_p) + 1));
      $spreadsheet->getActiveSheet()->getStyle('R' . ($i + 2))->getAlignment()->setTextRotation(90);
      $spreadsheet->getActiveSheet()->getStyle('R' . ($i + 2) . ':W' . ($i + count($stop_p) + 1))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
      $spreadsheet->getActiveSheet()->setCellValue('R' . ($i + 2), "ON PLANNING");
      foreach ($stop_p as $key => $sp) {
        if ($sp["type2"] == "P") {
          $spreadsheet->getActiveSheet()->mergeCells('S' . ($i + 2 + $key) . ':U' . ($i + 2 + $key));
  
          $spreadsheet->getActiveSheet()->setCellValue('S' . ($i + 2 + $key), $sp["stop"]);
          $spreadsheet->getActiveSheet()->setCellValue('V' . ($i + 2 + $key), $sp["stop_time"] . " '");
          $spreadsheet->getActiveSheet()->setCellValue('W' . ($i + 2 + $key), round($sp["stop_time"] / $sp["prd_time"], 2) . " %");
        }
      }
      // $spreadsheet->getActiveSheet()->mergeCells('S' . ($i + 3) . ':U' . ($i + 3));
      // $spreadsheet->getActiveSheet()->mergeCells('S' . ($i + 4) . ':U' . ($i + 4));
      // $spreadsheet->getActiveSheet()->mergeCells('S' . ($i + 5) . ':U' . ($i + 5));
      // $spreadsheet->getActiveSheet()->mergeCells('S' . ($i + 6) . ':U' . ($i + 6));
      // $spreadsheet->getActiveSheet()->mergeCells('S' . ($i + 7) . ':U' . ($i + 7));
      // $spreadsheet->getActiveSheet()->mergeCells('S' . ($i + 8) . ':U' . ($i + 8));
      // $spreadsheet->getActiveSheet()->mergeCells('S' . ($i + 9) . ':U' . ($i + 9));


      // $spreadsheet->getActiveSheet()->setCellValue('R' . ($i + 2), "ON PLANNING");
      // $spreadsheet->getActiveSheet()->setCellValue('S' . ($i + 2), "NO PLAN");
      // $spreadsheet->getActiveSheet()->setCellValue('S' . ($i + 3), "BRIEFING");
      // $spreadsheet->getActiveSheet()->setCellValue('S' . ($i + 4), "PLAN TRIAL/PREV");
      // $spreadsheet->getActiveSheet()->setCellValue('S' . ($i + 5), "BREAK");
      // $spreadsheet->getActiveSheet()->setCellValue('S' . ($i + 6), "5S");
      // $spreadsheet->getActiveSheet()->setCellValue('S' . ($i + 7), "QC ACTIVITY");
      // $spreadsheet->getActiveSheet()->setCellValue('S' . ($i + 8), "3 PILLAR ACTIVITY");
      // $spreadsheet->getActiveSheet()->setCellValue('S' . ($i + 9), "DLL");
    }

    // Style Column
    $spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('B4:AO4')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('B4:AO4')->getAlignment()->setVertical('center');
    $spreadsheet->getActiveSheet()->getStyle('N5:Q6')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('N5:Q6')->getAlignment()->setVertical('center');
    $spreadsheet->getActiveSheet()->getStyle('F4')->getAlignment()->setWrapText(true);
    $spreadsheet->getActiveSheet()->getStyle('G4')->getAlignment()->setWrapText(true);
    $spreadsheet->getActiveSheet()->getStyle('J4')->getAlignment()->setWrapText(true);
    $spreadsheet->getActiveSheet()->getStyle('K4')->getAlignment()->setWrapText(true);
    $spreadsheet->getActiveSheet()->getStyle('R4')->getAlignment()->setWrapText(true);
    $spreadsheet->getActiveSheet()->getStyle('S4')->getAlignment()->setWrapText(true);
    $spreadsheet->getActiveSheet()->getStyle('AC4')->getAlignment()->setWrapText(true);
    $spreadsheet->getActiveSheet()->getStyle('B4:AO6')->getFont()->setBold(true);
    $spreadsheet->getActiveSheet()->getStyle('B4:AO6')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('d6d6d6');
    $spreadsheet->getActiveSheet()->getStyle('B4:AO6')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

    // Style List Data
    $spreadsheet->getActiveSheet()->getStyle('B7:AO' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('D7:E' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('G7:G' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('H7:I' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('J7:J' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('K7:K' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('L7:L' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('M7:M' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('N7:N' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('O7:O' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('P7:P' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('Q7:Q' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('R7:R' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('S7:S' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('T7:T' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('U7:AB' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('AC7:AC' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('AD7:AJ' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('AK7:AK' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('AL7:AL' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('AM7:AM' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('AN7:AN' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('AO7:AO' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('B' . $i . ':AO' . $i)->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('B' . $i)->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('B' . $i)->getFont()->setBold(true);
    $spreadsheet->getActiveSheet()->getStyle('T' . $i . ':AB' . $i)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('000000');
    $spreadsheet->getActiveSheet()->getStyle('AD' . $i . ':AO' . $i)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('000000');
    $spreadsheet->getActiveSheet()->getStyle('B7:AO' . $i)->getAlignment()->setHorizontal('center');

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="DailyProductionReport_' . $prd_dt . '_' . $shift . '_' . $data_header["line_name"] . '.xlsx"');
    header('Cache-Control: max-age=0');
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
  } elseif (isset($_GET["id"])) {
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
        $efficiency = (($tot_prd - $tot_ng) * $cctime / 60) / $prdtime;
        $roundEff2 = round($efficiency, 3);
        $totalEff2 = $roundEff2 * 100;

        $total = $totalEff2 + $roundloss + $roundril + $roundrol;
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

        $list_ng_type = $class2->getNGType($line);
        $data_ng = $class2->getNGList($line, $prd_dt, $shift, $seq);
        $template["submenu"] = $data_item_dtl["line_name"];

        $dies_list = $dies->getListDies($line);
        $matlist = $material->getListMaterial();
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

    $shiftlist = $param->getListShift();
    $line = $dies->getLineByType();
    $data["list"] = $class->getList($date_from, $date_to, $prd_year, $prd_month, $shift, $line_id, $ldid, $jpid);
    require(TEMPLATE_PATH . "/t_report_daily_production.php");
  }
}

if ($action == "report_detail") {
  $template["group"] = "Report";
  $template["menu"] = "Daily Production";
  $template["submenu"] = "View Details";
  $report = new Reporting();
  $param = new Param();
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
  $line_id = $_GET["line_id"];
  $ldid = $_GET["ldid"];
  $jpid = $_GET["jpid"];
  $time_start = $_GET["start_time"];
  $time_end = $_GET["end_time"];

  $shiftlist = $param->getListShift();
  $line = $dies->getLineByType();
  $time = $report->getTimeShift();
  $data["list"] = $report->getReportDetail($date_from, $date_to, $shift, $line_id, $ldid, $jpid, $time_start, $time_end);
  require(TEMPLATE_PATH . "/t_report_detail.php");
}

if ($action == "report_stop") {
  $template["group"] = "Report";
  $template["menu"] = "Daily Production";
  $template["submenu"] = "View Details Stop";
  $report = new Reporting();
  $param = new Param();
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
  $line_id = $_GET["line_id"];
  $ldid = $_GET["ldid"];
  $jpid = $_GET["jpid"];

  $shiftlist = $param->getListShift();
  $line = $dies->getLineByType();
  $data["list"] = $report->getReportStop($date_from, $date_to, $shift, $line_id, $ldid, $jpid, null);
  require(TEMPLATE_PATH . "/t_report_stop.php");
}

if ($action == "r_losstime") {
  $template["group"] = "Report";
  $template["menu"] = "Losstime";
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

  $line = $dies->getLineByType();
  $data["list"] = $report->getLossTime($date_from, $date_to);
  require(TEMPLATE_PATH . "/t_report_losstime.php");
}

if ($action == "r_temp") {
  $template["group"] = "Report";
  $template["menu"] = "Temperature";
  $report = new Reporting();

  $date_from = date('Ymd');
  if (!empty($_GET["date_from"])) {
    $date_from = $_GET["date_from"];
  }

  $date_to = date('Ymd');
  if (!empty($_GET["date_to"])) {
    $date_to = $_GET["date_to"];
  }

  $data["list"] = $report->getTemp($date_from, $date_to);
  require(TEMPLATE_PATH . "/t_report_temp.php");
}