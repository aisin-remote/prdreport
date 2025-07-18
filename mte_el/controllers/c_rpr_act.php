<?php

if ($action == "t_rpr_act") {
  $template["group"] = "Transaction";
  $template["menu"] = "Order Repair Activity";
  $class = new OrderRepair();
  $cManPower = new ManPower();
  $cSPart = new Sparepart();
  $frm_no = $class->getStaticDocumentNumber();
  $cUser = new User();
  $user_section = $cUser->getUserSection($_SESSION[LOGIN_SESSION]);
  if (empty($user_section)) {
    $user_section[0] = "~";
  }
  if (isset($_GET["id"])) {
    $id = $_GET["id"];
    //cek if activity already created
    $act_id = $class->isActivityExistByRequest($id);
    if (empty($act_id)) {
      $act_id = 0;
    }
    if (isset($_POST["save"])) {
      //saat save
      $param = $_POST;
      $param["cf_qas"] = (isset($_POST["cf_qas"])) ? "X" : "";
      $param["cf_mac"] = (isset($_POST["cf_mac"])) ? "X" : "";
      $param["cf_mqa"] = (isset($_POST["cf_mqa"])) ? "X" : "";

      $param["no_qas"] = (isset($_POST["no_qas"])) ? "X" : "N";
      $param["req_id"] = $id;
      $rclas = $_POST["rclas"];
      $act_rclas = [];
      if (!empty($rclas)) {
        foreach ($rclas as $row => $value) {
          $act_rclas[] = $row;
        }
      }
      $param["act_class"] = $act_rclas;
      //sparepart
      $part_id = $_POST["part_id"];
      $name1 = $_POST["name1"];
      $new = $_POST["new"];
      $old = $_POST["old"];
      $qty = $_POST["part_qty"];
      $price = $_POST["part_price"];
      $act_spart = [];
      if (!empty($part_id)) {
        foreach ($part_id as $row => $value) {
          $act_spart[$row]["part_id"] = $value;
          foreach ($name1 as $row2 => $value2) {
            if ($row2 == $value) {
              $act_spart[$row]["name1"] = $value2;
              break;
            }
          }
          foreach ($old as $row2 => $value2) {
            if ($row2 == $value) {
              $act_spart[$row]["ty_old"] = $value2;
              break;
            }
          }
          foreach ($new as $row2 => $value2) {
            if ($row2 == $value) {
              $act_spart[$row]["ty_new"] = $value2;
              break;
            }
          }
          foreach ($qty as $row2 => $value2) {
            if ($row2 == $value) {
              $act_spart[$row]["qty"] = $value2;
              break;
            }
          }
          foreach ($price as $row2 => $value2) {
            if ($row2 == $value) {
              $act_spart[$row]["price"] = $value2;
              break;
            }
          }
        }
      }
      $param["act_spart"] = $act_spart;
      //gambar penanganan
      $param["hndl_img"] = $_POST["hndl_imgx"];
      $photo = $_FILES["hndl_img"];
      $maxDim = 720;
      if (!empty($photo["tmp_name"])) {
        $outputImage = "media/foto_hndl_" . $id . ".jpg";
        if (file_exists($outputImage)) {
          unlink($outputImage);
        }
        $file_name = $photo["tmp_name"];

        list($width, $height, $type, $attr) = getimagesize($file_name);
        $target_filename = $file_name;
        $ratio = $width / $height;
        if ($ratio > 1) {
          //landscape
          $new_width = $maxDim;
          $new_height = $maxDim / $ratio;
          $y = 0;
          $x = ($width - $height) / 2;
          $smallestSide = $height;
        } else {
          //portrait
          $new_width = $maxDim * $ratio;
          $new_height = $maxDim;
          $x = 0;
          $y = ($height - $width) / 2;
          $smallestSide = $width;
        }
        $src = imagecreatefromstring(file_get_contents($file_name));
        $dst = imagecreatetruecolor($new_width, $new_height);
        imagecopyresampled($dst, $src, 0, 0, $x, $y, $new_width, $new_height, $smallestSide, $smallestSide);
        imagedestroy($src);
        imagejpeg($dst, $outputImage, 100); // adjust format as needed
        imagedestroy($dst);
        $param["hndl_img"] = "data:image/jpeg;base64," . base64_encode(file_get_contents($outputImage));
        unlink($outputImage);
      }

      $param["hndl_img2"] = $_POST["hndl_imgx2"];
      $photo = $_FILES["hndl_img2"];
      $maxDim = 720;
      if (!empty($photo["tmp_name"])) {
        $outputImage = "media/foto_hndl2_" . $id . ".jpg";
        if (file_exists($outputImage)) {
          unlink($outputImage);
        }
        $file_name = $photo["tmp_name"];

        list($width, $height, $type, $attr) = getimagesize($file_name);
        $target_filename = $file_name;
        $ratio = $width / $height;
        if ($ratio > 1) {
          //landscape
          $new_width = $maxDim;
          $new_height = $maxDim / $ratio;
          $y = 0;
          $x = ($width - $height) / 2;
          $smallestSide = $height;
        } else {
          //portrait
          $new_width = $maxDim * $ratio;
          $new_height = $maxDim;
          $x = 0;
          $y = ($height - $width) / 2;
          $smallestSide = $width;
        }
        $src = imagecreatefromstring(file_get_contents($file_name));
        $dst = imagecreatetruecolor($new_width, $new_height);
        imagecopyresampled($dst, $src, 0, 0, $x, $y, $new_width, $new_height, $smallestSide, $smallestSide);
        imagedestroy($src);
        imagejpeg($dst, $outputImage, 100); // adjust format as needed
        imagedestroy($dst);
        $param["hndl_img2"] = "data:image/jpeg;base64," . base64_encode(file_get_contents($outputImage));
        unlink($outputImage);
      }

      $param["hndl_img3"] = $_POST["hndl_imgx3"];
      $photo = $_FILES["hndl_img3"];
      $maxDim = 720;
      if (!empty($photo["tmp_name"])) {
        $outputImage = "media/foto_hndl3_" . $id . ".jpg";
        if (file_exists($outputImage)) {
          unlink($outputImage);
        }
        $file_name = $photo["tmp_name"];

        list($width, $height, $type, $attr) = getimagesize($file_name);
        $target_filename = $file_name;
        $ratio = $width / $height;
        if ($ratio > 1) {
          //landscape
          $new_width = $maxDim;
          $new_height = $maxDim / $ratio;
          $y = 0;
          $x = ($width - $height) / 2;
          $smallestSide = $height;
        } else {
          //portrait
          $new_width = $maxDim * $ratio;
          $new_height = $maxDim;
          $x = 0;
          $y = ($height - $width) / 2;
          $smallestSide = $width;
        }
        $src = imagecreatefromstring(file_get_contents($file_name));
        $dst = imagecreatetruecolor($new_width, $new_height);
        imagecopyresampled($dst, $src, 0, 0, $x, $y, $new_width, $new_height, $smallestSide, $smallestSide);
        imagedestroy($src);
        imagejpeg($dst, $outputImage, 100); // adjust format as needed
        imagedestroy($dst);
        $param["hndl_img3"] = "data:image/jpeg;base64," . base64_encode(file_get_contents($outputImage));
        unlink($outputImage);
      }

      $param["hndl_img4"] = $_POST["hndl_imgx4"];
      $photo = $_FILES["hndl_img4"];
      $maxDim = 720;
      if (!empty($photo["tmp_name"])) {
        $outputImage = "media/foto_hndl4_" . $id . ".jpg";
        if (file_exists($outputImage)) {
          unlink($outputImage);
        }
        $file_name = $photo["tmp_name"];

        list($width, $height, $type, $attr) = getimagesize($file_name);
        $target_filename = $file_name;
        $ratio = $width / $height;
        if ($ratio > 1) {
          //landscape
          $new_width = $maxDim;
          $new_height = $maxDim / $ratio;
          $y = 0;
          $x = ($width - $height) / 2;
          $smallestSide = $height;
        } else {
          //portrait
          $new_width = $maxDim * $ratio;
          $new_height = $maxDim;
          $x = 0;
          $y = ($height - $width) / 2;
          $smallestSide = $width;
        }
        $src = imagecreatefromstring(file_get_contents($file_name));
        $dst = imagecreatetruecolor($new_width, $new_height);
        imagecopyresampled($dst, $src, 0, 0, $x, $y, $new_width, $new_height, $smallestSide, $smallestSide);
        imagedestroy($src);
        imagejpeg($dst, $outputImage, 100); // adjust format as needed
        imagedestroy($dst);
        $param["hndl_img4"] = "data:image/jpeg;base64," . base64_encode(file_get_contents($outputImage));
        unlink($outputImage);
      }

      $param["hndl_img5"] = $_POST["hndl_imgx5"];
      $photo = $_FILES["hndl_img5"];
      $maxDim = 720;
      if (!empty($photo["tmp_name"])) {
        $outputImage = "media/foto_hndl5_" . $id . ".jpg";
        if (file_exists($outputImage)) {
          unlink($outputImage);
        }
        $file_name = $photo["tmp_name"];

        list($width, $height, $type, $attr) = getimagesize($file_name);
        $target_filename = $file_name;
        $ratio = $width / $height;
        if ($ratio > 1) {
          //landscape
          $new_width = $maxDim;
          $new_height = $maxDim / $ratio;
          $y = 0;
          $x = ($width - $height) / 2;
          $smallestSide = $height;
        } else {
          //portrait
          $new_width = $maxDim * $ratio;
          $new_height = $maxDim;
          $x = 0;
          $y = ($height - $width) / 2;
          $smallestSide = $width;
        }
        $src = imagecreatefromstring(file_get_contents($file_name));
        $dst = imagecreatetruecolor($new_width, $new_height);
        imagecopyresampled($dst, $src, 0, 0, $x, $y, $new_width, $new_height, $smallestSide, $smallestSide);
        imagedestroy($src);
        imagejpeg($dst, $outputImage, 100); // adjust format as needed
        imagedestroy($dst);
        $param["hndl_img5"] = "data:image/jpeg;base64," . base64_encode(file_get_contents($outputImage));
        unlink($outputImage);
      }
      //end of gambar penanganan
      $save = [];
      if ($param["act_id"] > 0) {
        $save = $class->updateActivity($param);
      } else {
        $save = $class->insertActivity($param);
      }
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Saved");
      } else {
        header("Location: ?action=" . $action . "&id=" . $id . "&error=" . $save["message"]);
      }
    } else if (isset($_GET["delete"])) {
      $save = array();
      $save = $class->delete($id);
      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Deleted");
      } else {
        header("Location: ?action=" . $action . "&error=" . $save["message"]);
      }
    } else {
      if ($act_id > 0) {
        //sudah ada data
        $data = $class->getActivityById($act_id);
      } else {
        //baru
      }
      $list_stop6 = $class->getMasterStop6();
      $list_type1 = $class->getMasterType();
      $list_sctn1 = $class->getMasterSection();
      $list_time1 = $class->getMasterTime1();
//      $list_jp = $cManPower->getJP();
//      $list_mp = $cManPower->getMP();
//      $list_ld = $cManPower->getLD();
      $list_dept = $class->getMasterDept1();
      $list_stats = $class->getMasterStatusRequest();
      $list_class = $class->getMasterActivityClass();
      $list_hndty = $class->getMasterHandlingType();
      $list_respn = $class->getMasterResponsible();
      $list_kprev = $class->getMasterKorelasiPreventive();
      $list_mspart = $cSPart->getMasterList();
      $list_dcause = $class->getMasterDominantCause();
      $data["req"] = $class->getRequestById($id);
      $list_line = $class->getMasterLine();
      $list_mach = $class->getMasterMesinByLine($list_line[0]["line_name"]);
      require(TEMPLATE_PATH . "/t_rpr_act_edit.php");
    }
  } else {
    $date_from = date("Ymd", strtotime(date("Y-m-d") . " -30 day"));
    if (!empty($_GET["date_from"]) || isset($_SESSION[$action . "_date_from"])) {
      $_SESSION[$action . "_date_from"] = (!empty($_GET["date_from"])) ? $_GET["date_from"] : $_SESSION[$action . "_date_from"];
      $date_from = $_SESSION[$action . "_date_from"];
    }
    $date_to = date("Ymd");
    if (!empty($_GET["date_to"]) || isset($_SESSION[$action . "_date_to"])) {
      $_SESSION[$action . "_date_to"] = (!empty($_GET["date_to"])) ? $_GET["date_to"] : $_SESSION[$action . "_date_to"];
      $date_to = $_SESSION[$action . "_date_to"];
    }
    $stats = null;
    if (!empty($_GET["stats"]) || isset($_SESSION[$action . "_stats"])) {
      $_SESSION[$action . "_stats"] = (!empty($_GET["stats"])) ? $_GET["stats"] : $_SESSION[$action . "_stats"];
      $stats = $_SESSION[$action . "_stats"];
    }
    $type1 = null;
    if (!empty($_GET["type1"]) || isset($_SESSION[$action . "_type1"])) {
      $_SESSION[$action . "_type1"] = (!empty($_GET["type1"])) ? $_GET["type1"] : $_SESSION[$action . "_type1"];
      $type1 = $_SESSION[$action . "_type1"];
    }
    $sctn1 = null;
    if (!empty($_GET["sctn1"]) || isset($_SESSION[$action . "_sctn1"])) {
      $_SESSION[$action . "_sctn1"] = (!empty($_GET["sctn1"])) ? $_GET["sctn1"] : $_SESSION[$action . "_sctn1"];
      $sctn1 = $_SESSION[$action . "_sctn1"];
    }
    $list_type1 = $class->getMasterType();
    $list_stats = $class->getMasterStatusRequest();
    $list_sctn1 = $class->getMasterSection();
    $data["list"] = $class->getRequestList($date_from, $date_to, $stats, $type1, $sctn1, $user_section);
    require(TEMPLATE_PATH . "/t_rpr_act_list.php");
  }
}
?>