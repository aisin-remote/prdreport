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
          <ol class="breadcrumb mb-1 mt-1">
            <li class="breadcrumb-item">
              <?php echo $template["group"]; ?>
            </li>
            <li class="breadcrumb-item active">
              <?php echo $template["menu"]; ?>
            </li>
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
          <form id="my_form" method="post" enctype="multipart/form-data" action="?action=<?php echo $action; ?>">
            <input type="hidden" name="save" value="post">
            <div class="row">
              <div class="col-12">
                <div class="card mt-1 border-0">
                  <div class="card-body">
                    <!-- Edit Here -->
                    <h4>List Worksite</h4>
                    <hr>
                    <div class="row">
                      <?php
                      foreach ($data["plant"] as $plant) {
                        ?>
                        <div class="col-3">
                          <div class="card border-0">
                            <a href="?action=<?php echo $action; ?>&id=<?= $plant["plant_id"] ?>"
                              class="btn btn-primary w-100">
                              <div class="card-body py-5">
                                <h3 class="text-center">
                                  <?php echo $plant["desc1"]; ?>
                                </h3>
                              </div>
                            </a>
                          </div>
                        </div>
                        <?php
                      }
                      ?>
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
  <input type="hidden" name="partid" value="<?= $_GET["id"] ?>">
  <input type="hidden" id="grupid" value="">
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
  <script>
    let dataArray = [];

    $(document).ready(function () {
      $("#table-x").DataTable({
        dom: "<'row'<'col-sm-12 col-md-4 text-right'f>>" +
          "<'row'<'col-sm-12'tr>>" +
          "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
      })
    });

    // $("#save").click(function () {
    //     $("button").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please Wait...');
    //     $("button").attr("disabled", "disabled");
    // });

    $("#partname").change(function () {
      $("#btn_save").removeAttr("disabled");
    });

    $("#sign").change(function () {
      $("#btn_save").removeAttr("disabled");
    });

    $("#rasio").change(function () {
      $("#btn_save").removeAttr("disabled");
    });

  </script>
</body>

</html>