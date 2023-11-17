<?php

if ($action == "kanban_rfid") {
  $template["group"] = "Master Data";
  $template["menu"] = "Kanban RFID Customer";
  $class = new KanbanRFID();
  if (isset($_GET["upload_excel"])) {
    $excel = $_FILES["excel"];
    require_once 'vendor/autoload.php';
    $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
    $reader->setReadDataOnly(true);
    $spreadsheet = $reader->load($excel["tmp_name"]);
    $sheet = $spreadsheet->getSheet($spreadsheet->getFirstSheetIndex());
    $data = $sheet->toArray();
    if (!empty($data)) {
      $i = 0;
      $ins = 0;
      $upd = 0;
      foreach ($data as $row) {
        if ($i == 0) {
          $i++;
          continue;
        }
        $param = [];
        $param["matnr"] = $row[6];
        $param["lifnr"] = $row[5];
        $param["rfid_tag"] = $row[4];
        $param["crt_by"] = $_SESSION[LOGIN_SESSION];
        if ($class->isExist($param["rfid_tag"]) > 0) {
          $insert = $class->update($param);
          $upd++;
        } else {
          $insert = $class->insert($param);
          $ins++;
        }
        $i++;
      }
    }
    $i -= 1;
    $message = "Upload Complete [$i] data processed, [$ins] data new, [$upd] data updated";
    header("Location: ?action=" . $action . "&success=$message");
    die();
  }
  $data["list"] = $class->getList();
  require( TEMPLATE_PATH . "/t_kbrf_list.php" );
}
?>