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
  <style>
    .thead-color1 {
      background-color: #CCFF66;
    }

    .thead-color2 {
      background-color: #FF9999;
    }

    .thead-color3 {
      background-color: #00FFFF;
    }

    table.table-bordered>thead>tr>th {
      border: 1px solid gray;
    }
  </style>

  <body>
    <?php include "common/t_nav_top.php"; ?>
    <div id="layoutSidenav">
      <?php include "common/t_nav_left.php"; ?>
      <div id="layoutSidenav_content">
        <main>
          <div class="container-fluid">
            <ol class="breadcrumb mb-2 mt-2 bg-transparent">
              <li class="breadcrumb-item">
                <?php echo $template["group"]; ?>
              </li>
              <li class="breadcrumb-item active">
                <?php echo $template["menu"]; ?>
              </li>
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
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <!-- Edit Here -->

                    <!-- Filter -->
                    <form id="myForm" method="GET" action="#">
                      <!-- Edit Here -->
                      <div class="form-group row mb-2">
                        <label class="col-form-label col-lg-1 col-md-2 col-sm-12 font-weight-bold">Bulan</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="hidden" name="action" value="<?= $action; ?>">
                          <input type="text" name="date" id="date" class="form-control form-control-sm pl-1 datepicker"
                                 value="<?= $month ?>">
                        </div>
                      </div>
                    </form>

                    <!-- Table -->
                    <div class="table-responsive">
                      <table class="table" id="data-table-x">
                      <thead class="bg-light text-uppercase">
                        <tr>
                          <!-- <th>No.</th> -->
                          <th>Category</th>
                          <th>Konversi Stop</th>
                          <th>Minutes</th>
                          <th>Hours</th>
                          <th>Frequency</th>
                          <th>Percentage (H)</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (!empty($data["list"])) {
                          foreach ($data["list"] as $index => $list) {
                            echo "<tr>"
                            // . "<td>" . $index+1 . "</td>"
                            . "<td>" . $list["name1"] . "</td>"
                            . "<td>" . $list["ln_stop"] . "</td>"
                            . "<td>" . $list["total_menit"] . "</td>"
                            . "<td>" . $list["total_jam"] . "</td>"
                            . "<td>" . $list["freq"] . "</td>"
                            . "<td>" . $list["persentase"] . " %</td>"
                            . "</tr>";
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </main>
        <?php include 'common/t_footer.php'; ?>
      </div>
    </div>

    <?php include 'common/t_js.php'; ?>
    <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
    <script>
      $(document).ready(function () {
        $("#data-table-x").DataTable({
          stateSave: true,
          order: [[0, 'asc']],
          dom: "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-2'l><'col-sm-12 col-md-4'f>>" + "<'row'<'col-sm-12'tr>>" + "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
          buttons: [
            {
              extend: 'excel',
              title: "Klasifikasi Maintenance Detail",
              className: 'btn btn-success btn-sm',
              text: '<i class="material-icons">download</i>Download Excel'
            },
          ]
        });
      });

      $(".datepicker").flatpickr({
        altInput: true,
        altFormat: "M Y",
        plugins: [
          new monthSelectPlugin({
            shorthand: true,
            dateFormat: "m-Y",
            altInput: true,
            altFormat: "M Y",
            theme: "dark"
          })
        ]
      });

      $("#date").on("change", function () {
        $("#myForm").submit();
      });
    </script>
  </body>

</html>