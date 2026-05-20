<?php
if ($action == "line") {
  $template["group"] = "Master Data";
  $template["menu"] = "Line";
  $data["list"];
  $class = new Line();
  $mara = new Material();
  // $production = new Production();
  if (isset($_GET["id"])) {
    $id = $_GET["id"];
    if (isset($_POST["save"])) {
      $param = $_POST;
      $param["crt_by"] = $_SESSION[LOGIN_SESSION];
      $param["chg_by"] = $_SESSION[LOGIN_SESSION];

      $save = array();
      $param["allow_change_product"] = isset($_POST['allow_change_product']) ? $_POST['allow_change_product'] : "N";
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
    } else {
      if ($id == "0") {
        $data["data"] = array();
      } else {
        $data["data"] = $class->getById($id);
        $data["data"]["matnr"] = $mara->getLineMaraById($id);
      }
      $matnr = $mara->getList();
      // $device_types = $class->getDeviceType();
      require(TEMPLATE_PATH . "/t_line_edit.php");
    }
  } else {
    if (isset($_GET["delete"])) {
      $id = $_GET["delete"];
      $delete = $class->delete($id);
      if ($delete["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Deleted");
      } else {
        header("Location: ?action=" . $action . "&error=" . $delete["message"]);
      }
    }
    if (isset($_GET['upload'])) {
      require_once 'classes/PHPExcel.php';
      require_once 'classes/PHPExcel/IOFactory.php';
      $fileName = $_FILES["excel"]["tmp_name"];
      try {
        $objPHPExcel = PHPExcel_IOFactory::load($fileName);
      } catch (Exception $e) {
        header("Location: ?action=" . $action . "&error=" . $e->getMessage());
      }
      $activeSheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
      $i = 0;
      $rowsToInsert = [];
      $lineIdsToClear = [];

      if (!empty($activeSheetData)) {
          // --- TAHAP 1: Kumpulkan semua data dulu ---
          foreach ($activeSheetData as $row) {
              if ($i > 0) { 
                  if (empty($row["A"])) {
                      break;
                  }
                  $lineid = trim($row["A"]);
                  
                  // Kumpulkan lineid unik untuk dihapus
                  if (!in_array($lineid, $lineIdsToClear)) {
                      $lineIdsToClear[] = $lineid;
                  }
                  
                  // Simpan data baris untuk di-insert nanti
                  $rowsToInsert[] = [
                      "lineid" => $lineid,
                      "matnr"  => trim($row["B"])
                  ];
              }
              $i++;
          }
      }

      // --- TAHAP 2: Eksekusi delete SEKALI dengan semua ID ---
      if (!empty($lineIdsToClear)) {
          // Anda perlu fungsi baru di class Anda, misal:
          // $class->deleteLineMaraBatch($lineIdsToClear); 
          
          // ATAU jika Anda pakai Solusi 1 (lineid dianggap sama):
          $class->deleteLineMara($lineIdsToClear[0]); // Ambil ID pertama
      }

      // --- TAHAP 3: Insert data satu per satu ---
      $success = 0;
      $fail = 0;
      $processed = 0;
      if (!empty($rowsToInsert)) {
          foreach ($rowsToInsert as $param) {
              $save = $class->insertLineMaraSingle($param);
              
              if ($save["status"] == true) {
                  $success += 1;
              } else {
                  $fail += 1;
              }
              $processed++;
          }
      }
      $message = "Upload Complete [$success] data success, [$fail] data failed, [$processed] data processed";
      header("Location: ?action=" . $action . "&success=$message");
    }
    $data["list"] = $class->getListLine();
    require(TEMPLATE_PATH . "/t_line_list.php");
  }
}
