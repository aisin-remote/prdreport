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
    html, body {
      height: 100%;
    }
    #chartdiv {
      width: 100%;
      height: 200px;
    }
  </style>
</head>

<body>
  <?php include "common/t_nav_top_dashboard.php"; ?>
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
      <div class="row mt-3">
        <div class="col-12 mt-4">
          <div class="card" style="height:150% !important;max-height:200% !important;overflow:auto !important;">
            <div class="card-body">
              <h5 class="font-weight-bold mb-2">Finding Tag Biru</h5>
              <!-- Edit Here -->
              <table class="table table-sm table-striped text-center w-100" id="data-table-x1">
                <thead>
                  <tr>
                    <th class="text-nowrap align-middle" rowspan="2">Document No.</th>
                    <th class="text-nowrap align-middle" rowspan="2">Temuan 4S</th>
                    <th class="text-nowrap align-middle" rowspan="2">Tanggal Temuan</th>
                    <th class="text-nowrap align-middle" rowspan="2">Penemu</th>
                    <th class="text-nowrap align-middle" rowspan="2">Plant</th>
                    <th class="text-nowrap align-middle" rowspan="2">Area Temuan</th>
                    <th class="text-nowrap align-middle" rowspan="2">Ide Improvement</th>
                    <th class="text-nowrap align-middle" rowspan="2">PIC</th>
                    <th class="text-nowrap align-middle" colspan="3">Sign Leader</th>
                    <th class="text-nowrap align-middle" rowspan="2">Tanggal Close</th>
                    <th class="text-nowrap align-middle" rowspan="2">Status</th>
                    <th class="text-nowrap align-middle" rowspan="2">Comment Leader</th>
                    <th class="text-nowrap align-middle" rowspan="2">Comment Atasan</th>
                  </tr>
                  <tr>
                    <th>Grup A</th>
                    <th>Grup B</th>
                    <th>Grup C</th>
                  </tr>
                </thead>
                <!-- <tbody class=""> -->
                <?php
                //if (!empty($data["biru"])) {
                //  foreach ($data["biru"] as $list) {
                //    $ttda = "";
                //    $ttdb = "";
                //    $ttdc = "";
                //    $status = "";
                //    $date1 = new DateTime($list["plan_dt"]);
                //    $date2 = new DateTime("now");
                //    if (!empty($list["signa"])) {
                //      $ttda = "<img width='70' height='50' alt='" . $list["signa_by"] . "' src='" . $list["signa"] . "'></img>";
                //    } else {
                //      $ttda = "";
                //    }
                //    if (!empty($list["signb"])) {
                //      $ttdb = "<img width='70' height='50' alt='" . $list["signb_by"] . "' src='" . $list["signb"] . "'></img>";
                //    } else {
                //      $ttdb = "";
                //    }
                //    if (!empty($list["signc"])) {
                //      $ttdc = "<img width='70' height='50' alt='" . $list["signc_by"] . "' src='" . $list["signc"] . "'></img>";
                //    } else {
                //      $ttdc = "";
                //    }
                //    if ($list["status"] == "N") {
                //      $status = "New";
                //    } else if ($list["status"] == "P" || $list["status"] == "P" && ($date2 < $date1)) {
                //      $status = "Progress";
                //    } else if ($list["status"] == "C") {
                //      $status = "Closed";
                //    } else if ($list["status"] == "P" || $list["status"] == "P" && ($date2 > $date1)) {
                //      $status = "Delay";
                //    } else if ($list["status"] == "R") {
                //      $status = "Received";
                //    } else if ($list["status"] == "F") {
                //      $status = "Finish";
                //    }
                //    echo "<tr>"
                //      . "<td class=''>" . $list["docno"] . "</td>"
                //      . "<td class='text-left text-nowrap'>" . $list["abnormal"] . "</td>"
                //      . "<td class=''>" . $list["date1"] . "</td>"
                //      . "<td class=''>" . $list["finder"] . "</td>"
                //      . "<td class=''>" . $list['desc1'] . "</td>"
                //      . "<td class='text-nowrap'>" . $list['loc_code'] . "</td>"
                //      . "<td class=' text-nowrap'>" . $list['improve'] . "</td>"
                //      . "<td class=''>" . $list['pic'] . "</td>"
                //      . "<td class='text-center'>" . $ttda . "</td>"
                //      . "<td class='text-center'>" . $ttdb . "</td>"
                //      . "<td class='text-center'>" . $ttdc . "</td>"
                //      . "<td class=''>" . $list['date2'] . "</td>"
                //      . "<td class='text-left'>" . $status . "</td>"
                //      // . "<td class=''>"
                //      // . "<button type='button' class='btn btn-sm btn-primary' onclick='openSchedule1(\"" . $list["docno"] . "\",\"" . $list["date1"] . "\",\"" . $list["date2"] . "\")'><span class='material-icons'>date_range</span></button>"
                //      // . "</td>"
                //      . "<td class='text-left text-nowrap'><button class='btn btn-sm btn-primary' onclick='openLdr(\"" . $row["ldr_com"] . "\")'>View Comment</button></td>"
                //      . "<td class='text-left text-nowrap'><button class='btn btn-sm btn-primary' onclick='openSpv(\"" . $row["spv_com"] . "\")'>View Comment</button></td>"
                //      . "</tr>";
                //  }
                //}
                ?>
                <!-- </tbody> -->
              </table>
            </div>
          </div>
          <hr>
          <div class="card mb-2" style="height:150% !important;max-height:200% !important;overflow:auto !important;">
            <div class="card-body">
              <h5 class="font-weight-bold mb-2">Finding Tag Merah</h5>
              <!-- Edit Here -->
              <table class="table table-sm table-striped text-center w-100" id="data-table-x2">
                <thead>
                  <tr>
                    <th class="text-nowrap align-middle" rowspan="2">Document No.</th>
                    <th class="text-nowrap align-middle" rowspan="2">Temuan 4S</th>
                    <th class="text-nowrap align-middle" rowspan="2">Tanggal Temuan</th>
                    <th class="text-nowrap align-middle" rowspan="2">Penemu</th>
                    <th class="text-nowrap align-middle" rowspan="2">Plant</th>
                    <th class="text-nowrap align-middle" rowspan="2">Area Temuan</th>
                    <th class="text-nowrap align-middle" rowspan="2">Ide Improvement</th>
                    <th class="text-nowrap align-middle" colspan="7">PIC Dept</th>
                    <th class="text-nowrap align-middle" rowspan="2">PIC</th>
                    <th class="text-nowrap align-middle" colspan="3">Sign Leader</th>
                    <th class="text-nowrap align-middle" rowspan="2">Tanggal Close</th>
                    <th class="text-nowrap align-middle" rowspan="2">Status</th>
                    <th class="text-nowrap align-middle" rowspan="2">Comment Leader</th>
                    <th class="text-nowrap align-middle" rowspan="2">Comment Atasan</th>
                  </tr>
                  <tr>
                    <th>MTE</th>
                    <th>ENG</th>
                    <th>ITD</th>
                    <th>OMD</th>
                    <th>WS</th>
                    <th>SFT</th>
                    <th>UTIL</th>
                    <th>Grup A</th>
                    <th>Grup B</th>
                    <th>Grup C</th>
                  </tr>
                </thead>
                <!-- <tbody class=""> -->
                <?php
                //if (!empty($data["merah"])) {
                //  foreach ($data["merah"] as $list) {
                //    $mte = "";
                //    $eng = "";
                //    $itd = "";
                //    $omd = "";
                //    $ws = "";
                //    $sft = "";
                //    $util = "";
                //    $ttda = "";
                //    $ttdb = "";
                //    $ttdc = "";
                //    $status = "";
                //    $date1 = new DateTime($list["plan_dt"]);
                //    $date2 = new DateTime("now");
                //    if ($list["dept_id"] == "MTE") {
                //      $mte = "<i class='material-icons'>check</i>";
                //    } else {
                //      $mte = "-";
                //    }
                //    if ($list["dept_id"] == "ENG") {
                //      $eng = "<i class='material-icons'>check</i>";
                //    } else {
                //      $eng = "-";
                //    }
                //    if ($list["dept_id"] == "ITD") {
                //      $itd = "<i class='material-icons'>check</i>";
                //    } else {
                //      $itd = "-";
                //    }
                //    if ($list["dept_id"] == "OMD") {
                //      $omd = "<i class='material-icons'>check</i>";
                //    } else {
                //      $omd = "-";
                //    }
                //    if ($list["dept_id"] == "WS") {
                //      $ws = "<i class='material-icons'>check</i>";
                //    } else {
                //      $ws = "-";
                //    }
                //    if ($list["dept_id"] == "SFT") {
                //      $sft = "<i class='material-icons'>check</i>";
                //    } else {
                //      $sft = "-";
                //    }
                //    if ($list["dept_id"] == "UTIL") {
                //      $util = "<i class='material-icons'>check</i>";
                //    } else {
                //      $util = "-";
                //    }
                //    if (!empty($list["signa"])) {
                //      $ttda = "<img width='70' height='50' src='" . $list["signa"] . "'></img>";
                //    } else {
                //      $ttda = "";
                //    }
                //    if (!empty($list["signb"])) {
                //      $ttdb = "<img width='70' height='50' src='" . $list["signb"] . "'></img>";
                //    } else {
                //      $ttdb = "";
                //    }
                //    if (!empty($list["signc"])) {
                //      $ttdc = "<img width='70' height='50' src='" . $list["signc"] . "'></img>";
                //    } else {
                //      $ttdc = "";
                //    }
                //    if ($list["status"] == "N") {
                //      $status = "New";
                //    } else if ($list["status"] == "P" || $list["status"] == "P" && ($date2 < $date1)) {
                //      $status = "Progress";
                //    } else if ($list["status"] == "C") {
                //      $status = "Closed";
                //    } else if ($list["status"] == "P" || $list["status"] == "P" && ($date2 > $date1)) {
                //      $status = "Delay";
                //    } else if ($list["status"] == "R") {
                //      $status = "Received";
                //    } else if ($list["status"] == "F") {
                //      $status = "Finish";
                //    }
                //    echo "<tr>"
                //      . "<td class=''>" . $list["docno"] . "</td>"
                //      . "<td class='text-left text-nowrap'>" . $list["abnormal"] . "</td>"
                //      . "<td class=''>" . $list["date1"] . "</td>"
                //      . "<td class=''>" . $list["finder"] . "</td>"
                //      . "<td class=''>" . $list['desc1'] . "</td>"
                //      . "<td class='text-nowrap'>" . $list['loc_code'] . "</td>"
                //      . "<td class=' text-nowrap'>" . $list['improve'] . "</td>"
                //      . "<td class=''>" . $mte . "</td>"
                //      . "<td class=''>" . $eng . "</td>"
                //      . "<td class=''>" . $itd . "</td>"
                //      . "<td class=''>" . $omd . "</td>"
                //      . "<td class=''>" . $ws . "</td>"
                //      . "<td class=''>" . $sft . "</td>"
                //      . "<td class=''>" . $util . "</td>"
                //      . "<td class=''>" . $list['pic'] . "</td>"
                //      . "<td class='text-center'>" . $ttda . "</td>"
                //      . "<td class='text-center'>" . $ttdb . "</td>"
                //      . "<td class='text-center'>" . $ttdc . "</td>"
                //      . "<td class=''>" . $list['date2'] . "</td>"
                //      . "<td class='text-left'>" . $status . "</td>"
                //      // . "<td class=''>"
                //      // . "<button type='button' class='btn btn-sm btn-primary' onclick='openSchedule1(\"" . $list["docno"] . "\",\"" . $list["date1"] . "\",\"" . $list["date2"] . "\")'><span class='material-icons'>date_range</span></button>"
                //      // . "</td>"
                //      . "<td class='text-left text-nowrap'><button class='btn btn-sm btn-primary' onclick='openLdr(\"" . $row["ldr_com"] . "\")'>View Comment</button></td>"
                //      . "<td class='text-left text-nowrap'><button class='btn btn-sm btn-primary' onclick='openSpv(\"" . $row["spv_com"] . "\")'>View Comment</button></td>"
                //      . "</tr>";
                //  }
                //}
                ?>
                <!-- </tbody> -->
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="row">

      </div>
    </div>
  </main>
  <div class="modal fade" id="modal_schedule" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="modal_schedule_label" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <form method="get" action="#">
        <input type="hidden" name="action" value="<?= $action ?>">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modal_schedule_label"><span class="material-icons">date_range</span> Schedule
              Action Improve - <span id="docno"></span></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div id="chartdiv"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Close</button>
          </div>
        </div>
      </form>
    </div>
  </div>
  <div class="modal fade" id="modal_ldr" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="modal_ldr_label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modal_ldr_label"><span class="material-icons">chat</span> Comment Leader
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <table class="table table-sm table-striped">
            <thead>
              <tr>
                <th>No.</th>
                <th>Comment</th>
              </tr>
            </thead>
            <tbody id="comldr">

            </tbody>
          </table>
        </div>
        <!-- <div class="modal-footer">
            <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-pale-green" name="filter" value="filter">Apply Filter</button>
          </div> -->
      </div>
    </div>
  </div>
  <div class="modal fade" id="modal_spv" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="modal_spv_label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modal_spv_label"><span class="material-icons">chat</span> Comment Atasan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <table class="table table-sm table-striped">
            <thead>
              <tr>
                <th>No.</th>
                <th>Comment</th>
              </tr>
            </thead>
            <tbody id="comspv">

            </tbody>
          </table>
        </div>
        <!-- <div class="modal-footer">
            <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-pale-green" name="filter" value="filter">Apply Filter</button>
          </div> -->
      </div>
    </div>
  </div>
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
  <script src="vendors/amchart/js/index.js"></script>
  <script src="vendors/amchart/js/xy.js"></script>
  <script src="vendors/amchart/js/animated.js"></script>
  <script>
    let table1 = "";
    let table2 = "";
    $(document).ready(function () {
      table1 = $("#data-table-x1").DataTable({
        stateSave: true,
        // scrollY: "750",
        scrollX: true,
        scroller: true,
        "aoColumnDefs": [{
          'bSortable': false,
          'aTargets': [8, 9, 10, 13, 14]
        }],
        order: [[0, 'desc']],
        ajax: {
          url: '?action=api_dt_rep_blue_pub',
          data: function (d) {
            return $.extend({}, d, {
              date_from: $("#date_from").val(),
              date_to: $("#date_to").val(),
              plant: $("#plant").val(),
              dept: '',
              plant: '<?= $_GET["worksite"] ?>'
            });
          }
        },
        "lengthMenu": [
            10, 50, 100
        ],
        processing: true,
        serverSide: true,
        dom: "<'row'<'col-sm-12 col-md-2'l><'col-sm-12 col-md-10'f>>" +
          "<'row'<'col-sm-12'tr>>" +
          "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
      });

      table2 = $("#data-table-x2").DataTable({
        stateSave: true,
        // scrollY: "750",
        scrollX: true,
        scroller: true,
        "aoColumnDefs": [{
          'bSortable': false,
          'aTargets': [7, 8, 9, 10, 11, 12, 13, 15, 16, 17, 20, 21]
        }],
        order: [[0, 'desc']],
        ajax: {
          url: '?action=api_dt_rep_red_pub',
          data: function (d) {
            return $.extend({}, d, {
              date_from: $("#date_from").val(),
              date_to: $("#date_to").val(),
              plant: $("#plant").val(),
              dept: '',
              plant: '<?= $_GET["worksite"] ?>'
            });
          }
        },
        "lengthMenu": [
            10, 50, 100
        ],
        processing: true,
        serverSide: true,
        dom: "<'row'<'col-sm-12 col-md-2'l><'col-sm-12 col-md-10'f>>" +
          "<'row'<'col-sm-12'tr>>" +
          "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
      });

      $("#plant").change(function () {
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
          success: function (data) {
            console.log(data)
            let html = "";
            $.each(data, function (index, val) {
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

      $('td').each(function () {
        if ($(this).html() == 'Completed') {
          $(this).css('color', 'green');
        } else if ($(this).html() == 'On Progress') {
          $(this).css('color', 'red');
        }
      });
    });

    setInterval(function () {
      table1.ajax.reload(null, false);
      table2.ajax.reload(null, false);
    }, 5000);

    function openLdr(text) {
      let comment = text.split(";");
      console.log(comment);
      let html = "";
      let i = 1;
      if (comment) {
        comment.map(function (val) {
          html += "<tr>" +
            "<td>" + i + "</td>" +
            "<td>" + val + "</td>"
          "</tr>";
          i++;
        });
        $("#comldr").html(html);
      }
      $("#modal_ldr").modal("show");
    }
    function openSpv(text) {
      let comment = text.split(";");
      console.log(comment);
      let html = "";
      let i = 1;
      if (comment) {
        comment.map(function (val) {
          html += "<tr>" +
            "<td>" + i + "</td>" +
            "<td>" + val + "</td>"
          "</tr>";
          i++;
        });
        $("#comspv").html(html);
      }
      $("#modal_spv").modal("show");
    }

    function openSchedule1(docno, start, end) {
      $("#docno").html(docno);
      let docno1 = docno;
      let start_dt = parseInt(start.split("-")[0]);
      let end_dt = parseInt(end.split("-")[0]);
      initChart(docno1, start_dt, end_dt);
      $("#modal_schedule").modal("show");
    }

    // Create root element
    // https://www.amcharts.com/docs/v5/getting-started/#Root_element
    var root = am5.Root.new("chartdiv");

    function initChart(docno, start, end) {
      root.container.children.clear();
      var data = [{
        category: docno,
        open: start,
        close: end,
        date: [1, 2, 3, 4, 5]
      }];

      // Set themes
      // https://www.amcharts.com/docs/v5/concepts/themes/
      root.setThemes([
        am5themes_Animated.new(root)
      ]);

      // Create chart
      // https://www.amcharts.com/docs/v5/charts/xy-chart/
      var chart = root.container.children.push(am5xy.XYChart.new(root, {
        panX: false,
        panY: false,
        wheelX: "none",
        wheelY: "none",
        layout: root.verticalLayout
      }));

      // Create axes
      // https://www.amcharts.com/docs/v5/charts/xy-chart/axes/
      var yAxis = chart.yAxes.push(am5xy.CategoryAxis.new(root, {
        categoryField: "category",
        renderer: am5xy.AxisRendererY.new(root, {
          cellStartLocation: 0.1,
          cellEndLocation: 0.9
        }),
        tooltip: am5.Tooltip.new(root, {})
      }));

      yAxis.data.setAll(data);

      var xAxis = chart.xAxes.push(am5xy.ValueAxis.new(root, {
        min: 1,
        max: 31,
        strictMinMax: true,
        renderer: am5xy.AxisRendererX.new(root, {
          minGridDistance: 20
        })
      }));

      xAxis.get("renderer").grid.template.set("visible", false);

      // Add series
      // https://www.amcharts.com/docs/v5/charts/xy-chart/series/
      var series = chart.series.push(am5xy.ColumnSeries.new(root, {
        xAxis: xAxis,
        yAxis: yAxis,
        openValueXField: "open",
        valueXField: "close",
        categoryYField: "category",
        fill: am5.color(0x888888)
      }));

      series.columns.template.setAll({
        height: 5
      });

      series.data.setAll(data);

      // Add bullets
      series.bullets.push(function () {
        return am5.Bullet.new(root, {
          locationX: 0,
          sprite: am5.Circle.new(root, {
            fill: am5.color(0x009dd9),
            radius: 5
          })
        });
      });

      series.bullets.push(function () {
        return am5.Bullet.new(root, {
          locationX: 1,
          sprite: am5.Circle.new(root, {
            fill: am5.color(0x009dd9),
            radius: 5
          })
        });
      });

      var series3 = chart.series.push(am5xy.LineSeries.new(root, {
        name: "Minimum Score / Maximum Score",
        xAxis: xAxis,
        yAxis: yAxis,
        // valueXField: "average",
        // categoryYField: "category"
      }));

      series3.strokes.template.setAll({
        visible: false
      });

      series3.data.setAll(data);

      // Add bullets
      series3.bullets.push(function () {
        return am5.Bullet.new(root, {
          locationX: 0,
          sprite: am5.Circle.new(root, {
            fill: am5.color(0x009dd9),
            radius: 10
          })
        });
      });

      // Make stuff animate on load
      // https://www.amcharts.com/docs/v5/concepts/animations/
      series.appear();
      chart.appear(1000, 100);
    }

    function printQrCode() {
      let arr = [];
      let checkboxes = document.querySelectorAll("input[name='chk_id[]']:checked");
      for (let i = 0; i < checkboxes.length; i++) {
        arr.push(checkboxes[i].value)
      }
      var data_cb = arr.join(";");
      window.open("?action=<?= $action ?>&print=true&docno=" + data_cb);
    }
  </script>
</body>

</html>