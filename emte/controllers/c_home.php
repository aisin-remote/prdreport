<?php
if ($action == "home") {
  $template["group"] = "Home";
  $template["menu"] = "Dashboard";
  $group = new ChecklistGroup();
  $checkItem = new ChecklistItem();
  $group_list = $group->getList();
  $item_list = $checkItem->getList($group_list[0]["grp_id"]);
  require(TEMPLATE_PATH . "/t_home.php");
}

if ($action == "home2") {
  $template["group"] = "Dashboard";
  $template["menu"] = "Summary Weekly";
  $class = new Summary();

  $date = date('Y-m');
  if (!empty($_GET["imonth"])) {
    $date = $_GET["imonth"];
  }

  $start_date1 = date("Y-m-01", strtotime($date));
  $end_date1 = date("Y-m-d", strtotime(date($start_date1) . '+7 day'));

  $start_date2 = date("Y-m-d", strtotime(date($end_date1) . '+1 day'));
  $end_date2 = date("Y-m-d", strtotime(date($start_date2) . '+7 day'));

  $start_date3 = date("Y-m-d", strtotime(date($end_date2) . '+1 day'));
  $end_date3 = date("Y-m-d", strtotime(date($start_date3) . '+7 day'));

  $start_date4 = date("Y-m-d", strtotime(date($end_date3) . '+1 day'));
  $end_date4 = date("Y-m-t", strtotime($date));

  // Convert date strings to Unix timestamps
  $start_timestamp = strtotime($start_date4);
  $end_timestamp = strtotime($end_date4);

  // Calculate the difference in seconds
  $seconds_diff = $end_timestamp - $start_timestamp;

  // Convert seconds to days
  $week4_days = floor($seconds_diff / (60 * 60 * 24));
  $week4_start_day = floatval(date("d", strtotime(date($end_date3) . '+1 day')));

  $data1["list"] = $class->getSummary1($start_date1, $end_date1);
  $data2["list"] = $class->getSummary2($start_date2, $end_date2);
  $data3["list"] = $class->getSummary3($start_date3, $end_date3);
  $data4["list"] = $class->getSummary4($start_date4, $end_date4);

  if (isset($_GET["excel"])) {
    require_once 'classes/PHPExcel.php';
    require_once 'classes/PHPExcel/IOFactory.php';

    $fileName = 'Report Weekly Summary';
    $objPHPExcel = new PHPExcel();

    // Sheet 1 for data from $data["list"]
    $sheet1 = $objPHPExcel->getActiveSheet();
    $sheet1->setTitle("Report Weekly Summary");

    $sheet1->setCellValue('A1', 'Month')
      ->setCellValue('A2', 'Periode')
      ->setCellValue('A3', 'Date')
      ->setCellValue('A4', 'Shift')
      ->setCellValue('A5', 'Waktu Check')
      ->setCellValue('A6', 'Result')
      ->setCellValue('A7', 'Judgement')

      ->setCellValue('A9', 'Month')
      ->setCellValue('A10', 'Periode')
      ->setCellValue('A11', 'Date')
      ->setCellValue('A12', 'Shift')
      ->setCellValue('A13', 'Waktu Check')
      ->setCellValue('A14', 'Result')
      ->setCellValue('A15', 'Judgement')

      ->setCellValue('A17', 'Month')
      ->setCellValue('A18', 'Periode')
      ->setCellValue('A19', 'Date')
      ->setCellValue('A20', 'Shift')
      ->setCellValue('A21', 'Waktu Check')
      ->setCellValue('A22', 'Result')
      ->setCellValue('A23', 'Judgement')

      ->setCellValue('A25', 'Month')
      ->setCellValue('A26', 'Periode')
      ->setCellValue('A27', 'Date')
      ->setCellValue('A28', 'Shift')
      ->setCellValue('A29', 'Waktu Check')
      ->setCellValue('A30', 'Result')
      ->setCellValue('A31', 'Judgement');
    $sheet1->getStyle('A1:A31')->getFont()->setBold(true);
    
    $excel_data1 = $data1["list"];

    //Month1
    $sheet1->setCellValue('B1', "$date");
    $sheet1->mergeCells('B1:AG1');
    //Month2
    $sheet1->setCellValue('B9', "$date");
    $sheet1->mergeCells('B9:AG9');
    //Month3
    $sheet1->setCellValue('B17', "$date");
    $sheet1->mergeCells('B17:AG17');
    //Month4
    $sheet1->setCellValue('B25', "$date");
    $sheet1->mergeCells('B25:AG25');

    //Week1
    $sheet1->setCellValue('B2', "Weeks 1");
    $sheet1->mergeCells('B2:AG2');
    //Week2
    $sheet1->setCellValue('B10', "Weeks 2");
    $sheet1->mergeCells('B10:AG10');
    //Week3
    $sheet1->setCellValue('B18', "Weeks 3");
    $sheet1->mergeCells('B18:AG18');
    //Week4
    $sheet1->setCellValue('B26', "Weeks 4");
    $sheet1->mergeCells('B26:AG26');

    //Date1
    $sheet1->setCellValue('B3', "1");
    $sheet1->mergeCells('B3:E3');
    $sheet1->setCellValue('F3', "2");
    $sheet1->mergeCells('F3:I3');
    $sheet1->setCellValue('J3', "3");
    $sheet1->mergeCells('J3:M3');
    $sheet1->setCellValue('N3', "4");
    $sheet1->mergeCells('N3:Q3');
    $sheet1->setCellValue('R3', "5");
    $sheet1->mergeCells('R3:U3');
    $sheet1->setCellValue('V3', "6");
    $sheet1->mergeCells('V3:Y3');
    $sheet1->setCellValue('Z3', "7");
    $sheet1->mergeCells('Z3:AC3');
    $sheet1->setCellValue('AD3', "8");
    $sheet1->mergeCells('AD3:AG3');
    //Date2
    $sheet1->setCellValue('B11', "9");
    $sheet1->mergeCells('B11:E11');
    $sheet1->setCellValue('F11', "10");
    $sheet1->mergeCells('F11:I11');
    $sheet1->setCellValue('J11', "11");
    $sheet1->mergeCells('J11:M11');
    $sheet1->setCellValue('N11', "12");
    $sheet1->mergeCells('N11:Q11');
    $sheet1->setCellValue('R11', "13");
    $sheet1->mergeCells('R11:U11');
    $sheet1->setCellValue('V11', "14");
    $sheet1->mergeCells('V11:Y11');
    $sheet1->setCellValue('Z11', "15");
    $sheet1->mergeCells('Z11:AC11');
    $sheet1->setCellValue('AD11', "16");
    $sheet1->mergeCells('AD11:AG11');    
    //Date3    
    $sheet1->setCellValue('B19', "17");
    $sheet1->mergeCells('B19:E19');
    $sheet1->setCellValue('F19', "18");
    $sheet1->mergeCells('F19:I19');
    $sheet1->setCellValue('J19', "19");
    $sheet1->mergeCells('J19:M19');
    $sheet1->setCellValue('N19', "20");
    $sheet1->mergeCells('N19:Q19');
    $sheet1->setCellValue('R19', "21");
    $sheet1->mergeCells('R19:U19');
    $sheet1->setCellValue('V19', "22");
    $sheet1->mergeCells('V19:Y19');
    $sheet1->setCellValue('Z19', "23");
    $sheet1->mergeCells('Z19:AC19');
    $sheet1->setCellValue('AD19', "24");
    $sheet1->mergeCells('AD19:AG19');
    
    //Date4
    $x = "27";
    $a = "B";
    $next_a = "";
    for ($i = 0; $i <= $week4_days; $i++) {
      $sheet1->setCellValue($a . $x, $week4_start_day);
      $next_a = $a;
      $next_a++;
      $next_a++;
      $next_a++;
      $sheet1->mergeCells($a . $x.":".$next_a . $x);
      $week4_start_day++;
      $a++;
      $a++;
      $a++;
      $a++;      
    }

    //Shift1
    $sheet1->setCellValue('B4', "Pagi");
    $sheet1->setCellValue('D4', "Malam");
    $sheet1->setCellValue('F4', "Pagi");
    $sheet1->setCellValue('H4', "Malam");
    $sheet1->setCellValue('J4', "Pagi");
    $sheet1->setCellValue('L4', "Malam");
    $sheet1->setCellValue('N4', "Pagi");
    $sheet1->setCellValue('P4', "Malam");
    $sheet1->setCellValue('R4', "Pagi");
    $sheet1->setCellValue('T4', "Malam");
    $sheet1->setCellValue('V4', "Pagi");
    $sheet1->setCellValue('X4', "Malam");
    $sheet1->setCellValue('Z4', "Pagi");
    $sheet1->setCellValue('AB4', "Malam");
    $sheet1->setCellValue('AD4', "Pagi");
    $sheet1->setCellValue('AF4', "Malam");
    $sheet1->mergeCells('B4:C4');
    $sheet1->mergeCells('D4:E4');
    $sheet1->mergeCells('F4:G4');
    $sheet1->mergeCells('H4:I4');
    $sheet1->mergeCells('J4:K4');
    $sheet1->mergeCells('L4:M4');
    $sheet1->mergeCells('N4:O4');
    $sheet1->mergeCells('P4:Q4');
    $sheet1->mergeCells('R4:S4');
    $sheet1->mergeCells('T4:U4');
    $sheet1->mergeCells('V4:W4');
    $sheet1->mergeCells('X4:Y4');
    $sheet1->mergeCells('Z4:AA4');
    $sheet1->mergeCells('AB4:AC4');
    $sheet1->mergeCells('AD4:AE4');
    $sheet1->mergeCells('AF4:AG4');
    //Shift2
    $sheet1->setCellValue('B12', "Pagi");
    $sheet1->setCellValue('D12', "Malam");
    $sheet1->setCellValue('F12', "Pagi");
    $sheet1->setCellValue('H12', "Malam");
    $sheet1->setCellValue('J12', "Pagi");
    $sheet1->setCellValue('L12', "Malam");
    $sheet1->setCellValue('N12', "Pagi");
    $sheet1->setCellValue('P12', "Malam");
    $sheet1->setCellValue('R12', "Pagi");
    $sheet1->setCellValue('T12', "Malam");
    $sheet1->setCellValue('V12', "Pagi");
    $sheet1->setCellValue('X12', "Malam");
    $sheet1->setCellValue('Z12', "Pagi");
    $sheet1->setCellValue('AB12', "Malam");
    $sheet1->setCellValue('AD12', "Pagi");
    $sheet1->setCellValue('AF12', "Malam");
    $sheet1->mergeCells('B12:C12');
    $sheet1->mergeCells('D12:E12');
    $sheet1->mergeCells('F12:G12');
    $sheet1->mergeCells('H12:I12');
    $sheet1->mergeCells('J12:K12');
    $sheet1->mergeCells('L12:M12');
    $sheet1->mergeCells('N12:O12');
    $sheet1->mergeCells('P12:Q12');
    $sheet1->mergeCells('R12:S12');
    $sheet1->mergeCells('T12:U12');
    $sheet1->mergeCells('V12:W12');
    $sheet1->mergeCells('X12:Y12');
    $sheet1->mergeCells('Z12:AA12');
    $sheet1->mergeCells('AB12:AC12');
    $sheet1->mergeCells('AD12:AE12');
    $sheet1->mergeCells('AF12:AG12');
    //Shift3
    $sheet1->setCellValue('B20', "Pagi");
    $sheet1->setCellValue('D20', "Malam");
    $sheet1->setCellValue('F20', "Pagi");
    $sheet1->setCellValue('H20', "Malam");
    $sheet1->setCellValue('J20', "Pagi");
    $sheet1->setCellValue('L20', "Malam");
    $sheet1->setCellValue('N20', "Pagi");
    $sheet1->setCellValue('P20', "Malam");
    $sheet1->setCellValue('R20', "Pagi");
    $sheet1->setCellValue('T20', "Malam");
    $sheet1->setCellValue('V20', "Pagi");
    $sheet1->setCellValue('X20', "Malam");
    $sheet1->setCellValue('Z20', "Pagi");
    $sheet1->setCellValue('AB20', "Malam");
    $sheet1->setCellValue('AD20', "Pagi");
    $sheet1->setCellValue('AF20', "Malam");
    $sheet1->mergeCells('B20:C20');
    $sheet1->mergeCells('D20:E20');
    $sheet1->mergeCells('F20:G20');
    $sheet1->mergeCells('H20:I20');
    $sheet1->mergeCells('J20:K20');
    $sheet1->mergeCells('L20:M20');
    $sheet1->mergeCells('N20:O20');
    $sheet1->mergeCells('P20:Q20');
    $sheet1->mergeCells('R20:S20');
    $sheet1->mergeCells('T20:U20');
    $sheet1->mergeCells('V20:W20');
    $sheet1->mergeCells('X20:Y20');
    $sheet1->mergeCells('Z20:AA20');
    $sheet1->mergeCells('AB20:AC20');
    $sheet1->mergeCells('AD20:AE20');
    $sheet1->mergeCells('AF20:AG20');
    //Shift4
    $x = 28;
    $a = "B";
    $next_a = "";
    for ($i = 0; $i <= $week4_days; $i++) {
      $sheet1->setCellValue($a . $x, "Pagi");
      $next_a = $a;
      $next_a++;
      $sheet1->mergeCells($a . $x.":".$next_a . $x);
      $a++;
      $a++;
      $sheet1->setCellValue($a . $x, "Malam");
      $next_a = $a;
      $next_a++;
      $sheet1->mergeCells($a . $x.":".$next_a . $x);
      $a++;
      $a++;
    }

    //Waktu check1
    $sheet1->setCellValue('B5', "First");
    $sheet1->setCellValue('C5', "Last");
    $sheet1->setCellValue('D5', "First");
    $sheet1->setCellValue('E5', "Last");
    $sheet1->setCellValue('F5', "First");
    $sheet1->setCellValue('G5', "Last");
    $sheet1->setCellValue('H5', "First");
    $sheet1->setCellValue('I5', "Last");
    $sheet1->setCellValue('J5', "First");
    $sheet1->setCellValue('K5', "Last");
    $sheet1->setCellValue('L5', "First");
    $sheet1->setCellValue('M5', "Last");
    $sheet1->setCellValue('N5', "First");
    $sheet1->setCellValue('O5', "Last");
    $sheet1->setCellValue('P5', "First");
    $sheet1->setCellValue('Q5', "Last");
    $sheet1->setCellValue('R5', "First");
    $sheet1->setCellValue('S5', "Last");
    $sheet1->setCellValue('T5', "First");
    $sheet1->setCellValue('U5', "Last");
    $sheet1->setCellValue('V5', "First");
    $sheet1->setCellValue('W5', "Last");
    $sheet1->setCellValue('X5', "First");
    $sheet1->setCellValue('Y5', "Last");
    $sheet1->setCellValue('Z5', "First");
    $sheet1->setCellValue('AA5', "Last");
    $sheet1->setCellValue('AB5', "First");
    $sheet1->setCellValue('AC5', "Last");
    $sheet1->setCellValue('AD5', "First");
    $sheet1->setCellValue('AE5', "Last");
    $sheet1->setCellValue('AF5', "First");
    $sheet1->setCellValue('AG5', "Last");
    //Waktu check2
    $sheet1->setCellValue('B13', "First");
    $sheet1->setCellValue('C13', "Last");
    $sheet1->setCellValue('D13', "First");
    $sheet1->setCellValue('E13', "Last");
    $sheet1->setCellValue('F13', "First");
    $sheet1->setCellValue('G13', "Last");
    $sheet1->setCellValue('H13', "First");
    $sheet1->setCellValue('I13', "Last");
    $sheet1->setCellValue('J13', "First");
    $sheet1->setCellValue('K13', "Last");
    $sheet1->setCellValue('L13', "First");
    $sheet1->setCellValue('M13', "Last");
    $sheet1->setCellValue('N13', "First");
    $sheet1->setCellValue('O13', "Last");
    $sheet1->setCellValue('P13', "First");
    $sheet1->setCellValue('Q13', "Last");
    $sheet1->setCellValue('R13', "First");
    $sheet1->setCellValue('S13', "Last");
    $sheet1->setCellValue('T13', "First");
    $sheet1->setCellValue('U13', "Last");
    $sheet1->setCellValue('V13', "First");
    $sheet1->setCellValue('W13', "Last");
    $sheet1->setCellValue('X13', "First");
    $sheet1->setCellValue('Y13', "Last");
    $sheet1->setCellValue('Z13', "First");
    $sheet1->setCellValue('AA13', "Last");
    $sheet1->setCellValue('AB13', "First");
    $sheet1->setCellValue('AC13', "Last");
    $sheet1->setCellValue('AD13', "First");
    $sheet1->setCellValue('AE13', "Last");
    $sheet1->setCellValue('AF13', "First");
    $sheet1->setCellValue('AG13', "Last");
    //Waktu check3
    $sheet1->setCellValue('B21', "First");
    $sheet1->setCellValue('C21', "Last");
    $sheet1->setCellValue('D21', "First");
    $sheet1->setCellValue('E21', "Last");
    $sheet1->setCellValue('F21', "First");
    $sheet1->setCellValue('G21', "Last");
    $sheet1->setCellValue('H21', "First");
    $sheet1->setCellValue('I21', "Last");
    $sheet1->setCellValue('J21', "First");
    $sheet1->setCellValue('K21', "Last");
    $sheet1->setCellValue('L21', "First");
    $sheet1->setCellValue('M21', "Last");
    $sheet1->setCellValue('N21', "First");
    $sheet1->setCellValue('O21', "Last");
    $sheet1->setCellValue('P21', "First");
    $sheet1->setCellValue('Q21', "Last");
    $sheet1->setCellValue('R21', "First");
    $sheet1->setCellValue('S21', "Last");
    $sheet1->setCellValue('T21', "First");
    $sheet1->setCellValue('U21', "Last");
    $sheet1->setCellValue('V21', "First");
    $sheet1->setCellValue('W21', "Last");
    $sheet1->setCellValue('X21', "First");
    $sheet1->setCellValue('Y21', "Last");
    $sheet1->setCellValue('Z21', "First");
    $sheet1->setCellValue('AA21', "Last");
    $sheet1->setCellValue('AB21', "First");
    $sheet1->setCellValue('AC21', "Last");
    $sheet1->setCellValue('AD21', "First");
    $sheet1->setCellValue('AE21', "Last");
    $sheet1->setCellValue('AF21', "First");
    $sheet1->setCellValue('AG21', "Last");
    //Waktu check4
    $x = 29;
    $a = "B";
    for ($i = 0; $i <= $week4_days; $i++) {
      $sheet1->setCellValue($a . $x, "First");
      $a++;
      $sheet1->setCellValue($a . $x, "Last");
      $a++;
      $sheet1->setCellValue($a . $x, "First");
      $a++;
      $sheet1->setCellValue($a . $x, "Last");
      $a++;
    }

    //Result1
    $sheet1->setCellValue('B6', $data1["list"][0]["ok_qty"] . (!empty($data1["list"][0]["ok_qty"]) ? "/" : "") . $data1["list"][0]["tot_qty"]);
    $sheet1->setCellValue('C6', $data1["list"][1]["ok_qty"] . (!empty($data1["list"][1]["ok_qty"]) ? "/" : "") . $data1["list"][1]["tot_qty"]);
    $sheet1->setCellValue('D6', $data1["list"][2]["ok_qty"] . (!empty($data1["list"][2]["ok_qty"]) ? "/" : "") . $data1["list"][2]["tot_qty"]);
    $sheet1->setCellValue('E6', $data1["list"][3]["ok_qty"] . (!empty($data1["list"][3]["ok_qty"]) ? "/" : "") . $data1["list"][3]["tot_qty"]);
    $sheet1->setCellValue('F6', $data1["list"][4]["ok_qty"] . (!empty($data1["list"][4]["ok_qty"]) ? "/" : "") . $data1["list"][4]["tot_qty"]);
    $sheet1->setCellValue('G6', $data1["list"][5]["ok_qty"] . (!empty($data1["list"][5]["ok_qty"]) ? "/" : "") . $data1["list"][5]["tot_qty"]);
    $sheet1->setCellValue('H6', $data1["list"][6]["ok_qty"] . (!empty($data1["list"][6]["ok_qty"]) ? "/" : "") . $data1["list"][6]["tot_qty"]);
    $sheet1->setCellValue('I6', $data1["list"][7]["ok_qty"] . (!empty($data1["list"][7]["ok_qty"]) ? "/" : "") . $data1["list"][7]["tot_qty"]);
    $sheet1->setCellValue('J6', $data1["list"][8]["ok_qty"] . (!empty($data1["list"][8]["ok_qty"]) ? "/" : "") . $data1["list"][8]["tot_qty"]);
    $sheet1->setCellValue('K6', $data1["list"][9]["ok_qty"] . (!empty($data1["list"][9]["ok_qty"]) ? "/" : "") . $data1["list"][9]["tot_qty"]);
    $sheet1->setCellValue('L6', $data1["list"][10]["ok_qty"] . (!empty($data1["list"][10]["ok_qty"]) ? "/" : "") . $data1["list"][10]["tot_qty"]);
    $sheet1->setCellValue('M6', $data1["list"][11]["ok_qty"] . (!empty($data1["list"][11]["ok_qty"]) ? "/" : "") . $data1["list"][11]["tot_qty"]);
    $sheet1->setCellValue('N6', $data1["list"][12]["ok_qty"] . (!empty($data1["list"][12]["ok_qty"]) ? "/" : "") . $data1["list"][12]["tot_qty"]);
    $sheet1->setCellValue('O6', $data1["list"][13]["ok_qty"] . (!empty($data1["list"][13]["ok_qty"]) ? "/" : "") . $data1["list"][13]["tot_qty"]);
    $sheet1->setCellValue('P6', $data1["list"][14]["ok_qty"] . (!empty($data1["list"][14]["ok_qty"]) ? "/" : "") . $data1["list"][14]["tot_qty"]);
    $sheet1->setCellValue('Q6', $data1["list"][15]["ok_qty"] . (!empty($data1["list"][15]["ok_qty"]) ? "/" : "") . $data1["list"][15]["tot_qty"]);
    $sheet1->setCellValue('R6', $data1["list"][16]["ok_qty"] . (!empty($data1["list"][16]["ok_qty"]) ? "/" : "") . $data1["list"][16]["tot_qty"]);
    $sheet1->setCellValue('S6', $data1["list"][17]["ok_qty"] . (!empty($data1["list"][17]["ok_qty"]) ? "/" : "") . $data1["list"][17]["tot_qty"]);
    $sheet1->setCellValue('T6', $data1["list"][18]["ok_qty"] . (!empty($data1["list"][18]["ok_qty"]) ? "/" : "") . $data1["list"][18]["tot_qty"]);
    $sheet1->setCellValue('U6', $data1["list"][19]["ok_qty"] . (!empty($data1["list"][19]["ok_qty"]) ? "/" : "") . $data1["list"][19]["tot_qty"]);
    $sheet1->setCellValue('V6', $data1["list"][20]["ok_qty"] . (!empty($data1["list"][20]["ok_qty"]) ? "/" : "") . $data1["list"][20]["tot_qty"]);
    $sheet1->setCellValue('W6', $data1["list"][21]["ok_qty"] . (!empty($data1["list"][21]["ok_qty"]) ? "/" : "") . $data1["list"][21]["tot_qty"]);
    $sheet1->setCellValue('X6', $data1["list"][22]["ok_qty"] . (!empty($data1["list"][22]["ok_qty"]) ? "/" : "") . $data1["list"][22]["tot_qty"]);
    $sheet1->setCellValue('Y6', $data1["list"][23]["ok_qty"] . (!empty($data1["list"][23]["ok_qty"]) ? "/" : "") . $data1["list"][23]["tot_qty"]);
    $sheet1->setCellValue('Z6', $data1["list"][24]["ok_qty"] . (!empty($data1["list"][24]["ok_qty"]) ? "/" : "") . $data1["list"][24]["tot_qty"]);
    $sheet1->setCellValue('AA6', $data1["list"][25]["ok_qty"] . (!empty($data1["list"][25]["ok_qty"]) ? "/" : "") . $data1["list"][25]["tot_qty"]);
    $sheet1->setCellValue('AB6', $data1["list"][26]["ok_qty"] . (!empty($data1["list"][26]["ok_qty"]) ? "/" : "") . $data1["list"][26]["tot_qty"]);
    $sheet1->setCellValue('AC6', $data1["list"][27]["ok_qty"] . (!empty($data1["list"][27]["ok_qty"]) ? "/" : "") . $data1["list"][27]["tot_qty"]);
    $sheet1->setCellValue('AD6', $data1["list"][28]["ok_qty"] . (!empty($data1["list"][28]["ok_qty"]) ? "/" : "") . $data1["list"][28]["tot_qty"]);
    $sheet1->setCellValue('AE6', $data1["list"][29]["ok_qty"] . (!empty($data1["list"][29]["ok_qty"]) ? "/" : "") . $data1["list"][29]["tot_qty"]);
    $sheet1->setCellValue('AF6', $data1["list"][30]["ok_qty"] . (!empty($data1["list"][30]["ok_qty"]) ? "/" : "") . $data1["list"][30]["tot_qty"]);
    $sheet1->setCellValue('AG6', $data1["list"][31]["ok_qty"] . (!empty($data1["list"][31]["ok_qty"]) ? "/" : "") . $data1["list"][31]["tot_qty"]);
    //Result2
    $sheet1->setCellValue('B14', $data2["list"][0]["ok_qty"] . (!empty($data2["list"][0]["ok_qty"]) ? "/" : "") . $data2["list"][0]["tot_qty"]);
    $sheet1->setCellValue('C14', $data2["list"][1]["ok_qty"] . (!empty($data2["list"][1]["ok_qty"]) ? "/" : "") . $data2["list"][1]["tot_qty"]);
    $sheet1->setCellValue('D14', $data2["list"][2]["ok_qty"] . (!empty($data2["list"][2]["ok_qty"]) ? "/" : "") . $data2["list"][2]["tot_qty"]);
    $sheet1->setCellValue('E14', $data2["list"][3]["ok_qty"] . (!empty($data2["list"][3]["ok_qty"]) ? "/" : "") . $data2["list"][3]["tot_qty"]);
    $sheet1->setCellValue('F14', $data2["list"][4]["ok_qty"] . (!empty($data2["list"][4]["ok_qty"]) ? "/" : "") . $data2["list"][4]["tot_qty"]);
    $sheet1->setCellValue('G14', $data2["list"][5]["ok_qty"] . (!empty($data2["list"][5]["ok_qty"]) ? "/" : "") . $data2["list"][5]["tot_qty"]);
    $sheet1->setCellValue('H14', $data2["list"][6]["ok_qty"] . (!empty($data2["list"][6]["ok_qty"]) ? "/" : "") . $data2["list"][6]["tot_qty"]);
    $sheet1->setCellValue('I14', $data2["list"][7]["ok_qty"] . (!empty($data2["list"][7]["ok_qty"]) ? "/" : "") . $data2["list"][7]["tot_qty"]);
    $sheet1->setCellValue('J14', $data2["list"][8]["ok_qty"] . (!empty($data2["list"][8]["ok_qty"]) ? "/" : "") . $data2["list"][8]["tot_qty"]);
    $sheet1->setCellValue('K14', $data2["list"][9]["ok_qty"] . (!empty($data2["list"][9]["ok_qty"]) ? "/" : "") . $data2["list"][9]["tot_qty"]);
    $sheet1->setCellValue('L14', $data2["list"][10]["ok_qty"] . (!empty($data2["list"][10]["ok_qty"]) ? "/" : "") . $data2["list"][10]["tot_qty"]);
    $sheet1->setCellValue('M14', $data2["list"][11]["ok_qty"] . (!empty($data2["list"][11]["ok_qty"]) ? "/" : "") . $data2["list"][11]["tot_qty"]);
    $sheet1->setCellValue('N14', $data2["list"][12]["ok_qty"] . (!empty($data2["list"][12]["ok_qty"]) ? "/" : "") . $data2["list"][12]["tot_qty"]);
    $sheet1->setCellValue('O14', $data2["list"][13]["ok_qty"] . (!empty($data2["list"][13]["ok_qty"]) ? "/" : "") . $data2["list"][13]["tot_qty"]);
    $sheet1->setCellValue('P14', $data2["list"][14]["ok_qty"] . (!empty($data2["list"][14]["ok_qty"]) ? "/" : "") . $data2["list"][14]["tot_qty"]);
    $sheet1->setCellValue('Q14', $data2["list"][15]["ok_qty"] . (!empty($data2["list"][15]["ok_qty"]) ? "/" : "") . $data2["list"][15]["tot_qty"]);
    $sheet1->setCellValue('R14', $data2["list"][16]["ok_qty"] . (!empty($data2["list"][16]["ok_qty"]) ? "/" : "") . $data2["list"][16]["tot_qty"]);
    $sheet1->setCellValue('S14', $data2["list"][17]["ok_qty"] . (!empty($data2["list"][17]["ok_qty"]) ? "/" : "") . $data2["list"][17]["tot_qty"]);
    $sheet1->setCellValue('T14', $data2["list"][18]["ok_qty"] . (!empty($data2["list"][18]["ok_qty"]) ? "/" : "") . $data2["list"][18]["tot_qty"]);
    $sheet1->setCellValue('U14', $data2["list"][19]["ok_qty"] . (!empty($data2["list"][19]["ok_qty"]) ? "/" : "") . $data2["list"][19]["tot_qty"]);
    $sheet1->setCellValue('V14', $data2["list"][20]["ok_qty"] . (!empty($data2["list"][20]["ok_qty"]) ? "/" : "") . $data2["list"][20]["tot_qty"]);
    $sheet1->setCellValue('W14', $data2["list"][21]["ok_qty"] . (!empty($data2["list"][21]["ok_qty"]) ? "/" : "") . $data2["list"][21]["tot_qty"]);
    $sheet1->setCellValue('X14', $data2["list"][22]["ok_qty"] . (!empty($data2["list"][22]["ok_qty"]) ? "/" : "") . $data2["list"][22]["tot_qty"]);
    $sheet1->setCellValue('Y14', $data2["list"][23]["ok_qty"] . (!empty($data2["list"][23]["ok_qty"]) ? "/" : "") . $data2["list"][23]["tot_qty"]);
    $sheet1->setCellValue('Z14', $data2["list"][24]["ok_qty"] . (!empty($data2["list"][24]["ok_qty"]) ? "/" : "") . $data2["list"][24]["tot_qty"]);
    $sheet1->setCellValue('AA14', $data2["list"][25]["ok_qty"] . (!empty($data2["list"][25]["ok_qty"]) ? "/" : "") . $data2["list"][25]["tot_qty"]);
    $sheet1->setCellValue('AB14', $data2["list"][26]["ok_qty"] . (!empty($data2["list"][26]["ok_qty"]) ? "/" : "") . $data2["list"][26]["tot_qty"]);
    $sheet1->setCellValue('AC14', $data2["list"][27]["ok_qty"] . (!empty($data2["list"][27]["ok_qty"]) ? "/" : "") . $data2["list"][27]["tot_qty"]);
    $sheet1->setCellValue('AD14', $data2["list"][28]["ok_qty"] . (!empty($data2["list"][28]["ok_qty"]) ? "/" : "") . $data2["list"][28]["tot_qty"]);
    $sheet1->setCellValue('AE14', $data2["list"][29]["ok_qty"] . (!empty($data2["list"][29]["ok_qty"]) ? "/" : "") . $data2["list"][29]["tot_qty"]);
    $sheet1->setCellValue('AF14', $data2["list"][30]["ok_qty"] . (!empty($data2["list"][30]["ok_qty"]) ? "/" : "") . $data2["list"][30]["tot_qty"]);
    $sheet1->setCellValue('AG14', $data2["list"][31]["ok_qty"] . (!empty($data2["list"][31]["ok_qty"]) ? "/" : "") . $data2["list"][31]["tot_qty"]);
    //Result3
    $sheet1->setCellValue('B22', $data3["list"][0]["ok_qty"] . (!empty($data3["list"][0]["ok_qty"]) ? "/" : "") . $data3["list"][0]["tot_qty"]);
    $sheet1->setCellValue('C22', $data3["list"][1]["ok_qty"] . (!empty($data3["list"][1]["ok_qty"]) ? "/" : "") . $data3["list"][1]["tot_qty"]);
    $sheet1->setCellValue('D22', $data3["list"][2]["ok_qty"] . (!empty($data3["list"][2]["ok_qty"]) ? "/" : "") . $data3["list"][2]["tot_qty"]);
    $sheet1->setCellValue('E22', $data3["list"][3]["ok_qty"] . (!empty($data3["list"][3]["ok_qty"]) ? "/" : "") . $data3["list"][3]["tot_qty"]);
    $sheet1->setCellValue('F22', $data3["list"][4]["ok_qty"] . (!empty($data3["list"][4]["ok_qty"]) ? "/" : "") . $data3["list"][4]["tot_qty"]);
    $sheet1->setCellValue('G22', $data3["list"][5]["ok_qty"] . (!empty($data3["list"][5]["ok_qty"]) ? "/" : "") . $data3["list"][5]["tot_qty"]);
    $sheet1->setCellValue('H22', $data3["list"][6]["ok_qty"] . (!empty($data3["list"][6]["ok_qty"]) ? "/" : "") . $data3["list"][6]["tot_qty"]);
    $sheet1->setCellValue('I22', $data3["list"][7]["ok_qty"] . (!empty($data3["list"][7]["ok_qty"]) ? "/" : "") . $data3["list"][7]["tot_qty"]);
    $sheet1->setCellValue('J22', $data3["list"][8]["ok_qty"] . (!empty($data3["list"][8]["ok_qty"]) ? "/" : "") . $data3["list"][8]["tot_qty"]);
    $sheet1->setCellValue('K22', $data3["list"][9]["ok_qty"] . (!empty($data3["list"][9]["ok_qty"]) ? "/" : "") . $data3["list"][9]["tot_qty"]);
    $sheet1->setCellValue('L22', $data3["list"][10]["ok_qty"] . (!empty($data3["list"][10]["ok_qty"]) ? "/" : "") . $data3["list"][10]["tot_qty"]);
    $sheet1->setCellValue('M22', $data3["list"][11]["ok_qty"] . (!empty($data3["list"][11]["ok_qty"]) ? "/" : "") . $data3["list"][11]["tot_qty"]);
    $sheet1->setCellValue('N22', $data3["list"][12]["ok_qty"] . (!empty($data3["list"][12]["ok_qty"]) ? "/" : "") . $data3["list"][12]["tot_qty"]);
    $sheet1->setCellValue('O22', $data3["list"][13]["ok_qty"] . (!empty($data3["list"][13]["ok_qty"]) ? "/" : "") . $data3["list"][13]["tot_qty"]);
    $sheet1->setCellValue('P22', $data3["list"][14]["ok_qty"] . (!empty($data3["list"][14]["ok_qty"]) ? "/" : "") . $data3["list"][14]["tot_qty"]);
    $sheet1->setCellValue('Q22', $data3["list"][15]["ok_qty"] . (!empty($data3["list"][15]["ok_qty"]) ? "/" : "") . $data3["list"][15]["tot_qty"]);
    $sheet1->setCellValue('R22', $data3["list"][16]["ok_qty"] . (!empty($data3["list"][16]["ok_qty"]) ? "/" : "") . $data3["list"][16]["tot_qty"]);
    $sheet1->setCellValue('S22', $data3["list"][17]["ok_qty"] . (!empty($data3["list"][17]["ok_qty"]) ? "/" : "") . $data3["list"][17]["tot_qty"]);
    $sheet1->setCellValue('T22', $data3["list"][18]["ok_qty"] . (!empty($data3["list"][18]["ok_qty"]) ? "/" : "") . $data3["list"][18]["tot_qty"]);
    $sheet1->setCellValue('U22', $data3["list"][19]["ok_qty"] . (!empty($data3["list"][19]["ok_qty"]) ? "/" : "") . $data3["list"][19]["tot_qty"]);
    $sheet1->setCellValue('V22', $data3["list"][20]["ok_qty"] . (!empty($data3["list"][20]["ok_qty"]) ? "/" : "") . $data3["list"][20]["tot_qty"]);
    $sheet1->setCellValue('W22', $data3["list"][21]["ok_qty"] . (!empty($data3["list"][21]["ok_qty"]) ? "/" : "") . $data3["list"][21]["tot_qty"]);
    $sheet1->setCellValue('X22', $data3["list"][22]["ok_qty"] . (!empty($data3["list"][22]["ok_qty"]) ? "/" : "") . $data3["list"][22]["tot_qty"]);
    $sheet1->setCellValue('Y22', $data3["list"][23]["ok_qty"] . (!empty($data3["list"][23]["ok_qty"]) ? "/" : "") . $data3["list"][23]["tot_qty"]);
    $sheet1->setCellValue('Z22', $data3["list"][24]["ok_qty"] . (!empty($data3["list"][24]["ok_qty"]) ? "/" : "") . $data3["list"][24]["tot_qty"]);
    $sheet1->setCellValue('AA22', $data3["list"][25]["ok_qty"] . (!empty($data3["list"][25]["ok_qty"]) ? "/" : "") . $data3["list"][25]["tot_qty"]);
    $sheet1->setCellValue('AB22', $data3["list"][26]["ok_qty"] . (!empty($data3["list"][26]["ok_qty"]) ? "/" : "") . $data3["list"][26]["tot_qty"]);
    $sheet1->setCellValue('AC22', $data3["list"][27]["ok_qty"] . (!empty($data3["list"][27]["ok_qty"]) ? "/" : "") . $data3["list"][27]["tot_qty"]);
    $sheet1->setCellValue('AD22', $data3["list"][28]["ok_qty"] . (!empty($data3["list"][28]["ok_qty"]) ? "/" : "") . $data3["list"][28]["tot_qty"]);
    $sheet1->setCellValue('AE22', $data3["list"][29]["ok_qty"] . (!empty($data3["list"][29]["ok_qty"]) ? "/" : "") . $data3["list"][29]["tot_qty"]);
    $sheet1->setCellValue('AF22', $data3["list"][30]["ok_qty"] . (!empty($data3["list"][30]["ok_qty"]) ? "/" : "") . $data3["list"][30]["tot_qty"]);
    $sheet1->setCellValue('AG22', $data3["list"][31]["ok_qty"] . (!empty($data3["list"][31]["ok_qty"]) ? "/" : "") . $data3["list"][31]["tot_qty"]);
    //Result4
    $x = 30;
    $a = "B";
    for ($i = 0; $i <= $week4_days; $i++) {
      $sheet1->setCellValue($a . $x, $data4["list"][$i]["ok_qty"] . (!empty($data4["list"][$i]["ok_qty"]) ? "/" : "") . $data4["list"][$i]["tot_qty"]);
      $a++;
    }

    //Judgement1
    $sheet1->setCellValue('B7', $data1["list"][0]["ind"]);
    $sheet1->setCellValue('C7', $data1["list"][1]["ind"]);
    $sheet1->setCellValue('D7', $data1["list"][2]["ind"]);
    $sheet1->setCellValue('E7', $data1["list"][3]["ind"]);
    $sheet1->setCellValue('F7', $data1["list"][4]["ind"]);
    $sheet1->setCellValue('G7', $data1["list"][5]["ind"]);
    $sheet1->setCellValue('H7', $data1["list"][6]["ind"]);
    $sheet1->setCellValue('I7', $data1["list"][7]["ind"]);
    $sheet1->setCellValue('J7', $data1["list"][8]["ind"]);
    $sheet1->setCellValue('K7', $data1["list"][9]["ind"]);
    $sheet1->setCellValue('L7', $data1["list"][10]["ind"]);
    $sheet1->setCellValue('M7', $data1["list"][11]["ind"]);
    $sheet1->setCellValue('N7', $data1["list"][12]["ind"]);
    $sheet1->setCellValue('O7', $data1["list"][13]["ind"]);
    $sheet1->setCellValue('P7', $data1["list"][14]["ind"]);
    $sheet1->setCellValue('Q7', $data1["list"][15]["ind"]);
    $sheet1->setCellValue('R7', $data1["list"][16]["ind"]);
    $sheet1->setCellValue('S7', $data1["list"][17]["ind"]);
    $sheet1->setCellValue('T7', $data1["list"][18]["ind"]);
    $sheet1->setCellValue('U7', $data1["list"][19]["ind"]);
    $sheet1->setCellValue('V7', $data1["list"][20]["ind"]);
    $sheet1->setCellValue('W7', $data1["list"][21]["ind"]);
    $sheet1->setCellValue('X7', $data1["list"][22]["ind"]);
    $sheet1->setCellValue('Y7', $data1["list"][23]["ind"]);
    $sheet1->setCellValue('Z7', $data1["list"][24]["ind"]);
    $sheet1->setCellValue('AA7', $data1["list"][25]["ind"]);
    $sheet1->setCellValue('AB7', $data1["list"][26]["ind"]);
    $sheet1->setCellValue('AC7', $data1["list"][27]["ind"]);
    $sheet1->setCellValue('AD7', $data1["list"][28]["ind"]);
    $sheet1->setCellValue('AE7', $data1["list"][29]["ind"]);
    $sheet1->setCellValue('AF7', $data1["list"][30]["ind"]);
    $sheet1->setCellValue('AG7', $data1["list"][31]["ind"]);
    //Judgement2
    $sheet1->setCellValue('B15', $data2["list"][0]["ind"]);
    $sheet1->setCellValue('C15', $data2["list"][1]["ind"]);
    $sheet1->setCellValue('D15', $data2["list"][2]["ind"]);
    $sheet1->setCellValue('E15', $data2["list"][3]["ind"]);
    $sheet1->setCellValue('F15', $data2["list"][4]["ind"]);
    $sheet1->setCellValue('G15', $data2["list"][5]["ind"]);
    $sheet1->setCellValue('H15', $data2["list"][6]["ind"]);
    $sheet1->setCellValue('I15', $data2["list"][5]["ind"]);
    $sheet1->setCellValue('J15', $data2["list"][8]["ind"]);
    $sheet1->setCellValue('K15', $data2["list"][9]["ind"]);
    $sheet1->setCellValue('L15', $data2["list"][10]["ind"]);
    $sheet1->setCellValue('M15', $data2["list"][11]["ind"]);
    $sheet1->setCellValue('N15', $data2["list"][12]["ind"]);
    $sheet1->setCellValue('O15', $data2["list"][13]["ind"]);
    $sheet1->setCellValue('P15', $data2["list"][14]["ind"]);
    $sheet1->setCellValue('Q15', $data2["list"][15]["ind"]);
    $sheet1->setCellValue('R15', $data2["list"][16]["ind"]);
    $sheet1->setCellValue('S15', $data2["list"][15]["ind"]);
    $sheet1->setCellValue('T15', $data2["list"][18]["ind"]);
    $sheet1->setCellValue('U15', $data2["list"][19]["ind"]);
    $sheet1->setCellValue('V15', $data2["list"][20]["ind"]);
    $sheet1->setCellValue('W15', $data2["list"][21]["ind"]);
    $sheet1->setCellValue('X15', $data2["list"][22]["ind"]);
    $sheet1->setCellValue('Y15', $data2["list"][23]["ind"]);
    $sheet1->setCellValue('Z15', $data2["list"][24]["ind"]);
    $sheet1->setCellValue('AA15', $data2["list"][25]["ind"]);
    $sheet1->setCellValue('AB15', $data2["list"][26]["ind"]);
    $sheet1->setCellValue('AC15', $data2["list"][25]["ind"]);
    $sheet1->setCellValue('AD15', $data2["list"][28]["ind"]);
    $sheet1->setCellValue('AE15', $data2["list"][29]["ind"]);
    $sheet1->setCellValue('AF15', $data2["list"][30]["ind"]);
    $sheet1->setCellValue('AG15', $data2["list"][31]["ind"]);
    //Judgement3
    $sheet1->setCellValue('B23', $data3["list"][0]["ind"]);
    $sheet1->setCellValue('C23', $data3["list"][1]["ind"]);
    $sheet1->setCellValue('D23', $data3["list"][2]["ind"]);
    $sheet1->setCellValue('E23', $data3["list"][3]["ind"]);
    $sheet1->setCellValue('F23', $data3["list"][4]["ind"]);
    $sheet1->setCellValue('G23', $data3["list"][5]["ind"]);
    $sheet1->setCellValue('H23', $data3["list"][6]["ind"]);
    $sheet1->setCellValue('I23', $data3["list"][7]["ind"]);
    $sheet1->setCellValue('J23', $data3["list"][8]["ind"]);
    $sheet1->setCellValue('K23', $data3["list"][9]["ind"]);
    $sheet1->setCellValue('L23', $data3["list"][10]["ind"]);
    $sheet1->setCellValue('M23', $data3["list"][11]["ind"]);
    $sheet1->setCellValue('N23', $data3["list"][12]["ind"]);
    $sheet1->setCellValue('O23', $data3["list"][13]["ind"]);
    $sheet1->setCellValue('P23', $data3["list"][14]["ind"]);
    $sheet1->setCellValue('Q23', $data3["list"][15]["ind"]);
    $sheet1->setCellValue('R23', $data3["list"][16]["ind"]);
    $sheet1->setCellValue('S23', $data3["list"][15]["ind"]);
    $sheet1->setCellValue('T23', $data3["list"][18]["ind"]);
    $sheet1->setCellValue('U23', $data3["list"][19]["ind"]);
    $sheet1->setCellValue('V23', $data3["list"][20]["ind"]);
    $sheet1->setCellValue('W23', $data3["list"][21]["ind"]);
    $sheet1->setCellValue('X23', $data3["list"][22]["ind"]);
    $sheet1->setCellValue('Y23', $data3["list"][23]["ind"]);
    $sheet1->setCellValue('Z23', $data3["list"][24]["ind"]);
    $sheet1->setCellValue('AA23', $data3["list"][25]["ind"]);
    $sheet1->setCellValue('AB23', $data3["list"][26]["ind"]);
    $sheet1->setCellValue('AC23', $data3["list"][27]["ind"]);
    $sheet1->setCellValue('AD23', $data3["list"][28]["ind"]);
    $sheet1->setCellValue('AE23', $data3["list"][29]["ind"]);
    $sheet1->setCellValue('AF23', $data3["list"][30]["ind"]);
    $sheet1->setCellValue('AG23', $data3["list"][31]["ind"]);
    //Result4
    $x = 31;
    $a = "B";
    for ($i = 0; $i <= $week4_days; $i++) {
      $sheet1->setCellValue($a . $x, $data4["list"][$i]["ind"]);
      $a++;
    }

    $startColumn = 'B';
    $endColumn = 'AG';
    $row = 7;

    $styleArrayRed = array(
      'font' => array(
        'color' => array('hex' => 'FF0000'),
      )
    );

    $styleArrayGreen = array(
      'font' => array(
        'color' => array('hex' => '00FF00'),
      )
    );

    for ($column = $startColumn; $column <= $endColumn; $column++) {
      $cellValue = $sheet1->getCell($column . $row)->getValue();

      if ($cellValue === 'X') {
        $sheet1->getStyle($column . $row)->getFont()->applyFromArray($styleArrayRed);
      } else {
        $sheet1->getStyle($column . $row)->getFont()->applyFromArray($styleArrayGreen);
      }
    }
    
    $objPHPExcel->getDefaultStyle()
        ->getBorders()
        ->getTop()
            ->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
    $objPHPExcel->getDefaultStyle()
        ->getBorders()
        ->getBottom()
            ->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
    $objPHPExcel->getDefaultStyle()
        ->getBorders()
        ->getLeft()
            ->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
    $objPHPExcel->getDefaultStyle()
        ->getBorders()
        ->getRight()
            ->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

    // Set active sheet back to sheet1
    $objPHPExcel->setActiveSheetIndex(0);
    // Output Excel file to client
    ob_end_clean();
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $fileName . '.xlsx"');
    header('Cache-Control: max-age=0');
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->save('php://output');
    die();
  }

  require(TEMPLATE_PATH . "/t_home2.php");
}