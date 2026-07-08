<?php

if ($action == "t_tag") {
  $template["group"] = "Temuan";
  $template["menu"] = "Buat Tag";
  $dept = new Dept();
  $tag = new Tag();
  $plant = new Plants();
  $mach = new Mach();
  $bc = new BroadcastNumber();
  $wa = new Whatsapp();
  $notif = new Notif();

  if (isset($_GET["read"])) {
    $read = $notif->markRead($_SESSION[LOGIN_SESSION]);
    if ($read["status"] == true) {
      header("Location: ?action=" . $action);
      die();
    } else {
      header("Location: ?action=" . $action . "&error=" . $read["message"]);
      die();
    }
  }

  if (isset($_GET["id"])) {
    $id = $_GET["id"];
    if (isset($_GET["id1"])) {
      $id1 = $_GET["id1"];

      $data["dept"] = $dept->getList();
      $data["plant"] = $plant->getById($id);
      $data["line"] = $mach->getLine($id);
      $data["data"] = $tag->getById1($id1);
      $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
      $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
      $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
      $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
      require(TEMPLATE_PATH . "/t_create_tag2.php");
    } else {
      if (isset($_POST["btn_save"])) {
        $param = $_POST;
        $data["plant"] = $plant->getById($param["plant"]);
        $param["docno"] = $tag->generateDocNo($param["plant"]) . $data["plant"]["suffix1"];
        if ($param["color"] == "biru") {
          $param["status"] = "R";
          $param["status2"] = "Received";
        } else {
          $param["status"] = "N";
          $param["status2"] = "Created";
        }

        $photo = $_FILES["img"];

        if (!empty($photo["tmp_name"])) {
          $outputImage = "media/img.jpg";
          if (file_exists($outputImage)) {
            unlink($outputImage);
          }
          if ($photo["type"] == "image/jpeg" || $photo["type"] == "image/jpg" || $photo["type"] == "image/png") {
            $maxDim = 800;
            $img64 = "";
            $file_name = $photo["tmp_name"];
            list($width, $height, $type, $attr) = getimagesize($file_name);
            if ($width > $maxDim || $height > $maxDim) {
              $target_filename = $file_name;
              $ratio = $width / $height;
              if ($ratio > 1) {
                $new_width = $maxDim;
                $new_height = $maxDim / $ratio;
              } else {
                $new_width = $maxDim * $ratio;
                $new_height = $maxDim;
              }
              $src = imagecreatefromstring(file_get_contents($file_name));
              $dst = imagecreatetruecolor($new_width, $new_height);
              imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
              imagedestroy($src);
              imagejpeg($dst, $outputImage, 60); // adjust format as needed
              imagedestroy($dst);
              $img64 = base64_encode(file_get_contents($outputImage));
              unlink($outputImage);
            } else {
              $file_name = $photo["tmp_name"];
              $src = imagecreatefromstring(file_get_contents($file_name));
              imagejpeg($src, $outputImage, 60);
              imagedestroy($src);
              $img64 = base64_encode(file_get_contents($outputImage));
              unlink($outputImage);
            }
            $param["img"] = $img64;
          } else {
            $go_save = false;
            $message = "Gambar harus dalam format JPEG atau PNG";
          }
        }
        $param["notag"] = $param["notag"] . $data["plant"]["suffix1"];
        $check = $tag->getByTag($param["notag"]);
        if (empty($check)) {
          if ($param["color"] == "biru") {
            $dept = $filter_dept;
          } else {
            $dept = $param["dept"];
          }
          $param["type1"] = isset($_POST['type1']) ? $_POST['type1'] : "U";
          $save = $tag->insert($param, $dept);
        } else {
          header("Location: ?action=" . $action . "&id=$id&error=No Tag sudah digunakan!");
          die();
        }
        if ($save["status"] == true) {
          if ($param["color"] == "biru") {
            $dept = $filter_dept;
          } else {
            $dept = $param["dept"];
          }
          $message = "*PT. Aisin Indonesia Automotive*" . PHP_EOL
                  . "Temuan Abnormal Baru!" . PHP_EOL
                  . "Line : " . $param["line"] . PHP_EOL
                  . "Area : " . $param["area"] . PHP_EOL
                  . "Tanggal : " . $param["date"] . PHP_EOL
                  . "Penemu : " . $param["finder"] . PHP_EOL
                  . "Temuan Problem : " . $param["abnormal"] . PHP_EOL;
          $list_number = $bc->getByRole($dept);
          foreach ($list_number as $nomer) {
            $wa_no = preg_replace('/^0/', '+62', $nomer["phone"]);
            $send_wa = $wa->sendViaRuangWA($wa_no, $message);
            sleep(3);
          }
          header("Location: ?action=" . $action . "&success=Temuan baru berhasil dibuat!");
        } else {
          header("Location: ?action=" . $action . "&error=" . $save["message"]);
        }
      } else {
        $data["dept"] = $dept->getList('SUP');
        $data["plant"] = $plant->getById($id);
        $data["line"] = $mach->getLine($id);
        require(TEMPLATE_PATH . "/t_create_tag1.php");
      }
    }
  } else {
    $data["plant"] = $plant->getList2($filter_plant);
    require(TEMPLATE_PATH . "/t_create_tag.php");
  }
}

if ($action == "t_decline") {
  $template["group"] = "Temuan";
  $template["menu"] = "Kirim Ulang Temuan";
  $tag = new Tag();
  $dept = new Dept();
  $user = new User();
  $plant = new Plants();
  $mach = new Mach();
  $notif = new Notif();

  if (isset($_GET["read"])) {
    $read = $notif->markRead($_SESSION[LOGIN_SESSION]);
    if ($read["status"] == true) {
      header("Location: ?action=" . $action);
      die();
    } else {
      header("Location: ?action=" . $action . "&error=" . $read["message"]);
      die();
    }
  }

  if (isset($_GET["plan"])) {
    $param = $_POST;
    $param["status"] = "P";
    $param["status2"] = "Progress";
    $update = $tag->update($param);
    if ($update["status"] == true) {
      header("Location:?action=t_plan_close&success=" . $param["docno"] . " planned successfully!");
    } else {
      header("Location:?action=t_plan_close&error=Planned failed - " . $update["message"] . "");
    }
  }

  if (isset($_GET["edit"])) {
    $id = $_GET["plant"];
    $id1 = $_GET["edit"];
    $template["group"] = "Temuan";
    $template["menu"] = "Kirim Ulang";

    if (isset($_POST["save"])) {
      $param = $_POST;
      $param["docno"] = $_GET["edit"];
      $update = $tag->updatePic2($param);
      if ($update["status"] == true) {
        header("Location:?action=t_decline&success=[" . $param["docno"] . "] Kirim ulang temuan berhasil!");
        die();
      } else {
        header("Location:?action=t_decline&error=" . $update["message"] . "");
        die();
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    require(TEMPLATE_PATH . "/t_update_tag.php");
  } else {
    $data["dept"] = $dept->getList();
    $data["list"] = $tag->getListByStats("", "", ["D"], $filter_dept, $filter_plant);
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    require(TEMPLATE_PATH . "/t_decline.php");
  }
}
if ($action == "t_new") {
  $template["group"] = "Temuan";
  $template["menu"] = "Temuan Baru";
  $tag = new Tag();
  $dept = new Dept();
  $user = new User();
  $plant = new Plants();
  $mach = new Mach();
  $notif = new Notif();

  if (isset($_GET["read"])) {
    $read = $notif->markRead($_SESSION[LOGIN_SESSION]);
    if ($read["status"] == true) {
      header("Location: ?action=" . $action);
      die();
    } else {
      header("Location: ?action=" . $action . "&error=" . $read["message"]);
      die();
    }
  }

  if (isset($_GET["acc"])) {
    $id = $_GET["plant"];
    $id1 = $_GET["acc"];
    $template["menu"] = "Temuan Baru - " . $id1;

    if (isset($_GET["recv"])) {
      $param["docno"] = $id1;
      $param["status"] = "R";
      $param["status2"] = "Received";
      $update = $tag->update2($param);
      if ($update["status"] == true) {
        header("Location:?action=t_new&success=[" . $param["docno"] . "] Temuan berhasil diterima!");
      } else {
        header("Location:?action=t_new&error=Planned failed - " . $update["message"] . "");
      }
    }

    if (isset($_GET["conf"])) {
      $param["docno"] = $id1;
      $param = $_POST;
      $param["status"] = "D";
      $param["status2"] = "Declined";
      if ($param["alasan"] == "dll") {
        $param["alasan"] = $param["remarks"];
      }
      $update = $tag->update2($param);
      if ($update["status"] == true) {
        header("Location:?action=t_new&success=[" . $param["docno"] . "] Temuan berhasil ditolak!");
      } else {
        header("Location:?action=t_new&error=Decline failed - " . $update["message"] . "");
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    require(TEMPLATE_PATH . "/t_proses_tag.php");
  } else {
    if (isset($_GET["del"])) {
      $del = $tag->deletePlan($_GET["del"]);
      if ($del["status"] == true) {
        header("Location:?action=t_new&success=Temuan berhasil dihapus!");
      } else {
        header("Location:?action=t_new&error=Failed to delete finding - " . $del["message"] . "");
      }
    }
    // $date_from = date('Ym') . "01";
    if (!empty($_GET["date_from"])) {
      $date_from = $_GET["date_from"];
    }
    // $date_to = date('Ymd');
    if (!empty($_GET["date_to"])) {
      $date_to = $_GET["date_to"];
    }
    $data["list"] = $tag->getListByStats($date_from, $date_to, ["N"], $filter_dept, $filter_plant);
    if (isset($_GET["excel"])) {
      require_once 'vendor/autoload.php';
      $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
      $spreadsheet->getActiveSheet()->setCellValue('A1', "Document No.");
      $spreadsheet->getActiveSheet()->setCellValue('B1', "Temuan 4S");
      $spreadsheet->getActiveSheet()->setCellValue('C1', "TAG");
      $spreadsheet->getActiveSheet()->setCellValue('D1', "Dept");
      $spreadsheet->getActiveSheet()->setCellValue('E1', "Tanggal Temuan");
      // $spreadsheet->getActiveSheet()->setCellValue('F1', "Order No.");
      $spreadsheet->getActiveSheet()->setCellValue('F1', "Penemu");
      $spreadsheet->getActiveSheet()->setCellValue('G1', "Plant");
      $spreadsheet->getActiveSheet()->setCellValue('H1', "Area Temuan");
      $spreadsheet->getActiveSheet()->setCellValue('I1', "Status");
      if (!empty($data["list"])) {
        $exc_row = 2;
        foreach ($data["list"] as $dt) {
          $spreadsheet->getActiveSheet()->setCellValueExplicit('A' . $exc_row, $dt["docno"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('B' . $exc_row, $dt["abnormal"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('C' . $exc_row, ucfirst($dt["tag"]), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('D' . $exc_row, $dt["dept_name"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('E' . $exc_row, $dt["date1"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          // $spreadsheet->getActiveSheet()->setCellVaExsetCellValueExplicitlue('F' . $exc_row, $dt["order_id"]);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('F' . $exc_row, $dt["finder"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('G' . $exc_row, $dt["desc1"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('H' . $exc_row, $dt["loc_code"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('I' . $exc_row, $dt["status2"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $exc_row++;
        }
        $spreadsheet->getActiveSheet()->getStyle('A1:I1')->getFont()->setBold(true);
        $spreadsheet->getActiveSheet()->getStyle('I2:I' . $exc_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        foreach (range('A', 'I') as $columnID) {
          $spreadsheet->getActiveSheet()->getColumnDimension($columnID)
                  ->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->getStyle('A1:I' . $exc_row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
      }

      header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
      header('Content-Disposition: attachment;filename="temuan_baru.xlsx"');
      header('Cache-Control: max-age=0');
      $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
      ob_end_clean();
      $writer->save('php://output');
      die();
    }

    require(TEMPLATE_PATH . "/t_new_tag.php");
  }
}
if ($action == "t_plan_close") {
  $template["group"] = "Temuan";
  $template["menu"] = "List Temuan Tag";
  $tag = new Tag();
  $dept = new Dept();
  $user = new User();
  $plant = new Plants();
  $mach = new Mach();
  $com = new Comment();
  $notif = new Notif();

  if (isset($_GET["read"])) {
    $read = $notif->markRead($_SESSION[LOGIN_SESSION]);
    if ($read["status"] == true) {
      header("Location: ?action=" . $action);
      die();
    } else {
      header("Location: ?action=" . $action . "&error=" . $read["message"]);
      die();
    }
  }

  if (isset($_GET["plan"])) {
    $param = $_POST;
    $param["status"] = "P";
    $param["status2"] = "Progress";
    $update = $tag->update($param);
    if ($update["status"] == true) {
      header("Location:?action=t_plan_close&success=[" . $param["docno"] . "] Temuan berhasil diplanning!");
    } else {
      header("Location:?action=t_plan_close&error=Planned failed - " . $update["message"] . "");
    }
  }

  if (isset($_GET["edit"])) {
    $param = $_POST;
    $update = $tag->updatePic($param);
    if ($update["status"] == true) {
      header("Location:?action=t_plan_close&success=" . $param["docno"] . " change PIC successfully!");
    } else {
      header("Location:?action=t_plan_close&error=" . $update["message"] . "");
    }
  }

  if (isset($_GET["print"])) {
    $data_tag = explode(";", $_REQUEST["docno"]);

    // $data_pallet = $class->rawPalletHdr("*", "*", $data_pallet_no, "export");
    // $list_pallet = $class2->getRawPallet($data_pallet_no);
    $list_tag = $tag->getListByDocno($data_tag);
    require(TEMPLATE_PATH . "/t_tag_print.php");
    die();
  }

  if (isset($_GET["proses"])) {
    $id = $_GET["plant"];
    $id1 = $_GET["proses"];
    $template["group"] = "Temuan";
    $template["menu"] = "Lihat Temuan - " . $id1;

    if (isset($_GET["plan"])) {
      $param = $_POST;
      $param["status"] = "P";
      $param["status2"] = "Progress";
      $update = $tag->update($param);
      if ($update["status"] == true) {
        header("Location:?action=t_plan_close&success=" . $param["docno"] . " planned successfully!");
      } else {
        header("Location:?action=t_plan_close&error=Planned failed - " . $update["message"] . "");
      }
    }

    // if (isset($_GET["conf"])) {
    //   $param["docno"] = $id1;
    //   $param["status"] = "D";
    //   $param["status2"] = "Declined";
    //   $update = $tag->update2($param);
    //   if ($update["status"] == true) {
    //     header("Location:?action=t_plan_close&success=" . $param["docno"] . " decline successfully!");
    //   } else {
    //     header("Location:?action=t_plan_close&error=Decline failed - " . $update["message"] . "");
    //   }
    // }

    if (isset($_POST["update"])) {
      $param = $_POST;
      $param["status"] = "P";
      $param["status2"] = "Progress";

      $photo = $_FILES["img"];
      if (empty($photo["tmp_name"])) {
        $param["img"] = $_POST["imgx"];
      }

      if (!empty($photo["tmp_name"])) {
        $outputImage = "media/img.jpg";
        if (file_exists($outputImage)) {
          unlink($outputImage);
        }
        if ($photo["type"] == "image/jpeg" || $photo["type"] == "image/jpg" || $photo["type"] == "image/png") {
          $maxDim = 800;
          $img64 = "";
          $file_name = $photo["tmp_name"];
          list($width, $height, $type, $attr) = getimagesize($file_name);
          if ($width > $maxDim || $height > $maxDim) {
            $target_filename = $file_name;
            $ratio = $width / $height;
            if ($ratio > 1) {
              $new_width = $maxDim;
              $new_height = $maxDim / $ratio;
            } else {
              $new_width = $maxDim * $ratio;
              $new_height = $maxDim;
            }
            $src = imagecreatefromstring(file_get_contents($file_name));
            $dst = imagecreatetruecolor($new_width, $new_height);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
            imagedestroy($src);
            imagejpeg($dst, $outputImage, 60); // adjust format as needed
            imagedestroy($dst);
            $img64 = base64_encode(file_get_contents($outputImage));
            unlink($outputImage);
          } else {
            $file_name = $photo["tmp_name"];
            $src = imagecreatefromstring(file_get_contents($file_name));
            imagejpeg($src, $outputImage, 60);
            imagedestroy($src);
            $img64 = base64_encode(file_get_contents($outputImage));
            unlink($outputImage);
          }
          $param["img"] = $img64;
        } else {
          $go_save = false;
          $message = "Gambar harus dalam format JPEG atau PNG";
        }
      }

      $update = $tag->update3($param);
      if ($update["status"] == true) {
        header("Location:?action=t_plan_close&plant=$id&proses=" . $param["docno"] . "&success=[" . $param["docno"] . "] Temuan berhasil diupdate!");
      } else {
        header("Location:?action=t_plan_close&plant=$id&proses=" . $param["docno"] . "&error=Update failed - " . $update["message"] . "");
      }
    } else if (isset($_POST["finish"])) {
      $param = $_POST;
      $param["status"] = "F";
      $param["status2"] = "Finish";

      $photo = $_FILES["img1"];
      if (empty($photo["tmp_name"])) {
        $param["img"] = $_POST["imgx"];
      }

      if (!empty($photo["tmp_name"])) {
        $outputImage = "media/img.jpg";
        if (file_exists($outputImage)) {
          unlink($outputImage);
        }
        if ($photo["type"] == "image/jpeg" || $photo["type"] == "image/jpg" || $photo["type"] == "image/png") {
          $maxDim = 800;
          $img64 = "";
          $file_name = $photo["tmp_name"];
          list($width, $height, $type, $attr) = getimagesize($file_name);
          if ($width > $maxDim || $height > $maxDim) {
            $target_filename = $file_name;
            $ratio = $width / $height;
            if ($ratio > 1) {
              $new_width = $maxDim;
              $new_height = $maxDim / $ratio;
            } else {
              $new_width = $maxDim * $ratio;
              $new_height = $maxDim;
            }
            $src = imagecreatefromstring(file_get_contents($file_name));
            $dst = imagecreatetruecolor($new_width, $new_height);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
            imagedestroy($src);
            imagejpeg($dst, $outputImage, 60); // adjust format as needed
            imagedestroy($dst);
            $img64 = base64_encode(file_get_contents($outputImage));
            unlink($outputImage);
          } else {
            $file_name = $photo["tmp_name"];
            $src = imagecreatefromstring(file_get_contents($file_name));
            imagejpeg($src, $outputImage, 60);
            imagedestroy($src);
            $img64 = base64_encode(file_get_contents($outputImage));
            unlink($outputImage);
          }
          $param["img"] = $img64;
        } else {
          $go_save = false;
          $message = "Gambar harus dalam format JPEG atau PNG";
        }
      }

      $update = $tag->updateClose2($param);
      if ($update["status"] == true) {
        header("Location:?action=t_plan_close&success=[" . $param["docno"] . "] Temuan berhasil diselesaikan!");
      } else {
        header("Location:?action=t_plan_close&error=Finish failed - " . $update["message"] . "");
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["data"]["planval"] = date("Y-m-d", strtotime($data["data"]["date2"]));
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    require(TEMPLATE_PATH . "/t_proses_tag2.php");
  } else if (isset($_GET["sign"])) {
    $template["menu"] = "Check Leader - " . $_GET["sign"];
    $id = $_GET["plant"];
    $id1 = $_GET["sign"];

    if (isset($_POST["save_ttd"])) {
      $id2 = $_POST["id"];
      $grup = $_POST["grup"];
      $sign = $_POST["cek_ttd"];
      $signby = $_POST["signby"];
      $remarks = $_POST["remarkspv"];

      $save = $tag->approve($id2, $grup, $sign, $signby, $remarks);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&success=Tanda tangan berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&error=" . $save["message"]);
      }
      die();
    }

    if (isset($_GET["comment"])) {
      $param = $_POST;
      $param["docno"] = $id1;
      $save = $com->insertLdr($param);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&success=Tambah komen baru berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&error=" . $save["message"]);
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["comment"] = $com->getListLdr($id1);
    $data["data"]["planval"] = date("Y-m-d", strtotime($data["data"]["date2"]));
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    require(TEMPLATE_PATH . "/t_proses_tag4.php");
  } else if (isset($_GET["spv"])) {
    $template["group"] = "Temuan";
    $template["menu"] = "SPV Comment - " . $_GET["spv"];
    $id = $_GET["plant"];
    $id1 = $_GET["spv"];

    if (isset($_GET["comment"])) {
      $param = $_POST;
      $param["docno"] = $id1;
      $save = $com->insertSpv($param);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&spv=$id1&success=Tambah komen baru berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&spv=$id1&error=" . $save["message"]);
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["comment"] = $com->getListSpv($id1);
    $data["data"]["planval"] = date("Y-m-d", strtotime($data["data"]["date2"]));
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    require(TEMPLATE_PATH . "/t_proses_tag5.php");
  } else {
    if (isset($_GET["del"])) {
      $del = $tag->deletePlan($_GET["del"]);
      if ($del["status"] == true) {
        header("Location:?action=t_plan_close&success=Temuan berhasil dihapus!");
      } else {
        header("Location:?action=t_plan_close&error=Failed to delete finding - " . $del["message"] . "");
      }
    }
    // $date_from = date('Ym') . "01";
    if (!empty($_GET["date_from"])) {
      $date_from = $_GET["date_from"];
    }
    // $date_to = date('Ymd');
    if (!empty($_GET["date_to"])) {
      $date_to = $_GET["date_to"];
    }
    $data["dept"] = $dept->getList();
    $data["list"] = $tag->getListByStatsDept($date_from, $date_to, ["R", "P", "F"], $filter_dept, $filter_plant);
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    if (isset($_GET["excel"])) {
      require_once 'vendor/autoload.php';
      $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
      $spreadsheet->getActiveSheet()->setCellValue('A1', "Document No.");
      $spreadsheet->getActiveSheet()->setCellValue('B1', "Temuan 4S");
      $spreadsheet->getActiveSheet()->setCellValue('C1', "TAG");
      $spreadsheet->getActiveSheet()->setCellValue('D1', "Dept");
      $spreadsheet->getActiveSheet()->setCellValue('E1', "Tanggal Temuan");
      // $spreadsheet->getActiveSheet()->setCellValue('F1', "Order No.");
      $spreadsheet->getActiveSheet()->setCellValue('F1', "Penemu");
      $spreadsheet->getActiveSheet()->setCellValue('G1', "Plant");
      $spreadsheet->getActiveSheet()->setCellValue('H1', "Area Temuan");
      $spreadsheet->getActiveSheet()->setCellValue('I1', "Status");
      if (!empty($data["list"])) {
        $exc_row = 2;
        foreach ($data["list"] as $dt) {
          $spreadsheet->getActiveSheet()->setCellValueExplicit('A' . $exc_row, $dt["docno"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('B' . $exc_row, $dt["abnormal"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('C' . $exc_row, ucfirst($dt["tag"]), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('D' . $exc_row, $dt["dept_name"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('E' . $exc_row, $dt["date1"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          // $spreadsheet->getActiveSheet()->setCellVaExsetCellValueExplicitlue('F' . $exc_row, $dt["order_id"]);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('F' . $exc_row, $dt["finder"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('G' . $exc_row, $dt["desc1"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('H' . $exc_row, $dt["loc_code"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('I' . $exc_row, $dt["status2"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $exc_row++;
        }
        $spreadsheet->getActiveSheet()->getStyle('A1:I1')->getFont()->setBold(true);
        $spreadsheet->getActiveSheet()->getStyle('I2:I' . $exc_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        foreach (range('A', 'I') as $columnID) {
          $spreadsheet->getActiveSheet()->getColumnDimension($columnID)
                  ->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->getStyle('A1:I' . $exc_row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
      }

      header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
      header('Content-Disposition: attachment;filename="lihat_temuan.xlsx"');
      header('Cache-Control: max-age=0');
      $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
      ob_end_clean();
      $writer->save('php://output');
      die();
    }
    require(TEMPLATE_PATH . "/t_plan_tag.php");
  }
}
if ($action == "t_plan_close2") {
  $template["group"] = "Temuan";
  $template["menu"] = "Lihat Temuan Dept to Other";
  $tag = new Tag();
  $dept = new Dept();
  $user = new User();
  $plant = new Plants();
  $mach = new Mach();
  $com = new Comment();
  $notif = new Notif();

  if (isset($_GET["read"])) {
    $read = $notif->markRead($_SESSION[LOGIN_SESSION]);
    if ($read["status"] == true) {
      header("Location: ?action=" . $action);
      die();
    } else {
      header("Location: ?action=" . $action . "&error=" . $read["message"]);
      die();
    }
  }

  if (isset($_GET["plan"])) {
    $param = $_POST;
    $param["status"] = "P";
    $param["status2"] = "Progress";
    $update = $tag->update($param);
    if ($update["status"] == true) {
      header("Location:?action=t_plan_close&success=[" . $param["docno"] . "] Temuan berhasil diplanning!");
    } else {
      header("Location:?action=t_plan_close&error=Planned failed - " . $update["message"] . "");
    }
  }

  if (isset($_GET["edit"])) {
    $param = $_POST;
    $update = $tag->updatePic($param);
    if ($update["status"] == true) {
      header("Location:?action=t_plan_close&success=" . $param["docno"] . " change PIC successfully!");
    } else {
      header("Location:?action=t_plan_close&error=" . $update["message"] . "");
    }
  }

  if (isset($_GET["print"])) {
    $data_tag = explode(";", $_REQUEST["docno"]);

    // $data_pallet = $class->rawPalletHdr("*", "*", $data_pallet_no, "export");
    // $list_pallet = $class2->getRawPallet($data_pallet_no);
    $list_tag = $tag->getListByDocno($data_tag);
    require(TEMPLATE_PATH . "/t_tag_print.php");
    die();
  }

  if (isset($_GET["proses"])) {
    $id = $_GET["plant"];
    $id1 = $_GET["proses"];
    $template["group"] = "Temuan";
    $template["menu"] = "Lihat Temuan - " . $id1;

    if (isset($_GET["plan"])) {
      $param = $_POST;
      $param["status"] = "P";
      $param["status2"] = "Progress";
      $update = $tag->update($param);
      if ($update["status"] == true) {
        header("Location:?action=t_plan_close&success=" . $param["docno"] . " planned successfully!");
      } else {
        header("Location:?action=t_plan_close&error=Planned failed - " . $update["message"] . "");
      }
    }

    // if (isset($_GET["conf"])) {
    //   $param["docno"] = $id1;
    //   $param["status"] = "D";
    //   $param["status2"] = "Declined";
    //   $update = $tag->update2($param);
    //   if ($update["status"] == true) {
    //     header("Location:?action=t_plan_close&success=" . $param["docno"] . " decline successfully!");
    //   } else {
    //     header("Location:?action=t_plan_close&error=Decline failed - " . $update["message"] . "");
    //   }
    // }

    if (isset($_POST["update"])) {
      $param = $_POST;
      $param["status"] = "P";
      $param["status2"] = "Progress";

      $photo = $_FILES["img"];
      if (empty($photo["tmp_name"])) {
        $param["img"] = $_POST["imgx"];
      }

      if (!empty($photo["tmp_name"])) {
        $outputImage = "media/img.jpg";
        if (file_exists($outputImage)) {
          unlink($outputImage);
        }
        if ($photo["type"] == "image/jpeg" || $photo["type"] == "image/jpg" || $photo["type"] == "image/png") {
          $maxDim = 800;
          $img64 = "";
          $file_name = $photo["tmp_name"];
          list($width, $height, $type, $attr) = getimagesize($file_name);
          if ($width > $maxDim || $height > $maxDim) {
            $target_filename = $file_name;
            $ratio = $width / $height;
            if ($ratio > 1) {
              $new_width = $maxDim;
              $new_height = $maxDim / $ratio;
            } else {
              $new_width = $maxDim * $ratio;
              $new_height = $maxDim;
            }
            $src = imagecreatefromstring(file_get_contents($file_name));
            $dst = imagecreatetruecolor($new_width, $new_height);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
            imagedestroy($src);
            imagejpeg($dst, $outputImage, 60); // adjust format as needed
            imagedestroy($dst);
            $img64 = base64_encode(file_get_contents($outputImage));
            unlink($outputImage);
          } else {
            $file_name = $photo["tmp_name"];
            $src = imagecreatefromstring(file_get_contents($file_name));
            imagejpeg($src, $outputImage, 60);
            imagedestroy($src);
            $img64 = base64_encode(file_get_contents($outputImage));
            unlink($outputImage);
          }
          $param["img"] = $img64;
        } else {
          $go_save = false;
          $message = "Gambar harus dalam format JPEG atau PNG";
        }
      }

      $update = $tag->update3($param);
      if ($update["status"] == true) {
        header("Location:?action=t_plan_close&plant=$id&proses=" . $param["docno"] . "&success=[" . $param["docno"] . "] Temuan berhasil diupdate!");
      } else {
        header("Location:?action=t_plan_close&plant=$id&proses=" . $param["docno"] . "&error=Update failed - " . $update["message"] . "");
      }
    } else if (isset($_POST["finish"])) {
      $param = $_POST;
      $param["status"] = "F";
      $param["status2"] = "Finish";

      $photo = $_FILES["img1"];
      if (empty($photo["tmp_name"])) {
        $param["img"] = $_POST["imgx"];
      }

      if (!empty($photo["tmp_name"])) {
        $outputImage = "media/img.jpg";
        if (file_exists($outputImage)) {
          unlink($outputImage);
        }
        if ($photo["type"] == "image/jpeg" || $photo["type"] == "image/jpg" || $photo["type"] == "image/png") {
          $maxDim = 800;
          $img64 = "";
          $file_name = $photo["tmp_name"];
          list($width, $height, $type, $attr) = getimagesize($file_name);
          if ($width > $maxDim || $height > $maxDim) {
            $target_filename = $file_name;
            $ratio = $width / $height;
            if ($ratio > 1) {
              $new_width = $maxDim;
              $new_height = $maxDim / $ratio;
            } else {
              $new_width = $maxDim * $ratio;
              $new_height = $maxDim;
            }
            $src = imagecreatefromstring(file_get_contents($file_name));
            $dst = imagecreatetruecolor($new_width, $new_height);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
            imagedestroy($src);
            imagejpeg($dst, $outputImage, 60); // adjust format as needed
            imagedestroy($dst);
            $img64 = base64_encode(file_get_contents($outputImage));
            unlink($outputImage);
          } else {
            $file_name = $photo["tmp_name"];
            $src = imagecreatefromstring(file_get_contents($file_name));
            imagejpeg($src, $outputImage, 60);
            imagedestroy($src);
            $img64 = base64_encode(file_get_contents($outputImage));
            unlink($outputImage);
          }
          $param["img"] = $img64;
        } else {
          $go_save = false;
          $message = "Gambar harus dalam format JPEG atau PNG";
        }
      }

      $update = $tag->updateClose2($param);
      if ($update["status"] == true) {
        header("Location:?action=t_plan_close&success=[" . $param["docno"] . "] Temuan berhasil diselesaikan!");
      } else {
        header("Location:?action=t_plan_close&error=Finish failed - " . $update["message"] . "");
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["data"]["planval"] = date("Y-m-d", strtotime($data["data"]["date2"]));
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    require(TEMPLATE_PATH . "/t_proses_tag2.php");
  } else if (isset($_GET["sign"])) {
    $template["menu"] = "Check Leader - " . $_GET["sign"];
    $id = $_GET["plant"];
    $id1 = $_GET["sign"];

    if (isset($_POST["save_ttd"])) {
      $id2 = $_POST["id"];
      $grup = $_POST["grup"];
      $sign = $_POST["cek_ttd"];
      $signby = $_POST["signby"];
      $remarks = $_POST["remarkspv"];

      $save = $tag->approve($id2, $grup, $sign, $signby, $remarks);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&success=Tanda tangan berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&error=" . $save["message"]);
      }
      die();
    }

    if (isset($_GET["comment"])) {
      $param = $_POST;
      $param["docno"] = $id1;
      $save = $com->insertLdr($param);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&success=Tambah komen baru berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&error=" . $save["message"]);
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["comment"] = $com->getListLdr($id1);
    $data["data"]["planval"] = date("Y-m-d", strtotime($data["data"]["date2"]));
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    require(TEMPLATE_PATH . "/t_proses_tag4.php");
  } else if (isset($_GET["spv"])) {
    $template["group"] = "Temuan";
    $template["menu"] = "SPV Comment - " . $_GET["spv"];
    $id = $_GET["plant"];
    $id1 = $_GET["spv"];

    if (isset($_GET["comment"])) {
      $param = $_POST;
      $param["docno"] = $id1;
      $save = $com->insertSpv($param);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&spv=$id1&success=Tambah komen baru berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&spv=$id1&error=" . $save["message"]);
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["comment"] = $com->getListSpv($id1);
    $data["data"]["planval"] = date("Y-m-d", strtotime($data["data"]["date2"]));
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    require(TEMPLATE_PATH . "/t_proses_tag5.php");
  } else {
    if (isset($_GET["del"])) {
      $del = $tag->deletePlan($_GET["del"]);
      if ($del["status"] == true) {
        header("Location:?action=t_plan_close&success=Temuan berhasil dihapus!");
      } else {
        header("Location:?action=t_plan_close&error=Failed to delete finding - " . $del["message"] . "");
      }
    }
    // $date_from = date('Ym') . "01";
    if (!empty($_GET["date_from"])) {
      $date_from = $_GET["date_from"];
    }
    // $date_to = date('Ymd');
    if (!empty($_GET["date_to"])) {
      $date_to = $_GET["date_to"];
    }
    $data["dept"] = $dept->getList();
    $data["list"] = $tag->getListByStatsDepttoOther($date_from, $date_to, ["R", "P", "F"], $filter_dept, $filter_plant);
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    if (isset($_GET["excel"])) {
      require_once 'vendor/autoload.php';
      $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
      $spreadsheet->getActiveSheet()->setCellValue('A1', "Document No.");
      $spreadsheet->getActiveSheet()->setCellValue('B1', "Temuan 4S");
      $spreadsheet->getActiveSheet()->setCellValue('C1', "TAG");
      $spreadsheet->getActiveSheet()->setCellValue('D1', "Dept");
      $spreadsheet->getActiveSheet()->setCellValue('E1', "Tanggal Temuan");
      // $spreadsheet->getActiveSheet()->setCellValue('F1', "Order No.");
      $spreadsheet->getActiveSheet()->setCellValue('F1', "Penemu");
      $spreadsheet->getActiveSheet()->setCellValue('G1', "Plant");
      $spreadsheet->getActiveSheet()->setCellValue('H1', "Area Temuan");
      $spreadsheet->getActiveSheet()->setCellValue('I1', "Status");
      if (!empty($data["list"])) {
        $exc_row = 2;
        foreach ($data["list"] as $dt) {
          $spreadsheet->getActiveSheet()->setCellValueExplicit('A' . $exc_row, $dt["docno"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('B' . $exc_row, $dt["abnormal"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('C' . $exc_row, ucfirst($dt["tag"]), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('D' . $exc_row, $dt["dept_name"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('E' . $exc_row, $dt["date1"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          // $spreadsheet->getActiveSheet()->setCellVaExsetCellValueExplicitlue('F' . $exc_row, $dt["order_id"]);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('F' . $exc_row, $dt["finder"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('G' . $exc_row, $dt["desc1"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('H' . $exc_row, $dt["loc_code"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('I' . $exc_row, $dt["status2"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $exc_row++;
        }
        $spreadsheet->getActiveSheet()->getStyle('A1:I1')->getFont()->setBold(true);
        $spreadsheet->getActiveSheet()->getStyle('I2:I' . $exc_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        foreach (range('A', 'I') as $columnID) {
          $spreadsheet->getActiveSheet()->getColumnDimension($columnID)
                  ->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->getStyle('A1:I' . $exc_row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
      }

      header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
      header('Content-Disposition: attachment;filename="lihat_temuan.xlsx"');
      header('Cache-Control: max-age=0');
      $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
      ob_end_clean();
      $writer->save('php://output');
      die();
    }
    require(TEMPLATE_PATH . "/t_plan_tag2.php");
  }
}
if ($action == "t_plan_close3") {
  $template["group"] = "Temuan";
  $template["menu"] = "Lihat Temuan Other to Dept";
  $tag = new Tag();
  $dept = new Dept();
  $user = new User();
  $plant = new Plants();
  $mach = new Mach();
  $com = new Comment();
  $notif = new Notif();

  if (isset($_GET["read"])) {
    $read = $notif->markRead($_SESSION[LOGIN_SESSION]);
    if ($read["status"] == true) {
      header("Location: ?action=" . $action);
      die();
    } else {
      header("Location: ?action=" . $action . "&error=" . $read["message"]);
      die();
    }
  }

  if (isset($_GET["plan"])) {
    $param = $_POST;
    $param["status"] = "P";
    $param["status2"] = "Progress";
    $update = $tag->update($param);
    if ($update["status"] == true) {
      header("Location:?action=t_plan_close&success=[" . $param["docno"] . "] Temuan berhasil diplanning!");
    } else {
      header("Location:?action=t_plan_close&error=Planned failed - " . $update["message"] . "");
    }
  }

  if (isset($_GET["edit"])) {
    $param = $_POST;
    $update = $tag->updatePic($param);
    if ($update["status"] == true) {
      header("Location:?action=t_plan_close&success=" . $param["docno"] . " change PIC successfully!");
    } else {
      header("Location:?action=t_plan_close&error=" . $update["message"] . "");
    }
  }

  if (isset($_GET["print"])) {
    $data_tag = explode(";", $_REQUEST["docno"]);

    // $data_pallet = $class->rawPalletHdr("*", "*", $data_pallet_no, "export");
    // $list_pallet = $class2->getRawPallet($data_pallet_no);
    $list_tag = $tag->getListByDocno($data_tag);
    require(TEMPLATE_PATH . "/t_tag_print.php");
    die();
  }

  if (isset($_GET["proses"])) {
    $id = $_GET["plant"];
    $id1 = $_GET["proses"];
    $template["group"] = "Temuan";
    $template["menu"] = "Lihat Temuan - " . $id1;

    if (isset($_GET["plan"])) {
      $param = $_POST;
      $param["status"] = "P";
      $param["status2"] = "Progress";
      $update = $tag->update($param);
      if ($update["status"] == true) {
        header("Location:?action=t_plan_close&success=" . $param["docno"] . " planned successfully!");
      } else {
        header("Location:?action=t_plan_close&error=Planned failed - " . $update["message"] . "");
      }
    }

    // if (isset($_GET["conf"])) {
    //   $param["docno"] = $id1;
    //   $param["status"] = "D";
    //   $param["status2"] = "Declined";
    //   $update = $tag->update2($param);
    //   if ($update["status"] == true) {
    //     header("Location:?action=t_plan_close&success=" . $param["docno"] . " decline successfully!");
    //   } else {
    //     header("Location:?action=t_plan_close&error=Decline failed - " . $update["message"] . "");
    //   }
    // }

    if (isset($_POST["update"])) {
      $param = $_POST;
      $param["status"] = "P";
      $param["status2"] = "Progress";

      $photo = $_FILES["img"];
      if (empty($photo["tmp_name"])) {
        $param["img"] = $_POST["imgx"];
      }

      if (!empty($photo["tmp_name"])) {
        $outputImage = "media/img.jpg";
        if (file_exists($outputImage)) {
          unlink($outputImage);
        }
        if ($photo["type"] == "image/jpeg" || $photo["type"] == "image/jpg" || $photo["type"] == "image/png") {
          $maxDim = 800;
          $img64 = "";
          $file_name = $photo["tmp_name"];
          list($width, $height, $type, $attr) = getimagesize($file_name);
          if ($width > $maxDim || $height > $maxDim) {
            $target_filename = $file_name;
            $ratio = $width / $height;
            if ($ratio > 1) {
              $new_width = $maxDim;
              $new_height = $maxDim / $ratio;
            } else {
              $new_width = $maxDim * $ratio;
              $new_height = $maxDim;
            }
            $src = imagecreatefromstring(file_get_contents($file_name));
            $dst = imagecreatetruecolor($new_width, $new_height);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
            imagedestroy($src);
            imagejpeg($dst, $outputImage, 60); // adjust format as needed
            imagedestroy($dst);
            $img64 = base64_encode(file_get_contents($outputImage));
            unlink($outputImage);
          } else {
            $file_name = $photo["tmp_name"];
            $src = imagecreatefromstring(file_get_contents($file_name));
            imagejpeg($src, $outputImage, 60);
            imagedestroy($src);
            $img64 = base64_encode(file_get_contents($outputImage));
            unlink($outputImage);
          }
          $param["img"] = $img64;
        } else {
          $go_save = false;
          $message = "Gambar harus dalam format JPEG atau PNG";
        }
      }

      $update = $tag->update3($param);
      if ($update["status"] == true) {
        header("Location:?action=t_plan_close&plant=$id&proses=" . $param["docno"] . "&success=[" . $param["docno"] . "] Temuan berhasil diupdate!");
      } else {
        header("Location:?action=t_plan_close&plant=$id&proses=" . $param["docno"] . "&error=Update failed - " . $update["message"] . "");
      }
    } else if (isset($_POST["finish"])) {
      $param = $_POST;
      $param["status"] = "F";
      $param["status2"] = "Finish";

      $photo = $_FILES["img1"];
      if (empty($photo["tmp_name"])) {
        $param["img"] = $_POST["imgx"];
      }

      if (!empty($photo["tmp_name"])) {
        $outputImage = "media/img.jpg";
        if (file_exists($outputImage)) {
          unlink($outputImage);
        }
        if ($photo["type"] == "image/jpeg" || $photo["type"] == "image/jpg" || $photo["type"] == "image/png") {
          $maxDim = 800;
          $img64 = "";
          $file_name = $photo["tmp_name"];
          list($width, $height, $type, $attr) = getimagesize($file_name);
          if ($width > $maxDim || $height > $maxDim) {
            $target_filename = $file_name;
            $ratio = $width / $height;
            if ($ratio > 1) {
              $new_width = $maxDim;
              $new_height = $maxDim / $ratio;
            } else {
              $new_width = $maxDim * $ratio;
              $new_height = $maxDim;
            }
            $src = imagecreatefromstring(file_get_contents($file_name));
            $dst = imagecreatetruecolor($new_width, $new_height);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
            imagedestroy($src);
            imagejpeg($dst, $outputImage, 60); // adjust format as needed
            imagedestroy($dst);
            $img64 = base64_encode(file_get_contents($outputImage));
            unlink($outputImage);
          } else {
            $file_name = $photo["tmp_name"];
            $src = imagecreatefromstring(file_get_contents($file_name));
            imagejpeg($src, $outputImage, 60);
            imagedestroy($src);
            $img64 = base64_encode(file_get_contents($outputImage));
            unlink($outputImage);
          }
          $param["img"] = $img64;
        } else {
          $go_save = false;
          $message = "Gambar harus dalam format JPEG atau PNG";
        }
      }

      $update = $tag->updateClose2($param);
      if ($update["status"] == true) {
        header("Location:?action=t_plan_close&success=[" . $param["docno"] . "] Temuan berhasil diselesaikan!");
      } else {
        header("Location:?action=t_plan_close&error=Finish failed - " . $update["message"] . "");
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["data"]["planval"] = date("Y-m-d", strtotime($data["data"]["date2"]));
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    require(TEMPLATE_PATH . "/t_proses_tag2.php");
  } else if (isset($_GET["sign"])) {
    $template["menu"] = "Check Leader - " . $_GET["sign"];
    $id = $_GET["plant"];
    $id1 = $_GET["sign"];

    if (isset($_POST["save_ttd"])) {
      $id2 = $_POST["id"];
      $grup = $_POST["grup"];
      $sign = $_POST["cek_ttd"];
      $signby = $_POST["signby"];
      $remarks = $_POST["remarkspv"];

      $save = $tag->approve($id2, $grup, $sign, $signby, $remarks);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&success=Tanda tangan berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&error=" . $save["message"]);
      }
      die();
    }

    if (isset($_GET["comment"])) {
      $param = $_POST;
      $param["docno"] = $id1;
      $save = $com->insertLdr($param);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&success=Tambah komen baru berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&error=" . $save["message"]);
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["comment"] = $com->getListLdr($id1);
    $data["data"]["planval"] = date("Y-m-d", strtotime($data["data"]["date2"]));
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    require(TEMPLATE_PATH . "/t_proses_tag4.php");
  } else if (isset($_GET["spv"])) {
    $template["group"] = "Temuan";
    $template["menu"] = "SPV Comment - " . $_GET["spv"];
    $id = $_GET["plant"];
    $id1 = $_GET["spv"];

    if (isset($_GET["comment"])) {
      $param = $_POST;
      $param["docno"] = $id1;
      $save = $com->insertSpv($param);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&spv=$id1&success=Tambah komen baru berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&spv=$id1&error=" . $save["message"]);
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["comment"] = $com->getListSpv($id1);
    $data["data"]["planval"] = date("Y-m-d", strtotime($data["data"]["date2"]));
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    require(TEMPLATE_PATH . "/t_proses_tag5.php");
  } else {
    if (isset($_GET["del"])) {
      $del = $tag->deletePlan($_GET["del"]);
      if ($del["status"] == true) {
        header("Location:?action=t_plan_close&success=Temuan berhasil dihapus!");
      } else {
        header("Location:?action=t_plan_close&error=Failed to delete finding - " . $del["message"] . "");
      }
    }
    // $date_from = date('Ym') . "01";
    if (!empty($_GET["date_from"])) {
      $date_from = $_GET["date_from"];
    }
    // $date_to = date('Ymd');
    if (!empty($_GET["date_to"])) {
      $date_to = $_GET["date_to"];
    }
    $data["dept"] = $dept->getList();
    $data["list"] = $tag->getListByStatsOthertoDept($date_from, $date_to, ["R", "P", "F"], $filter_dept, $filter_plant);
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    if (isset($_GET["excel"])) {
      require_once 'vendor/autoload.php';
      $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
      $spreadsheet->getActiveSheet()->setCellValue('A1', "Document No.");
      $spreadsheet->getActiveSheet()->setCellValue('B1', "Temuan 4S");
      $spreadsheet->getActiveSheet()->setCellValue('C1', "TAG");
      $spreadsheet->getActiveSheet()->setCellValue('D1', "Dept");
      $spreadsheet->getActiveSheet()->setCellValue('E1', "Tanggal Temuan");
      // $spreadsheet->getActiveSheet()->setCellValue('F1', "Order No.");
      $spreadsheet->getActiveSheet()->setCellValue('F1', "Penemu");
      $spreadsheet->getActiveSheet()->setCellValue('G1', "Plant");
      $spreadsheet->getActiveSheet()->setCellValue('H1', "Area Temuan");
      $spreadsheet->getActiveSheet()->setCellValue('I1', "Status");
      if (!empty($data["list"])) {
        $exc_row = 2;
        foreach ($data["list"] as $dt) {
          $spreadsheet->getActiveSheet()->setCellValueExplicit('A' . $exc_row, $dt["docno"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('B' . $exc_row, $dt["abnormal"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('C' . $exc_row, ucfirst($dt["tag"]), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('D' . $exc_row, $dt["dept_name"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('E' . $exc_row, $dt["date1"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          // $spreadsheet->getActiveSheet()->setCellVaExsetCellValueExplicitlue('F' . $exc_row, $dt["order_id"]);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('F' . $exc_row, $dt["finder"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('G' . $exc_row, $dt["desc1"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('H' . $exc_row, $dt["loc_code"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('I' . $exc_row, $dt["status2"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $exc_row++;
        }
        $spreadsheet->getActiveSheet()->getStyle('A1:I1')->getFont()->setBold(true);
        $spreadsheet->getActiveSheet()->getStyle('I2:I' . $exc_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        foreach (range('A', 'I') as $columnID) {
          $spreadsheet->getActiveSheet()->getColumnDimension($columnID)
                  ->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->getStyle('A1:I' . $exc_row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
      }

      header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
      header('Content-Disposition: attachment;filename="lihat_temuan.xlsx"');
      header('Cache-Control: max-age=0');
      $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
      ob_end_clean();
      $writer->save('php://output');
      die();
    }
    require(TEMPLATE_PATH . "/t_plan_tag3.php");
  }
}

if ($action == "t_sign") {
  $template["group"] = "Temuan";
  $template["menu"] = "Sign Finding";
  $tag = new Tag();
  $dept = new Dept();
  $plant = new Plants();
  $mach = new Mach();
  $user = new User();
  $com = new Comment();

  if (isset($_GET["sign"])) {
    $template["menu"] = "Check Leader";
    $id = $_GET["plant"];
    $id1 = $_GET["sign"];

    if (isset($_POST["save_ttd"])) {
      $id2 = $_POST["id"];
      $grup = $_POST["grup"];
      $sign = $_POST["cek_ttd"];
      $signby = $_POST["signby"];
      $remarks = $_POST["remarkspv"];

      $save = $tag->approve($id2, $grup, $sign, $signby, $remarks);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&success=Sign%20Data%20Success");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&error=" . $save["message"]);
      }
      die();
    }

    if (isset($_GET["comment"])) {
      $param = $_POST;
      $param["docno"] = $id1;
      $save = $com->insertLdr($param);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&success=Insert comment success!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&error=" . $save["message"]);
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["comment"] = $com->getListLdr($id1);
    $data["data"]["planval"] = date("Y-m-d", strtotime($data["data"]["date2"]));
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    require(TEMPLATE_PATH . "/t_proses_tag4.php");
  } else {
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    // $data["list"] = $tag->getListByStats(["F"], "");
    require(TEMPLATE_PATH . "/t_sign.php");
  }
}

if ($action == "t_close") {
  $template["group"] = "Temuan";
  $template["menu"] = "Konfirmasi Temuan Oleh LDR & SPV";
  $tag = new Tag();
  $dept = new Dept();
  $plant = new Plants();
  $mach = new Mach();
  $user = new User();
  $com = new Comment();
  $notif = new Notif();
  $lead = new Leader();

  if (isset($_GET["read"])) {
    $read = $notif->markRead($_SESSION[LOGIN_SESSION]);
    if ($read["status"] == true) {
      header("Location: ?action=" . $action);
      die();
    } else {
      header("Location: ?action=" . $action . "&error=" . $read["message"]);
      die();
    }
  }

  if (isset($_GET["close"])) {
    $id = $_GET["plant"];
    $id1 = $_GET["close"];
    $template["group"] = "Temuan";
    $template["menu"] = "Konfirmasi Temuan Oleh LDR & SPV - " . $id1;

    if (isset($_GET["confirm"])) {
      $param["status"] = "C";
      $param["status2"] = "Closed";
      $param["docno"] = $id1;

      $update = $tag->updateClose($param);
      if ($update["status"] == true) {
        header("Location:?action=t_close&success=[" . $param["docno"] . "] Temuan berhasil dikonfirmasi!");
      } else {
        header("Location:?action=t_close&error=Finish failed - " . $update["message"] . "");
      }
    } else if (isset($_GET["reject"])) {
      $param["status"] = "P";
      $param["status2"] = "Not Confirmed";
      $param["docno"] = $id1;
      // if ($_POST["alasan"] == "dll") {
        $param["remarks"] = $_POST["remarks"];
      // } else {
      //   $param["remarks"] = $_POST["alasan"];
      // }

      $update = $tag->updateStats($param);
      if ($update["status"] == true) {
        header("Location:?action=t_close&plant=$id&progres=$id1&success=[" . $param["docno"] . "] Temuan berhasil ditolak!");
      } else {
        header("Location:?action=t_close&plant=$id&progres=$id1&error=Update failed - " . $update["message"] . "");
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["comldr"] = $com->getListLdr($id1);
    $data["comspv"] = $com->getListSpv($id1);
    $data["data"]["planval"] = date("Y-m-d", strtotime($data["data"]["date2"]));
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    require(TEMPLATE_PATH . "/t_proses_tag6.php");
  } else if (isset($_GET["sign"])) {
    $template["menu"] = "Check Leader - " . $_GET["sign"];
    $id = $_GET["plant"];
    $id1 = $_GET["sign"];

    if (isset($_POST["save_ttd"])) {
      $id2 = $_POST["id"];
      $grup = $_POST["grup"];
      $sign = $_POST["cek_ttd"];
      $signby = $_POST["signby"];
      $remarks = $_POST["remarkspv"];

      $save = $tag->approve($id2, $grup, $sign, $signby, $remarks);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&success=Tanda tangan berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&error=" . $save["message"]);
      }
      die();
    }

    if (isset($_GET["comment"])) {
      $param = $_POST;
      $param["docno"] = $id1;
      $save = $com->insertLdr($param);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&success=Tambah komen berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&error=" . $save["message"]);
      }
    }

    if (isset($_GET["edit_comment"])) {
      $param = $_POST;
      $save = $com->editCommentLdr($param);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&success=Edit komen berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&error=" . $save["message"]);
      }
    }

    if (isset($_GET["del_comment"])) {
      $id = $_GET["del_comment"];
      $save = $com->deleteCommentLdr($id);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&success=Edit komen berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&sign=$id1&error=" . $save["message"]);
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["comment"] = $com->getListLdr($id1);
    $data["leader"] = $lead->getListDtl($data["data"]["user_dept_id"]);
    $data["data"]["planval"] = date("Y-m-d", strtotime($data["data"]["date2"]));
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    require(TEMPLATE_PATH . "/t_proses_tag4.php");
  } else if (isset($_GET["spv"])) {
    $template["group"] = "Temuan";
    $template["menu"] = "SPV Comment - " . $_GET["spv"];
    $id = $_GET["plant"];
    $id1 = $_GET["spv"];

    if (isset($_GET["comment"])) {
      $param = $_POST;
      $param["docno"] = $id1;
      $save = $com->insertSpv($param);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&spv=$id1&success=Tambah komen berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&spv=$id1&error=" . $save["message"]);
      }
    }

    if (isset($_GET["edit_comment"])) {
      $param = $_POST;
      $save = $com->editCommentLdr($param);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&spv=$id1&success=Edit komen berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&spv=$id1&error=" . $save["message"]);
      }
    }

    if (isset($_GET["del_comment"])) {
      $id = $_GET["del_comment"];
      $save = $com->deleteCommentLdr($id);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&plant=$id&spv=$id1&success=Edit komen berhasil!");
      } else {
        header("Location: ?action=" . $action . "&plant=$id&spv=$id1&error=" . $save["message"]);
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["comment"] = $com->getListSpv($id1);
    $data["data"]["planval"] = date("Y-m-d", strtotime($data["data"]["date2"]));
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    require(TEMPLATE_PATH . "/t_proses_tag5.php");
  } else {
    // $date_from = date('Ym') . "01";
    if (!empty($_GET["date_from"])) {
      $date_from = $_GET["date_from"];
    }
    // $date_to = date('Ymd');
    if (!empty($_GET["date_to"])) {
      $date_to = $_GET["date_to"];
    }
    $data["dept"] = $dept->getList();
    $data["list"] = $tag->getListByStats($date_from, $date_to, ["F"], $filter_dept, $filter_plant);
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    if (isset($_GET["excel"])) {
      require_once 'vendor/autoload.php';
      $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
      $spreadsheet->getActiveSheet()->setCellValue('A1', "Document No.");
      $spreadsheet->getActiveSheet()->setCellValue('B1', "Temuan 4S");
      $spreadsheet->getActiveSheet()->setCellValue('C1', "TAG");
      $spreadsheet->getActiveSheet()->setCellValue('D1', "Dept");
      $spreadsheet->getActiveSheet()->setCellValue('E1', "Tanggal Temuan");
      // $spreadsheet->getActiveSheet()->setCellValue('F1', "Order No.");
      $spreadsheet->getActiveSheet()->setCellValue('F1', "Penemu");
      $spreadsheet->getActiveSheet()->setCellValue('G1', "Plant");
      $spreadsheet->getActiveSheet()->setCellValue('H1', "Area Temuan");
      $spreadsheet->getActiveSheet()->setCellValue('I1', "Status");
      if (!empty($data["list"])) {
        $exc_row = 2;
        foreach ($data["list"] as $dt) {
          $spreadsheet->getActiveSheet()->setCellValueExplicit('A' . $exc_row, $dt["docno"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('B' . $exc_row, $dt["abnormal"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('C' . $exc_row, ucfirst($dt["tag"]), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('D' . $exc_row, $dt["dept_name"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('E' . $exc_row, $dt["date1"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          // $spreadsheet->getActiveSheet()->setCellVaExsetCellValueExplicitlue('F' . $exc_row, $dt["order_id"]);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('F' . $exc_row, $dt["finder"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('G' . $exc_row, $dt["desc1"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('H' . $exc_row, $dt["loc_code"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $spreadsheet->getActiveSheet()->setCellValueExplicit('I' . $exc_row, $dt["status2"], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
          $exc_row++;
        }
        $spreadsheet->getActiveSheet()->getStyle('A1:I1')->getFont()->setBold(true);
        $spreadsheet->getActiveSheet()->getStyle('I2:I' . $exc_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        foreach (range('A', 'I') as $columnID) {
          $spreadsheet->getActiveSheet()->getColumnDimension($columnID)
                  ->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->getStyle('A1:I' . $exc_row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
      }

      header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
      header('Content-Disposition: attachment;filename="lihat_temuan.xlsx"');
      header('Cache-Control: max-age=0');
      $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
      ob_end_clean();
      $writer->save('php://output');
      die();
    }
    require(TEMPLATE_PATH . "/t_close.php");
  }
}
if ($action == "t_close2") {
  $template["group"] = "Temuan";
  $template["menu"] = "Finish Finding - PIC";
  $tag = new Tag();
  $dept = new Dept();
  $plant = new Plants();
  $mach = new Mach();
  $user = new User();

  if (isset($_GET["progres"])) {
    $id = $_GET["plant"];
    $id1 = $_GET["progres"];
    $template["group"] = "Temuan";
    $template["menu"] = "Finish Finding - PIC - " . $id1;

    if (isset($_GET["close"])) {
      $param = $_POST;

      if (isset($_POST["update"])) {
        $param["status"] = "P";
        $param["status2"] = "Progress";

        $photo = $_FILES["img"];
        if (empty($photo["tmp_name"])) {
          $param["img"] = $_POST["imgx"];
        }

        if (!empty($photo["tmp_name"])) {
          $outputImage = "media/img.jpg";
          if (file_exists($outputImage)) {
            unlink($outputImage);
          }
          if ($photo["type"] == "image/jpeg" || $photo["type"] == "image/jpg" || $photo["type"] == "image/png") {
            $maxDim = 800;
            $img64 = "";
            $file_name = $photo["tmp_name"];
            list($width, $height, $type, $attr) = getimagesize($file_name);
            if ($width > $maxDim || $height > $maxDim) {
              $target_filename = $file_name;
              $ratio = $width / $height;
              if ($ratio > 1) {
                $new_width = $maxDim;
                $new_height = $maxDim / $ratio;
              } else {
                $new_width = $maxDim * $ratio;
                $new_height = $maxDim;
              }
              $src = imagecreatefromstring(file_get_contents($file_name));
              $dst = imagecreatetruecolor($new_width, $new_height);
              imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
              imagedestroy($src);
              imagejpeg($dst, $outputImage, 60); // adjust format as needed
              imagedestroy($dst);
              $img64 = base64_encode(file_get_contents($outputImage));
              unlink($outputImage);
            } else {
              $file_name = $photo["tmp_name"];
              $src = imagecreatefromstring(file_get_contents($file_name));
              imagejpeg($src, $outputImage, 60);
              imagedestroy($src);
              $img64 = base64_encode(file_get_contents($outputImage));
              unlink($outputImage);
            }
            $param["img"] = $img64;
          } else {
            $go_save = false;
            $message = "Gambar harus dalam format JPEG atau PNG";
          }
        }

        $update = $tag->update3($param);
        if ($update["status"] == true) {
          header("Location:?action=t_close2&plant=$id&progres=$id1&success=" . $param["docno"] . " update successfully!");
        } else {
          header("Location:?action=t_close2&plant=$id&progres=$id1&error=Update failed - " . $update["message"] . "");
        }
      } else {
        $param["status"] = "F";
        $param["status2"] = "Finish";

        $photo = $_FILES["img1"];

        if (!empty($photo["tmp_name"])) {
          $outputImage = "media/img.jpg";
          if (file_exists($outputImage)) {
            unlink($outputImage);
          }
          if ($photo["type"] == "image/jpeg" || $photo["type"] == "image/jpg" || $photo["type"] == "image/png") {
            $maxDim = 800;
            $img64 = "";
            $file_name = $photo["tmp_name"];
            list($width, $height, $type, $attr) = getimagesize($file_name);
            if ($width > $maxDim || $height > $maxDim) {
              $target_filename = $file_name;
              $ratio = $width / $height;
              if ($ratio > 1) {
                $new_width = $maxDim;
                $new_height = $maxDim / $ratio;
              } else {
                $new_width = $maxDim * $ratio;
                $new_height = $maxDim;
              }
              $src = imagecreatefromstring(file_get_contents($file_name));
              $dst = imagecreatetruecolor($new_width, $new_height);
              imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
              imagedestroy($src);
              imagejpeg($dst, $outputImage, 60); // adjust format as needed
              imagedestroy($dst);
              $img64 = base64_encode(file_get_contents($outputImage));
              unlink($outputImage);
            } else {
              $file_name = $photo["tmp_name"];
              $src = imagecreatefromstring(file_get_contents($file_name));
              imagejpeg($src, $outputImage, 60);
              imagedestroy($src);
              $img64 = base64_encode(file_get_contents($outputImage));
              unlink($outputImage);
            }
            $param["img"] = $img64;
          } else {
            $go_save = false;
            $message = "Gambar harus dalam format JPEG atau PNG";
          }
        }

        $update = $tag->updateClose2($param);
        if ($update["status"] == true) {
          header("Location:?action=t_close2&success=" . $param["docno"] . " finish successfully!");
        } else {
          header("Location:?action=t_close2&error=Finish failed - " . $update["message"] . "");
        }
      }
    }

    $data["dept"] = $dept->getList();
    $data["plant"] = $plant->getById($id);
    $data["line"] = $mach->getLine($id);
    $data["data"] = $tag->getById1($id1);
    $data["data"]["planval"] = date("Y-m-d", strtotime($data["data"]["date2"]));
    $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
    $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
    $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
    $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
    require(TEMPLATE_PATH . "/t_proses_tag3.php");
  } else {
    // $data["list"] = $tag->getListByStats(["P", "F"], $filter_dept);
    $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
    require(TEMPLATE_PATH . "/t_close2.php");
  }
}
if ($action == "t_spv") {
  $template["group"] = "Temuan";
  $template["menu"] = "SPV Comment";
  $tag = new Tag();
  $dept = new Dept();
  $plant = new Plants();
  $mach = new Mach();
  $user = new User();
  $com = new Comment();
  $id = $_GET["plant"];
  $id1 = $_GET["spv"];

  if (isset($_GET["comment"])) {
    $param = $_POST;
    $param["docno"] = $id1;
    $save = $com->insertSpv($param);
    if ($save["status"] == true) {
      header("Location: ?action=" . $action . "&plant=$id&sign=$id1&success=Insert comment success!");
    } else {
      header("Location: ?action=" . $action . "&plant=$id&sign=$id1&error=" . $save["message"]);
    }
  }

  $data["dept"] = $dept->getList();
  $data["plant"] = $plant->getById($id);
  $data["line"] = $mach->getLine($id);
  $data["data"] = $tag->getById1($id1);
  $data["comment"] = $com->getListSpv($id1);
  $data["data"]["planval"] = date("Y-m-d", strtotime($data["data"]["date2"]));
  $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
  $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
  $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
  $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
  $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
  require(TEMPLATE_PATH . "/t_proses_tag5.php");
}
