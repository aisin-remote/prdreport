<?php 
if($action == "check_item") {
  $template["group"] = "Master Data";
  $template["menu"] = "Check Item";
  $class = new ChecklistItem();
  $group = new ChecklistGroup();
  $device = new MeasureDevice();
  
  if(isset($_POST["save"])) {
    $param = $_POST;

    $photo = $_FILES["img01"];

    if (!empty($photo["tmp_name"])) {
      $outputImage = "media/images/foto.jpg";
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
          imagejpeg($dst, $outputImage, 100); // adjust format as needed
          imagedestroy($dst);
          $img64 = base64_encode(file_get_contents($outputImage));
          unlink($outputImage);
        } else {
          $file_name = $photo["tmp_name"];
          $src = imagecreatefromstring(file_get_contents($file_name));
          imagejpeg($src, $outputImage, 100);
          imagedestroy($src);
          $img64 = base64_encode(file_get_contents($outputImage));
          unlink($outputImage);
        }
        $param["img"] = $img64;
      } else {
        $go_save = false;
        $message = "Gambar harus dalam format JPEG atau PNG";
      }
    } else {
      $param["img"] = $_POST["img01x"];
    }
    
    $param["itm_no"] = $param["itm_id"];
    if($param["save"] == "I") {
      $save = $class->insert($param);
    } else {
      $save = $class->update($param);
    }
    if($save["status"] == true) {
      header("Location: ?action=".$action."&success=Data%20Saved.");
    } else {
      $error = $save["message"];
      header("Location: ?action=".$action."&error=$error.");
    }    
  }
  
  if(isset($_GET["delete"])) {
    $save = $class->delete($_GET["id"]);
    if($save["status"] == true) {
      header("Location: ?action=".$action."&success=Data%20Deleted.");
    } else {
      $error = $save["message"];
      header("Location: ?action=".$action."&error=$error.");
    } 
  }
  
  $data["list"] = $class->getList();
  $group_list = $group->getList();
  $dev_list = $device->getList();
  require(TEMPLATE_PATH . "/t_ckitm.php");
}
?>