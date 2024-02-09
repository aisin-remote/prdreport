<?php

if ($action == "mara") {
  $template["group"] = "Master Data";
  $template["menu"] = "Master Material";
  $class = new Material();
  $cSloc = new StoreLocation();
  if (isset($_GET["id"])) {
    $id = $_GET["id"];
    if (isset($_POST["save"])) {
      $param = $_POST;
      $param["crt_by"] = $_SESSION[LOGIN_SESSION];
      $param["chg_by"] = $_SESSION[LOGIN_SESSION];
      if (empty($param["cctime"])) {
        $param["cctime"] = 0;
      }
      $save = array();
      if ($id == "0") {
        $save = $class->insert($param);
      } else {
        $save = $class->update($param);
      }
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Saved");
      } else {
        header("Location: ?action=" . $action . "&id=" . $id . "&error=" . $save["message"]);
      }
    } else if (isset($_GET["delete"])) {
      $save = array();
      //cek dulu apakah sudah dipakai di transaksi
      $cek = $class->isUsed($id);
      if ($cek > 0) {
        $save["status"] = false;
        $save["message"] = "Material sudah dipakai transaksi!";
      } else {
        $save = $class->delete($id);
      }

      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Material%20Deleted");
      } else {
        header("Location: ?action=" . $action . "&error=" . $save["message"]);
      }
    } else {
      if ($id == "0") {
        $data["data"] = array();
      } else {
        $data["data"] = $class->getById($id);
      }
      $data["mtarts"] = $class->getType();
      $data["matkls"] = $class->getGroup();
      $data["lgorts"] = $cSloc->getList("JE10");
      require( TEMPLATE_PATH . "/t_mara_edit.php" );
    }
  } else if (isset($_GET['upload'])) {
    require_once 'classes/PHPExcel.php';
    require_once 'classes/PHPExcel/IOFactory.php';
    $fileName = $_FILES["excel"]["tmp_name"];
    try {
      $objPHPExcel = PHPExcel_IOFactory::load($fileName);
    } catch (Exception $e) {
      header("Location: ?action=" . $action . "&error=" . $e->getMessage());
    }
    $activeSheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
    $success = 0;
    $fail = 0;
    $processed = 0;
    $i = 0;
    if (!empty($activeSheetData)) {
      foreach ($activeSheetData as $row) {
        if ($i > 0) {
          //check if exist
          $param = array();
          if (empty($row["A"])) {
            break;
          }
          $param["mtart"] = trim($row["A"]);
          $param["matkl"] = trim($row["B"]);
          $param["matnr"] = trim($row["C"]);
          $param["backno"] = trim($row["D"]);
          $param["name1"] = trim($row["E"]);
          $param["meins"] = trim($row["F"]);
          $param["cctime"] = trim($row["G"]);
          $param["lgort"] = trim($row["H"]);
          $param["crt_by"] = $_SESSION[LOGIN_SESSION];
          $param["chg_by"] = $_SESSION[LOGIN_SESSION];

          if ($class->isExist($param["matnr"])) {
            $save = $class->update($param);
          } else {
            $save = $class->insert($param);
          }

          if ($save["status"] == true) {
            $success += 1;
          } else {
            $fail += 1;
          }
          $processed++;
        }
        $i++;
      }
    }
    $message = "Upload Complete [$success] data success, [$fail] data failed, [$processed] data processed";
    header("Location: ?action=" . $action . "&success=$message");
  } else if ($_GET["download_template"]) {
    require_once 'vendor/autoload.php';
    $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
    $spreadsheet->getActiveSheet()->setCellValue('A1', "Material Type");
    $spreadsheet->getActiveSheet()->setCellValue('B1', "Material Group");
    $spreadsheet->getActiveSheet()->setCellValue('C1', "Material Number");
    $spreadsheet->getActiveSheet()->setCellValue('D1', "Back Number");
    $spreadsheet->getActiveSheet()->setCellValue('E1', "Material Description");
    $spreadsheet->getActiveSheet()->setCellValue('F1', "Unit of Measure");
    $spreadsheet->getActiveSheet()->setCellValue('G1', "Cycle Time");
    $spreadsheet->getActiveSheet()->setCellValue('H1', "Default Location");
    $data_header = $class->getListMara();
    if (!empty($data_header)) {
      $exc_row = 2;
      foreach ($data_header as $dt) {
        $spreadsheet->getActiveSheet()->setCellValue('A' . $exc_row, $dt["mtart"]);
        $spreadsheet->getActiveSheet()->setCellValue('B' . $exc_row, $dt["matkl"]);
        $spreadsheet->getActiveSheet()->setCellValue('C' . $exc_row, $dt["matnr"]);
        $spreadsheet->getActiveSheet()->setCellValue('D' . $exc_row, $dt["backno"]);
        $spreadsheet->getActiveSheet()->setCellValue('E' . $exc_row, $dt["name1"]);
        $spreadsheet->getActiveSheet()->setCellValue('F' . $exc_row, $dt["meins"]);
        $spreadsheet->getActiveSheet()->setCellValue('G' . $exc_row, $dt["cctime"]);
        $spreadsheet->getActiveSheet()->setCellValue('H' . $exc_row, $dt["lgort"]);
        $exc_row++;
      }


      $spreadsheet->getActiveSheet()->getStyle('A1:H1')->getFont()->setBold(true);
      $spreadsheet->getActiveSheet()->getStyle('A1:H1')->getFill()
              ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
              ->getStartColor()->setARGB('C6E0B4');
      $spreadsheet->getActiveSheet()->getStyle('F2:H' . $exc_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
      foreach (range('A', 'H') as $columnID) {
        $spreadsheet->getActiveSheet()->getColumnDimension($columnID)
                ->setAutoSize(true);
      }

      $spreadsheet->getActiveSheet()->getStyle('A1:H' . $exc_row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    }


    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="template_material.xlsx"');
    header('Cache-Control: max-age=0');
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    die();
  } else {
    $data["list"] = $class->getListMara();
    require( TEMPLATE_PATH . "/t_mara_list.php" );
  }
}
?>