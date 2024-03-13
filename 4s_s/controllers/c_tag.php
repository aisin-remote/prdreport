<?php
if ($action == "t_tag") {
  $template["group"] = "Transaction";
  $template["menu"] = "Create New TAG";
  $dept = new Dept();
  $tag = new Tag();
  $plant = new Plants();
  $mach = new Mach();
  $bc = new BroadcastNumber();
  $wa = new Whatsapp();

  if (isset($_GET["id"])) {
    $id = $_GET["id"];
    if (isset($_GET["id1"])) {
      $id1 = $_GET["id1"];

      $data["dept"] = $dept->getList();
      $data["plant"] = $plant->getById($id);
      $data["line"] = $mach->getLine($id);
      $data["data"] = $tag->getById($id1);
      $data["data"]["line"] = explode(" - ", $data["data"]["loc_code"])[0];
      $data["data"]["area"] = explode(" - ", $data["data"]["loc_code"])[1];
      $data["data"]["mach_temp"] = explode(" ", $data["data"]["area"]);
      $data["data"]["mach"] = explode(" ", $data["data"]["area"])[count($data["data"]["mach_temp"]) - 1];
      require(TEMPLATE_PATH . "/t_create_tag2.php");
    } else {
      if (isset($_POST["btn_save"])) {
        $param = $_POST;
        $param["docno"] = $tag->generateDocNo();
        $param["status"] = "N";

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
        $check = $tag->getByTag($param["notag"]);
        if (empty($check)) {
          $save = $tag->insert($param);
        } else {
          header("Location: ?action=" . $action . "&error=No Tag sudah ada!");
          die();
        }
        if ($save["status"] == true) {
          if ($param["color"] == "biru") {
            $dept = "PRD";
          } else {
            $dept = $param["dept"];
          }
          $message = "*PT. Aisin Indonesia Automotive*" . PHP_EOL
            . "Yuhuu ada temuan baruu!?!?" . PHP_EOL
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
          header("Location: ?action=" . $action . "&success=Data%20Saved!");
        } else {
          header("Location: ?action=" . $action . "&error=" . $save["message"]);
        }
      } else {
        $data["dept"] = $dept->getList();
        $data["plant"] = $plant->getById($id);
        $data["line"] = $mach->getLine($id);
        require(TEMPLATE_PATH . "/t_create_tag1.php");
      }
    }
  } else {
    $data["plant"] = $plant->getList();
    require(TEMPLATE_PATH . "/t_create_tag.php");
  }
}

if ($action == "t_plan_close") {
  $template["group"] = "Transaction";
  $template["menu"] = "Receive Finding";
  $tag = new Tag();
  $dept = new Dept();
  $user = new User();

  if (isset($_GET["plan"])) {
    $param = $_POST;
    $param["status"] = "P";
    $update = $tag->update($param);
    if ($update["status"] == true) {
      header("Location:?action=t_plan_close&success=" . $param["docno"] . " planned successfully!");
    } else {
      header("Location:?action=t_plan_close&error=Planned failed - " . $update["message"] . "");
    }
  }

  if (isset($_GET["edit"])) {
    $param = $_POST;
    $update = $tag->updatePic($param);
    if ($update["status"] == true) {
      header("Location:?action=t_plan_close&success=" . $param["docno"] . " planned successfully!");
    } else {
      header("Location:?action=t_plan_close&error=" . $update["message"] . "");
    }
  }

  if (isset($_GET["ng"])) {
    $param = $_POST;
    $param["docno"] = $_GET["ng"];
    $update = $tag->deletePlan($param["docno"]);
    if ($update["status"] == true) {
      header("Location:?action=t_plan_close&success=" . $param["docno"] . " reject successfully!");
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

  $data["dept"] = $dept->getList();
  $data["list"] = $tag->getListByStats("N", $filter_dept);
  $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
  require(TEMPLATE_PATH . "/t_plan_tag.php");
}

if ($action == "t_sign") {
  $template["group"] = "Transaction";
  $template["menu"] = "Sign Finding";
  $tag = new Tag();
  $user = new User();

  if (isset($_GET["plan"])) {
    $param = $_POST;
    $param["status"] = "P";
    $update = $tag->update($param);
    if ($update["status"] == true) {
      header("Location:?action=t_plan_close&success=" . $param["docno"] . " planned successfully!");
    } else {
      header("Location:?action=t_plan_close&error=Planned failed - " . $update["message"] . "");
    }
  }

  if (isset($_POST["save_ttd"])) {
    $id = $_POST["id"];
    $grup = $_POST["grup"];
    $sign = $_POST["cek_ttd"];
    $signby = $_POST["signby"];

    $save = $tag->approve($id, $grup, $sign, $signby);
    if ($save["status"] == true) {
      header("Location: ?action=" . $action . "&success=Sign%20Data%20Saved");
    } else {
      header("Location: ?action=" . $action . "&id=" . $id . "&error=" . $save["message"]);
    }
    die();
  }

  $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
  $data["list"] = $tag->getListByStats("P", $filter_dept);
  require(TEMPLATE_PATH . "/t_sign.php");
}

if ($action == "t_close") {
  $template["group"] = "Transaction";
  $template["menu"] = "Finish Finding - PRD";
  $tag = new Tag();
  $user = new User();

  if (isset($_GET["close"])) {
    $param = $_POST;
    $param["status"] = "C";
    $update = $tag->updateClose($param);
    if ($update["status"] == true) {
      header("Location:?action=t_close&success=" . $param["docno"] . " finish successfully!");
    } else {
      header("Location:?action=t_close&&error=Finish failed - " . $update["message"] . "");
    }
  }
  if (isset($_GET["ng"])) {
    $param = $_POST;
    // $param["docno"] = $_GET["ng"];
    $param["status"] = "P";
    $update = $tag->updateStats($param);
    if ($update["status"] == true) {
      header("Location:?action=t_close&success=" . $param["docno"] . " reject successfully!");
    } else {
      header("Location:?action=t_close&error=" . $update["message"] . "");
    }
  }

  $data["list"] = $tag->getListByStats("P1", $filter_dept);
  $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
  require(TEMPLATE_PATH . "/t_close.php");
}
if ($action == "t_close2") {
  $template["group"] = "Transaction";
  $template["menu"] = "Finish Finding - PIC";
  $tag = new Tag();
  $user = new User();

  if (isset($_GET["close"])) {
    $param = $_POST;
    $param["status"] = "P1";
    $update = $tag->updateClose2($param);
    if ($update["status"] == true) {
      header("Location:?action=t_close2&success=" . $param["docno"] . " finish successfully!");
    } else {
      header("Location:?action=t_close2&error=Finish failed - " . $update["message"] . "");
    }
  }
  if (isset($_GET["ng"])) {
    $param = $_POST;
    $param["docno"] = $_GET["ng"];
    $param["status"] = "N";
    $update = $tag->updateStats($param);
    if ($update["status"] == true) {
      header("Location:?action=t_close2&success=" . $param["docno"] . " reject successfully!");
    } else {
      header("Location:?action=t_close2&error=" . $update["message"] . "");
    }
  }

  $data["list"] = $tag->getListByStats("P", $filter_dept);
  $role = $user->getUserRole($_SESSION[LOGIN_SESSION]);
  require(TEMPLATE_PATH . "/t_close2.php");
}
