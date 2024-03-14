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
  <style>
    #chartdiv {
      width: 100%;
      height: 200px;
    }
  </style>
</head>

<body>
  <?php include "common/t_nav_top.php"; ?>
  <main>
    <div class="container-fluid">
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
      <div class="row">
        <div class="col-12 mt-4">
          <button class="btn btn-pale-green ml-3" onclick="openModal()"><i class="material-icons">filter_alt</i> Filter</button>
          <div id="chart"></div>
          <div class="legend">
            <div class="d-flex justify-content-center">
              <div class="row">
                <div class="col-1">
                  <button class="btn rounded" style="background-color: #32a852;"></button>
                </div>
                <div class="col-8">
                  <p>Progress</p>
                </div>
              </div>
              <div class="row">
                <div class="col-1">
                  <button class="btn rounded" style="background-color: #6b32a8;"></button>
                </div>
                <div class="col-8">
                  <p>Delay</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row">

      </div>
    </div>
  </main>
  <div class="modal fade" id="modal_filter" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="modal_filter_label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <!-- <form method="get" action="#">
        <input type="hidden" name="action" value="<?= $action ?>"> -->
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modal_filter_label"><span class="material-icons">filter_alt</span> Filter</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row my-2">
              <div class="col-4"><label class="col-form-label">Abnormal Date</label></div>
              <div class="col"><input type="text" name="date_from" id="date_from" class="form-control datepicker" value="<?php echo $from; ?>"></div>
              <label class="col-form-label px-3">to</label>
              <div class="col"><input type="text" name="date_to" id="date_to" class="form-control datepicker" value="<?php echo $to; ?>"></div>
            </div>
            <div class="row my-2">
              <div class="col-4"><label class="col-form-label">Departemen</label></div>
              <div class="col">
                <select name="dept" id="dept" class="form-control select2" style="width: 300px">
                  <option value="">Pilih Departemen</option>
                  <?php
                  foreach ($data["dept"] as $dept) {
                  ?>
                    <option value="<?= $dept["dept_id"] ?>"><?= $dept["desc1"] ?></option>
                  <?php
                  }
                  ?>
                </select>
              </div>
            </div>
            <div class="row my-2">
              <div class="col-4"><label class="col-form-label">Line</label></div>
              <div class="col">
                <select name="line" id="line" class="form-control select2" style="width: 300px">
                  <option value="">Pilih Line</option>
                  <?php
                  foreach ($data["line"] as $line) {
                  ?>
                    <option value="<?= $line["line1"] ?>"><?= $line["line1"] ?></option>
                  <?php
                  }
                  ?>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-pale-green" name="filter" onclick="filter()" value="filter">Apply Filter</button>
          </div>
        </div>
      <!-- </form> -->
    </div>
  </div>
  <input type="hidden" id="from" value="<?= $from ?>">
  <input type="hidden" id="to" value="<?= $to ?>">
  <input type="hidden" id="line1" value="">
  <input type="hidden" id="dept1" value="">
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
  <script>
    $(document).ready(function() {
      $("#plant").change(function() {
        getLine($("#plant").val())
      });

      $("#sidebarToggle").hide();

      function getLine(line) {
        console.log(line)
        $.ajax({
          type: "GET",
          url: "?action=api_get_line",
          dataType: "json",
          data: {
            "plant": line,
          },
          success: function(data) {
            console.log(data)
            let html = "";
            $.each(data, function(index, val) {
              html += "<option value='" + val.line1 + "'>" + val.line1 + "</option>";
            });
            $("#line").html(html);
          }
        })
      }
      
      $(".datepicker").flatpickr({
        altInput: true,
        altFormat: "d-m-Y",
        dateFormat: "Ymd"
      });

      updateDashboard();
    });

    setInterval(updateDashboard, 5000);

    function openModal() {
      $("#modal_filter").modal("show");
    }

    function filter() {
      $("#from").val($("#date_from").val());
      $("#to").val($("#date_to").val());
      $("#dept1").val($("#dept").val());
      $("#line1").val($("#line").val());
      $("#modal_filter").modal("hide");

      updateDashboard();
    }

    var options = {
      series: [],
      chart: {
        height: 450,
        type: 'rangeBar'
      },
      plotOptions: {
        bar: {
          horizontal: true,
          barHeight: '70%',
          rangeBarGroupRows: true
        }
      },
      dataLabels: {
        enabled: true,
        formatter: function(value, {
          seriesIndex,
          dataPointIndex,
          w
        }) {
          return w.config.series[seriesIndex].name
        },
        style: {
          colors: ['#f3f4f5', '#fff']
        }
      },
      xaxis: {
        type: 'datetime'
      },
      yaxis: {
        labels: {
          rotate: 0
        }
      },
      grid: {
        xaxis: {
          lines: {
            show: true
          }
        },
        yaxis: {
          lines: {
            show: true
          }
        }
      },
      stroke: {
        show: true,
        colors: ["#cfcfcf"],
      },
      legend: {
        show: false
      },
    };

    var chart = new ApexCharts(document.querySelector("#chart"), options);
    chart.render();

    function updateDashboard() {
      $.ajax({
        type: "GET",
        url: "?action=api_get_schedule",
        dataType: "json",
        data: {
          date_from: $("#from").val(),
          date_to: $("#to").val(),
          dept: $("#dept1").val(),
          line: $("#line1").val()
        },
        success: function(data) {
          chart.updateOptions({
            series: [{
              data: [
                ...data.data_chart
              ]
            }]
          });
        }
      });
    }
  </script>
</body>

</html>