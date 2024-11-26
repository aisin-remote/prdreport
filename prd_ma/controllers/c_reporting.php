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
    $dies_list = $class->getDiesExcel($line_id, $prd_dt, $shift);

    require_once 'vendor/autoload.php';
    $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
    $newWorkSheet = new \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet($spreadsheet, 'Data ROL');

    $spreadsheet->addSheet($newWorkSheet, 1);

    $spreadsheet->getActiveSheet()->mergeCells('A1:K1');
    $spreadsheet->getActiveSheet()->mergeCells('A2:K2');
    $spreadsheet->getActiveSheet()->mergeCells('N10:Y10');
    $spreadsheet->getActiveSheet()->mergeCells('AA10:AL10');

    $spreadsheet->getActiveSheet()->setCellValue('A1', "DAILY PRODUCTION REPORT");
    $spreadsheet->getActiveSheet()->setCellValue('A2', date_format(new DateTime($prd_dt), 'd-m-Y'));

    $spreadsheet->getActiveSheet()->setCellValue('A4', "Line");
    $spreadsheet->getActiveSheet()->setCellValue('B4', ": " . $data_header["line_name"]);
    $spreadsheet->getActiveSheet()->setCellValue('A6', "Shift");
    $spreadsheet->getActiveSheet()->setCellValue('B6', ": " . $data_header["shift_name"]);
    $spreadsheet->getActiveSheet()->setCellValue('C4', "Cycle Time");
    $spreadsheet->getActiveSheet()->setCellValue('D4', ": " . $data["list"][0]["cctime"]);

    $spreadsheet->getActiveSheet()->setCellValue('F4', "Leader");
    $spreadsheet->getActiveSheet()->setCellValue('G4', ": " . $data_header["ld_name"]);
    $spreadsheet->getActiveSheet()->setCellValue('F5', "JP");
    $spreadsheet->getActiveSheet()->setCellValue('G5', ": " . $data_header["jp_name"]);
    $spreadsheet->getActiveSheet()->setCellValue('F6', "Pos 1");
    $spreadsheet->getActiveSheet()->setCellValue('G6', ": " . $data_header["op1_name"]);
    $spreadsheet->getActiveSheet()->setCellValue('F7', "Pos 2");
    $spreadsheet->getActiveSheet()->setCellValue('G7', ": " . $data_header["op2_name"]);
    $spreadsheet->getActiveSheet()->setCellValue('F8', "Pos 3");
    $spreadsheet->getActiveSheet()->setCellValue('G8', ": " . $data_header["op3_name"]);
    $spreadsheet->getActiveSheet()->setCellValue('F9', "Pos 4");
    $spreadsheet->getActiveSheet()->setCellValue('G9', ": " . $data_header["op4_name"]);

    $spreadsheet->getActiveSheet()->setCellValue('I4', "Model");
    foreach ($dies_list as $key => $value) {
      $spreadsheet->getActiveSheet()->setCellValue('I' . ($key + 5), $value["dies_id"]);
    }
    $spreadsheet->getActiveSheet()->setCellValue('J4', "Qty Target Terplanning");
    foreach ($dies_list as $key => $value) {
      $spreadsheet->getActiveSheet()->setCellValue('J' . ($key + 5), $value["pln_qty"]);
    }

    $spreadsheet->getActiveSheet()->setCellValue('A11', "Production Time");
    $spreadsheet->getActiveSheet()->setCellValue('B11', "Nett Operasi");
    $spreadsheet->getActiveSheet()->setCellValue('C11', "Qty Planning");
    $spreadsheet->getActiveSheet()->setCellValue('D11', "Qty OK");
    $spreadsheet->getActiveSheet()->setCellValue('E11', "Dies");
    $spreadsheet->getActiveSheet()->setCellValue('F11', "Jam Stop");
    $spreadsheet->getActiveSheet()->setCellValue('G11', "Konten Stop");
    $spreadsheet->getActiveSheet()->setCellValue('H11', "Stop Time");
    $spreadsheet->getActiveSheet()->setCellValue('I11', "Stop Type");
    $spreadsheet->getActiveSheet()->setCellValue('J11', "Konten Penanganan");
    $spreadsheet->getActiveSheet()->setCellValue('K11', "Mesin");
    $spreadsheet->getActiveSheet()->setCellValue('L11', "Eksekutor");

    $spreadsheet->getActiveSheet()->setCellValue("N10", "RIL");
    $spreadsheet->getActiveSheet()->setCellValue("N11", "Jam");
    $spreadsheet->getActiveSheet()->setCellValue("O11", "Dent");
    $spreadsheet->getActiveSheet()->setCellValue("P11", "Scratch");
    $spreadsheet->getActiveSheet()->setCellValue("Q11", "Dantsuki");
    $spreadsheet->getActiveSheet()->setCellValue("R11", "Work Contact");
    $spreadsheet->getActiveSheet()->setCellValue("S11", "Step");
    $spreadsheet->getActiveSheet()->setCellValue("T11", "Tool Patah");
    $spreadsheet->getActiveSheet()->setCellValue("U11", "Deflection NG")->getStyle("R11")->getAlignment()->setWrapText(true);
    $spreadsheet->getActiveSheet()->setCellValue("V11", "Kontaminasi Coolant")->getStyle("S11")->getAlignment()->setWrapText(true);
    $spreadsheet->getActiveSheet()->setCellValue("W11", "Bibiri");
    $spreadsheet->getActiveSheet()->setCellValue("X11", "1/2 Proses");
    $spreadsheet->getActiveSheet()->setCellValue("Y11", "DLL")->getStyle("AC11")->getAlignment()->setWrapText(true);

    $spreadsheet->getActiveSheet()->setCellValue('AA10', "ROL");
    $spreadsheet->getActiveSheet()->setCellValue('AA11', "Jam");
    $spreadsheet->getActiveSheet()->setCellValue('AB11', "Porosity");
    $spreadsheet->getActiveSheet()->setCellValue('AC11', "Peeling");
    $spreadsheet->getActiveSheet()->setCellValue('AD11', "Kurokawa");
    $spreadsheet->getActiveSheet()->setCellValue('AE11', "Kontaminasi");
    $spreadsheet->getActiveSheet()->setCellValue('AF11', "Leak O/P");
    $spreadsheet->getActiveSheet()->setCellValue('AG11', "Leak W/P");
    $spreadsheet->getActiveSheet()->setCellValue('AH11', "Leak General");
    $spreadsheet->getActiveSheet()->setCellValue('AI11', "Crack");
    $spreadsheet->getActiveSheet()->setCellValue('AJ11', "Burrysasi");
    $spreadsheet->getActiveSheet()->setCellValue('AK11', "Trial");
    $spreadsheet->getActiveSheet()->setCellValue('AL11', "DLL");

    $i = 0;
    foreach ($data["list"] as $head) {
      $i++;
      $spreadsheet->getActiveSheet()->setCellValue('A' . ($i + 11), $head["time_start"] . " - " . $head["time_end"]);
      $spreadsheet->getActiveSheet()->setCellValue('B' . ($i + 11), $head["prd_time"]);
      $spreadsheet->getActiveSheet()->setCellValue('C' . ($i + 11), $head["pln_qty"]);
      $spreadsheet->getActiveSheet()->setCellValue('D' . ($i + 11), $head["prd_qty"]);
      $spreadsheet->getActiveSheet()->setCellValue('E' . ($i + 11), $head["name1"]);
      // $seq1 = $i + 100;
      $data_stop = $class2->getStopList($line_id, $prd_dt, $shift, $head["prd_seq"]);
      $stop_exe = $class2->getStopExeReport($line_id, $prd_dt, $shift, $head["prd_seq"]);
      $stop_mach = $class2->getStopMesinReport($line_id, $prd_dt, $shift, $head["prd_seq"]);
      foreach ($data_stop as $detail) {
        $exec = array();
        $machs = array();
        $spreadsheet->getActiveSheet()->setCellValue('F' . ($i + 11), $detail["start_time"]);
        $spreadsheet->getActiveSheet()->setCellValue('G' . ($i + 11), $detail["stop_name"]);
        $spreadsheet->getActiveSheet()->setCellValue('H' . ($i + 11), $detail["stop_time"]);
        if ($detail["stop_type"] == "P") {
          $spreadsheet->getActiveSheet()->setCellValue('I' . ($i + 11), "Planned");
        } else {
          $spreadsheet->getActiveSheet()->setCellValue('I' . ($i + 11), "Unplanned");
        }
        // $spreadsheet->getActiveSheet()->setCellValue('G' . ($i + 11), $detail["stop_time"]);
        $spreadsheet->getActiveSheet()->setCellValue('J' . ($i + 11), $detail["remarks"]);
        foreach ($stop_exe as $exe) {
          if ($exe["stop_seq"] == $detail["stop_seq"] && $exe["prd_seq"] == $detail["prd_seq"]) {
            $exec[] = $exe["name1"];
            // $spreadsheet->getActiveSheet()->setCellValue('J' . ($i + 11), $detail["stop_name"] . " - " . $exe["member_name"]);
          }
        }
        foreach ($stop_mach as $mach) {
          if ($mach["stop_seq"] == $detail["stop_seq"] && $mach["prd_seq"] == $detail["prd_seq"]) {
            $machs[] = $mach["mach_id"];
            // $spreadsheet->getActiveSheet()->setCellValue('J' . ($i + 11), $detail["stop_name"] . " - " . $exe["member_name"]);
          }
        }
        $spreadsheet->getActiveSheet()->setCellValue('K' . ($i + 11), implode(", ", $machs));
        $spreadsheet->getActiveSheet()->setCellValue('L' . ($i + 11), implode(", ", $exec));
        $i++;
      }

      $j = 0;
      $ngril = $class->getList4($line_id, $prd_dt, $shift, $head["prd_seq"]);
      foreach ($ngril as $key => $ril) {
        $spreadsheet->getActiveSheet()->setCellValue('N' . ($key + 12), $ril["time"]);
        $spreadsheet->getActiveSheet()->setCellValue('O' . ($key + 12), $ril["ng_ril1"]);
        $spreadsheet->getActiveSheet()->setCellValue('P' . ($key + 12), $ril["ng_ril2"]);
        $spreadsheet->getActiveSheet()->setCellValue('Q' . ($key + 12), $ril["ng_ril3"]);
        $spreadsheet->getActiveSheet()->setCellValue('R' . ($key + 12), $ril["ng_ril4"]);
        $spreadsheet->getActiveSheet()->setCellValue('S' . ($key + 12), $ril["ng_ril5"]);
        $spreadsheet->getActiveSheet()->setCellValue('T' . ($key + 12), $ril["ng_ril6"]);
        $spreadsheet->getActiveSheet()->setCellValue('U' . ($key + 12), $ril["ng_ril7"]);
        $spreadsheet->getActiveSheet()->setCellValue('V' . ($key + 12), $ril["ng_ril8"]);
        $spreadsheet->getActiveSheet()->setCellValue('W' . ($key + 12), $ril["ng_ril9"]);
        $spreadsheet->getActiveSheet()->setCellValue('X' . ($key + 12), $ril["ng_ril10"]);
        $spreadsheet->getActiveSheet()->setCellValue('Y' . ($key + 12), $ril["ng_ril11"]);

        $spreadsheet->getActiveSheet()->setCellValue('AA' . (12 + $key), $ril["time"]);
        $spreadsheet->getActiveSheet()->setCellValue('AB' . (12 + $key), $ril["ng_rol1"]);
        $spreadsheet->getActiveSheet()->setCellValue('AC' . (12 + $key), $ril["ng_rol2"]);
        $spreadsheet->getActiveSheet()->setCellValue('AD' . (12 + $key), $ril["ng_rol3"]);
        $spreadsheet->getActiveSheet()->setCellValue('AE' . (12 + $key), $ril["ng_rol4"]);
        $spreadsheet->getActiveSheet()->setCellValue('AF' . (12 + $key), $ril["ng_rol5"]);
        $spreadsheet->getActiveSheet()->setCellValue('AG' . (12 + $key), $ril["ng_rol6"]);
        $spreadsheet->getActiveSheet()->setCellValue('AH' . (12 + $key), $ril["ng_rol7"]);
        $spreadsheet->getActiveSheet()->setCellValue('AI' . (12 + $key), $ril["ng_rol8"]);
        $spreadsheet->getActiveSheet()->setCellValue('AJ' . (12 + $key), $ril["ng_rol9"]);
        $spreadsheet->getActiveSheet()->setCellValue('AK' . (12 + $key), $ril["ng_rol10"]);
        $spreadsheet->getActiveSheet()->setCellValue('AL' . (12 + $key), $ril["ng_rol11"]);
        $j++;
      }
      $spreadsheet->getActiveSheet()->setCellValue('N' . ($j + 12), "Total");
      $spreadsheet->getActiveSheet()->setCellValue('O' . ($j + 12), array_sum(array_column($ngril, "ng_ril1")));
      $spreadsheet->getActiveSheet()->setCellValue('P' . ($j + 12), array_sum(array_column($ngril, "ng_ril2")));
      $spreadsheet->getActiveSheet()->setCellValue('Q' . ($j + 12), array_sum(array_column($ngril, "ng_ril3")));
      $spreadsheet->getActiveSheet()->setCellValue('R' . ($j + 12), array_sum(array_column($ngril, "ng_ril4")));
      $spreadsheet->getActiveSheet()->setCellValue('S' . ($j + 12), array_sum(array_column($ngril, "ng_ril5")));
      $spreadsheet->getActiveSheet()->setCellValue('T' . ($j + 12), array_sum(array_column($ngril, "ng_ril6")));
      $spreadsheet->getActiveSheet()->setCellValue('U' . ($j + 12), array_sum(array_column($ngril, "ng_ril7")));
      $spreadsheet->getActiveSheet()->setCellValue('V' . ($j + 12), array_sum(array_column($ngril, "ng_ril8")));
      $spreadsheet->getActiveSheet()->setCellValue('W' . ($j + 12), array_sum(array_column($ngril, "ng_ril9")));
      $spreadsheet->getActiveSheet()->setCellValue('X' . ($j + 12), array_sum(array_column($ngril, "ng_ril10")));
      $spreadsheet->getActiveSheet()->setCellValue('Y' . ($j + 12), array_sum(array_column($ngril, "ng_ril11")));

      $spreadsheet->getActiveSheet()->setCellValue('AA' . (12 + $j), "Total");
      $spreadsheet->getActiveSheet()->setCellValue('AB' . (12 + $j), array_sum(array_column($ngril, "ng_rol1")));
      $spreadsheet->getActiveSheet()->setCellValue('AC' . (12 + $j), array_sum(array_column($ngril, "ng_rol2")));
      $spreadsheet->getActiveSheet()->setCellValue('AD' . (12 + $j), array_sum(array_column($ngril, "ng_rol3")));
      $spreadsheet->getActiveSheet()->setCellValue('AE' . (12 + $j), array_sum(array_column($ngril, "ng_rol4")));
      $spreadsheet->getActiveSheet()->setCellValue('AF' . (12 + $j), array_sum(array_column($ngril, "ng_rol5")));
      $spreadsheet->getActiveSheet()->setCellValue('AG' . (12 + $j), array_sum(array_column($ngril, "ng_rol6")));
      $spreadsheet->getActiveSheet()->setCellValue('AH' . (12 + $j), array_sum(array_column($ngril, "ng_rol7")));
      $spreadsheet->getActiveSheet()->setCellValue('AI' . (12 + $j), array_sum(array_column($ngril, "ng_rol8")));
      $spreadsheet->getActiveSheet()->setCellValue('AJ' . (12 + $j), array_sum(array_column($ngril, "ng_rol9")));
      $spreadsheet->getActiveSheet()->setCellValue('AK' . (12 + $j), array_sum(array_column($ngril, "ng_rol10")));
      $spreadsheet->getActiveSheet()->setCellValue('AL' . (12 + $j), array_sum(array_column($ngril, "ng_rol11")));
    }

    $spreadsheet->getActiveSheet()->mergeCells("A" . ($i + 13) . ":A" . ($i + 14) . "")->setCellValue('A' . ($i + 13), "Model");
    $spreadsheet->getActiveSheet()->mergeCells("B" . ($i + 13) . ":B" . ($i + 14) . "")->setCellValue('B' . ($i + 13), "Dies");
    $spreadsheet->getActiveSheet()->mergeCells("C" . ($i + 13) . ":C" . ($i + 14) . "")->setCellValue('C' . ($i + 13), "Waktu Kerja/Shift");
    $spreadsheet->getActiveSheet()->mergeCells("D" . ($i + 13) . ":D" . ($i + 14) . "")->setCellValue('D' . ($i + 13), "Losstime Terplanning");
    $spreadsheet->getActiveSheet()->mergeCells("E" . ($i + 13) . ":E" . ($i + 14) . "")->setCellValue('E' . ($i + 13), "Nett Operasi");
    $spreadsheet->getActiveSheet()->mergeCells("F" . ($i + 13) . ":F" . ($i + 14) . "")->setCellValue('F' . ($i + 13), "Losstime");
    $spreadsheet->getActiveSheet()->mergeCells("G" . ($i + 13) . ":G" . ($i + 14) . "")->setCellValue('G' . ($i + 13), "Qty Produksi Mesin");
    $spreadsheet->getActiveSheet()->mergeCells("H" . ($i + 13) . ":H" . ($i + 14) . "")->setCellValue('H' . ($i + 13), "Qty OK Lastman");
    $spreadsheet->getActiveSheet()->mergeCells("I" . ($i + 13) . ":I" . ($i + 14) . "")->setCellValue('I' . ($i + 13), "RIL");
    $spreadsheet->getActiveSheet()->mergeCells("J" . ($i + 13) . ":J" . ($i + 14) . "")->setCellValue('J' . ($i + 13), "ROL");
    $spreadsheet->getActiveSheet()->mergeCells('K' . ($i + 13) . ':K' . ($i + 14) . '')->setCellValue('K' . ($i + 13), "WIP");
    $spreadsheet->getActiveSheet()->mergeCells('L' . ($i + 13) . ':L' . ($i + 14) . '')->setCellValue('L' . ($i + 13), "Efficiency %");
    $spreadsheet->getActiveSheet()->mergeCells('M' . ($i + 13) . ':M' . ($i + 14) . '')->setCellValue('M' . ($i + 13), "Losstime %");
    $spreadsheet->getActiveSheet()->mergeCells('N' . ($i + 13) . ':N' . ($i + 14) . '')->setCellValue('N' . ($i + 13), "RIL %");
    $spreadsheet->getActiveSheet()->mergeCells('O' . ($i + 13) . ':O' . ($i + 14) . '')->setCellValue('O' . ($i + 13), "ROL %");
    $spreadsheet->getActiveSheet()->mergeCells('P' . ($i + 13) . ':P' . ($i + 14) . '')->setCellValue('P' . ($i + 13), "WIP %");
    $spreadsheet->getActiveSheet()->mergeCells('Q' . ($i + 13) . ':Q' . ($i + 14) . '')->setCellValue('Q' . ($i + 13), "Total %");

    $k = 0;
    foreach ($data2["list"] as $key => $value) {
      $spreadsheet->getActiveSheet()->setCellValue('A' . ($i + 15 + $key), $value["group_id"] . " " . $value["model_id"]);
      $spreadsheet->getActiveSheet()->setCellValue('B' . ($i + 15 + $key), $value["dies_no"]);
      $spreadsheet->getActiveSheet()->setCellValue('C' . ($i + 15 + $key), $value["waktu_shift"]);
      $spreadsheet->getActiveSheet()->setCellValue('D' . ($i + 15 + $key), $value["loss_time_p"]);
      $spreadsheet->getActiveSheet()->setCellValue('E' . ($i + 15 + $key), $value["prd_time"]);
      $spreadsheet->getActiveSheet()->setCellValue('F' . ($i + 15 + $key), $value["loss_time"]);
      $spreadsheet->getActiveSheet()->setCellValue('G' . ($i + 15 + $key), $value["tot_qty"]);
      $spreadsheet->getActiveSheet()->setCellValue('H' . ($i + 15 + $key), $value["prd_qty"]);
      $spreadsheet->getActiveSheet()->setCellValue('I' . ($i + 15 + $key), $value["ng_ril"]);
      $spreadsheet->getActiveSheet()->setCellValue('J' . ($i + 15 + $key), $value["ng_rol"]);
      $spreadsheet->getActiveSheet()->setCellValue('K' . ($i + 15 + $key), $value["wip"]);
      $spreadsheet->getActiveSheet()->setCellValue('L' . ($i + 15 + $key), $value["eff"]);
      $spreadsheet->getActiveSheet()->setCellValue('M' . ($i + 15 + $key), $value["loss%"]);
      $spreadsheet->getActiveSheet()->setCellValue('N' . ($i + 15 + $key), $value["ril%"]);
      $spreadsheet->getActiveSheet()->setCellValue('O' . ($i + 15 + $key), $value["rol%"]);
      $spreadsheet->getActiveSheet()->setCellValue('P' . ($i + 15 + $key), $value["wip%"]);
      $spreadsheet->getActiveSheet()->setCellValue('Q' . ($i + 15 + $key), $value["total%"]);
      $spreadsheet->getActiveSheet()->getStyle('A' . ($i + 15 + $key) . ':Q' . ($i + 15 + $key))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
      $k++;
    }
    $eff1 = round(array_sum(array_column($data2["list"], "prd_qty")) * array_sum(array_column($data2["list"], "cctime")) / 60 / array_sum(array_column($data2["list"], "prd_time")) * 100,2);
    $loss = round(array_sum(array_column($data2["list"], "loss_time")) / array_sum(array_column($data2["list"], "prd_time")) * 100,2);
    $ril = round(array_sum(array_column($data2["list"], "ng_ril")) * array_sum(array_column($data2["list"], "cctime")) / 60 / array_sum(array_column($data2["list"], "prd_time")) * 100,2);
    $rol = round(array_sum(array_column($data2["list"], "ng_rol")) * array_sum(array_column($data2["list"], "cctime")) / 60 / array_sum(array_column($data2["list"], "prd_time")) * 100,2);
    $wip = round(array_sum(array_column($data2["list"], "wip")) * array_sum(array_column($data2["list"], "cctime")) / 60 / array_sum(array_column($data2["list"], "prd_time")) * 100,2);
    $total1 = round($loss + $ril + $rol + $wip + $eff1,2);
    $spreadsheet->getActiveSheet()->setCellValue('A' . ($i + 15 + $k), "Total");
    $spreadsheet->getActiveSheet()->setCellValue('B' . ($i + 15 + $k), "");
    $spreadsheet->getActiveSheet()->setCellValue('C' . ($i + 15 + $k), array_sum(array_column($data2["list"], "waktu_shift")));
    $spreadsheet->getActiveSheet()->setCellValue('D' . ($i + 15 + $k), array_sum(array_column($data2["list"], "loss_time_p")));
    $spreadsheet->getActiveSheet()->setCellValue('E' . ($i + 15 + $k), array_sum(array_column($data2["list"], "prd_time")));
    $spreadsheet->getActiveSheet()->setCellValue('F' . ($i + 15 + $k), array_sum(array_column($data2["list"], "loss_time")));
    $spreadsheet->getActiveSheet()->setCellValue('G' . ($i + 15 + $k), array_sum(array_column($data2["list"], "tot_qty")));
    $spreadsheet->getActiveSheet()->setCellValue('H' . ($i + 15 + $k), array_sum(array_column($data2["list"], "prd_qty")));
    $spreadsheet->getActiveSheet()->setCellValue('I' . ($i + 15 + $k), array_sum(array_column($data2["list"], "ng_ril")));
    $spreadsheet->getActiveSheet()->setCellValue('J' . ($i + 15 + $k), array_sum(array_column($data2["list"], "ng_rol")));
    $spreadsheet->getActiveSheet()->setCellValue('K' . ($i + 15 + $k), array_sum(array_column($data2["list"], "wip")));
    $spreadsheet->getActiveSheet()->setCellValue('L' . ($i + 15 + $k), $eff1);
    $spreadsheet->getActiveSheet()->setCellValue('M' . ($i + 15 + $k), $loss);
    $spreadsheet->getActiveSheet()->setCellValue('N' . ($i + 15 + $k), $ril);
    $spreadsheet->getActiveSheet()->setCellValue('O' . ($i + 15 + $k), $rol);
    $spreadsheet->getActiveSheet()->setCellValue('P' . ($i + 15 + $k), $wip);
    $spreadsheet->getActiveSheet()->setCellValue('Q' . ($i + 15 + $k), $total1);

    $spreadsheet->getActiveSheet()->getStyle('A1')->getFont()->setBold(true)->setSize(24);
    $spreadsheet->getActiveSheet()->getStyle('A11:L11')->getFont()->setBold(true);
    $spreadsheet->getActiveSheet()->getStyle('AA10')->getFont()->setBold(true);
    $spreadsheet->getActiveSheet()->getStyle('AA10')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('N10')->getFont()->setBold(true);
    $spreadsheet->getActiveSheet()->getStyle('N10')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('AB')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('I4:J8')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('I' . ($i + 13))->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('I12:I' . ($i + 11))->getAlignment()->setWrapText(true);
    $spreadsheet->getActiveSheet()->getStyle('A11:AL' . ($i + 16))->getAlignment()->setVertical('center')->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('A4:D6')->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('F4:G9')->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('AA10:AL10')->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('N10:Y10')->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('A12:L' . ($i + 11))->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('A12:L' . ($i + 11))->getBorders()->getVertical()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('N12:Y' . ($i + 11))->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('N12:Y' . ($i + 11))->getBorders()->getVertical()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('AA12:AL' . ($i + 11))->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('AA12:AL' . ($i + 11))->getBorders()->getVertical()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('A' . ($i + 13) . ':Q' . ($i + 14))->getFont()->setBold(true);
    $spreadsheet->getActiveSheet()->getStyle('A' . ($i + 13) . ':Q' . ($i + 14))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('A11:l11')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('N11:Y11')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('AA11:AL11')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('I4:J8')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

    $spreadsheet->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getRowDimension(11)->setRowHeight(35);
    $spreadsheet->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(25);
    $spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(25);
    $spreadsheet->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('V')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('W')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('X')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('Y')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('Z')->setAutoSize(true);
    $spreadsheet->getActiveSheet()->getColumnDimension('AA')->setAutoSize(true);

    // sheet 2
    $spreadsheet->getSheet(1)->setCellValue('B2', 'MODEL');
    $spreadsheet->getSheet(1)->setCellValue('C2', 'DIES');
    $spreadsheet->getSheet(1)->setCellValue('D2', 'TOTAL QTY NG');

    $rowIndex = 3; // Starting row index

    foreach ($data2["list"] as $key => $row) {
      $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
      $listngpos = $class->getReportExcRolDtl($line_id, $prd_dt, $shift, $row["model_id"], $row["group_id"]);
      $gambar = $dies->getModelById($row["model_id"], $row["group_id"]);

      if (!empty($gambar["img"])) {
        $img = base64_decode($gambar["img"]);
        $imgPath = "media/" . $line_id . "_" . $shift . "_" . $key . ".jpeg";
        file_put_contents($imgPath, $img);
        // $img = base64_decode($gambar["img"]);
        // $bin = imagecreatefromstring($img);

        // header('Content-Type: image/jpeg');
        // imagejpeg($bin, "media/" . $line_id . "_" . $shift . "_" . $key . ".jpeg");

        // imagedestroy($bin);
        // $imgName = "media/" . $line_id . "_" . $shift . "_" . $key . ".jpeg";

        $drawing->setName('Logo' . $key);
        $drawing->setDescription('Logo' . $key);
        $drawing->setPath($imgPath);
        $drawing->setCoordinates('B' . ($rowIndex + 11 + $key));
        // $drawing->setCoordinates('B14');
        $drawing->setHeight(400);
        $drawing->setWorksheet($spreadsheet->getSheet(1));
      }
      $spreadsheet->getSheet(1)->mergeCells('B' . ($rowIndex + 9 + $key) . ':N' . ($rowIndex + 9 + $key));
      $spreadsheet->getSheet(1)->mergeCells('B' . ($rowIndex + 11 + $key) . ':N' . ($rowIndex + 11 + $key));
      $spreadsheet->getSheet(1)->getRowDimension(($rowIndex + 11 + $key))->setRowHeight(300);

      $spreadsheet->getSheet(1)->setCellValue('B' . ($key + 3), $row["group_id"] . " " . $row["model_id"]);
      $spreadsheet->getSheet(1)->setCellValue('C' . ($key + 3), $row["dies_no"]);
      $spreadsheet->getSheet(1)->setCellValue('D' . ($key + 3), $row["ng_rol"]);

      $spreadsheet->getSheet(1)->setCellValue('B' . ($rowIndex + 9 + $key), 'MAPPING AREA NG MODEL - ' . $row["group_id"] . " " . $row["model_id"] . " " . $row["dies_no"]);
      // $spreadsheet->getSheet(1)->setCellValue('B' . ($rowIndex + 13), 'MAPPING AREA NG MODEL - DIES');
      $spreadsheet->getSheet(1)->setCellValue('B' . ($rowIndex + 13 + $key), 'AREA');
      $spreadsheet->getSheet(1)->setCellValue('C' . ($rowIndex + 13 + $key), 'QTY');
      foreach ($listngpos as $key1 => $row1) {
        $spreadsheet->getSheet(1)->setCellValue('B' . ($key1 + $rowIndex + 14 + $key), $row1["ng_pos_no"]);
        $spreadsheet->getSheet(1)->setCellValue('C' . ($key1 + $rowIndex + 14 + $key), $row1["ng_qty"]);

        $spreadsheet->getSheet(1)->getStyle('B' . ($key1 + $rowIndex + 13 + $key) . ':C' . ($key1 + $rowIndex + 14 + $key))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
      }

      $spreadsheet->getSheet(1)->getStyle('B' . ($rowIndex + 9 + $key))->getAlignment()->setHorizontal('center');
      $spreadsheet->getSheet(1)->getStyle('B' . ($rowIndex + 9 + $key) . ':N' . ($rowIndex + 9 + $key))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
      $spreadsheet->getSheet(1)->getStyle('B2:D9')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
      $spreadsheet->getSheet(1)->getStyle('B' . ($rowIndex - 1) . ':C' . ($rowIndex - 1))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

      // Increment the row index for the next iteration
      $rowIndex += 6 + count($listngpos);
    }

    $spreadsheet->getSheet(1)->getColumnDimension('B')->setWidth(15);
    $spreadsheet->getSheet(1)->getColumnDimension('C')->setAutoSize(true);
    $spreadsheet->getSheet(1)->getColumnDimension('D')->setAutoSize(true);
    // $spreadsheet->getSheet(1)->mergeCells('B12:N12');

    // $spreadsheet->getSheet(1)->setCellValue('B2', 'MODEL');
    // $spreadsheet->getSheet(1)->setCellValue('C2', 'DIES');
    // $spreadsheet->getSheet(1)->setCellValue('D2', 'TOTAL QTY NG');
    // foreach ($data2["list"] as $key => $row) {
    //   $listngpos = $class->getReportExcRolDtl($line_id, $prd_dt, $shift, $row["model_id"], $row["group_id"]);
    //   $gambar = $dies->getModelById($row["model_id"], $row["group_id"]);

    //   if (!empty($gambar["img"])) {
    //     $img = base64_decode($gambar["img"]);
    //     $bin = imagecreatefromstring($img);

    //     header('Content-Type: image/jpeg');
    //     imagejpeg($bin, "media/" . $line_id . "_" . $shift . ".jpeg");

    //     imagedestroy($bin);
    //     $imgName = "media/" . $line_id . "_" . $shift . ".jpeg";

    //     $drawing->setName('Logo' . $key);
    //     $drawing->setDescription('Logo' . $key);
    //     $drawing->setPath($imgName);
    //     $drawing->setCoordinates('B' . ($key + 14));
    //     $drawing->setHeight(400);
    //     $drawing->setWorksheet($spreadsheet->getSheet(1));
    //   }

    //   $spreadsheet->getSheet(1)->setCellValue('B' . ($key + 3), $row["group_id"] . " " . $row["model_id"]);
    //   $spreadsheet->getSheet(1)->setCellValue('C' . ($key + 3), $row["dies_no"]);
    //   $spreadsheet->getSheet(1)->setCellValue('D' . ($key + 3), $row["ng_rol"]);

    //   $spreadsheet->getSheet(1)->setCellValue('B' . ($key + 12), 'MAPPING AREA NG MODEL - ' . $row["group_id"] . " " . $row["model_id"] . " " . $row["dies_no"]);
    //   // $spreadsheet->getSheet(1)->setCellValue('B' . ($key + 13), 'MAPPING AREA NG MODEL - DIES');
    //   $spreadsheet->getSheet(1)->setCellValue('B' . ($key + 36), 'AREA');
    //   $spreadsheet->getSheet(1)->setCellValue('C' . ($key + 36), 'QTY');
    //   foreach ($listngpos as $key => $row1) {
    //     $spreadsheet->getSheet(1)->setCellValue('B' . ($key + 37), $row1["ng_pos_no"]);
    //     $spreadsheet->getSheet(1)->setCellValue('C' . ($key + 37), $row1["ng_qty"]);

    //     $spreadsheet->getSheet(1)->getStyle('B' . ($key + 37) . ':C'  . ($key + 37))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    //   }
    // }

    // $spreadsheet->getSheet(1)->getColumnDimension('B')->setAutoSize(true);
    // $spreadsheet->getSheet(1)->getColumnDimension('C')->setAutoSize(true);
    // $spreadsheet->getSheet(1)->getColumnDimension('D')->setAutoSize(true);

    // $spreadsheet->getSheet(1)->getStyle('B12')->getAlignment()->setHorizontal('center');
    // $spreadsheet->getSheet(1)->getStyle('B12:N12')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    // $spreadsheet->getSheet(1)->getStyle('B2:D9')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    // $spreadsheet->getSheet(1)->getStyle('B36:C36')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="DailyProductionReport_' . $prd_dt . '_' . $shift . '_' . $data_header["line_name"] . '.xlsx"');
    header('Cache-Control: max-age=0');
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');

    // $data_header = $class2->getHeaderById($line_id, $prd_dt, $shift);
    // $data["list"] = $class->getList2($line_id, $prd_dt, $shift);
    // $data2["list"] = $class->getList3($line_id, $prd_dt, $shift);
    // $data3["list"] = $class->getPrdTime($line_id, $prd_dt, $shift);

    // $time_start = $data["list"][0]["time_start"];
    // $time_end = $data["list"][7]["time_end"];

    // // $start = DateTime::createFromFormat('H:i', $time_start);
    // // $end = DateTime::createFromFormat('H:i', $time_end);

    // // if ($end < $start) {
    // //   $end->modify('+1 day');
    // // }

    // // $diff_in_minutes = ($end->getTimestamp() - $start->getTimestamp()) / 60;
    // $nett_opr = $data3["list"][0]["nett_opr"];
    // $tot_prd = $data["list"][7]["tot_prd_qty"];
    // $tot_ng = $data["list"][7]["tot_ng2"];
    // $qty_lastman = $tot_prd + $tot_ng;
    // $loss_time = $data2["list"][0]["loss_time"];
    // $loss_timep = $data2["list"][0]["loss_time_p"];
    // $cctime = $data2["list"][0]["cctime"];

    // $prd_time = array();
    // foreach ($data["list"] as $list) {
    //   $prd_time[] = $list["prd_time"];
    // }
    // $prdtime = array_sum($prd_time);
    // $efficiency = (($tot_prd - $tot_ng) * $cctime / 60) / $prdtime;
    // $roundEff2 = round($efficiency, 3);
    // $totalEff2 = $roundEff2 * 100;
    // $losstime_persen = $loss_time / $nett_opr * 100;
    // $roundloss = round($losstime_persen, 2);


    // $ril = $data2["list"][0]["ril"];
    // $persen_ril = $ril * $cctime / 60 / $nett_opr * 100;
    // $roundril = round($persen_ril, 2);

    // $rol = $data2["list"][0]["rol"];
    // $persen_rol = $rol * $cctime / 60 / $nett_opr * 100;
    // $roundrol = round($persen_rol, 2);

    // $wip = $data2["list"][0]["wip"];
    // $persen_wip = $wip * $cctime / 60 / $nett_opr * 100;
    // $roundwip = round($persen_wip, 2);

    // $total = $totalEff2 + $roundloss + $roundril + $roundrol + $roundwip;

    // require(TEMPLATE_PATH . "/t_print_report.php");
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
        $efficiency = (($tot_prd - $tot_ng) * $cctime / 60) / $prdtime * 100;
        $roundEff2 = round($efficiency, 2);
        // $totalEff2 = $roundEff2 * 100;

        $wip = $data2["list"][0]["wip"];
        $persen_wip = $wip * $cctime / 60 / $nett_opr * 100;
        $roundwip = round($persen_wip, 2);

        $total = $roundEff2 + $roundloss + $roundril + $roundrol + $roundwip;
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
        $mach_stop = $class2->getStopMesinReport($line, $date, $shift, $seq);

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

    $data["list"] = $class->getList($date_from, $date_to, $prd_year, $prd_month, $shift, $line_id, $ldid, $jpid);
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
    $shift = [];
  }
  $line_id = $_GET["line_id"];
  if (empty($line_id)) {
    $line_id = [];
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
  $report_detail = array();
  $report_detail_temp = $report->getReportDetail($date_from, $date_to, $shift, $line_id, $group_id, $model_id, $dies_no);
  $prev_dt_temp = "";
  $prev_shift_temp = "";
  $prev_line_temp = "";

  foreach ($report_detail_temp as $index => $value) {
    $dt_temp = $value["prd_dt"];
    $shift_temp = $value["pval1"];
    $line_temp = $value["line_name"];

    if ($index > 0 && ($dt_temp != $prev_dt_temp || $shift_temp != $prev_shift_temp || $line_temp != $prev_line_temp)) {
      $empty_row = array(
        "prd_dt" => "",
        "pval1" => "",
        "line_name" => ""
      );
      array_push($report_detail, $empty_row);
    }

    array_push($report_detail, $value);

    $prev_dt_temp = $dt_temp;
    $prev_shift_temp = $shift_temp;
    $prev_line_temp = $line_temp;
  }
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
    $shift = [];
  }
  $line_id = $_GET["line_id"];
  if (empty($line_id)) {
    $line_id = [];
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
  $data["list"] = array();
  $data["temp"] = $report->getReportStop($date_from, $date_to, $shift, $line_id, $group_id, $model_id, $dies_no);
  $prev_dt_temp = "";
  $prev_shift_temp = "";
  $prev_line_temp = "";

  foreach ($data["temp"] as $index => $value) {
    $dt_temp = $value["prd_dt"];
    $shift_temp = $value["pval1"];
    $line_temp = $value["line_name"];

    if ($index > 0 && ($dt_temp != $prev_dt_temp || $shift_temp != $prev_shift_temp || $line_temp != $prev_line_temp)) {
      $empty_row = array(
        "prd_dt" => "",
        "pval1" => "",
        "line_name" => ""
      );
      array_push($data["list"], $empty_row);
    }

    array_push($data["list"], $value);

    $prev_dt_temp = $dt_temp;
    $prev_shift_temp = $shift_temp;
    $prev_line_temp = $line_temp;
  }
  require(TEMPLATE_PATH . "/t_report_stop.php");
}

if ($action == "r_ng_ril") {
  $template["group"] = "Report";
  $template["menu"] = "NG RIL";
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
    $shift = [];
  }
  $line_id = $_GET["line_id"];
  if (empty($line_id)) {
    $line_id = [];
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
  $data["list"] = array();
  $data["temp"] = $report->getReportRIL($date_from, $date_to, $shift, $line_id, $group_id, $model_id, $dies_no);
  $prev_dt_temp = "";
  $prev_shift_temp = "";
  $prev_line_temp = "";

  foreach ($data["temp"] as $index => $value) {
    $dt_temp = $value["prd_dt"];
    $shift_temp = $value["pval1"];
    $line_temp = $value["line_name"];

    if ($index > 0 && ($dt_temp != $prev_dt_temp || $shift_temp != $prev_shift_temp || $line_temp != $prev_line_temp)) {
      $empty_row = array(
        "prd_dt" => "",
        "pval1" => "",
        "line_name" => "",
        "group_id" => "",
        "model_id" => "",
        "dies_no" => "",
        "tot_qty" => "",
        "tot_ng" => "",
        "ng_ril" => "",
        "ng_ril1" => "",
        "ng_ril2" => "",
        "ng_ril3" => "",
        "ng_ril4" => "",
        "ng_ril5" => "",
        "ng_ril6" => "",
        "ng_ril7" => "",
        "ng_ril8" => "",
        "ng_ril9" => "",
        "ng_ril10" => "",
        "ng_ril11" => "",
        "wip" => "",
        "eff" => "",
        "loss%" => "",
        "ril%" => "",
        "rol%" => "",
        "wip%" => "",
        "total%" => ""
      );
      array_push($data["list"], $empty_row);
    }

    array_push($data["list"], $value);

    $prev_dt_temp = $dt_temp;
    $prev_shift_temp = $shift_temp;
    $prev_line_temp = $line_temp;
  }
  require(TEMPLATE_PATH . "/t_report_ril.php");
}

if ($action == "r_ng_rol") {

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
    $shift = [];
  }
  $line_id = $_GET["line_id"];
  if (empty($line_id)) {
    $line_id = [];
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
  if (isset($_GET["line"])) {
    $template["group"] = "Report";
    $template["menu"] = "NG ROL Detail [" . $_GET["line"] . "]";
    $data["list"] = array();
    $data["temp"] = $report->getReportROLDtl($_GET["date"], $date_to, $_GET["shift"], $_GET["line"], $group_id, $model_id, $dies_no);
    $prev_dt_temp = "";
    $prev_shift_temp = "";
    $prev_line_temp = "";

    foreach ($data["temp"] as $index => $value) {
      $dt_temp = $value["prd_dt"];
      $shift_temp = $value["pval1"];
      $line_temp = $value["line_name"];

      if ($index > 0 && ($dt_temp != $prev_dt_temp || $shift_temp != $prev_shift_temp || $line_temp != $prev_line_temp)) {
        $empty_row = array(
          "prd_dt" => "",
          "pval1" => "",
          "line_name" => "",
          "group_id" => "",
          "model_id" => "",
          "dies_no" => "",
          "tot_qty" => "",
          "tot_ng" => "",
          "ng_rol1" => "",
          "ng_rol2" => "",
          "ng_rol3" => "",
          "ng_rol4" => "",
          "ng_rol5" => "",
          "ng_rol6" => "",
          "ng_rol7" => "",
          "ng_rol8" => "",
          "ng_rol9" => "",
          "ng_rol10" => "",
          "ng_rol11" => "",
          "wip" => "",
          "eff" => "",
          "loss%" => "",
          "ril%" => "",
          "rol%" => "",
          "wip%" => "",
          "total%" => ""
        );
        array_push($data["list"], $empty_row);
      }

      array_push($data["list"], $value);

      $prev_dt_temp = $dt_temp;
      $prev_shift_temp = $shift_temp;
      $prev_line_temp = $line_temp;
    }
    require(TEMPLATE_PATH . "/t_report_rol_dtl.php");
  } else {
    $template["group"] = "Report";
    $template["menu"] = "NG ROL";
    $data["list"] = array();
    $data["temp"] = $report->getReportROL($date_from, $date_to, $shift, $line_id, $group_id, $model_id, $dies_no);
    $prev_dt_temp = "";
    $prev_shift_temp = "";
    $prev_line_temp = "";

    foreach ($data["temp"] as $index => $value) {
      $dt_temp = $value["prd_dt"];
      $shift_temp = $value["pval1"];
      $line_temp = $value["line_name"];

      if ($index > 0 && ($dt_temp != $prev_dt_temp || $shift_temp != $prev_shift_temp || $line_temp != $prev_line_temp)) {
        $empty_row = array(
          "prd_dt" => "",
          "pval1" => "",
          "line_name" => "",
          "group_id" => "",
          "model_id" => "",
          "dies_no" => "",
          "tot_qty" => "",
          "tot_ng" => "",
          "ng_rol1" => "",
          "ng_rol2" => "",
          "ng_rol3" => "",
          "ng_rol4" => "",
          "ng_rol5" => "",
          "ng_rol6" => "",
          "ng_rol7" => "",
          "ng_rol8" => "",
          "ng_rol9" => "",
          "ng_rol10" => "",
          "ng_rol11" => "",
          "wip" => "",
          "eff" => "",
          "loss%" => "",
          "ril%" => "",
          "rol%" => "",
          "wip%" => "",
          "total%" => ""
        );
        array_push($data["list"], $empty_row);
      }

      array_push($data["list"], $value);

      $prev_dt_temp = $dt_temp;
      $prev_shift_temp = $shift_temp;
      $prev_line_temp = $line_temp;
    }
    require(TEMPLATE_PATH . "/t_report_rol.php");
  }
}