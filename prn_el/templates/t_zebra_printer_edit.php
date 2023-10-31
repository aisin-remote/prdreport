<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
  <head>
    <?php include "common/t_css.php"; ?>
    <link href="vendors/ega/css/styles.css" rel="stylesheet" type="text/css"/>
  </head>
  <body>
    <?php include "common/t_nav_top.php"; ?>
    <div id="layoutSidenav">
      <?php include "common/t_nav_left.php"; ?>
      <div id="layoutSidenav_content">
        <main>
          <div class="container-fluid">
            <ol class="breadcrumb mb-2 mt-2 bg-transparent">
              <li class="breadcrumb-item"><?php echo $template["group"]; ?></li>
              <li class="breadcrumb-item active"><?php echo $template["menu"]; ?></li>
            </ol>
            <?php
            if (isset($_GET["error"])) {
              echo '<div class="alert alert-danger" role="alert">
                      Error : ' . $_GET["error"] . '
                    </div>';
            }
            ?>
            <form method="post" action="?action=<?php echo $action; ?>&id=<?php echo $id; ?>">

              <div class="row">
                <div class="col-12">
                  <div class="card">
                    <div class="card-body">
                      <!-- Edit Here -->
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Printer IP</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="text" name="printer_ip" class="form-control" maxlength="20" value="<?php echo $data["data"]["printer_ip"]; ?>" <?= (!empty($data["data"]["printer_ip"])) ? "readonly" : "" ?>>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Printer Port</label>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                          <input type="text" name="printer_port" class="form-control" maxlength="5" value="<?php echo $data["data"]["printer_port"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Description</label>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                          <input type="text" name="printer_name" class="form-control" maxlength="40" value="<?php echo $data["data"]["printer_name"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Printer DPI</label>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                          <input type="number" name="printer_dpi" step="1" class="form-control" required value="<?php echo $data["data"]["printer_dpi"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Label Width (mm)</label>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                          <input type="number" name="label_width" step="any" class="form-control" required value="<?php echo $data["data"]["label_width"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Label Height (mm)</label>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                          <input type="number" name="label_height" step="any" class="form-control" required value="<?php echo $data["data"]["label_height"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Label Top</label>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                          <input type="number" name="lt" step="1" class="form-control" value="<?php echo $data["data"]["lt"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Label Shift</label>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                          <input type="number" name="ls" step="1" class="form-control" value="<?php echo $data["data"]["ls"]; ?>">
                        </div>
                      </div>



                      <div class="form-group row">
                        <div class="col-lg-2 col-md-3 col-sm-12 d-sm-none d-md-block"></div>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                          <button type="submit" name="save" value="save" class="btn btn-primary"><span class="material-icons">save</span> Save</button>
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
        checklabel("enable_alarm");
      });

      $('#enable_alarm').on("change", function () {
        checklabel("enable_alarm");
      });

      function checklabel(id) {
        $("#fl-" + id).empty();
        if ($('#' + id).is(':checked')) {
          $("#fl-" + id).append("Active");
        } else {
          $("#fl-" + id).append("Inactive");
        }
      }
    </script>
  </body>
</html>
