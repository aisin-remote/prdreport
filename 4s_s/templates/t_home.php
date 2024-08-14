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
                  <div class="pt-0 mb-2" id="tab-button">
                    <?php
                    foreach ($data["plant"] as $plant) {
                      ?>
                      <a href="?action=home&id=<?= $plant["plant_id"] ?>" class="btn btn-sm btn-primary mr-2">
                        <?= $plant["desc1"] ?>
                      </a>
                      <?php
                    }
                    ?>
                  </div>
                  <div class="row col-lg-12 col-md-8">
                    <div class="col-lg-12 col-md-12 col-sm-12">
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
                      <div id="chart"></div>
                      <hr>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12">
                      <div id="chartdiv1"></div>
                    </div>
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
    setInterval(updateDashboard, 5000);

    $(document).ready(function () {
      updateDashboard();

      makeSeries("Temuan", "temuan", "red");
      makeSeries("Finish", "finish", "blue");
      makeSeries("Total Balance", "balance", "yellow");
      makeSeries("Progress", "progress", "green");
      makeSeries("Delay", "delay", "purple");
      makeLineSeries("Total Temuan", "total_temuan", "red");
      makeLineSeries("Total Finish", "total_finish", "darkblue");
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

    function updateDashboard() {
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
          } ?>
        },
        success: function (data) {
          if (data.maps) {
            data.maps.map(function (row) {
              dataArray.push({
                "latitude": parseFloat(row.lat1),
                "longitude": parseFloat(row.long1),
                "title": row.loc_code,
                "flag": "media/images/" + row.tag + ".gif",
                "url": "?action=t_tag&id=<?php if (!empty($_GET["id"])) {
                  echo "" . $_GET["id"] . "";
                } else {
                  echo "mach";
                } ?>&id1=" + row.docno + "",
              });
            });
          }

          let arrBulan = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12];

          arrBulan.map(function (row, idx) {
            let sumT = 0;
            let sumF = 0;
            for (let i = 0; i < data.charts.length; i++) {
              sumT += data.charts[i].temuan;
              sumF += data.charts[i].finish;
              sumTemuan.push(sumT);
              sumFinish.push(sumF);
              let bulan = data.charts[i].date.split("-")[0];
              
              if (parseInt(row) == parseInt(bulan)) {
                sumMerah.push(data.charts[i].tot_merah ? data.charts[i].tot_merah : 0);
                sumBiru.push(data.charts[i].tot_biru ? data.charts[i].tot_biru : 0);
                sumBalance.push(data.charts[i].tot_balance ? data.charts[i].tot_balance : 0);
                dataChart.push({
                  year: convertDateFormat(data.charts[i].date),
                  temuan: parseInt(data.charts[i].temuan),
                  finish: parseInt(data.charts[i].finish),
                  balance: parseInt(data.charts[i].temuan) - parseInt(data.charts[i].finish),
                  progress: parseInt(data.charts[i].progress),
                  delay: parseInt(data.charts[i].delay),
                  total_temuan: parseInt(sumTemuan[i]),
                  total_finish: parseInt(sumFinish[i])
                });
              } else {
                let date = new Date();
                let my = row + "-" + date.getFullYear();
                sumMerah.push(0);
                sumBiru.push(0);
                sumBalance.push(0);
                dataChart.push({
                  year: convertDateFormat(my),
                  temuan: 0,
                  finish: 0,
                  balance: 0,
                  progress: 0,
                  delay: 0,
                  total_temuan: 0,
                  total_finish: 0
                });
              }
            }
            // data.charts.map(function (val, index) {
            //   sumT += val.temuan;
            //   sumF += val.finish;
            //   sumTemuan.push(sumT);
            //   sumFinish.push(sumF);
            //   let bulan = val.date.split("-")[0];

            //   if (parseInt(row) == parseInt(bulan)) {
            //     sumMerah.push(val.tot_merah);
            //     sumBiru.push(val.tot_biru);
            //     sumBalance.push(val.tot_balance);
            //     dataChart.push({
            //       year: convertDateFormat(val.date),
            //       temuan: parseInt(val.temuan),
            //       finish: parseInt(val.finish),
            //       balance: parseInt(val.temuan) - parseInt(val.finish),
            //       progress: parseInt(val.progress),
            //       delay: parseInt(val.delay),
            //       total_temuan: parseInt(sumTemuan[index]),
            //       total_finish: parseInt(sumFinish[index])
            //     });
            //   }
              // else {
              //   let date = new Date();
              //   let my = row + "-" + date.getFullYear();
              //   sumMerah.push(0);
              //   sumBiru.push(0);
              //   sumBalance.push(0);
              //   dataChart.push({
              //     year: convertDateFormat(my),
              //     temuan: 0,
              //     finish: 0,
              //     balance: 0,
              //     progress: 0,
              //     delay: 0,
              //     total_temuan: 0,
              //     total_finish: 0
              //   });
              // //   return;
              // }
            // });
          });
        }
      });

      imageSeries.data = dataArray;
      xAxis.data.setAll(dataChart);

      let sumMerah1 = 0;
      let sumBiru1 = 0;
      let sumBalance1 = 0;

      // calculate sum using forEach() method
      sumMerah.forEach(num => {
        sumMerah1 += num;
      });
      sumBiru.forEach(num => {
        sumBiru1 += num;
      });

      sumBalance1 = sumMerah1 + sumBiru1;

      $("#tot_merah").html(sumMerah1);
      $("#tot_biru").html(sumBiru1);
      $("#tot_balance").html(sumBalance1);

      legend.data.setAll(chart.series.values);
      chart.appear(1000, 100);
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