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
            <ol class="breadcrumb mb-1 mt-1">
              <li class="breadcrumb-item"><?php echo $template["group"]; ?></li>
              <li class="breadcrumb-item active"><?php echo $template["menu"]; ?></li>
            </ol>
            <?php
            if (isset($_GET["error"])) {
              echo '<div class="alert alert-danger alert-dismissible fade show mb-1" role="alert">
                      ' . $_GET["error"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
            }

            if (isset($_GET["success"])) {
              echo '<div class="alert alert-success alert-dismissible fade show mb-1" role="alert">
                      ' . $_GET["success"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
            }
            ?>
            <form id="my_form" method="get" action="index.php">
              <input type="hidden" name="check" value="check">
              <input type="hidden" name="action" value="<?= $action ?>">
              <div class="row">
                <div class="col-12">
                  <div class="card">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-lg-6 col-sm-12">
                          <!-- filter placement -->

                        </div>
                        <div class="col-lg-6 col-sm-12">
                          <div class="d-flex justify-content-end">
                            <!-- button placement -->
                            <button type="submit" id="btn_save" name="btn_save" value="btn_save" class="btn btn-primary"><span class="material-icons">search</span> GO</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-12">
                  <div class="card mt-1">
                    <div class="card-body">
                      <!-- Edit Here -->

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Plant</label>
                        <div class="col-lg-6 col-md-6 col-sm-12">
                          <select name="werks" class="form-control select2" id="werks" required="required" data-live-search="true">
                            <?php
                            if (!empty($pln_list)) {
                              foreach ($pln_list as $lst) {
                                echo "<option value='" . $lst["werks"] . "'>" . $lst["werks"] . " - " . $lst["name1"] . "</option>";
                              }
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Str. Loc.</label>
                        <div class="col-lg-6 col-md-6 col-sm-12">
                          <select name="lgort" class="form-control select2" id="lgort" required="required" data-live-search="true">
                            <?php
                            if (!empty($loc_list)) {
                              foreach ($loc_list as $lst) {
                                echo "<option value='" . $lst["lgort"] . "'>" . $lst["lgort"] . " - " . $lst["name1"] . "</option>";
                              }
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Material Type</label>
                        <div class="col-lg-10 col-md-9 col-sm-12">
                          <select name="type" class="form-control modal_select2" id="type">
                            <option value="">Please Select Type</option>
                            <?php
                            if (!empty($mtart_list)) {
                              foreach ($mtart_list as $grp) {
                                if ($grp["mtart"] == $type) {
                                  echo "<option value='" . $grp["mtart"] . "' selected>" . $grp["mtart"] . " - " . $grp["name1"] . "</option>";
                                } else {
                                  echo "<option value='" . $grp["mtart"] . "'>" . $grp["mtart"] . " - " . $grp["name1"] . "</option>";
                                }
                              }
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Material Group</label>
                        <div class="col-lg-10 col-md-9 col-sm-12">
                          <select id="matkl" name="matkl" class="form-control">
                            <option value='' selected>SELECT MATERIAL GROUP</option>
                            <?php
                            if (!empty($matkl_list)) {
                              foreach ($matkl_list as $grp) {
                                if ($grp["matkl"] == $matkl) {
                                  echo "<option value='" . $grp["matkl"] . "' selected>" . $grp["matkl"] . " - " . $grp["name1"] . "</option>";
                                } else {
                                  echo "<option value='" . $grp["matkl"] . "'>" . $grp["matkl"] . " - " . $grp["name1"] . "</option>";
                                }
                              }
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Material No.</label>
                        <div class="col-lg-6 col-md-6 col-sm-12">
                          <select name="matnr" class="form-control select2" id="matnr" required="required" data-live-search="true">
                            <option value=''>Please Select Material</option>
                            <?php
//                            if (!empty($mat_list)) {
//                              foreach ($mat_list as $lst) {
//                                echo "<option value='" . $lst["matnr"] . "'>" . $lst["mtart"] . " - " . $lst["matkl"] . " - " . $lst["matnr"] . " - " . $lst["name1"] . "</option>";
//                              }
//                            }
//
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Posting Date</label>
                        <div class="col-lg-2 col-md-6 col-sm-12">
                          <input type="date" name="date_from" class="form-control" value="<?= date("Y-m-d", strtotime(date("Y-m-d") . " -30 day")) ?>" required>
                        </div>
                        <div class="col-form-label col-lg-1 col-md-6 col-sm-12">to</div>
                        <div class="col-lg-2 col-md-6 col-sm-12">
                          <input type="date" name="date_to" class="form-control" value="<?= date("Y-m-d") ?>" required>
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

      });
      $("#type").change(function () {
        getMaterial();
      });

      $("#matkl").change(function () {
        getMaterial();
      });
      function getMaterial() {
        $.ajax({
          type: "GET",
          url: "?action=api_get_material",
          data: {
            type: $("#type").val(),
            matkl: $("#matkl").val(),
            // werks: $("#werks").val(),
            lgort: $("#lgort").val()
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

      $("#my_form").submit(function () {
        $("#btn_save").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please Wait...');
        $("button").attr("disabled", "disabled");
      });
    </script>
  </body>
</html>
