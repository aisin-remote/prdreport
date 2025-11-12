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
    .select2-selection--multiple {
        height: 200px;   /* <-- Ganti 150px sesuai kebutuhan Anda */
        overflow-y: auto !important; /* Menampilkan scrollbar jika penuh */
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
            <li class="breadcrumb-item active">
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
          <form method="post" id="my-form" enctype="multipart/form-data"
            action="?action=<?php echo $action; ?>&id=<?php echo $id; ?>">

            <div class="row">
              <div class="col-12">
                <div class="card mt-2">
                  <div class="card-body">
                    <!-- Edit Here -->
                    <div class="row">
                      <div class="col-4">
                        <div class="form-group row">
                          <label class="col-form-label col-lg-4 col-md-3 col-sm-12">Model ID</label>
                          <div class="col-lg-6 col-md-5 col-sm-12">
                            <input type="text" name="model_id" class="form-control" maxlength="100"
                              value="<?php echo $data["data"]["model_id"]; ?>" <?= !empty($data["data"]["model_id"]) ? "readonly" : ""; ?> required>
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="col-form-label col-lg-4 col-md-3 col-sm-12">Description</label>
                          <div class="col-lg-8 col-md-5 col-sm-12">
                            <input type="text" name="name1" class="form-control" maxlength="100"
                              value="<?php echo $data["data"]["name1"]; ?>" required>
                          </div>
                        </div>

                        <div class="form-group row">
                          <div class="col-lg-4 col-md-3 col-sm-12 d-sm-none d-md-block"></div>
                          <div class="col-lg-8 col-md-5 col-sm-12">
                            <button type="submit" name="save" value="save" class="btn btn-dark-blue"><span
                                class="material-icons">save</span> Save</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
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

    });

    $("#my-form").submit(function (event) {
      $("#group_id, #model_id").removeAttr("disabled");
    });

    var loadFile = function (event) {
      var reader = new FileReader();
      reader.onload = function () {
        var output = document.getElementById('output');
        output.src = reader.result;
      };
      reader.readAsDataURL(event.target.files[0]);
    };
  </script>
</body>

</html>