<?php

if ($action == "t_init") {
  $template["group"] = "Transaction";
  $template["menu"] = "Initial Stock";
  $class = new InitStock();
  $cMatDoc = new MaterialDocument();
  $cStock = new Stock();

  if (isset($_GET['init'])) {
    require_once 'classes/PHPExcel.php';
    require_once 'classes/PHPExcel/IOFactory.php';
    $fileName = $_FILES["excel"]["tmp_name"];
    $class->delete();
    try {
      $objPHPExcel = PHPExcel_IOFactory::load($fileName);
    } catch (Exception $e) {
      header("Location: ?action=" . $action . "&error=" . $e->getMessage());
      exit();
    }
    $activeSheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
    $success = 0;
    $fail = 0;
    $processed = 0;
    $i = 0;
    // print("<pre>" . print_r($activeSheetData, true) . "</pre>");;
    // die();
    // NEW BUTTON UP EXCEL
    if (!empty($activeSheetData)) {
      $header = array();
      $detail = array();
      foreach ($activeSheetData as $row) {
        if (empty($row["A"])) {
          break;
        }
        if ($i > 0) {
          $param["werks"] = "JE10";
          $param["lgort"] = trim($row["A"]);
          $param["matnr"] = trim($row["B"]);
          $param["qty"] = trim($row["D"]);
          $param["uom"] = trim($row["E"]);
          $save = $class->insert($param);
          //   // Define the base date for Excel (1900-01-01) in PHP's format
          //   // $baseDate = new DateTime(trim($row["X"]) ? trim($row["X"]) : date("Y-m-d"));
          //   $baseDate = new DateTime('1900-01-01');
          //   $baseDate1 = new DateTime('1900-01-01');

          //   // Adjust for Excel's date system (Excel considers 1900-01-01 as day 1)
          //   // $baseDate->modify('+' . (intval(trim($row["X"])) - 2) . ' days');
          //   $baseDate1->modify('+' . (intval(trim($row["G"])) - 2) . ' days');

          //   // Return the date in a readable format (Y-m-d or any other format)
          //   // $date =trim($row["X"]) ? trim($row["X"]) : date("Y-m-d");
          //   $date = $baseDate->format('Y-m-d');
          //   $date1 = $baseDate1->format('Y-m-d');
          //   //check if exist

          //   $mkpf = [];

          //   $mjahr = date("Y");
          //   $mkpf["mblnr"] = $mblnr;
          //   $mkpf["mjahr"] = $mjahr;
          //   $mkpf["budat"] = date("Y-m-d");
          //   $mkpf["crt_by"] = $_SESSION[LOGIN_SESSION];
          //   $matnr = trim($row["B"]);
          //   $lgort = $row["A"];
          //   $menge = (intval($row["D"]) ?? 0);
          //   $ng = $row["ng"];
          //   $werks = "JE10";
          //   // $ebeln = $row["B"];
          //   if (empty($ebeln)) {
          //     $ebeln = date("ymdHis");
          //   }
          //   $charg = trim($row["B"]); //$_POST["charg"];
          //   //insert header
          //   $save = $cMatDoc->insertHeader($mkpf);
          //   if ($save["status"] == true) {
          //     $mseg = [];
          //     $mchb = [];
          //     $batch_number = "";
          //     $i = 0;
          //     $mchb["matnr"] = $matnr;
          //     $mchb["werks"] = $werks;
          //     $mchb["lgort"] = $lgort;
          //     $mchb["charg"] = $charg;
          //     $mchb["clabs"] = $menge; //unrest stock
          //     $mchb["cinsm"] = 0; //QA Stock
          //     $mchb["chg_by"] = $_SESSION[LOGIN_SESSION];
          //     $mchb["crt_by"] = $_SESSION[LOGIN_SESSION];
          //     // var_dump($mchb);
          //     // die();
          //     $add_stock = $cStock->addStock2($mchb);
          //     //setelah masukkan stok insert mseg
          //     if ($add_stock["status"] == true) {
          //       $mseg["mblnr"] = $mblnr;
          //       $mseg["mjahr"] = $mjahr;
          //       $mseg["mblpo"] = $i + 1;
          //       $mseg["matnr"] = $mchb["matnr"];
          //       $mseg["bwart"] = "101";
          //       $mseg["shkzg"] = "C";
          //       $mseg["menge"] = $mchb["clabs"];
          //       $mseg["werks"] = $mchb["werks"];
          //       $mseg["lgort"] = $mchb["lgort"];
          //       $mseg["charg"] = $mchb["charg"];
          //       $mseg["ebeln"] = $ebeln;
          //       $mseg["aufnr"] = "";
          //       // var_dump($mseg);
          //       // die();
          //       $insert_mseg = $cMatDoc->insertItem($mseg);
          //       if ($insert_mseg["status"] == true) {
          //         $success += 1;
          //       } else {
          //         $cMatDoc->rollBackMaterialDocument($mblnr, $mjahr);
          //         $cStock->reduceStock($mchb);
          //         $fail += 1;
          //       }
          //     } else {
          //       $fail += 1;
          //     }
          //   } else {
          //     $fail += 1;
          //   }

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
  }

  if (isset($_GET["post"])) {
    $mblnr = $cMatDoc->generateID();

    $mjahr = date("Y");
    $mkpf["mblnr"] = $mblnr;
    $mkpf["mjahr"] = $mjahr;
    $mkpf["budat"] = date("Y-m-d");
    $mkpf["crt_by"] = $_SESSION[LOGIN_SESSION];
    //insert header
    $save = $cMatDoc->insertHeader($mkpf);
    if ($save["status"] == true) {
      $data["list"] = $class->getList();
      $mseg = [];
      $mchb = [];
      $batch_number = "";
      $i = 0;
      foreach ($data["list"] as $data) {
        $mchb["matnr"] = $data["matnr"];
        $mchb["werks"] = $data["werks"];
        $mchb["lgort"] = $data["lgort"];
        $mchb["charg"] = $data["matnr"];
        $mchb["clabs"] = $data["menge"]; //unrest stock
        $mchb["cinsm"] = 0; //QA Stock
        $mchb["chg_by"] = $_SESSION[LOGIN_SESSION];
        $mchb["crt_by"] = $_SESSION[LOGIN_SESSION];

        $mseg["mblnr"] = $mblnr;
        $mseg["mjahr"] = $mjahr;
        $mseg["mblpo"] = $i + 1;
        $mseg["matnr"] = $data["matnr"];
        $mseg["bwart"] = "701";
        $mseg["shkzg"] = "C";
        $mseg["menge"] = $data["menge"];
        $mseg["werks"] = $data["werks"];
        $mseg["lgort"] = $data["lgort"];
        $mseg["charg"] = $data["matnr"];
        $mseg["ebeln"] = date("ymdHis");
        $mseg["aufnr"] = "";

        $add_stock = $cStock->addStock2($mchb);
        //setelah masukkan stok insert mseg
        if ($add_stock["status"] == true) {

          // var_dump($mseg);
          // die();
          $insert_mseg = $cMatDoc->insertItem($mseg);
          if ($insert_mseg["status"] == true) {

          } else {
            $cMatDoc->rollBackMaterialDocument($mblnr, $mjahr);
            $cStock->reduceStock($mchb);
            $message = $insert_mseg["message"];
            header("Location: ?action=$action&error=$message");
            die();
          }
        } else {
          $cMatDoc->rollBackMaterialDocument($mblnr, $mjahr);
          $cStock->reduceStock($mchb);
          $message = $add_stock["message"];
          header("Location: ?action=$action&error=$message");
          die();
        }
        $i++;
      }
      // var_dump($mchb);
      // die();
    } else {
      $message = $save["message"];
      header("Location: ?action=$action&error=$message");
      die();
    }

    header("Location: ?action=$action&success=Post to Stock Success!");
    die();
  }

  if (isset($_GET["reset"])) {
    $save = $class->delete();
    if ($save["status"] == true) {
      header("Location: ?action=$action&success=Reset Successful!");
      die();
    } else {
      $message = $save["message"];
      header("Location: ?action=$action&error=$message");
      die();
    }
  }

  $data["list"] = $class->getList();
  require(TEMPLATE_PATH . "/t_init.php");
}
?>