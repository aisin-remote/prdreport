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
            <form id="myform" method="post" action="?action=<?php echo $action; ?>&mach_id=<?php echo $id; ?>&line_id=<?php echo $id2; ?>">
              <input type="hidden" name="save" value="save">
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
                            <button type="submit" name="save" value="save" class="btn btn-primary"><span
                                class="material-icons">save</span> Save</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-12">
                  <div class="card mt-2">
                    <div class="card-body">
                      <!-- Edit Here -->
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Line ID</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <select name="line_id" class="form-control" <?= (!empty($data["data"]["line_id"])) ? "disabled" : ""; ?>>
                            <?php
                            if (!empty($data["line_list"])) {
                              foreach ($data["line_list"] as $grp) {
                                if ($grp["line_id"] == $data["data"]["line_id"]) {
                                  echo "<option value='" . $grp["line_id"] . "' selected>" . $grp["name1"] . "</option>";
                                } else {
                                  echo "<option value='" . $grp["line_id"] . "'>" . $grp["name1"] . "</option>";
                                }
                              }
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">ID Mesin</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="text" name="mach_id" class="form-control" maxlength="20"
                                 value="<?php echo $data["data"]["mach_id"]; ?>" <?php
                                 if (!empty($data["data"]["mach_id"])) {
                                   echo "readonly";
                                 }
                                 ?>>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Nama Mesin</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="text" name="name1" class="form-control" maxlength="255"
                                 value="<?php echo $data["data"]["name1"]; ?>">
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

      $("#myform").submit(function () {
        $("select").removeAttr("disabled");
        $("button").attr("disabled", "disabled");
        $("button").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
      });
    </script>
  </body>

</html>