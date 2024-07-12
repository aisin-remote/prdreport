<?php
if ($action == "m_plant") {
  $template["group"] = "Master Data";
  $template["menu"] = "Worksite";
  $plant = new Plants();
  $tag = new Tag();

  if (isset($_GET["id"])) {
    $id = $_GET["id"];

    if (isset($_POST["save"])) {
      $param = $_POST;

      if (isset($_POST["stats"])) {
        $param["stats"] = "1";
      } else {
        $param["stats"] = "0";
      }

      $photo = $_FILES["img"];

      if (!empty($photo["tmp_name"])) {
        $outputImage = "media/image.jpg";
        if (file_exists($outputImage)) {
          unlink($outputImage);
        }
        if ($photo["type"] == "image/jpeg" || $photo["type"] == "image/jpg" || $photo["type"] == "image/png") {
          $maxDim = 1024;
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
          $param["image"] = $img64;
        } else {
          $go_save = false;
          $message = "Gambar harus dalam format JPEG atau PNG";
        }
      } else {
        $param["image"] = $param["img1"];
      }

      if ($id == "0") {
        $save = $plant->insert($param);
      } else {
        $save = $plant->update($param, $id);
      }

      if ($save["status"] == true) {
        header("Location: ?action=" . $action . "&success=Data%20Saved");
      } else {
        header("Location: ?action=" . $action . "&id=" . $id . "&error=" . $save["message"]);
      }
    }

    $data["data"] = $plant->getById($id);
    require(TEMPLATE_PATH . "/t_plant_edit.php");
  } else {
    if (isset($_GET["delete"])) {
      $delete = $_GET["delete"];
      $plant_tag = $tag->getTagByPlant($delete);
      if (empty($plant_tag)) {
        $save = $plant->delete($delete);
        if ($save["status"] == true) {
          header("Location: ?action=" . $action . "&success=Data%20Deleted");
        } else {
          header("Location: ?action=" . $action . "&error=" . $save["message"]);
        }
      } else {
        header("Location: ?action=" . $action . "&error=Worksite sudah ada data transaksi. Delete Gagal!");
      }
    }
    
    $data["list"] = $plant->getList();
    require(TEMPLATE_PATH . "/t_plant_list.php");
  }
}
?>