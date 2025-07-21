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
              <li class="breadcrumb-item">
                <a href="?action=<?= $action ?>"><?php echo $template["menu"]; ?></a>
              </li>
              <li class="breadcrumb-item active">
                Edit
              </li>
            </ol>
            <?php
            if (isset($error)) {
              echo '<div class="alert alert-danger" role="alert">
                      Error : ' . $error . '
                    </div>';
            }

            if (isset($success)) {
              echo '<div class="alert alert-success" role="alert">
                      Success : ' . $success . '
                    </div>';
            }
            ?>
            <form id="my_form" method="post" action="?action=<?php echo $action; ?>&id=<?php echo $id; ?>">
              <input type="hidden" name="save" value="save">
              <input type="hidden" name="origin" value="<?= $data["data"]["origin"] ?>">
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
                            <button type="submit" name="save" value="save" class="btn btn-primary"><span class="material-icons">save</span> Save</button>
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
                      <?php
                      if (!empty($data["list"])) {
                        foreach ($data["list"] as $row) {
                          ?>
                          <div class="form-group row">
                            <label class="col-form-label col-lg-2 col-md-3 col-sm-12"><?= $row["stdid"]; ?></label>
                            <div class="col-lg-3 col-md-5 col-sm-12">
                              <input type="number" name="stdval[<?= $row["stdid"]; ?>]" class="form-control" step="any" value="<?= $row["stdval"]; ?>">
                            </div>
                          </div>
                          <?php
                        }
                      }
                      ?>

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
        checkCb("dash");
      });
      $("#my_form").submit(function () {
        $(".btn").attr("disabled", "disabled");
        $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
      });
      $("#dash").change(function () {
        checkCb("dash");
      });
      function checkCb(id) {
        if ($("#" + id).is(":checked")) {
          $("#" + id + "_label").html("Yes");
        } else {
          $("#" + id + "_label").html("No");
        }
      }
    </script>
  </body>
</html>
