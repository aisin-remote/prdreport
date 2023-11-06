<!DOCTYPE html>
<html lang="en">
  <?php include "common/t_css.php"; ?>

  <body>
    <style>
      .toast-100 {
        max-width: 100% !important;
        width: 100% !important;
      }
      tr:nth-child(even) {
        color : #19A7CE;
      }
      tr:nth-child(odd) {
        color : #002E94;
      }
      .h1 {
        font-size: 3.5rem !important;
      }
    </style>
    <?php include "common/t_nav_top_dashboard.php"; ?>
    <main>
      <div class="container-fluid mt-2">
        <!-- <ol class="breadcrumb mb-2">
          <li class="breadcrumb-item">
        <?php echo $template["group"]; ?>
          </li>
          <li class="breadcrumb-item active">
        <?php echo $template["menu"]; ?>
          </li>
        </ol> -->
        <div style="position: absolute; top: 20px; left: 0;" class="container-fluid">
          <div id="toast_container" class="position-relative w-100 bg-dark" style="z-index:9999;">
            <?php
            if (!empty($data_andon_status)) {
              foreach ($data_andon_status as $row) {
                ?>
                <div class="alert text-center <?= $row["bgcolor"] . ' ' . $row["text_color"] ?>" role="alert"
                     id="<?= $row["line_id"] . "_" . $row["mach_id"] . "_" . $row["andon_id"] ?>" style="display: none;">
                  <h1 class="display-3 w-100">
                    <?= $row["mach_id"] ?>
                    <?= $row["desc"] ?> <span class="align-content-end"
                          id="<?= $row["line_id"] . "_" . $row["mach_id"] . "_" . $row["andon_id"] ?>_timer">00:00</span>
                  </h1>
                </div>
                <?php
              }
            }
            ?>
          </div>
        </div>

        <div class="card mb-2">
          <div class="card-body pb-0">
            <div class="container-fluid text-center">
              <div class="row">
                <div class="col text-left pl-0">
                  <h2 style="color: #002E94">Cycle Time</h2>
                  <h1 style="color: #19A7CE" id="cctime">
                    <?= $cctime ?>
                  </h1>
                </div>
                <div class="col">
                  <h1 style="color: #002E94">LINE EFFICIENCY</h1>
                  <span class="font-weight-bold" style="font-size: 96px; color: #19A7CE">
                    <?= $line_name ?>
                  </span>
                </div>
                <div class="col text-right pr-0">
                  <h3 id="date" style="color: #002E94"></h3>
                  <h3 id="time" style="color: #002E94"></h3>
                </div>
              </div>
              <div id='chart_line' style="overflow:hidden"></div>
            </div>
          </div>
        </div>
        <!-- <div class="card mb-3">
          <div class="card-body"> -->
        <marquee class="text-center h2" style="width: 100%;font-size:50px">MODEL : <span
            id="material_name">
              <?= $material_name ?>
          </span></marquee>
        <div class="container-fluid p-0">
          <div class="table-responsive">
            <table class="table table-bordered tbl-content">
              <tbody>
                <!-- <tr> -->
                <!-- </tr> -->
                <tr>
                  <td class="text-center h1" style="width: 50%;">TARGET QTY</td>
                  <td class="text-right align-middle h1 border-right-0" id="pln_qty"
                      style="width: 15%;">
                        <?= $pln_qty ?>
                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                  </td>
                  <td class="text-right align-middle h1 border-right-0" style="width: 15%;">

                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                  </td>
                </tr>
                <tr>
                  <td class="text-center h1" style="width: 50%;">ACTUAL QTY</td>
                  <td class="text-right align-middle h1 border-right-0" id="prd_qty"
                      style="width: 15%;">
                        <?= $prd_qty ?>
                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                  </td>
                  <td class="text-right align-middle h1 border-right-0" style="width: 15%;">

                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                  </td>
                </tr>
                <tr>
                  <td class="text-center h1" style="width: 50%;">BALANCE</td>
                  <td class="text-right align-middle h1 border-right-0" id="balance"
                      style="width: 15%;">
                        <?= $balance ?>
                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                  </td>
                  <td class="text-right align-middle h1 border-right-0" style="width: 15%;">

                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                  </td>
                </tr>
                <tr>
                  <td class="text-center h1" style="width: 50%;">ACHIEVE (%)</td>
                  <td class="text-right align-middle h1 border-right-0" id="achieve"
                      style="width: 15%;">
                        <?= $achieve ?>
                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                    %
                  </td>
                  <td class="text-right align-middle h1 border-right-0" style="width: 15%;">

                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                  </td>
                </tr>
                <tr>
                  <td class="text-center h1 text-nowrap" style="width: 50%;">LOSS TIME (PART)</td>
                  <td class="text-right align-middle h1 border-right-0 " id="stopdies"
                      style="width: 15%;">
                        <?= $stop_dies ?>
                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                    s
                  </td>
                  <td class="text-right align-middle h1 border-right-0" id="stopdies_pc" style="width: 15%;">
                    <?= $stop_dies_pc ?>
                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                    %
                  </td>
                </tr>
                <tr>
                  <td class="text-center h1 text-nowrap" style="width: 50%;">LOSS TIME (M/C)</td>
                  <td class="text-right align-middle h1 border-right-0" id="stopmesin"
                      style="width: 15%;">
                        <?= $stop_mesin ?>
                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                    s
                  </td>
                  <td class="text-right align-middle h1 border-right-0" id="stopmesin_pc" style="width: 15%;">
                    <?= $stop_mesin_pc ?>
                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                    %
                  </td>
                </tr>
                <tr>
                  <td class="text-center h1 text-nowrap" style="width: 50%;">LOSS TIME (QA)</td>
                  <td class="text-right align-middle h1 border-right-0" id="stopqas"
                      style="width: 15%;">
                        <?= $stop_qas ?>
                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                    s
                  </td>
                  <td class="text-right align-middle h1 border-right-0" id="stopqas_pc" style="width: 15%;">
                    <?= $stop_qas_pc ?>
                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                    %
                  </td>
                </tr>
                <tr>
                  <td class="text-center h1 text-nowrap" style="width: 50%;">LOSS TIME (TOOL)</td>
                  <td class="text-right align-middle h1 border-right-0" id="stoptool"
                      style="width: 15%;">
                        <?= $stop_tool ?>
                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                    s
                  </td>
                  <td class="text-right align-middle h1 border-right-0" id="stoptool_pc" style="width: 15%;">
                    <?= $stop_tool_pc ?>
                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                    %
                  </td>
                </tr>
                <tr>
                  <td class="text-center h1 text-nowrap" style="width: 50%;">DANDORI</td>
                  <td class="text-right h1 border-right-0"><span id="dandori"
                                                                 style="width: 15%;">
                                                                   <?= $dandori ?>
                    </span></td>
                  <td class="text-left h1 border-left-0"><span style="width: 10%;">
                      s
                    </span></td>
                  <td class="text-right align-middle h1 border-right-0" id="dandori_pc" style="width: 15%;">
                    <?= $dandori_pc ?>
                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                    %
                  </td>
                </tr>
                <tr>
                  <td class="text-center h1" style="width: 50%;">NG</td>
                  <td class="text-right h1 border-right-0">
                    <span id="ng_qty" style="width: 15%;">
                      <?= $ng_qty ?>
                    </span>
                  </td>
                  <td class="text-left h1 border-left-0">
                    <span style="width: 10%;">
                      pcs
                    </span></td>
                  <td class="text-right align-middle h1 border-right-0" style="width: 15%;">
                    <span id="data_ril" style="width: 15%;">
                      <?= $ril ?>
                    </span>
                  </td>
                  <td class="text-left align-middle h1 border-left-0" style="width: 10%;">
                    <span style="width: 10%;">
                      %
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <input type="hidden" id="line_id" value="<?= $_GET["line_id"] ?>">
    </main>

    <?php include 'common/t_js.php'; ?>
    <script>
      $(document).ready(function () {
        setInterval(updateDashboard, 1000);
        // setInterval(dateTime, 1000);
      });
      // Detect fullscreen support
      /*var fullscreenEnabled = document.fullscreenEnabled || document.webkitFullscreenEnabled || document.mozFullScreenEnabled || document.msFullscreenEnabled;

       // Request fullscreen
       function requestFullscreen(element) {
       if (element.requestFullscreen) {
       element.requestFullscreen();
       } else if (element.webkitRequestFullscreen) {
       element.webkitRequestFullscreen();
       } else if (element.mozRequestFullScreen) {
       element.mozRequestFullScreen();
       } else if (element.msRequestFullscreen) {
       element.msRequestFullscreen();
       }
       }

       // Exit fullscreen
       function exitFullscreen() {
       if (document.exitFullscreen) {
       document.exitFullscreen();
       } else if (document.webkitExitFullscreen) {
       document.webkitExitFullscreen();
       } else if (document.mozCancelFullScreen) {
       document.mozCancelFullScreen();
       } else if (document.msExitFullscreen) {
       document.msExitFullscreen();
       }
       }

       // Toggle fullscreen mode
       function toggleFullscreen() {
       if (document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement) {
       exitFullscreen();
       } else {
       requestFullscreen(document.documentElement);
       }
       }

       // Check if fullscreen mode is already active
       if (!document.fullscreenElement && !document.webkitFullscreenElement && !document.mozFullScreenElement && !document.msFullscreenElement) {
       toggleFullscreen();
       }
       */

      var options = {
        series: [<?= $eff ?>],
        chart: {
          type: 'radialBar',
          offsetY: -100,
          offsetX: -30,
          width: '150%',
          sparkline: {
            enabled: true
          }
        },
        plotOptions: {
          radialBar: {
            startAngle: -90,
            endAngle: 90,
            offsetX: -210,
            track: {
              background: '#e7e7e7',
              strokeWidth: '100%',
              margin: 0, // margin is in pixels
              dropShadow: {
                enabled: true,
                top: 2,
                left: 0,
                color: '#999',
                opacity: 1,
                blur: 2
              }
            },
            dataLabels: {
              name: {
                show: false,
              },
              value: {
                offsetY: -2,
                fontSize: '9em',
                fontWeight: 'bold'
              }
            }
          }
        },
        grid: {
          padding: {
            top: -10
          },
          margin: 0
        },
        fill: {
          colors: [function ( { value, seriesIndex, w }) {
              if (value < 30) {
                return '#E21818'
              } else if (value >= 30 && value < 70) {
                return '#F7C04A'
              } else {
                return '#03C988'
            }
            }]
        },
        labels: ['Production Efficiency'],
      };
      var chart_line = new ApexCharts(document.querySelector('#chart_line'), options);
      chart_line.render();

      function updateDashboard() {
        $.getJSON(
          "?action=api_dashboard_adn_single",
          {line_id: $("#line_id").val()},
          function (data) {
            $("#date").html(data.date);
            $("#time").html(data.time);
            /*update series per line*/
            chart_line.updateSeries([data.eff]);
            $(".line_name").html(data.line_name);
            $("#material_name").html(data.material_name);
            $("#pln_qty").html(data.pln_qty);
            $("#prd_qty").html(data.prd_qty);
            $("#balance").html(data.balance);
            $("#cctime").html(data.cctime);
            $("#stopdies").html(data.stop_dies ? data.stop_dies : 0);
            $("#stopdies_pc").html(data.stop_dies_pc ? data.stop_dies_pc : 0);
            $("#stopmesin").html(data.stop_mesin ? data.stop_mesin : 0);
            $("#stopmesin_pc").html(data.stop_mesin_pc ? data.stop_mesin_pc : 0);
            $("#stopqas").html(data.stop_qas ? data.stop_qas : 0);
            $("#stopqas_pc").html(data.stop_qas_pc ? data.stop_qas_pc : 0);
            $("#dandori").html(data.dandori ? data.dandori : 0);
            $("#dandori_pc").html(data.dandori_pc ? data.dandori_pc : 0);
            $("#achieve").html(data.achieve);
            $("#data_eff").html(data.eff);
            $("#ng_qty").html(data.ng_qty);
            $("#data_ril").html(data.ril);
            $("#data_rol").html(data.rol);
            $("#stoptool").html(data.stop_tool ? data.stop_tool : 0);
            $("#stoptool_pc").html(data.stop_tool_pc ? data.stop_tool_pc : 0);
          }
        );
        updateAndonStatus();
      }

      function dateTime() {
        const now = new Date();
        const date = now.toLocaleDateString('en-GB', {
          weekday: 'long',
          day: 'numeric',
          month: 'numeric',
          year: 'numeric',
        }).replace(/\//g, '-');
        const time = now.toLocaleTimeString('id-ID', {
          hour: 'numeric',
          minute: 'numeric',
          timeZoneName: 'short'
        });

        $("#date").html(date);
        $("#time").html(time);

      }

      function updateAndonStatus() {
        var className = document.getElementsByClassName('alert');
        var classnameCount = className.length;
        var toast_id = new Array();
        for (var j = 0; j < classnameCount; j++) {
          toast_id.push(className[j].id);
        }

        var line_id = $("#line_id").val();
        if (line_id.length > 0) {
          $.getJSON("?action=api_get_andon_status", {line_id: line_id}, function (result) {
            if (result.status == true) {
              //show alert
              //$('.toast').toast('hide');
              var data = result.data;
              $.each(toast_id, function (row, value) {
                var toast_show = false;
                $.each(data, function (row, value2) {
                  toast_id_single = value2.line_id + "_" + value2.mach_id + "_" + value2.andon_id;
                  $("#" + value2.line_id + "_" + value2.mach_id + "_" + value2.andon_id + "_timer").html(value2.diff);
                  if (toast_id_single == value) {
                    toast_show = true;
                    return false;
                  }
                });
                if (toast_show === true) {
                  $("#" + value).show();
                } else {
                  $("#" + value).hide();
                }
              });

            } else {
              $('.alert').hide();
            }
          });
        }
      }
    </script>
  </body>

</html>