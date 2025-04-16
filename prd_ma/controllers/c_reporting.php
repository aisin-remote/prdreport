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
    $spreadsheet->getActiveSheet()->mergeCells('O11:Z11');
    $spreadsheet->getActiveSheet()->mergeCells('AB11:AM11');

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
    $spreadsheet->getActiveSheet()->setCellValue('F5', "JP 1");
    $spreadsheet->getActiveSheet()->setCellValue('G5', ": " . $data_header["jp_name"]);
    $spreadsheet->getActiveSheet()->setCellValue('F6', "JP 2");
    $spreadsheet->getActiveSheet()->setCellValue('G6', ": " . $data_header["jp_name2"]);
    $spreadsheet->getActiveSheet()->setCellValue('F7', "Pos 1");
    $spreadsheet->getActiveSheet()->setCellValue('G7', ": " . $data_header["op1_name"]);
    $spreadsheet->getActiveSheet()->setCellValue('F8', "Pos 2");
    $spreadsheet->getActiveSheet()->setCellValue('G8', ": " . $data_header["op2_name"]);
    $spreadsheet->getActiveSheet()->setCellValue('F9', "Pos 3");
    $spreadsheet->getActiveSheet()->setCellValue('G9', ": " . $data_header["op3_name"]);
    $spreadsheet->getActiveSheet()->setCellValue('F10', "Pos 4");
    $spreadsheet->getActiveSheet()->setCellValue('G10', ": " . $data_header["op4_name"]);

    $spreadsheet->getActiveSheet()->setCellValue('I4', "Model");
    foreach ($dies_list as $key => $value) {
      $spreadsheet->getActiveSheet()->setCellValue('I' . ($key + 5), $value["dies_id"]);
    }
    $spreadsheet->getActiveSheet()->setCellValue('J4', "Qty Target Terplanning");
    foreach ($dies_list as $key => $value) {
      $spreadsheet->getActiveSheet()->setCellValue('J' . ($key + 5), $value["pln_qty"]);
    }

    $spreadsheet->getActiveSheet()->setCellValue('A12', "Production Time");
    $spreadsheet->getActiveSheet()->setCellValue('B12', "Nett Operasi");
    $spreadsheet->getActiveSheet()->setCellValue('C12', "Qty Planning");
    $spreadsheet->getActiveSheet()->setCellValue('D12', "Qty OK");
    $spreadsheet->getActiveSheet()->setCellValue('E12', "Dies");
    $spreadsheet->getActiveSheet()->setCellValue('F12', "Jam Stop");
    $spreadsheet->getActiveSheet()->setCellValue('G12', "Konten Stop");
    $spreadsheet->getActiveSheet()->setCellValue('H12', "Stop Time");
    $spreadsheet->getActiveSheet()->setCellValue('I12', "Kategori");
    $spreadsheet->getActiveSheet()->setCellValue('J12', "Stop Type");
    $spreadsheet->getActiveSheet()->setCellValue('K12', "Konten Penanganan");
    $spreadsheet->getActiveSheet()->setCellValue('L12', "Mesin");
    $spreadsheet->getActiveSheet()->setCellValue('M12', "Eksekutor");

    $spreadsheet->getActiveSheet()->setCellValue("O11", "RIL");
    $spreadsheet->getActiveSheet()->setCellValue("O12", "Jam");
    $spreadsheet->getActiveSheet()->setCellValue("P12", "Dent");
    $spreadsheet->getActiveSheet()->setCellValue("Q12", "Scratch");
    $spreadsheet->getActiveSheet()->setCellValue("R12", "Dantsuki");
    $spreadsheet->getActiveSheet()->setCellValue("S12", "Work Contact");
    $spreadsheet->getActiveSheet()->setCellValue("T12", "Step");
    $spreadsheet->getActiveSheet()->setCellValue("U12", "Tool Patah");
    $spreadsheet->getActiveSheet()->setCellValue("V12", "Deflection NG")->getStyle("R11")->getAlignment()->setWrapText(true);
    $spreadsheet->getActiveSheet()->setCellValue("W12", "Kontaminasi Coolant")->getStyle("S11")->getAlignment()->setWrapText(true);
    $spreadsheet->getActiveSheet()->setCellValue("X12", "Bibiri");
    $spreadsheet->getActiveSheet()->setCellValue("Y12", "1/2 Proses");
    $spreadsheet->getActiveSheet()->setCellValue("Z12", "DLL")->getStyle("AC11")->getAlignment()->setWrapText(true);

    $spreadsheet->getActiveSheet()->setCellValue('AB11', "ROL");
    $spreadsheet->getActiveSheet()->setCellValue('AB12', "Jam");
    $spreadsheet->getActiveSheet()->setCellValue('AC12', "Porosity");
    $spreadsheet->getActiveSheet()->setCellValue('AD12', "Peeling");
    $spreadsheet->getActiveSheet()->setCellValue('AE12', "Kurokawa");
    $spreadsheet->getActiveSheet()->setCellValue('AF12', "Kontaminasi");
    $spreadsheet->getActiveSheet()->setCellValue('AG12', "Leak O/P");
    $spreadsheet->getActiveSheet()->setCellValue('AH12', "Leak W/P");
    $spreadsheet->getActiveSheet()->setCellValue('AI12', "Leak General");
    $spreadsheet->getActiveSheet()->setCellValue('AJ12', "Crack");
    $spreadsheet->getActiveSheet()->setCellValue('AK12', "Burrysasi");
    $spreadsheet->getActiveSheet()->setCellValue('AL12', "Trial");
    $spreadsheet->getActiveSheet()->setCellValue('AM12', "DLL");

    $i = 0;
    foreach ($data["list"] as $head) {
      $i++;
      $spreadsheet->getActiveSheet()->setCellValue('A' . ($i + 12), $head["time_start"] . " - " . $head["time_end"]);
      $spreadsheet->getActiveSheet()->setCellValue('B' . ($i + 12), $head["prd_time"]);
      $spreadsheet->getActiveSheet()->setCellValue('C' . ($i + 12), $head["pln_qty"]);
      $spreadsheet->getActiveSheet()->setCellValue('D' . ($i + 12), $head["prd_qty"]);
      $spreadsheet->getActiveSheet()->setCellValue('E' . ($i + 12), $head["name1"]);
      // $seq1 = $i + 100;
      $data_stop = $class2->getStopList($line_id, $prd_dt, $shift, $head["prd_seq"]);
      $stop_exe = $class2->getStopExeReport($line_id, $prd_dt, $shift, $head["prd_seq"]);
      $stop_mach = $class2->getStopMesinReport($line_id, $prd_dt, $shift, $head["prd_seq"]);
      foreach ($data_stop as $detail) {
        $exec = array();
        $machs = array();
        $spreadsheet->getActiveSheet()->setCellValue('F' . ($i + 12), $detail["start_time"]);
        $spreadsheet->getActiveSheet()->setCellValue('G' . ($i + 12), $detail["stop_name"]);
        $spreadsheet->getActiveSheet()->setCellValue('H' . ($i + 12), $detail["stop_time"]);
        $spreadsheet->getActiveSheet()->setCellValue('I' . ($i + 12), $detail["type4"]);
        if ($detail["stop_type"] == "P") {
          $spreadsheet->getActiveSheet()->setCellValue('J' . ($i + 12), "Planned");
        } else {
          $spreadsheet->getActiveSheet()->setCellValue('J' . ($i + 12), "Unplanned");
        }
        // $spreadsheet->getActiveSheet()->setCellValue('G' . ($i + 12), $detail["stop_time"]);
        $spreadsheet->getActiveSheet()->setCellValue('K' . ($i + 12), $detail["remarks"]);
        foreach ($stop_exe as $exe) {
          if ($exe["stop_seq"] == $detail["stop_seq"] && $exe["prd_seq"] == $detail["prd_seq"]) {
            $exec[] = $exe["name1"];
            // $spreadsheet->getActiveSheet()->setCellValue('J' . ($i + 12), $detail["stop_name"] . " - " . $exe["member_name"]);
          }
        }
        foreach ($stop_mach as $mach) {
          if ($mach["stop_seq"] == $detail["stop_seq"] && $mach["prd_seq"] == $detail["prd_seq"]) {
            $machs[] = $mach["mach_id"];
            // $spreadsheet->getActiveSheet()->setCellValue('J' . ($i + 12), $detail["stop_name"] . " - " . $exe["member_name"]);
          }
        }
        $spreadsheet->getActiveSheet()->setCellValue('L' . ($i + 12), implode(", ", $machs));
        $spreadsheet->getActiveSheet()->setCellValue('M' . ($i + 12), implode(", ", $exec));
        $i++;
      }

      $j = 0;
      $ngril = $class->getList4($line_id, $prd_dt, $shift, $head["prd_seq"]);
      foreach ($ngril as $key => $ril) {
        $spreadsheet->getActiveSheet()->setCellValue('O' . ($key + 13), $ril["time"]);
        $spreadsheet->getActiveSheet()->setCellValue('P' . ($key + 13), $ril["ng_ril1"]);
        $spreadsheet->getActiveSheet()->setCellValue('Q' . ($key + 13), $ril["ng_ril2"]);
        $spreadsheet->getActiveSheet()->setCellValue('R' . ($key + 13), $ril["ng_ril3"]);
        $spreadsheet->getActiveSheet()->setCellValue('S' . ($key + 13), $ril["ng_ril4"]);
        $spreadsheet->getActiveSheet()->setCellValue('T' . ($key + 13), $ril["ng_ril5"]);
        $spreadsheet->getActiveSheet()->setCellValue('U' . ($key + 13), $ril["ng_ril6"]);
        $spreadsheet->getActiveSheet()->setCellValue('V' . ($key + 13), $ril["ng_ril7"]);
        $spreadsheet->getActiveSheet()->setCellValue('W' . ($key + 13), $ril["ng_ril8"]);
        $spreadsheet->getActiveSheet()->setCellValue('X' . ($key + 13), $ril["ng_ril9"]);
        $spreadsheet->getActiveSheet()->setCellValue('Y' . ($key + 13), $ril["ng_ril10"]);
        $spreadsheet->getActiveSheet()->setCellValue('Z' . ($key + 13), $ril["ng_ril11"]);

        $spreadsheet->getActiveSheet()->setCellValue('AB' . (13 + $key), $ril["time"]);
        $spreadsheet->getActiveSheet()->setCellValue('AC' . (13 + $key), $ril["ng_rol1"]);
        $spreadsheet->getActiveSheet()->setCellValue('AD' . (13 + $key), $ril["ng_rol2"]);
        $spreadsheet->getActiveSheet()->setCellValue('AE' . (13 + $key), $ril["ng_rol3"]);
        $spreadsheet->getActiveSheet()->setCellValue('AF' . (13 + $key), $ril["ng_rol4"]);
        $spreadsheet->getActiveSheet()->setCellValue('AG' . (13 + $key), $ril["ng_rol5"]);
        $spreadsheet->getActiveSheet()->setCellValue('AH' . (13 + $key), $ril["ng_rol6"]);
        $spreadsheet->getActiveSheet()->setCellValue('AI' . (13 + $key), $ril["ng_rol7"]);
        $spreadsheet->getActiveSheet()->setCellValue('AJ' . (13 + $key), $ril["ng_rol8"]);
        $spreadsheet->getActiveSheet()->setCellValue('AK' . (13 + $key), $ril["ng_rol9"]);
        $spreadsheet->getActiveSheet()->setCellValue('AL' . (13 + $key), $ril["ng_rol10"]);
        $spreadsheet->getActiveSheet()->setCellValue('AM' . (13 + $key), $ril["ng_rol11"]);
        $j++;
      }
      $spreadsheet->getActiveSheet()->setCellValue('O' . ($j + 13), "Total");
      $spreadsheet->getActiveSheet()->setCellValue('P' . ($j + 13), array_sum(array_column($ngril, "ng_ril1")));
      $spreadsheet->getActiveSheet()->setCellValue('Q' . ($j + 13), array_sum(array_column($ngril, "ng_ril2")));
      $spreadsheet->getActiveSheet()->setCellValue('R' . ($j + 13), array_sum(array_column($ngril, "ng_ril3")));
      $spreadsheet->getActiveSheet()->setCellValue('S' . ($j + 13), array_sum(array_column($ngril, "ng_ril4")));
      $spreadsheet->getActiveSheet()->setCellValue('T' . ($j + 13), array_sum(array_column($ngril, "ng_ril5")));
      $spreadsheet->getActiveSheet()->setCellValue('U' . ($j + 13), array_sum(array_column($ngril, "ng_ril6")));
      $spreadsheet->getActiveSheet()->setCellValue('V' . ($j + 13), array_sum(array_column($ngril, "ng_ril7")));
      $spreadsheet->getActiveSheet()->setCellValue('W' . ($j + 13), array_sum(array_column($ngril, "ng_ril8")));
      $spreadsheet->getActiveSheet()->setCellValue('X' . ($j + 13), array_sum(array_column($ngril, "ng_ril9")));
      $spreadsheet->getActiveSheet()->setCellValue('Y' . ($j + 13), array_sum(array_column($ngril, "ng_ril10")));
      $spreadsheet->getActiveSheet()->setCellValue('Z' . ($j + 13), array_sum(array_column($ngril, "ng_ril11")));

      $spreadsheet->getActiveSheet()->setCellValue('AB' . (13 + $j), "Total");
      $spreadsheet->getActiveSheet()->setCellValue('AC' . (13 + $j), array_sum(array_column($ngril, "ng_rol1")));
      $spreadsheet->getActiveSheet()->setCellValue('AD' . (13 + $j), array_sum(array_column($ngril, "ng_rol2")));
      $spreadsheet->getActiveSheet()->setCellValue('AE' . (13 + $j), array_sum(array_column($ngril, "ng_rol3")));
      $spreadsheet->getActiveSheet()->setCellValue('AF' . (13 + $j), array_sum(array_column($ngril, "ng_rol4")));
      $spreadsheet->getActiveSheet()->setCellValue('AG' . (13 + $j), array_sum(array_column($ngril, "ng_rol5")));
      $spreadsheet->getActiveSheet()->setCellValue('AH' . (13 + $j), array_sum(array_column($ngril, "ng_rol6")));
      $spreadsheet->getActiveSheet()->setCellValue('AI' . (13 + $j), array_sum(array_column($ngril, "ng_rol7")));
      $spreadsheet->getActiveSheet()->setCellValue('AJ' . (13 + $j), array_sum(array_column($ngril, "ng_rol8")));
      $spreadsheet->getActiveSheet()->setCellValue('AK' . (13 + $j), array_sum(array_column($ngril, "ng_rol9")));
      $spreadsheet->getActiveSheet()->setCellValue('AL' . (13 + $j), array_sum(array_column($ngril, "ng_rol10")));
      $spreadsheet->getActiveSheet()->setCellValue('AM' . (13 + $j), array_sum(array_column($ngril, "ng_rol11")));
    }

    $spreadsheet->getActiveSheet()->mergeCells("A" . ($i + 14) . ":A" . ($i + 15) . "")->setCellValue('A' . ($i + 14), "Model");
    $spreadsheet->getActiveSheet()->mergeCells("B" . ($i + 14) . ":B" . ($i + 15) . "")->setCellValue('B' . ($i + 14), "Dies");
    $spreadsheet->getActiveSheet()->mergeCells("C" . ($i + 14) . ":C" . ($i + 15) . "")->setCellValue('C' . ($i + 14), "Waktu Kerja/Shift");
    $spreadsheet->getActiveSheet()->mergeCells("D" . ($i + 14) . ":D" . ($i + 15) . "")->setCellValue('D' . ($i + 14), "Losstime Planned");
    $spreadsheet->getActiveSheet()->mergeCells("E" . ($i + 14) . ":E" . ($i + 15) . "")->setCellValue('E' . ($i + 14), "Nett Total Operasi");
    $spreadsheet->getActiveSheet()->mergeCells("F" . ($i + 14) . ":F" . ($i + 15) . "")->setCellValue('F' . ($i + 14), "Nett OK Lastman");
    $spreadsheet->getActiveSheet()->mergeCells("G" . ($i + 14) . ":L" . ($i + 14) . "")->setCellValue('G' . ($i + 14), "LOSSTIME UNPLANNED");
    $spreadsheet->getActiveSheet()->setCellValue('G' . ($i + 15), "SET UP");
    $spreadsheet->getActiveSheet()->setCellValue('H' . ($i + 15), "DANDORI");
    $spreadsheet->getActiveSheet()->setCellValue('I' . ($i + 15), "PROBLEM MESIN");
    $spreadsheet->getActiveSheet()->setCellValue('J' . ($i + 15), "OTHERS");
    $spreadsheet->getActiveSheet()->setCellValue('K' . ($i + 15), "5S");
    $spreadsheet->getActiveSheet()->setCellValue('L' . ($i + 15), "BARATSUKI");

    $spreadsheet->getActiveSheet()->mergeCells("M" . ($i + 14) . ":M" . ($i + 15) . "")->setCellValue('M' . ($i + 14), "Total Losstime Unplanned");
    $spreadsheet->getActiveSheet()->mergeCells("N" . ($i + 14) . ":N" . ($i + 15) . "")->setCellValue('N' . ($i + 14), "Qty Produksi Mesin");
    $spreadsheet->getActiveSheet()->mergeCells("O" . ($i + 14) . ":O" . ($i + 15) . "")->setCellValue('O' . ($i + 14), "Qty OK Lastman");
    $spreadsheet->getActiveSheet()->mergeCells("P" . ($i + 14) . ":P" . ($i + 15) . "")->setCellValue('P' . ($i + 14), "RIL");
    $spreadsheet->getActiveSheet()->mergeCells("Q" . ($i + 14) . ":Q" . ($i + 15) . "")->setCellValue('Q' . ($i + 14), "ROL");
    $spreadsheet->getActiveSheet()->mergeCells('R' . ($i + 14) . ':R' . ($i + 15) . '')->setCellValue('R' . ($i + 14), "WIP");
    $spreadsheet->getActiveSheet()->mergeCells('S' . ($i + 14) . ':S' . ($i + 15) . '')->setCellValue('S' . ($i + 14), "Efficiency %");
    $spreadsheet->getActiveSheet()->mergeCells('T' . ($i + 14) . ':T' . ($i + 15) . '')->setCellValue('T' . ($i + 14), "Losstime %");
    $spreadsheet->getActiveSheet()->mergeCells('U' . ($i + 14) . ':U' . ($i + 15) . '')->setCellValue('U' . ($i + 14), "RIL %");
    $spreadsheet->getActiveSheet()->mergeCells('V' . ($i + 14) . ':V' . ($i + 15) . '')->setCellValue('V' . ($i + 14), "ROL %");
    $spreadsheet->getActiveSheet()->mergeCells('W' . ($i + 14) . ':W' . ($i + 15) . '')->setCellValue('W' . ($i + 14), "WIP %");
    $spreadsheet->getActiveSheet()->mergeCells('X' . ($i + 14) . ':X' . ($i + 15) . '')->setCellValue('X' . ($i + 14), "Total %");

    $k = 0;
    foreach ($data2["list"] as $key => $value) {
      $spreadsheet->getActiveSheet()->setCellValue('A' . ($i + 16 + $key), $value["group_id"] . " " . $value["model_id"]);
      $spreadsheet->getActiveSheet()->setCellValue('B' . ($i + 16 + $key), $value["dies_no"]);
      $spreadsheet->getActiveSheet()->setCellValue('C' . ($i + 16 + $key), $value["waktu_shift"]);
      $spreadsheet->getActiveSheet()->setCellValue('D' . ($i + 16 + $key), $value["loss_time_p"]);
      $spreadsheet->getActiveSheet()->setCellValue('E' . ($i + 16 + $key), $value["prd_time"]);
      $spreadsheet->getActiveSheet()->setCellValue('F' . ($i + 16 + $key), $value["nett"]);
      $spreadsheet->getActiveSheet()->setCellValue('G' . ($i + 16 + $key), $value["setup"]);
      $spreadsheet->getActiveSheet()->setCellValue('H' . ($i + 16 + $key), $value["dandori"]);
      $spreadsheet->getActiveSheet()->setCellValue('I' . ($i + 16 + $key), $value["mesin"]);
      $spreadsheet->getActiveSheet()->setCellValue('J' . ($i + 16 + $key), $value["other"]);
      $spreadsheet->getActiveSheet()->setCellValue('K' . ($i + 16 + $key), $value["limas"]);
      $spreadsheet->getActiveSheet()->setCellValue('L' . ($i + 16 + $key), $value["baratsuki"]);

      $spreadsheet->getActiveSheet()->setCellValue('M' . ($i + 16 + $key), $value["loss_time"]);
      $spreadsheet->getActiveSheet()->setCellValue('N' . ($i + 16 + $key), $value["tot_qty"]);
      $spreadsheet->getActiveSheet()->setCellValue('O' . ($i + 16 + $key), $value["prd_qty"]);
      $spreadsheet->getActiveSheet()->setCellValue('P' . ($i + 16 + $key), $value["ng_ril"]);
      $spreadsheet->getActiveSheet()->setCellValue('Q' . ($i + 16 + $key), $value["ng_rol"]);
      $spreadsheet->getActiveSheet()->setCellValue('R' . ($i + 16 + $key), $value["wip"]);
      $spreadsheet->getActiveSheet()->setCellValue('S' . ($i + 16 + $key), $value["eff"]);
      $spreadsheet->getActiveSheet()->setCellValue('T' . ($i + 16 + $key), $value["loss%"]);
      $spreadsheet->getActiveSheet()->setCellValue('U' . ($i + 16 + $key), $value["ril%"]);
      $spreadsheet->getActiveSheet()->setCellValue('V' . ($i + 16 + $key), $value["rol%"]);
      $spreadsheet->getActiveSheet()->setCellValue('W' . ($i + 16 + $key), $value["wip%"]);
      $spreadsheet->getActiveSheet()->setCellValue('X' . ($i + 16 + $key), $value["total%"]);
      $spreadsheet->getActiveSheet()->getStyle('A' . ($i + 16 + $key) . ':X' . ($i + 16 + $key))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
      $k++;
    }
    $eff1 = round(array_sum(array_column($data2["list"], "prd_qty")) * array_sum(array_column($data2["list"], "cctime")) / 60 / array_sum(array_column($data2["list"], "prd_time")) * 100,2);
    $loss = round(array_sum(array_column($data2["list"], "loss_time")) / array_sum(array_column($data2["list"], "prd_time")) * 100,2);
    $ril = round(array_sum(array_column($data2["list"], "ng_ril")) * array_sum(array_column($data2["list"], "cctime")) / 60 / array_sum(array_column($data2["list"], "prd_time")) * 100,2);
    $rol = round(array_sum(array_column($data2["list"], "ng_rol")) * array_sum(array_column($data2["list"], "cctime")) / 60 / array_sum(array_column($data2["list"], "prd_time")) * 100,2);
    $wip = round(array_sum(array_column($data2["list"], "wip")) * array_sum(array_column($data2["list"], "cctime")) / 60 / array_sum(array_column($data2["list"], "prd_time")) * 100,2);
    $total1 = round($loss + $ril + $rol + $wip + $eff1,2);
    $spreadsheet->getActiveSheet()->setCellValue('A' . ($i + 16 + $k), "Total");
    $spreadsheet->getActiveSheet()->setCellValue('B' . ($i + 16 + $k), "");
    $spreadsheet->getActiveSheet()->setCellValue('C' . ($i + 16 + $k), array_sum(array_column($data2["list"], "waktu_shift")));
    $spreadsheet->getActiveSheet()->setCellValue('D' . ($i + 16 + $k), array_sum(array_column($data2["list"], "loss_time_p")));
    $spreadsheet->getActiveSheet()->setCellValue('E' . ($i + 16 + $k), array_sum(array_column($data2["list"], "prd_time")));
    $spreadsheet->getActiveSheet()->setCellValue('F' . ($i + 16 + $k), array_sum(array_column($data2["list"], "prd_qty")) * $data["list"][0]["cctime"] / 60);
    $spreadsheet->getActiveSheet()->setCellValue('G' . ($i + 16 + $k), array_sum(array_column($data2["list"], "setup")));
    $spreadsheet->getActiveSheet()->setCellValue('H' . ($i + 16 + $k), array_sum(array_column($data2["list"], "dandori")));
    $spreadsheet->getActiveSheet()->setCellValue('I' . ($i + 16 + $k), array_sum(array_column($data2["list"], "mesin")));
    $spreadsheet->getActiveSheet()->setCellValue('J' . ($i + 16 + $k), array_sum(array_column($data2["list"], "other")));
    $spreadsheet->getActiveSheet()->setCellValue('K' . ($i + 16 + $k), array_sum(array_column($data2["list"], "limas")));
    $spreadsheet->getActiveSheet()->setCellValue('L' . ($i + 16 + $k), array_sum(array_column($data2["list"], "baratsuki")));
    $spreadsheet->getActiveSheet()->setCellValue('M' . ($i + 16 + $k), array_sum(array_column($data2["list"], "loss_time")));
    $spreadsheet->getActiveSheet()->setCellValue('N' . ($i + 16 + $k), array_sum(array_column($data2["list"], "tot_qty")));
    $spreadsheet->getActiveSheet()->setCellValue('O' . ($i + 16 + $k), array_sum(array_column($data2["list"], "prd_qty")));
    $spreadsheet->getActiveSheet()->setCellValue('P' . ($i + 16 + $k), array_sum(array_column($data2["list"], "ng_ril")));
    $spreadsheet->getActiveSheet()->setCellValue('Q' . ($i + 16 + $k), array_sum(array_column($data2["list"], "ng_rol")));
    $spreadsheet->getActiveSheet()->setCellValue('R' . ($i + 16 + $k), array_sum(array_column($data2["list"], "wip")));
    $spreadsheet->getActiveSheet()->setCellValue('S' . ($i + 16 + $k), $eff1);
    $spreadsheet->getActiveSheet()->setCellValue('T' . ($i + 16 + $k), $loss);
    $spreadsheet->getActiveSheet()->setCellValue('U' . ($i + 16 + $k), $ril);
    $spreadsheet->getActiveSheet()->setCellValue('V' . ($i + 16 + $k), $rol);
    $spreadsheet->getActiveSheet()->setCellValue('W' . ($i + 16 + $k), $wip);
    $spreadsheet->getActiveSheet()->setCellValue('X' . ($i + 16 + $k), $total1);

    $spreadsheet->getActiveSheet()->getStyle('A1')->getFont()->setBold(true)->setSize(24);
    $spreadsheet->getActiveSheet()->getStyle('A12:M12')->getFont()->setBold(true);
    $spreadsheet->getActiveSheet()->getStyle('AB11')->getFont()->setBold(true);
    $spreadsheet->getActiveSheet()->getStyle('AB11')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('O11')->getFont()->setBold(true);
    $spreadsheet->getActiveSheet()->getStyle('O11')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('AB')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('I4:J8')->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('I' . ($i + 14))->getAlignment()->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('I13:I' . ($i + 12))->getAlignment()->setWrapText(true);
    $spreadsheet->getActiveSheet()->getStyle('A12:AM' . ($i + 17))->getAlignment()->setVertical('center')->setHorizontal('center');
    $spreadsheet->getActiveSheet()->getStyle('A4:D6')->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('F4:G10')->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('AB11:AM11')->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('O11:Z11')->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('A13:M' . ($i + 12))->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('A13:M' . ($i + 12))->getBorders()->getVertical()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('O13:Z' . ($i + 12))->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('O13:Z' . ($i + 12))->getBorders()->getVertical()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('AB13:AM' . ($i + 12))->getBorders()->getOutline()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('AB13:AM' . ($i + 12))->getBorders()->getVertical()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('A' . ($i + 14) . ':X' . ($i + 15))->getFont()->setBold(true);
    $spreadsheet->getActiveSheet()->getStyle('A' . ($i + 14) . ':X' . ($i + 15))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('A12:M12')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('O12:Z12')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $spreadsheet->getActiveSheet()->getStyle('AB12:AM12')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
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