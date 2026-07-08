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
  <link href="vendors/apexchart/apexcharts.css" rel="stylesheet" type="text/css" />
  <link href="vendors/flatpickr/plugins/monthSelect/style.css" rel="stylesheet" type="text/css" />
  <style>
    #chartdiv {
      width: 400px;
      height: 394px;
      margin: 0 auto;
      /* border: 1px solid #6e5332;
      border-radius: 10px; */
    }

    #chartdiv1 {
      width: 500px;
      height: 534px;
      margin: 0 auto;
      /* border: 1px solid #6e5332;
      border-radius: 10px; */
    }

    #chart {
      width: 100%;
      height: 400px;
    }
    #chart2 {
      width: 100%;
      height: 400px;
    }
  </style>
</head>

<body>
  <?php include "common/t_nav_top.php"; ?>
  <div id="layoutSidenav">
    <?php include "common/t_nav_left.php"; ?>
    <div id="layoutSidenav_content">
      <main>
        <div class="container-fluid mt-2">
          <ol class="breadcrumb mb-2">
            <li class="breadcrumb-item">
              <?php echo $template["group"]; ?>
            </li>
            <li class="breadcrumb-item active">
              <?php echo $template["menu"]; ?>
            </li>
          </ol>
          <div class="card mb-3" id="fs">
            <div class="card-body">
              <div class="container-fluid border-bottom mb-2">
                <div class="row">
                  <div class="col-12 d-none container-fluid" id="btn-exit-fullscreen">
                    <div class="row">
                      <div class="col-3">
                        <a id="logo" class="navbar-brand mb-3" href=".."><img src="media/images/logo.svg" height="30"
                            alt="logo" /></a>
                      </div>
                      <div class="col-6">
                        <div id="title" class="text-ega-blue text-center">
                          <h4 class='mb-3' style="font-weight: 700; ">4S+S ABNORMALITY CONTROL</h4>
                        </div>
                      </div>
                      <div class="col-3">
                        <!-- DIV kosong -->
                        <div class="d-flex justify-content-end">
                          <button type="button" class="btn btn-link" onclick="closeFullscreen()"><i
                              class="material-icons">fullscreen_exit</i></button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="d-flex align-items-center flex-wrap pt-0 mb-2" id="tab-button">
                    <?php
                    foreach ($data["plant"] as $plant) {
                        ?>
                        <a href="?action=home&id=<?= $plant["plant_id"] ?>" class="btn btn-sm btn-primary mr-2 mb-2">
                            <?= $plant["desc1"] ?>
                        </a>
                        <?php
                    }
                    ?>
                    <a href="?action=home&summary=true" class="btn btn-sm btn-primary mr-2 mb-2">
                        Summary
                    </a>
                </div>
                <div class="mb-2 ml-auto" id="filter-sum">
                  <input type="text" name="plan_dt" id="filter-date" class="form-control form-control-md"
                      value="<?= $data["data"]["planval"] ?>" style="min-width: 150px;" />
                </div>
                  <div class="row col-lg-12 col-md-8" id="chart-line">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                      <div class="row col-lg-12 col-md-8">
                        <div class="col-lg-8">
                          <div class="card">
                            <div class="card-body p-1">
                              <table>
                                <tbody>
                                  <tr>
                                    <td>Total Tag Biru</td>
                                    <td>&nbsp;</td>
                                    <td>:</td>
                                    <td id="tot_biru">0</td>
                                  </tr>
                                  <tr>
                                    <td>Total Tag Merah</td>
                                    <td>&nbsp;</td>
                                    <td>:</td>
                                    <td id="tot_merah">0</td>
                                  </tr>
                                  <tr>
                                    <td>Total Tag Balance</td>
                                    <td>&nbsp;</td>
                                    <td>:</td>
                                    <td id="tot_balance">0</td>
                                  </tr>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-4">
                          <select name="year" id="year" class="form-control">
                              <?php 
                              $currentYear = (int)date("Y");
                              foreach ($data["year_list"] as $year): 
                              ?>
                                  <option value="<?= $year; ?>" <?= ($year == $currentYear) ? 'selected' : ''; ?>>
                                      <?= $year; ?>
                                  </option>
                              <?php endforeach; ?>
                          </select>
                        </div>
                      </div>
                      <div id="chart"></div>
                      <hr>
                    </div>
                  </div>
                  <div class="col-lg-8 col-md-8 col-sm-8" id="maps">
                    <div id="chartdiv1"></div>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-4" id="legend">
                    <h5 id="">Legend</h5>
                    <hr>
                    <table class="my-3">
                      <body>
                        <tr class="">
                          <td><img src="media/images/merah-btg.png" height="25" alt=""></td>
                          <td>Informasi total temuan.</td>
                        </tr>
                      </body>
                    </table>
                    <table>
                      <body>
                        <tr class="">
                          <td><img src="media/images/biru-btg.png" height="25" alt=""></td>
                          <td>Informasi total temuan yang sudah finish.</td>
                        </tr>
                      </body>
                    </table>
                    <table class="my-3">
                      <body>
                        <tr class="">
                          <td><img src="media/images/kuning-btg.png" height="25" alt=""></td>
                          <td>Informasi balance antara total temuan dan total finish.</td>
                        </tr>
                      </body>
                    </table>
                    <table>
                      <body>
                        <tr class="">
                          <td><img src="media/images/hijau-btg.png" height="25" alt=""></td>
                          <td>Informasi total temuan yang masih progress.</td>
                        </tr>
                      </body>
                    </table>
                    <table class="my-3">
                      <body>
                        <tr class="">
                          <td><img src="media/images/ungu-btg.png" height="25" alt=""></td>
                          <td>Informasi total temuan yang lewat dari due date.</td>
                        </tr>
                      </body>
                    </table>
                    <table>
                      <body>
                        <tr class="">
                          <td><img src="media/images/biru.png" height="25" alt=""> <img src="media/images/merah.png" height="25" alt=""></td>
                          <td>Tag bukan urgent dan tidak lewat dari due date.</td>
                        </tr>
                      </body>
                    </table>
                    <table class="my-3">
                      <body>
                        <tr class="">
                          <td><img src="media/images/biru-s.png" height="25" alt=""> <img src="media/images/merah-s.png" height="25" alt=""></td>
                          <td>Tag urgent.</td>
                        </tr>
                      </body>
                    </table>
                    <table>
                      <body>
                        <tr class="">
                          <td><img src="media/images/biru-u.png" height="25" alt=""> <img src="media/images/merah-u.png" height="25" alt=""></td>
                          <td>Tag lewat dari due date.</td>
                        </tr>
                      </body>
                    </table>
                  </div>
                </div>
                <div id="chart-summary">
                    <div id="chart2"></div>
                    <h5 id="">Legend</h5>
                    <hr>
                    <table class="my-3">
                      <body>
                        <tr class="">
                          <td><img src="media/images/merah-btg.png" height="25" alt=""></td>
                          <td>Informasi total temuan.</td>
                        </tr>
                      </body>
                    </table>
                    <table>
                      <body>
                        <tr class="">
                          <td><img src="media/images/biru-btg.png" height="25" alt=""></td>
                          <td>Informasi total temuan yang sudah finish.</td>
                        </tr>
                      </body>
                    </table>
                  </div>
              </div>
            </div>
          </div>
        </div>
      </main>
      <?php include 'common/t_footer.php'; ?>
    </div>
  </div>
  <input type="hidden" id="usrid" value="<?php echo $_SESSION[LOGIN_SESSION]; ?>">
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
  <script src="vendors/amchart/js/core.js"></script>
  <script src="vendors/amchart/js/maps.js"></script>
  <script src="vendors/amchart/js/worldLow.js"></script>
  <script src="vendors/amchart/js/index.js"></script>
  <script src="vendors/amchart/js/xy.js"></script>
  <script src="vendors/amchart/js/animated.js"></script>
  <script>
    let dataArray = [];
    let dataChart = [];
    let sumTemuan = [];
    let sumFinish = [];
    const INTERVAL = 4 * 60 * 60 * 1000;
    setInterval(updateDashboard, INTERVAL);

    $(document).ready(function () {
      updateDashboard();
      
      $("#year").on("change", function() {
        let year = $(this).val();
        updateDashboard(year);
      });

      $("#filter-date").flatpickr({
        defaultDate: "today",
        altInput: true,
        plugins: [
          new monthSelectPlugin({
              shorthand: true,      // Menggunakan singkatan bulan (Jan, Feb, Mar, dst)
              dateFormat: "m-Y",    // Nilai asli yang dikirim (Contoh: 2026-07)
              altFormat: "m-Y",     // Nilai yang dilihat user (Contoh: 07-2026)
              theme: "light"        // Pilihan tema: "light" atau "dark"
          })
        ],
        onChange: function(selectedDates, dateStr, instance) {
            // Panggil fungsi update dashboard/grafik di sini
            updateDashboard(); 
        }
      });

      makeSeries("Temuan", "temuan", "red");
      makeSeries("Finish", "finish", "blue");
      makeSeries("Total Balance", "balance", "yellow");
      makeSeries("Progress", "progress", "green");
      makeSeries("Delay", "delay", "purple");
      makeLineSeries("Total Temuan", "total_temuan", "red");
      makeLineSeries("Total Finish", "total_finish", "darkblue");

      makeSeries2("Temuan", "temuan", "red");
      makeSeries2("Finish", "finish", "blue");

    });

    function convertDateFormat(inputDate) {
      // Parse the input date string
      var parts = inputDate.split('-');
      var year = parts[1];
      var month = parts[0];

      // Create a Date object using the parsed values
      var dateObject = new Date(year, month - 1); // Month is zero-based, so subtract 1

      // Get the abbreviated month name
      var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
      var abbreviatedMonth = monthNames[dateObject.getMonth()];

      // Create the result string in "Mon-YYYY" format
      var result = abbreviatedMonth + '-' + year;

      return result;
    }

    function updateDashboard(year) {
      <?php
      if (isset($_GET["summary"])) {
      ?>
        $("#chart-line").hide();
        $("#maps").hide();
        $("#legend").hide();
        $("#filter-sum").show();
        $("#chart-summary").show();
        dataArray2 = [];
        dataChart2 = [];
        sumTemuan2 = [];
        sumFinish2 = [];
        $.ajax({
          type: "GET",
          url: "?action=api_dashboard_tag_monthly",
          dataType: "json",
          async: false,
          data: {
            "date": $("#filter-date").val()
          },
          success: function (data) {
            console.log(data);

            let runningT = 0;
            let runningF = 0;

            data.charts.forEach(function (row) {
              // Cari data yang cocok dari JSON response.charts

              if (row) {
                runningT += parseInt(row.temuan);
                runningF += parseInt(row.finish);

                dataChart2.push({
                  plant: row.desc1,
                  temuan: parseInt(row.temuan),
                  finish: parseInt(row.finish),
                  total_temuan: runningT,
                  total_finish: runningF
                });
              } else {
                // Jika bulan tersebut tidak ada di database, isi dengan nol
                dataChart2.push({
                  plant: row.desc1,
                  temuan: 0,
                  finish: 0,
                  total_temuan: runningT,
                  total_finish: runningF
                });
              }
            });
          }
        });

        // imageSeries.data = dataArray2;
        // 1. Update data Axis (Label X)
        xAxis2.data.setAll(dataChart2); // <-- Gunakan xAxis2

        // 2. KRUSIAL: Update setiap Series (Batang & Garis) pada chart2
        chart2.series.each(function(series) { // <-- Gunakan chart2
          series.data.setAll(dataChart2);
        });

        // 4. Animasi ulang agar terlihat perubahannya
        legend2.data.setAll(chart2.series.values); // <-- Gunakan legend2 dan chart2
        chart2.appear(1000, 100);
      <?php
      } else {
      ?>
        if (!year) {
          year = $("#year").val();
        }
        $("#chart-line").show();
        $("#maps").show();
        $("#legend").show();
        $("#filter-sum").hide();
        $("#chart-summary").hide();
        dataArray = [];
        dataChart = [];
        sumTemuan = [];
        sumFinish = [];
        sumMerah = [];
        sumBiru = [];
        sumBalance = [];
        $.ajax({
          type: "GET",
          url: "?action=api_dashboard_tag",
          dataType: "json",
          async: false,
          data: {
            "mach": <?php if (!empty($_GET["id"])) {
              echo '"' . $_GET["id"] . '"';
            } else {
              echo '"' . $data["plant"][0]["plant_id"] . '"';
            } ?>,
            "year": year
          },
          success: function (data) {
            if (data.maps) {
              data.maps.map(function (row) {
                dataArray.push({
                  "latitude": parseFloat(row.lat1),
                  "longitude": parseFloat(row.long1),
                  "title": row.loc_code,
                  "flag": row.plan_dt && new Date(row.plan_dt) <= new Date() ? "media/images/" + row.tag + "-u.gif" : (row.type1 == "U" ? "media/images/" + row.tag + "-s.gif" : "media/images/" + row.tag + ".gif"),
                  "url": "?action=t_tag&id=<?php if (!empty($_GET["id"])) {
                    echo "" . $_GET["id"] . "";
                  } else {
                    echo "mach";
                  } ?>&id1=" + row.docno + "",
                });
              });
            }
            console.log(data);

            let arrBulan = ["01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12"];
            let runningT = 0;
            let runningF = 0;

            arrBulan.forEach(function (bln) {
              // Cari data yang cocok dari JSON response.charts
              let rowData = data.charts.find(c => c.date.split("-")[0] === bln);

              if (rowData) {
                runningT += parseInt(rowData.temuan);
                runningF += parseInt(rowData.finish);

                sumMerah.push(parseInt(rowData.tot_merah));
                sumBiru.push(parseInt(rowData.tot_biru));

                dataChart.push({
                  year: convertDateFormat(rowData.date),
                  temuan: parseInt(rowData.temuan),
                  finish: parseInt(rowData.finish),
                  balance: parseInt(rowData.tot_balance),
                  progress: parseInt(rowData.progress),
                  delay: parseInt(rowData.delay),
                  total_temuan: runningT,
                  total_finish: runningF
                });
              } else {
                // Jika bulan tersebut tidak ada di database, isi dengan nol
                dataChart.push({
                  year: convertDateFormat(bln + "-" + year),
                  temuan: 0,
                  finish: 0,
                  balance: 0,
                  progress: 0,
                  delay: 0,
                  total_temuan: runningT,
                  total_finish: runningF
                });
                sumMerah.push(0);
                sumBiru.push(0);
              }
            });
          }
        });

        imageSeries.data = dataArray;
        // 1. Update data Axis (Label X)
        xAxis.data.setAll(dataChart);

        // 2. KRUSIAL: Update setiap Series (Batang & Garis) agar muncul di layar
        chart.series.each(function(series) {
          series.data.setAll(dataChart);
        });

        // 3. Update Summary HTML
        let sumMerah1 = 0;
        let sumBiru1 = 0;
        sumMerah.forEach(num => { sumMerah1 += num; });
        sumBiru.forEach(num => { sumBiru1 += num; });
        
        $("#tot_merah").html(sumMerah1);
        $("#tot_biru").html(sumBiru1);
        $("#tot_balance").html(sumMerah1 + sumBiru1);

        // 4. Animasi ulang agar terlihat perubahannya
        legend.data.setAll(chart.series.values);
        chart.appear(1000, 100);
      <?php
      }
      ?>
    }

    console.log(sumTemuan);

    /**
 * ---------------------------------------
 * Map Atas
 * ---------------------------------------
 */

    // Create map instance
    var chart1 = am4core.create("chartdiv1", am4maps.MapChart);
    chart1.geodata = am4geodata_worldLow;
    chart1.projection = new am4maps.projections.Miller();
    chart1.seriesContainer.draggable = true;
    chart1.seriesContainer.resizable = true;

    // Create map polygon series
    var polygonSeries = chart1.series.push(new am4maps.MapPolygonSeries());
    polygonSeries.fillOpacity = 0;
    polygonSeries.useGeodata = true;
    polygonSeries.exclude = ["AQ"];

    var bgSeries = chart1.series.push(new am4maps.MapImageSeries());
    var bgImage = bgSeries.mapImages.template.createChild(am4core.Image);
    bgImage.propertyFields.href = "src";
    bgImage.width = 520;
    bgImage.height = 514;
    bgSeries.data = [{
      src: <?php if (!empty($data["plantid"]["img"])) {
        echo '"data:image/jpeg;base64,' . $data["plantid"]["img"] . '"';
      } else {
        if (empty($data["plant"][0]["img"])) {
          echo '"media/images/not_found.jpg"';
        } else {
          echo '"data:image/jpeg;base64,' . $data["plant"][0]["img"] . '"';
        }
      } ?>
    }];
    // Create image series
    var imageSeries = chart1.series.push(new am4maps.MapImageSeries());
    imageSeries.toFront();
    var bgImage = imageSeries.mapImages.template.createChild(am4core.Image);
    bgImage.propertyFields.href = "src";
    bgImage.width = 520;
    bgImage.height = 514;

    // Create image
    var imageSeriesTemplate = imageSeries.mapImages.template;
    var marker = imageSeriesTemplate.createChild(am4core.Image);
    marker.width = 14;
    marker.height = 14;
    marker.nonScaling = true;
    marker.tooltipText = "{title}";
    marker.horizontalCenter = "middle";
    marker.verticalCenter = "middle";
    marker.propertyFields.href = "flag";

    // Set property fields
    imageSeriesTemplate.propertyFields.latitude = "latitude";
    imageSeriesTemplate.propertyFields.longitude = "longitude";
    imageSeriesTemplate.propertyFields.url = "url";

    /**
   * ---------------------------------------
   * End Map Atas
   * ---------------------------------------
   */

    /**
  * ---------------------------------------
  * Combined Chart
  * ---------------------------------------
  */

    // Create root element
    var root = am5.Root.new("chart");

    // Set themes
    root.setThemes([am5themes_Animated.new(root)]);

    // Create chart
    var chart = root.container.children.push(
      am5xy.XYChart.new(root, {
        panX: false,
        panY: false,
        wheelX: "panX",
        wheelY: "zoomX",
        paddingLeft: 0,
        layout: root.verticalLayout
      })
    );

    // Create axes
    var xRenderer = am5xy.AxisRendererX.new(root, {
      minorGridEnabled: true,
      minGridDistance: 60
    });
    var xAxis = chart.xAxes.push(
      am5xy.CategoryAxis.new(root, {
        categoryField: "year",
        renderer: xRenderer,
        tooltip: am5.Tooltip.new(root, {})
      })
    );
    xRenderer.grid.template.setAll({
      location: 1
    })

    var yAxis = chart.yAxes.push(
      am5xy.ValueAxis.new(root, {
        min: 0,
        extraMax: 0.1,
        renderer: am5xy.AxisRendererY.new(root, {
          strokeOpacity: 0.1
        })
      })
    );


    // Add series
    function makeSeries(name, fieldName, color) {
      if (color == "red") {
        var color1 = 0xb30000
      } else if (color == "green") {
        var color1 = 0x50b300
      } else if (color == "blue") {
        var color1 = 0x0056F5
      } else if (color == "yellow") {
        var color1 = 0xfcba03
      } else if (color == "purple") {
        var color1 = 0x8600ed
      }
      var series1 = chart.series.push(am5xy.ColumnSeries.new(root, {
        name: name,
        xAxis: xAxis,
        yAxis: yAxis,
        valueYField: fieldName,
        categoryXField: "year",
        fill: am5.color(color1),
        stroke: am5.color(color1)
      }));

      series1.columns.template.setAll({
        tooltipText: "{name}: {valueY}",
        width: am5.percent(70),
        tooltipY: 0,
        strokeOpacity: 0
      });

      series1.data.setAll(dataChart);
      series1.appear();

      series1.bullets.push(function () {
        return am5.Bullet.new(root, {
          locationY: 0,
          sprite: am5.Label.new(root, {
            text: "{valueY}",
            fill: root.interfaceColors.get("alternativeText"),
            centerY: 0,
            centerX: am5.p50,
            populateText: true
          })
        });
      });

      // legend.data.push(series);
    }

    function makeLineSeries(name, fieldName, color) {
      if (color == "red") {
        var color1 = 0xfc2b2b
      } else if (color == "darkblue") {
        var color1 = 0x00035c
      }
      var series2 = chart.series.push(
        am5xy.LineSeries.new(root, {
          name: name,
          xAxis: xAxis,
          yAxis: yAxis,
          valueYField: fieldName,
          categoryXField: "year",
          fill: am5.color(color1),
          stroke: am5.color(color1),
          tooltip: am5.Tooltip.new(root, {
            pointerOrientation: "horizontal",
            labelText: "{name}: {valueY} {info}"
          })
        })
      );

      series2.strokes.template.setAll({
        strokeWidth: 3,
        // strokeDasharray: [10,5],
        templateField: "strokeSettings"
      });

      // series2.bullets.push(function () {
      //   return am5.Bullet.new(root, {
      //     sprite: am5.Circle.new(root, {
      //       strokeWidth: 3,
      //       stroke: series2.get("stroke"),
      //       radius: 5,
      //       fill: root.interfaceColors.get("background")
      //     })
      //   });
      // });

      series2.data.setAll(dataChart);
      series2.appear();
    }

    chart.set("cursor", am5xy.XYCursor.new(root, {}));

    // Add legend
    var legend = chart.children.push(
      am5.Legend.new(root, {
        centerX: am5.p50,
        x: am5.p50
      })
    );

    /**
  * ---------------------------------------
  * End Combined Chart
  * ---------------------------------------
  */

    /**
  * ---------------------------------------
  * Combined Chart 2
  * ---------------------------------------
  */

    // Create root element
    var root2 = am5.Root.new("chart2");

    // Set themes
    root2.setThemes([am5themes_Animated.new(root2)]);

    // Create chart
    var chart2 = root2.container.children.push(
      am5xy.XYChart.new(root2, {
        panX: false,
        panY: false,
        wheelX: "panX",
        wheelY: "zoomX",
        paddingLeft: 0,
        layout: root2.verticalLayout
      })
    );

    // Create axes
    var xRenderer2 = am5xy.AxisRendererX.new(root2, {
      minorGridEnabled: true,
      minGridDistance: 60
    });
    var xAxis2 = chart2.xAxes.push(
      am5xy.CategoryAxis.new(root2, {
        categoryField: "plant",
        renderer: xRenderer2,
        tooltip: am5.Tooltip.new(root2, {})
      })
    );
    xRenderer2.grid.template.setAll({
      location: 1
    })

    var yAxis2 = chart2.yAxes.push(
      am5xy.ValueAxis.new(root2, {
        min: 0,
        extraMax: 0.1,
        renderer: am5xy.AxisRendererY.new(root2, {
          strokeOpacity: 0.1
        })
      })
    );


    // Add series
    function makeSeries2(name, fieldName, color) {
      if (color == "red") {
        var color1 = 0xb30000
      } else if (color == "green") {
        var color1 = 0x50b300
      } else if (color == "blue") {
        var color1 = 0x0056F5
      } else if (color == "yellow") {
        var color1 = 0xfcba03
      } else if (color == "purple") {
        var color1 = 0x8600ed
      }
      var series2 = chart2.series.push(am5xy.ColumnSeries.new(root2, {
        name: name,
        xAxis: xAxis2,
        yAxis: yAxis2,
        valueYField: fieldName,
        categoryXField: "plant",
        fill: am5.color(color1),
        stroke: am5.color(color1)
      }));

      series2.columns.template.setAll({
        tooltipText: "{name}: {valueY}",
        width: am5.percent(70),
        tooltipY: 0,
        strokeOpacity: 0
      });

      series2.data.setAll(dataChart2);
      series2.appear();

      series2.bullets.push(function () {
        return am5.Bullet.new(root2, {
          locationY: 0,
          sprite: am5.Label.new(root2, {
            text: "{valueY}",
            fill: root2.interfaceColors.get("alternativeText"),
            centerY: 0,
            centerX: am5.p50,
            populateText: true
          })
        });
      });

      // legend.data.push(series);
    }

    chart2.set("cursor", am5xy.XYCursor.new(root2, {}));

    // Add legend
    var legend2 = chart2.children.push(
      am5.Legend.new(root2, {
        centerX: am5.p50,
        x: am5.p50
      })
    );

    /**
  * ---------------------------------------
  * End Combined Chart
  * ---------------------------------------
  */

    var elem = document.getElementById("fs");

    function fullscreen() {
      //document.body.style.zoom = '75%';
      $("#btn-exit-fullscreen").removeClass("d-none");
      if (elem.requestFullscreen) {
        elem.requestFullscreen();
      } else if (elem.mozRequestFullScreen) {
        /* Firefox */
        elem.mozRequestFullScreen();
      } else if (elem.webkitRequestFullscreen) {
        /* Chrome, Safari and Opera */
        elem.webkitRequestFullscreen();
      } else if (elem.msRequestFullscreen) {
        /* IE/Edge */
        elem.msRequestFullscreen();
      }
    }

    /* Close fullscreen */
    function closeFullscreen() {
      $("#btn-exit-fullscreen").addClass("d-none");
      if (document.exitFullscreen) {
        document.exitFullscreen();
      } else if (document.webkitExitFullscreen) {
        /* Safari */
        document.webkitExitFullscreen();
      } else if (document.msExitFullscreen) {
        /* IE11 */
        document.msExitFullscreen();
      }
    }

    $("#fs-btn").click(fullscreen);

    $(document).bind('webkitfullscreenchange mozfullscreenchange fullscreenchange', function (e) {
      var state = document.fullScreen || document.mozFullScreen || document.webkitIsFullScreen;
      var event = state ? 'FullscreenOn' : 'FullscreenOff';

      // Now do something interesting
      if (event == "FullscreenOff") {
        closeFullscreen();
      }

    });
  </script>
</body>

</html>