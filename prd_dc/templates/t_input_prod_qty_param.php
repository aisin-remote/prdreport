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
            <li class="breadcrumb-item"><?php echo $template["group"]; ?></li>
            <li class="breadcrumb-item active"><?php echo $template["menu"]; ?></li>
          </ol>
          <?php
          if (isset($_GET["success"])) {
            echo '<div class="alert alert-success" alert-dismissible fade show" role="alert">
                      ' . $_GET["success"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
          }
          ?>
          <?php
          if (isset($_GET["error"])) {
            echo '<div class="alert alert-danger" alert-dismissible fade show" role="alert">
                      ' . $_GET["error"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
          }
          ?>
          <form method="post" action="?action=<?php echo $action; ?>">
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
                    <h4 class="mb-3">Enable Input Production Quantity Parameter</h4>
                    <?php
                    foreach ($list_data as $data) {
                    ?>
                      <div class="row">
                        <div class="col-lg-6 col-sm-12 mb-3">
                          <div class="custom-control custom-switch">
                            <input type="hidden" name="pval1[<?= $data["seq"] ?>]" value="off">
                            <input type="hidden" name="pval2[<?= $data["seq"] ?>]" value="<?= $data["pval2"] ?>">
                            <input type="checkbox" class="custom-control-input" id="pval1_<?= $data["seq"] ?>" name="pval1[<?= $data["seq"] ?>]"
                              <?php if ($data["pval1"] == "1") {
                                echo "checked";
                              } ?>>
                            <label class="custom-control-label" for="pval1_<?= $data["seq"] ?>">Line <?= $data["pval2"] ?></label>
                          </div>
                        </div>
                      </div>
                    <?php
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
    $(document).ready(function() {
      checklabel("stats");
    });

    $('#stats').on("change", function() {
      checklabel("stats");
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