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
            <ol class="breadcrumb mb-2 mt-4">
              <li class="breadcrumb-item"><?php echo $template["group"]; ?></li>
              <li class="breadcrumb-item active"><?php echo $template["menu"]; ?></li>
            </ol>
            <?php
            if (isset($_GET["error"])) {
              echo '<div class="alert alert-danger alert-dismissible fade show mb-2" role="alert">
                      Error : ' . $_GET["error"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
            }
            if (isset($_GET["success"])) {
              echo '<div class="alert alert-success alert-dismissible fade show mb-2" role="alert">
                      Success : ' . $_GET["success"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
            }
            ?>
            <form id="my_form" method="post" action="?action=<?php echo $action; ?>">
              <input type="hidden" name="save" value="true">
              <div class="row">
                <div class="col-12">
                  <div class="card">
                    <div class="card-body">
                      <!-- Edit Here -->
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Tanggal Produksi</label>
                        <div class="col-lg-2 col-md-5 col-sm-12">
                          <input type="text" name="prd_dt" class="form-control datepicker" value="<?= date("Y-m-d") ?>" required>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Pilih Line</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <select name="line_id" id="line_id" class="form-control" required>
                            <?php
                            if (!empty($data["lines"])) {
                              foreach ($data["lines"] as $grp) {
                                echo "<option value='" . $grp["line_id"] . "'>" . $grp["name1"] . "</option>";
                              }
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Pilih Shift</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <select name="shift" class="form-control" required>
                            <?php
                            if (!empty($data["shifts"])) {
                              foreach ($data["shifts"] as $grp) {
                                echo "<option value='" . $grp["seq"] . "'>" . $grp["pval1"] . "</option>";
                              }
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Pilih Component</label>
                        <div class="col-lg-5 col-md-8 col-sm-12">
                          <select name="matnr" id="matnr" class="form-control select2" required>
                          </select>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Quantity</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="number" name="clabs" step="any" min="0" class="form-control" required >
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">&nbsp;</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <button type="submit" name="btn_save" value="btn_save" class="btn btn-primary"><span class="material-icons">save</span> Save</button>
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
        $(".datepicker").flatpickr({
          altInput: true,
          altFormat: 'd-m-Y',
          dateFormat: 'Y-m-d',
          maxDate: "today"
        });
        getMaterial();
      });

      $("#my_form").submit(function () {
        $(".btn").attr("disabled", "disabled");
        $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
      });

      $("#line_id").change(function () {
        getMaterial();
      });

      function getMaterial() {
        $.ajax({
          type: "GET",
          url: "?action=api_get_material",
          data: {
            type: 'RAW',
            matkl: $("#line_id").val()
          },
          dataType: "JSON",
          success: function (response) {
            $("#matnr").html("<option value=''>Please Select Material</option>");
            $.each(response, function (i, field) {
              $("#matnr").append("<option value='" + field.matnr + "'>" + field.matnr + " - " + field.name1 + " " + field.backno + "</option>");
            });
          }
        });
      }
    </script>
  </body>
</html>
