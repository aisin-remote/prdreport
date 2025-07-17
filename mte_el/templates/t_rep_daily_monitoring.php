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
    <style>
      .sticky1 {
        position: sticky;
        left: 0;
        z-index: 1;
        background-color: #f8f9fa; /* Adjust as needed */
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
            <ol class="breadcrumb mb-2 mt-2 bg-transparent">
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
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <!-- Edit Here -->
                    <div class="table-responsive">
                      <table class="table table-bordered" id="data-table-x" style="width: 100%;">
                        <thead class="bg-light text-uppercase">
                          <tr>
                            <th class="text-center fw-bold align-items-center sticky1" rowspan="2">Kind</th>
                            <th class="text-center fw-bold align-items-center" colspan="<?= count($data["headers"]) ?>">Date</th>
                          </tr>
                          <tr>
                            <?php foreach ($data["headers"] as $day): ?>
                              <th class="text-center" style="min-width: 12px;"><?= (int) $day ?></th>
                            <?php endforeach; ?>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($data["list"] as $kind => $rowData): ?>
                            <tr>
                              <td class="sticky1" style="min-width: 110px;"><strong><?= $kind ?></strong></td>
                                  <?php foreach ($data["headers"] as $day): ?>
                                <td><?= $rowData[$day] ?? 0 ?></td>
                              <?php endforeach; ?>
                            </tr>
                          <?php endforeach; ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row mt-3">
              <div class="col-12">
                <div id="chart1" class="bg-white"></div>
              </div>
            </div>
          </div>
        </main>
        <?php include 'common/t_footer.php'; ?>
      </div>
    </div>


    <div class="modal fade" id="modal_filter" data-backdrop="static" data-keyboard="false" tabindex="-1"
         aria-labelledby="modal_filter_label" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <form method="get" action="#">
            <input type="hidden" name="action" value="<?= $action ?>">
            <div class="modal-header">
              <h5 class="modal-title" id="modal_filter_label"><span class="material-icons">filter_alt</span> Filter</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group row">
                <label for="date_from" class="col-sm-3 col-form-label">Bulan</label>
                <div class="col-sm-3">
                  <input type="text" id="date_from" name="date_from" class="form-control datepicker" value="<?= $month ?>">
                </div>
              </div>
              <div class="form-group row">
                <label for="date_from" class="col-sm-3 col-form-label">Section</label>
                <div class="col-sm-6">
                  <select class="select2 modal_select2 col-sm-6 form-control" id="sctn1" name="sctn1">
                    <option value=''>All</option>
                    <?php
                    foreach ($list_sctn1 as $sctn1) {
                      echo "<option value='" . $sctn1["type1"] . "'>" . $sctn1["name1"] . "</option>";
                    }
                    ?>
                  </select>
                </div>
              </div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <button type="submit" name="filter" class="btn btn-primary" disabled>Submit</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <?php include 'common/t_js.php'; ?>
    <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
    <script>
      $(document).ready(function () {
        $("#data-table-x").DataTable({
          stateSave: true,
          paging: false,
          ordering: false,
          dom: "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-2'l><'col-sm-12 col-md-4'f>>" +
                  "<'row'<'col-sm-12'tr>>" +
                  "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
          buttons: [
            {
              className: 'btn btn-success btn-sm',
              text: '<i class="material-icons">download</i>Download Excel',
              action: function () {
                let month = '<?= isset($_GET["date_from"]) ? $_GET["date_from"] : date("m-Y") ?>';
                let section = '<?= isset($_GET["sctn1"]) ? $_GET["sctn1"] : '' ?>';
                let url = '?action=<?= $action ?>&download_excel=true&date_from=' + month + '&sctn1=' + section;
                window.location.href = url;
              }
            },
            {
              className: 'btn btn-pale-green-outlined btn-sm',
              text: '<i class="material-icons">filter_alt</i> Filter',
              action: function () {
                $('#modal_filter').modal("show");
              }
            }
          ]
        });
        $('.modal_select2').select2({
          dropdownParent: $('#modal_filter'),
          theme: 'bootstrap4',
          width: '100%'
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
      });
      $("input, select").change(function () {
        $(":submit").removeAttr("disabled");
      });
      var options = {
        series: [{
            name: 'B/D Time (Min)',
            type: 'column',
            data: [<?php
    if (!empty($data["list"]["B/D Time (Min)"])) {
      echo implode(",", $data["list"]["B/D Time (Min)"]);
    }
    ?>]
          }, {
            name: 'Comm B/D',
            type: 'line',
            data: [<?php
    if (!empty($data["list"]["Comm B/D"])) {
      echo implode(",", $data["list"]["Comm B/D"]);
    }
    ?>]
          }, {
            name: 'STD B/D Time',
            type: 'line',
            data: [<?php
    if (!empty($data["list"]["STD B/D Time"])) {
      echo implode(",", $data["list"]["STD B/D Time"]);
    }
    ?>]}],
        chart: {
          height: 350,
          type: 'line',
        },
        stroke: {
          width: [0, 2, 2]
        },
        title: {
          text: 'Breakdown Time'
        },
        dataLabels: {
          enabled: false
        },
        labels: [<?php
    for ($i = 1; $i <= $daysInMonth; $i++) {
      echo $i . ",";
    }
    ?>],
      };
      var chart = new ApexCharts(document.querySelector("#chart1"), options);
      chart.render();

    </script>
  </body>
</html>
