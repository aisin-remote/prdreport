<?php

use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;

if ($action == "rep_daily_monitoring") {
  $template["group"] = "Report";
  $template["menu"] = "Daily Monitoring Stop Line";
  $class = new Report();
  $cOrder = new OrderRepair();

  $stdval = $class->getMasterDailyStd();

  $list_sctn1 = $cOrder->getMasterSection();

  $month = date("m-Y");
  if (isset($_GET["date_from"])) {
    $month1 = date("m-Y");
    $month1 = $_GET["date_from"];
  }
  $sctn1 = "";
  if (isset($_GET["sctn1"])) {
    $sctn1 = $_GET["sctn1"];
  }

  $list = $class->getDailyMonitoring($month1, $sctn1);
  if (isset($_GET["download_excel"])) {
    $month1 = $_GET["date_from"] ?? date("m-Y");
    $sctn1 = $_GET["sctn1"] ?? "";
    $class = new Report();

    [$month, $year] = explode("-", $month1);
    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int) $month, (int) $year);

    $dateHeaders = [];
    for ($i = 1; $i <= $daysInMonth; $i++) {
      $dateHeaders[] = sprintf("%04d-%02d-%02d", $year, $month, $i);
    }

    $kinds = [
        'B/D Time (Min)',
        'Freq B/D (Case)',
        '≤0.5H (Case)',
        '≥0.5H (Case)',
        '≥1H (Case)',
        '≥2H (Case)',
        'Comm B/D',
        'STD B/D Time',
        'STD ≥0.5H',
        'STD ≥1H',
        'STD ≥2H',
    ];

    $dataByKind = [];
    foreach ($kinds as $kind) {
      foreach ($dateHeaders as $date) {
        $dataByKind[$kind][$date] = 0;
      }
    }

    foreach ($list as $row) {
      $tgl = $row["date1"];
      foreach ($kinds as $kind) {
        if (isset($row[$kind])) {
          $dataByKind[$kind][$tgl] = $row[$kind];
        }
      }
    }

    // Kumulatif Comm B/D
    $cumulative = 0;
    foreach ($dateHeaders as $date) {
      $cumulative += $dataByKind['B/D Time (Min)'][$date] ?? 0;
      $dataByKind['Comm B/D'][$date] = $cumulative;
      if (empty($dataByKind['STD B/D Time'][$date])) {
        foreach ($stdval as $stdv) {
          if ($stdv["stdid"] == "B/D Time") {
            $dataByKind['STD B/D Time'][$date] = $stdv["stdval"];
            break;
          }
        }
      }

      if (empty($dataByKind['STD ≥0.5H'][$date])) {
        foreach ($stdval as $stdv) {
          if ($stdv["stdid"] == "≥0.5H") {
            $dataByKind['STD ≥0.5H'][$date] = $stdv["stdval"];
            break;
          }
        }
      }

      if (empty($dataByKind['STD ≥1H'][$date])) {
        foreach ($stdval as $stdv) {
          if ($stdv["stdid"] == "≥1H") {
            $dataByKind['STD ≥1H'][$date] = $stdv["stdval"];
            break;
          }
        }
      }

      if (empty($dataByKind['STD ≥2H'][$date])) {
        foreach ($stdval as $stdv) {
          if ($stdv["stdid"] == "≥2H") {
            $dataByKind['STD ≥2H'][$date] = $stdv["stdval"];
            break;
          }
        }
      }
    }

    require_once 'vendor/autoload.php';
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $lastCol = $sheet->getCellByColumnAndRow($totalCols, 1)->getColumn();

    // Title
    $totalCols = count($dateHeaders) + 1;
    $sheet->mergeCells('A1:' . $sheet->getCellByColumnAndRow($totalCols, 1)->getColumn() . '1');
    $sheet->setCellValue('A1', 'Daily Monitoring Stop Line');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
    $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

    $styleArray = [
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => ['rgb' => 'FFFFFF'], // Warna putih
            ],
        ],
    ];
    $styleArray2 = [
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => ['rgb' => '00000'], // Warna hitam
            ],
        ],
    ];
    if ($daysInMonth == "28") {
      $sheet->getStyle("A4:AF11")->applyFromArray($styleArray2);
    } else if ($daysInMonth == "29") {
      $sheet->getStyle("A4:AF12")->applyFromArray($styleArray2);
    } else if ($daysInMonth == "30") {
      $sheet->getStyle("A4:AF13")->applyFromArray($styleArray2);
    } else if ($daysInMonth == "31") {
      $sheet->getStyle("A4:AF14")->applyFromArray($styleArray2);
    }

    $sheet->getStyle("A2:A3")->applyFromArray($styleArray);
    $sheet->getStyle("B2")->applyFromArray($styleArray);

    // Merge Kind dan Date
    $sheet->mergeCells('A2:A3'); // Kind
    $sheet->mergeCellsByColumnAndRow(2, 2, $totalCols, 2); // Date

    $sheet->setCellValue('A2', 'Kind');
    $sheet->setCellValue('B2', 'Date');

    // Baris tanggal (B3, C3, dst)
    foreach ($dateHeaders as $colIdx => $dateStr) {
      $dayOnly = (int) substr($dateStr, -2);
      $col = $colIdx + 2; // Mulai dari kolom ke-2 (kolom B)
      $sheet->setCellValueByColumnAndRow($col, 3, $dayOnly); // Isi tanggal di baris 3

      $colLetter = PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);

      $sheet->getStyle("{$colLetter}3")->applyFromArray($styleArray);
    }

    // Style Header
    $headerRange = 'A2:' . $sheet->getCellByColumnAndRow($totalCols, 3)->getColumn() . '3';
    $sheet->getStyle($headerRange)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
    $sheet->getStyle($headerRange)->getFill()->setFillType('solid')->getStartColor()->setRGB('002060');
    $sheet->getStyle($headerRange)->getAlignment()->setHorizontal('center');

    $rowIdx = 4;
    foreach ($dataByKind as $kind => $dailyData) {
      $sheet->setCellValue("A{$rowIdx}", $kind);
      foreach ($dateHeaders as $colIdx => $date) {
        $sheet->setCellValueByColumnAndRow($colIdx + 2, $rowIdx, $dailyData[$date]);
      }

      $rowRange = "A{$rowIdx}:" . $sheet->getCellByColumnAndRow($totalCols, $rowIdx)->getColumn() . $rowIdx;
      $sheet->getStyle($rowRange)->getAlignment()->setHorizontal('center');

      $sheet->getStyle("A{$rowIdx}")->getFill()->setFillType('solid')->getStartColor()->setRGB('FFFF00'); // kuning

      $rowIdx++;
    }

    foreach (range('A', $sheet->getCellByColumnAndRow($totalCols, 1)->getColumn()) as $col) {
      $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Output
    header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
    header("Content-Disposition: attachment; filename=\"daily_monitoring_{$month1}.xlsx\"");
    header("Cache-Control: max-age=0");
    ob_end_clean();

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save("php://output");
    exit;
  }



  $monthYear = isset($_GET["date_from"]) ? $_GET["date_from"] : date("m-Y");

  list($month, $year) = explode("-", $monthYear);
  $startDate = new DateTime("$year-$month-01");
  $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

  $headers = [];
  for ($d = 1; $d <= $daysInMonth; $d++) {
    $headers[] = $d;
  }

  $rawList = $list;

  $kinds = [
      'B/D Time (Min)',
      'Freq B/D (Case)',
      '≤0.5H (Case)',
      '≥0.5H (Case)',
      '≥1H (Case)',
      '≥2H (Case)',
      'Comm B/D',
      'STD B/D Time',
      'STD ≥0.5H',
      'STD ≥1H',
      'STD ≥2H',
  ];

  $dataByKind = [];
  foreach ($kinds as $kind) {
    foreach ($headers as $day) {
      $dataByKind[$kind][$day] = 0;
    }
  }

  foreach ($rawList as $row) {
    $day = (int) date("d", strtotime($row["date1"]));
    foreach ($kinds as $kind) {
      if ($kind !== 'Comm B/D') {
        $dataByKind[$kind][$day] = $row[$kind] ?? 0;
      }
    }
  }

  $cumulative = 0;
  foreach ($headers as $day) {
    $cumulative += $dataByKind['B/D Time (Min)'][$day];
    $dataByKind['Comm B/D'][$day] = $cumulative;
    if (empty($dataByKind['STD B/D Time'][$day])) {
      foreach ($stdval as $stdv) {
        if ($stdv["stdid"] == "B/D Time") {
          $dataByKind['STD B/D Time'][$day] = $stdv["stdval"];
          break;
        }
      }
    }

    if (empty($dataByKind['STD ≥0.5H'][$day])) {
      foreach ($stdval as $stdv) {
        if ($stdv["stdid"] == "≥0.5H") {
          $dataByKind['STD ≥0.5H'][$day] = $stdv["stdval"];
          break;
        }
      }
    }

    if (empty($dataByKind['STD ≥1H'][$day])) {
      foreach ($stdval as $stdv) {
        if ($stdv["stdid"] == "≥1H") {
          $dataByKind['STD ≥1H'][$day] = $stdv["stdval"];
          break;
        }
      }
    }

    if (empty($dataByKind['STD ≥2H'][$day])) {
      foreach ($stdval as $stdv) {
        if ($stdv["stdid"] == "≥2H") {
          $dataByKind['STD ≥2H'][$day] = $stdv["stdval"];
          break;
        }
      }
    }
  }

  $data["headers"] = $headers;
  $data["list"] = $dataByKind;

  require(TEMPLATE_PATH . "/t_rep_daily_monitoring.php");
}
?>