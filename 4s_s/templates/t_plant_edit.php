<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>

<head>
  <?php include "common/t_css.php"; ?>
  <link href="vendors/ega/css/styles.css" rel="stylesheet" type="text/css" />
  <style>
    .cropit-preview {
      background-color: #f8f8f8;
      background-size: cover;
      border: 1px solid #ccc;
      border-radius: 3px;
      margin-top: 7px;
      width: 200px;
      height: 200px;
    }
  </style>
</head>

<body>
  <?php include "common/t_nav_top.php"; ?>
  <div id="layoutSidenav">
    <?php include "common/t_nav_left.php"; ?>
    <div id="layoutSidenav_content">
      <main>
        <div class="container-fluid">
          <ol class="breadcrumb mb-4 mt-4">
            <li class="breadcrumb-item">
              <?php echo $template["group"]; ?>
            </li>
            <li class="breadcrumb-item">
              <?php echo $template["menu"]; ?>
            </li>
          </ol>
          <?php
          if (isset($_GET["error"])) {
            echo '<div class="alert alert-danger" role="alert">
                      Error : ' . $_GET["error"] . '
                    </div>';
          }
          ?>
          <form method="post" enctype="multipart/form-data"
            action="?action=<?php echo $action; ?>&id=<?php echo $id; ?>">

            <div class="row">
              <div class="col-12">
                <div class="card mt-2">
                  <div class="card-body">
                    <!-- Edit Here -->

                    <input type="hidden" name="empid" class="form-control" maxlength="100"
                      value="<?php echo $data["data"]["empid"]; ?>">

                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Plant ID</label>
                      <div class="col-lg-3 col-md-5 col-sm-12">
                        <input type="text" name="plant_id" class="form-control" maxlength="100"
                          value="<?php echo $data["data"]["plant_id"]; ?>" <?php
                             if (!empty($data["data"]["plant_id"])) {
                               echo "readonly";
                             }
                             ?> required>
                      </div>
                    </div>


                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Description</label>
                      <div class="col-lg-3 col-md-5 col-sm-12">
                        <input type="text" name="desc" class="form-control" maxlength="100"
                          value="<?php echo $data["data"]["desc1"]; ?>" required>
                      </div>
                    </div>

                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Worksite Status</label>
                      <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="custom-control custom-switch">
                          <input type="checkbox" name="stats" class="custom-control-input" id="stats" <?php if ($data["data"]["stats"] == "1") {
                            echo "checked";
                          } ?>>
                          <label class="custom-control-label" for="stats" id="fl-stats"></label>
                        </div>
                      </div>
                    </div>

                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Suffix</label>
                      <div class="col-lg-3 col-md-5 col-sm-12">
                        <input type="text" name="suffix" class="form-control" maxlength="100"
                          value="<?php echo $data["data"]["suffix1"]; ?>" required>
                      </div>
                    </div>

                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Map Image</label>
                      <div class="col-lg-3 col-md-5 col-sm-12">
                        <div class="input-group">
                          <div class="custom-file">
                            <input type="file" class="custom-file-input" id="img" name="img" accept=".jpg, .jpeg, .png"
                              <?= (empty($data["data"]["img"])) ? "required" : "" ?>>
                            <label class="custom-file-label excel-label" for="inputFile01">Choose
                              file</label>
                            </div>
                          </div>
                        </div>
                      </div>
                      <input type="hidden" name="img1" value="<?= $data["data"]["img"] ?>">

                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12"></label>
                      <div class="col-lg-4 col-md-6 col-sm-12">
                        <?php
                        if (!empty($data["data"]["img"])) {
                          echo "<img id='ktp_output' class='cropit-preview' src='data:image/jpeg;base64," . $data["data"]["img"] . "'>";
                        } else {
                          echo "<img id='ktp_output' class='cropit-preview'>";
                        }
                        ?>
                        <!-- <img id="ktp_output" class="cropit-preview" src="<?php
                        if (!empty($data["data"]["img"])) {
                          echo "data:image/jpeg;base64," . $data["data"]["img"];
                        }
                        ?>"> -->
                      </div>
                    </div>

                    <div class="form-group row">
                      <div class="col-lg-2 col-md-3 col-sm-12 d-sm-none d-md-block"></div>
                      <div class="col-lg-5 col-md-5 col-sm-12">
                        <button type="submit" name="save" value="save" class="btn btn-pale-green"><span
                            class="material-icons">save</span> Save</button>
                      </div>
                    </div>

                  </div>
                </div>
              </div>
            </div>
            <div class="row">

            </div>
          </form>
        </div>
      </main>
      <?php include 'common/t_footer.php'; ?>
    </div>
  </div>
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
  <script>
    $(document).ready(function () {
      bsCustomFileInput.init();
    });

    $('#img').change(function (e) {
      var fileName = e.target.files[0].name;
      $('.excel-label').html(fileName);
      var reader = new FileReader();
      reader.onload = function () {
        var output = document.getElementById('ktp_output');
        output.src = reader.result;
      };
      reader.readAsDataURL(event.target.files[0]);
    });
  </script>
</body>

</html>