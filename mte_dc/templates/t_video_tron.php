<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>

<head>
  <?php include "common/t_css.php"; ?>
  <link href="vendors/font/PressStart.css" rel="stylesheet" type="text/css" />
  <link href="vendors/ega/css/styles.css" rel="stylesheet" type="text/css" />
  <style>
    body {
      font-family: 'Roboto', Arial, sans-serif !important;
      font-size: 98px !important;
      font-weight: 900;
      line-height: 1.3 !important;
    }

    .disp-1 {
      font-family: 'Roboto', Arial, sans-serif !important;
      font-size: 172px !important;
      font-weight: 900;
      line-height: 1.3 !important;
    }

    .font-agak-kecil {
      font-size: 72px !important;
    }

    /* .chart-container {
      height: calc(50vh - 20px);
      margin: 0;
      padding: 0;
      overflow: hidden;
    } */

    canvas {
      max-width: 100%;
      height: 450px;
    }

    .title {
      height: 100vh;
      overflow: hidden;
    }

    .info {
      font-size: 5rem;
    }
  </style>
</head>

<body class="h-100">

  <div id="layoutSidenav">
    <div id="layoutSidenav_content">
      <main class="mt-1 h-100">
        <div class="px-1 bg-white h-100" id="fs">
          <div id="carouselExampleIndicators" class="carousel slide h-100" data-ride="carousel">
            <div class="carousel-inner h-100" id="carousel-inner">
              <div class="carousel-item active h-100" data-interval="<?= $vtron_spd ?>">
                <div class="d-flex justify-content-center align-items-center my-auto h-100">
                  <h1 class='disp-1'>Dies Map</h1>
                </div>
              </div>
              <?php
              //generate lokasi Maintenance
              $mte_zone = [];
              $zone_count = 0;
              foreach ($list_zona as $list) {
                if ($list["zona_type"] == "M") {
                  $mte_zone[$zone_count]["bg"] = $list["bg"];
                  $mte_zone[$zone_count]["zona_id"] = $list["zona_id"];
                  $mte_zone[$zone_count]["desc"] = $list["desc"];
                  $zone_count++;
                }
              }
              $zona_per_carousel = 4;
              $sudah_tampil = 0;
              for ($i = 0; $i < $zone_count; $i++) {
                if ($sudah_tampil == $zona_per_carousel - 1) {
                  $sudah_tampil = 0;
                  //reset carousel
                  //awal carousel baru
                  echo '<div class="col-6"><div class="container-fluid"><div class="row"><div class="col-12 bg-primary text-white text-truncate">' . $mte_zone[$i]["desc"] . '</div><div class="col-12 bg-light data-zona px-0" id="zona_' . $mte_zone[$i]["zona_id"] . '"><div class="border text-center">-</div></div></div></div></div>';
                  echo '</div></div>';
                } else {
                  if ($sudah_tampil == 0) {
                    //awal carousel
                    echo '<div class="carousel-item" data-interval="' . $vtron_spd . '">';
                    echo '<div class="row">';
                    echo '<div class="col-6"><div class="container-fluid"><div class="row"><div class="col-12 bg-primary text-white text-truncate">' . $mte_zone[$i]["desc"] . '</div><div class="col-12 bg-light data-zona px-0" id="zona_' . $mte_zone[$i]["zona_id"] . '"><div class="border text-center">-</div></div></div></div></div>';
                  } else {
                    // isi data
                    echo '<div class="col-6"><div class="container-fluid"><div class="row"><div class="col-12 bg-primary text-white text-truncate">' . $mte_zone[$i]["desc"] . '</div><div class="col-12 bg-light data-zona px-0" id="zona_' . $mte_zone[$i]["zona_id"] . '"><div class="border text-center">-</div></div></div></div></div>';
                  }
                  $sudah_tampil++;
                }

              }
              ?>
              <div class="h-100 carousel-item h-100" data-interval="<?= $vtron_spd ?>">
                <div class="d-flex justify-content-center align-items-center my-auto h-100">
                  <h1 class='disp-1'>Dies Status</h1>
                </div>
              </div>
              <?php
              $jumlah_data = count($data_dies);
              $jumlah_carousel = floor($jumlah_data / 6);
              $sisa_carousel = $jumlah_data % 6;
              if ($sisa_carousel > 0) {
                $jumlah_carousel += 1;
              }
              $x = 0;

              for ($i = 0; $i < $jumlah_carousel; $i++) {
                $y = 0;
                ?>
                <div class="carousel-item" data-interval="<?= $vtron_spd ?>">
                  <div class="row mx-1">
                    <?php
                    while ($x < $jumlah_data) {

                      if ($y == 6) {
                        break;
                      }

                      echo "<div class='col-6 p-1'>
                            <div id='bg_colour_" . $data_dies[$x]["dies_id"] . "' class='container-fluid border text-dark " . $data_dies[$x]["bg_color"] . "' style='background-color: " . $data_dies[$x]["colour"] . ";'>
                              <div class='row'>
                                <div class='col-8 px-1'>
                                  <p class='text-left mb-0'>" . $data_dies[$x]["group_id"] . " " . $data_dies[$x]["model_id"] . "</p>
                                  <p class='text-left mb-0'>" . $data_dies[$x]["dies_no"] . "</p>
                                </div>
                                <div class='col-4 px-1'>
                                  <p class='text-right mb-0'><span class='font-agak-kecil' id='stkrun_" . $data_dies[$x]["dies_id"] . "'>" . $data_dies[$x]["stkrun"] . "</span></p>
                                  <p class='text-right mb-0'><span class='font-agak-kecil' id='stk6k_" . $data_dies[$x]["dies_id"] . "'>" . $data_dies[$x]["stk6k"] . "</span></p>
                                </div>
                              </div>
                            </div>
                          </div>";
                      $x++;
                      $y++;
                    }
                    ?>
                  </div>
                </div>
                <?php
              }
              ?>
              <!-- <div class="h-100 carousel-item h-100" data-interval="<?= $vtron_spd ?>">
                <div class="d-flex justify-content-center align-items-center my-auto h-100">
                  <h1 class='disp-1'>Dies Efficiency</h1>
                </div>
              </div> -->
              <!-- </?php
              $jumlah_data = count($dies_list);
              $jumlah_carousel = floor($jumlah_data / 3);
              $sisa_carousel = $jumlah_data % 3;
              if ($sisa_carousel > 0) {
                $jumlah_carousel += 1;
              }
              $x = 0;

              for ($i = 0; $i < $jumlah_carousel; $i++) {
                $y = 0;
                ?>
                <div class="carousel-item" data-interval="<?= $vtron_spd ?>">
                  <div class="row mx-1" id="element">
                    </?php
                    while ($x < $jumlah_data) {

                      if ($y == 3) {
                        break;
                      }

                      $eff = round(($dies_list[$x]["lstk"] / 2000) * 100);
                      if ($eff > 100) {
                        $dies_list[$x]["lstk"] = 2000;
                      }
                      if ($eff < 30) {
                        $rgb = 'rgba(236,50,35,255)';
                      } else if ($eff > 30 && $eff < 50) {
                        $rgb = 'rgba(255, 89, 33,255)';
                      } else if ($eff > 50 && $eff < 70) {
                        $rgb = 'rgba(246,192,66,255)';
                      } else if ($eff > 70) {
                        $rgb = 'rgba(84, 246, 66,255)';
                      }
                      echo "<div class='col-12'>"
                        . "<div class='row chart-container justify-content-center'>"
                        . "<div class='col-5 p-3'>"
                        . "<h1 class='info'>" . $dies_list[$x]["name1"] . "</h1>"
                        . "<h1 class='info'>" . $eff . "%</h1>"
                        . "</div>"
                        . "<div class='col-7'>"
                        . "<canvas id='myChart" . $x . "' style='height: 0px; width: 0px;'></canvas>"
                        . "</div>"
                        . "</div>"
                        . "</div>";
                      $x++;
                      $y++;
                    }
                    ?>
                  </div>
                </div>
                </?php
              }
              ?> -->

            </div>
          </div>
        </div>
      </main>
    </div>
  </div>
  <input type="hidden" id="usrid" value="<?php echo $_SESSION[LOGIN_SESSION]; ?>">
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
  <script src="vendors/chartjs/dist/chart.umd.js"></script>
  <script src="vendors/chartjs-plugin-datalabels/dist/chartjs-plugin-datalabels.min.js"></script>
  <script>
    setInterval(updateDashboardStatusDies, 5000);
    // setInterval(updateDashboard, 5000);
    $(document).ready(function () {
      // closeFullscreen();
      updateDashboardStatusDies();
      // updateDashboard();
    });

    function updateDashboardStatusDies() {
      $.getJSON("?action=api_dashboard_dm", {}, function (data) {
        var data_dies = data.data_dies;
        $(".data-zona").html("<div class='border text-center'>-</div>");
        $.each(data_dies, function (row, value) {
          $("#bg_colour_" + value.dies_id).removeClass();
          $("#bg_colour_" + value.dies_id).addClass("container-fluid border text-dark");
          if (value.bg_color == "bg-light") {
          } else {
            $("#bg_colour_" + value.dies_id).addClass(value.bg_color);
          }
          $("#stkrun_" + value.dies_id).html(value.stkrun);
          $("#stk6k_" + value.dies_id).html(value.stk6k);

          $("#zona_" + value.zona_id).html("<div class='border text-center' style='background-color:" + value.colour + ";'>" + value.group_id + " " + value.model_id + " " + value.dies_no + "</div>");
        });
      });
    }



    function updateDashboard() {
      $.getJSON("?action=videotron3", {}, function (data) {
        var dies_list = data;

        for (let i = 0; i < dies_list.length; i++) {

          var eff = (dies_list[i]["lstk"] / 2000) * 100;
          if (eff > 100) {
            dies_list[i]["lstk"] = 2000;
          }
          if (eff < 30) {
            var rgb = 'rgba(236,50,35,255)';
          } else if (eff > 30 && eff < 50) {
            var rgb = 'rgba(255, 89, 33,255)';
          } else if (eff > 50 && eff < 70) {
            var rgb = 'rgba(246,192,66,255)';
          } else if (eff > 70) {
            var rgb = 'rgba(84, 246, 66,255)';
          }

          const item = dies_list[i];
          const data = {
            labels: ['Efficiency'],
            datasets: [{
              label: 'Total Stroke',
              data: [item["lstk"]],
              backgroundColor: rgb,
              borderWidth: 1
            },
            {
              label: '2K Stroke',
              data: [2000],
              backgroundColor: 'rgba(77,115,190,255)',
              borderWidth: 1
            }]
          }

          const config = {
            type: 'bar',
            data,
            options: {
              indexAxis: 'y',
              scales: {
                y: {
                  display: false,
                  grid: {
                    drawOnChartArea: false,
                    drawBorder: false,
                    display: false,
                  },
                  stacked: true
                },
                x: {
                  display: false,
                  grid: {
                    drawOnChartArea: false,
                    drawBorder: false,
                    display: false,
                  },
                  beginAtZero: true
                }
              },
              plugins: {
                datalabels: {
                  formatter: (value, context) => context.datasetIndex === 0 ? context.dataset.data[context.dataIndex] : '',
                  color: 'white',
                  font: {
                    size: 64,
                  }
                },
                legend: {
                  display: false,
                  labels: {
                    color: 'rgb(0, 0, 0)',
                    font: {
                      size: 28,
                    }
                  }
                }
              }
            },
          }

          // Assuming 'i' is a variable representing the chart ID suffix
          const chartId = "myChart" + i;
          const existingChart = Chart.getChart(chartId);
          if (existingChart) {
            existingChart.destroy();
            const myChart = new Chart(document.getElementById(chartId), config);
          } else {
            const myChart = new Chart(document.getElementById(chartId), config);
          }
        }
      });
    }
  </script>
</body>

</html>