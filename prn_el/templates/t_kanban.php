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
              echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                      Error : ' . $_GET["error"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
            }
            ?>

            <?php
            if (isset($_GET["success"])) {
              echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                      Success : ' . $_GET["success"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
            }
            ?>
            <form method="post" action="?action=<?php echo $action; ?>">
              <input type="hidden" name="kbn_id" class="form-control" value="<?= (!empty($data["data"]["kbn_id"])) ? $data["data"]["kbn_id"] : "0"; ?>" readonly="readonly">

              <div class="row">
                <div class="col-12">
                  <div class="card">
                    <div class="card-body">
                      <!-- Edit Here -->

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Separator</label>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                          <input required type="text" name="separator" id="separator" class="form-control" maxlength="10" value="<?php echo $data["data"]["separator"]; ?>">
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-12">
                          <button class="btn btn-outline-primary" type="button" id="btn-space" onclick="addSpaceCharacter()">SPACE/TAB</button>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Data Position</label>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                          <input required type="number" name="data_pos" id="data_pos" class="form-control" value="<?php echo $data["data"]["data_pos"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Character Start</label>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                          <input required type="number" name="char_pos1" id="char_pos1" class="form-control" value="<?php echo $data["data"]["char_pos1"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Character End</label>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                          <input required type="number" name="char_pos2" id="char_pos2" class="form-control" value="<?php echo $data["data"]["char_pos2"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Test Field</label>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                          <textarea id="test_field" class="form-control"></textarea>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Data Extracted</label>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                          <input type="text" id="data_extracted" class="form-control" value="">
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-lg-2 col-md-3 col-sm-12 d-sm-none d-md-block"></div>
                        <div class="col-lg-2 col-md-3 col-sm-12">
                          <button type="submit" name="save" value="save" class="btn btn-primary"><span class="material-icons">save</span> Save</button>
                        </div>
                        <div class="col-lg-2 col-md-3 col-sm-12">
                          <button type="button" class="btn btn-info" onclick="extractData()">Test Setting</button>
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
                            function addSpaceCharacter() {
                              $("#separator").val("[SPACE/TAB]");
                            }

                            function extractData() {
                              if ($("#separator").val().length > 0 && $("#data_pos").val().length > 0 && $("#char_pos1").val().length > 0 && $("#char_pos2").val().length > 0 && $("#test_field").val().length > 0) {
                                var test_field = $("#test_field").val();
                                var arr_data = [];
                                if ($("#separator").val() == "[SPACE/TAB]") {
                                  var reg_char = new RegExp("\\s+");
                                  arr_data = test_field.split(reg_char);
                                } else {
                                  arr_data = test_field.split($("#separator").val());
                                }
                                var extracted_data = arr_data[parseInt($("#data_pos").val()) - 1].substring(parseInt($("#char_pos1").val()) - 1, parseInt($("#char_pos2").val()));
                                $("#data_extracted").val(extracted_data);
                              } else {
                                alert("Required Parameter Empty");
                              }
                            }

    </script>
  </body>
</html>
