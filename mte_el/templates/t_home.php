<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>

  <head>
    <?php include "common/t_css.php"; ?>
    <link href="vendors/ega/css/styles.css?time=<?= date("Ymdhis") ?>" rel="stylesheet" type="text/css" />
    <link href="vendors/apexchart/apexcharts.css?time=<?= date("Ymdhis") ?>" rel="stylesheet" type="text/css" />
    <link href="vendors/ega/css/dashboard.css?time=<?= date("Ymdhis") ?>" rel="stylesheet" type="text/css"/>
  </head>

  <body>
    <?php include "common/t_nav_top.php"; ?>
    <div id="layoutSidenav">
      <?php include "common/t_nav_left.php"; ?>
      <div id="layoutSidenav_content">
        <main>
          <div class="container-fluid bg-white" id="fs">
            <div class="row mt-1">
              <div class="col-3">
                <a id="logo" class="navbar-brand mb-3" href="mte_dc"><img src="media/images/logo.svg"
                                                                          height="30" alt="logo" /></a>
              </div>
              <div class="col-6">
                <div id="title" class="text-ega-blue text-center">
                  <h4 class='mb-3' style="font-weight: 700; ">DASHBOARD ORDER REPAIR
                  </h4>
                </div>
              </div>
              <div class="col-3">
                <div class="d-flex justify-content-end">
                  <button id="close-fs" type="button" class="btn btn-link" onclick="closeFullscreen()"><i
                      class="material-icons text-24px">fullscreen_exit</i></button>
                </div>
              </div>
            </div>
            <div class="row border-bottom">
              <div class="col-12">
                <table class="table mb-0">
                  <tr>
                    <td class="text-center"><label class="col-form-label"><b>Tahun</b></label></td>
                    <td>
                      <select class="select2 form-control" id="tahun" name="tahun">
                        <?php
                        $this_year = date("Y");
                        $two_year_before = $this_year - 2;
                        for ($this_year; $this_year >= $two_year_before; $this_year--) {
                          echo "<option value='$this_year'>$this_year</option>";
                        }
                        ?>
                      </select>
                    </td>
                    <td><label class="col-form-label"><b>Section</b></label></td>
                    <td><select class="select2 form-control" id="sctn1" name="sctn1">
                        <option value=''>All</option>
                        <?php
                        foreach ($list_sctn1 as $sctn1) {
                          echo "<option value='" . $sctn1["type1"] . "'>" . $sctn1["name1"] . "</option>";
                        }
                        ?>
                      </select></td>
                  </tr>
                </table>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-4 col-md-6 col-sm-12">
                <div id="chart_1"></div>
              </div>
              <div class="col-lg-4 col-md-6 col-sm-12">
                <div id="chart_2"></div>
              </div>
              <div class="col-lg-4 col-md-6 col-sm-12">
                <div id="chart_3"></div>
              </div>
            </div>
            <hr>
            <p class="ml-4 dashboard-title mb-3">Stock Sparepart</p>
            <div class="row" id="stock_dashboard">
              <?php
              if (!empty($shown_spart)) {
                foreach ($shown_spart as $list) {
                  echo '<div class="col-md-4 col-xl-3">
                          <div class="card ' . $list["color"] . ' order-card">
                            <div class="card-block mb-0 py-3">
                              <h6 class="m-b-20 text-nowrap text-truncate">' . $list["name1"] . '<br>' . $list["part_type"] . '</h6>
                              <h2 class="text-right"><i class="material-icons f-left">inventory_2</i><span>' . $list["stock"] . '</span></h2>
                              <p class="mb-0">Min. Stock<span class="f-right">' . $list["min_stock"] . '</span></p>
                            </div>
                          </div>
                        </div>';
                }
              }
              ?>
            </div>
          </div>
        </main>
        <?php include 'common/t_footer.php'; ?>
      </div>
    </div>
    <input type="hidden" id="usrid" value="<?php echo $_SESSION[LOGIN_SESSION]; ?>">
    <?php include 'common/t_js.php'; ?>
    <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
    <script src="vendors/apexchart/apexcharts.min.js" type="text/javascript"></script>
    <script>
                    var chart1_options = {
                      title: {
                        text: 'Activity Category',
                        align: 'center',
                      },
                      series: [],
                      labels: [],
                      chart: {
                        width: 400,
                        height: 350,
                        type: 'pie',
                      },
                      dataLabels: {
                        formatter: function (val, opts) {
                          const name = opts.w.config.series[opts.seriesIndex].toString()
                          return [name, val.toFixed(1) + '%']
                        }
                      },
                      plotOptions: {
                        pie: {
                          dataLabels: {
                            offset: -10
                          },
                          offsetY: 20
                        }
                      },
                      responsive: [{
                          breakpoint: 480,
                          options: {
                            chart: {
                              width: 200
                            },
                            legend: {
                              position: 'bottom'
                            }
                          }
                        }],
                      legend: {
                        position: 'bottom',
                        fontSize: '12px'
                      }
                    };
                    var chart1 = new ApexCharts(document.querySelector("#chart_1"), chart1_options);
                    chart1.render();
                    var chart2_options = {
                      title: {
                        text: 'Breakdown Time',
                        align: 'center',
                      },
                      series: [0, 0],
                      labels: ["Tidak Line Stop", "Line Stop"],
                      colors: ['#008FFB', '#FF4560'],
                      chart: {
                        width: 400,
                        height: 350,
                        type: 'pie',
                      },
                      dataLabels: {
                        formatter: function (val, opts) {
                          const name = opts.w.config.series[opts.seriesIndex].toString()
                          return [name, val.toFixed(1) + '%']
                        }
                      },
                      plotOptions: {
                        pie: {
                          dataLabels: {
                            offset: -10
                          },
                          offsetY: 20
                        }
                      },
                      responsive: [{
                          breakpoint: 480,
                          options: {
                            chart: {
                              width: 200
                            },
                            legend: {
                              position: 'bottom'
                            }
                          }
                        }],
                      legend: {
                        position: 'bottom',
                        fontSize: '12px'
                      }
                    };
                    var chart2 = new ApexCharts(document.querySelector("#chart_2"), chart2_options);
                    chart2.render();
                    var chart3_options = {
                      series: [{
                          name: 'Machine Body',
                          type: 'column',
                          data: []
                        }, {
                          name: 'Machine Electric',
                          type: 'column',
                          data: []
                        }, {
                          name: 'All',
                          type: 'line',
                          data: []
                        }],
                      chart: {
                        height: 340,
                        type: 'bar',
                        stacked: true
                      },
                      plotOptions: {
                        bar: {
                          horizontal: false
                        }
                      },
                      colors: ['#F86624', '#008FFB', '#27354A'],
                      stroke: {
                        width: [0, 0, 4]
                      },
                      title: {
                        text: 'Stop Line Production'
                      },
                      dataLabels: {
                        enabled: true,
                        style: {
                          colors: ['#000000']
                        }
                      },
                      xaxis: {
                        type: 'text'
                      },
                      yaxis: [{
                          title: {
                            text: 'Minutes',
                          },
                        }]
                    }
                    ;
                    var chart3 = new ApexCharts(document.querySelector("#chart_3"), chart3_options);
                    chart3.render();
                    $(document).ready(function () {
                      updateDashboard();
                      setInterval(updateDashboard, 5000);
                    });
                    function updateDashboard() {
                      $.getJSON(
                              "?action=api_dashboard",
                              {device_id: '<?= $_SERVER["REMOTE_ADDR"] ?>', tahun: $("#tahun").val(), sctn1: $("#sctn1").val()},
                              function (data) {
                                var append_data = "";
                                if (data.shown_spart) {
                                  $.each(data.shown_spart, function (index, value) {
                                    append_data += '<div class="col-md-4 col-xl-3">'
                                            + '<div class="card ' + value.color + ' order-card">'
                                            + '<div class="card-block mb-0 py-3">'
                                            + '<h6 class="m-b-20">' + value.name1 + '<br>' + value.part_type + '</h6>'
                                            + '<h2 class="text-right text-nowrap text-truncate"><i class="material-icons f-left">inventory_2</i><span>' + value.stock + '</span></h2>'
                                            + '<p class="mb-0">Minimum Stock<span class="f-right">' + value.min_stock + '</span></p>'
                                            + '</div>'
                                            + '</div>'
                                            + '</div>';
                                  });
                                }
                                $("#stock_dashboard").html(append_data);
                                var data_chart1 = data.data_chart1;
                                var chart1_series = [];
                                var chart1_labels = [];
                                if (data_chart1.length > 0) {
                                  $.each(data_chart1, function (index, value) {
                                    chart1_series.push(value.cnt);
                                    chart1_labels.push(value.name1);
                                  });
                                }
                                chart1.updateOptions({
                                  series: chart1_series,
                                  labels: chart1_labels
                                });

                                var data_chart2 = data.data_chart2;
                                var chart2_series = [];
                                var chart2_labels = [];
                                if (data_chart2.length > 0) {
                                  $.each(data_chart2, function (index, value) {
                                    chart2_series.push(value.series);
                                    chart2_labels.push(value.labels);
                                  });
                                }
                                chart2.updateOptions({
                                  series: chart2_series,
                                  labels: chart2_labels
                                });

//                                var data_chart3 = data.data_chart3;
//                                var chart_3_menit = [];
//                                var chart_3_freq = [];
//                                var chart_3_labels = [];
//                                if (data_chart3.length > 0) {
//                                  $.each(data_chart3, function (index, value) {
//                                    chart_3_menit.push(value.menit);
//                                    chart_3_freq.push(value.freq);
//                                    chart_3_labels.push(value.name1);
//                                  });
//                                }
                                var data_chart4 = data.data_chart4;
                                chart3.updateOptions({
                                  series: [{
                                      name: 'Machine Body',
                                      type: 'column',
                                      data: data_chart4.MBD
                                    }, {
                                      name: 'Machine Electric',
                                      type: 'column',
                                      data: data_chart4.ELE
                                    }, {
                                      name: 'Total',
                                      type: 'line',
                                      data: data_chart4.TOT
                                    }]
                                });
                              });
                    }

                    var div = document.querySelector('#title');
                    var logo = document.querySelector('#logo');
                    var closefs = document.querySelector('#close-fs');
                    div.style.display = 'none';
                    logo.style.display = 'none';
                    closefs.style.display = 'none';
                    var elem = document.getElementById("fs");
                    $("#fs-btn").click(function () {
                      fullscreen();
                      var div = document.querySelector('#title');
                      var logo = document.querySelector('#logo');
                      var closefs = document.querySelector('#close-fs');
                      div.style.display = '';
                      logo.style.display = '';
                      closefs.style.display = '';
                    });
                    function fullscreen() {
                      /*document.body.style.zoom = '77%';*/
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

                    function closeFullscreen() {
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

                    $(document).bind('webkitfullscreenchange mozfullscreenchange fullscreenchange', function (e) {
                      var state = document.fullScreen || document.mozFullScreen || document.webkitIsFullScreen;
                      var event = state ? 'FullscreenOn' : 'FullscreenOff';
                      // Now do something interesting
                      if (event == "FullscreenOff") {
                        document.body.style.zoom = '100%';
                        var div = document.querySelector('#title');
                        var logo = document.querySelector('#logo');
                        var closefs = document.querySelector('#close-fs');
                        div.style.display = 'none';
                        logo.style.display = 'none';
                        closefs.style.display = 'none';
                        closeFullscreen();
                      }

                    });
    </script>
  </body>

</html>