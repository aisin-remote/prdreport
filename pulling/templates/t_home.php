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
                <div class="container-fluid">
                  <div class="d-flex justify-content-end pt-0 mb-2" id="tab-button">
                    <div class="pt-1"><h5 id="tgl_jam" class="display-5 mx-3 text-primary mb-0"><?= date("d-m-Y H:i"); ?></h5></div>
                    <a href="?action=home" class="btn btn-sm btn-primary mr-2">Pershift</a>
                    <a href="?action=home_realtime" class="btn btn-sm btn-primary">Realtime</a>
                    <div class="custom-control custom-switch ml-5 pt-1">
                      <input type="checkbox" class="custom-control-input" id="show_abn">
                      <label class="custom-control-label" for="show_abn">Show Abnormality</label>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-12 d-none container-fluid" id="btn-exit-fullscreen">
                      <div class="row">
                        <div class="col-3">
                          <a id="logo" class="navbar-brand mb-3" href="pulling"><img src="media/images/logo.svg" height="30"
                                                                                     alt="logo" /></a>
                        </div>
                        <div class="col-6">
                          <div id="title" class="text-ega-blue text-center">
                            <h4 class='mb-3' style="font-weight: 700; ">DELIVERY CONTROL BOARD</h4>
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
                    <div class="col-12">
                      <form method="get" action="#">
                        <table class="table table-sm border-bottom py-1 ">
                          <tr>
                            <td><label class="col-form-label">Tanggal</label></td>
                            <td><input type="date" class="form-control form-control-sm" name="tanggal" id="tanggal"
                                       value="<?= $tanggal ?>"></td>
                            <td><label class="col-form-label">Shift</label></td>
                            <td><select class="custom-select custom-select-sm" name="shift" id="shift">
                                <?php
                                foreach ($data_shift as $row) {
                                  $selected = "";
                                  if ($row["code"] == $shift) {
                                    $selected = "selected";
                                  }
                                  echo "<option value='" . $row["code"] . "' $selected>" . $row["name"] . "</option>";
                                }
                                ?>
                              </select></td>
                            <td><button class="btn btn-block btn-primary btn-sm" type="button"
                                        onclick="updateDashboard()">Refresh Data</button></td>
                          </tr>
                        </table>
                      </form>
                    </div>
                    <div class="col-12">
                      <div id="chart"></div>
                    </div>
                    <?php include 'common/t_home_legend.php'; ?>

                  </div>

                </div>
              </div>
            </div>
          </div>
        </main>
        <?php include 'common/t_footer.php'; ?>
      </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="abnormalModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="abnormalModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
          <div class="modal-header bg-danger text-white">
            <h5 class="modal-title" id="abnormalModalLabel">Abnormality Found!</h5>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-3">
                <img src="media/images/alert.gif" class="img-fluid" alt=""/>
              </div>
              <div class="col-9">
                <div class="container-fluid">
                  <div class="table-responsive">
                    <table>
                      <tr><td>Loading List</td></tr>
                      <tr><td><h1 id="ldnum_pop"></h1></td></tr>
                      <tr><td>Cycle</td></tr>
                      <tr><td><h1 id="cycle_pop"></h1></td></tr>
                      <tr><td>Customer</td></tr>
                      <tr><td><h1 id="customer_pop"></h1></td></tr>
                      <tr><td>Status</td></tr>
                      <tr><td><h1 id="status_pop"></h1></td></tr>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <input type="hidden" id="usrid" value="<?php echo $_SESSION[LOGIN_SESSION]; ?>">
    <input type="hidden" id="lead_time" value="<?= $lead_time ?>">
    <?php include 'common/t_js.php'; ?>
    <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
    <script>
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
                                              formatter: function (value, { seriesIndex, dataPointIndex, w }) {
                                                return w.config.series[seriesIndex].name
                                              }
                                            },
                                            xaxis: {
                                              type: 'datetime',
                                              labels: {
                                                datetimeUTC: false
                                              }
                                            },
                                            yaxis: {
                                              labels: {
                                                rotate: 0
                                              }
                                            },
                                            stroke: {
                                              width: 1
                                            },
                                            fill: {
                                              type: 'solid',
                                              opacity: 0.6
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
                                            tooltip: {
                                              enabled: true,
                                              x: {
                                                show: true,
                                                format: 'HH:mm'
                                              },
                                            }
                                          };

                                          var chart = new ApexCharts(document.querySelector("#chart"), options);
                                          chart.render();

                                          var abn_tbl = $("#tbl_abnormal").DataTable();

                                          $(document).ready(function () {

                                            if (window.localStorage.getItem("show_abn") == "1") {
                                              $("#show_abn").prop("checked", true);
                                              $("#tbl_abn_container").removeClass("d-none");
                                            } else {
                                              $("#show_abn").prop("checked", false);
                                              $("#tbl_abn_container").addClass("d-none");
                                            }
                                            updateDashboard();
                                            updateAnnotation();
                                          });

                                          setInterval(function () {
                                            updateDashboard();
                                            updateAnnotation();
                                          }, 10000);

                                          function updateAnnotation() {
                                            var lead_time = parseFloat($("#lead_time").val());
                                            var current_time = new Date().getTime();
                                            var lead_date_time = new Date().getTime() + (lead_time * 60 * 1000);
                                            console.log(current_time + " - " + lead_date_time);
                                            chart.clearAnnotations();
                                            chart.addXaxisAnnotation(
                                                    {
                                                      x: current_time,
                                                      borderColor: '#f05d5d',
                                                      label: {
                                                        style: {
                                                          color: '#f05d5d',
                                                        },
                                                        text: 'Current Time'
                                                      }
                                                    }
                                            );
                                            chart.addXaxisAnnotation(
                                                    {
                                                      x: lead_date_time,
                                                      borderColor: '#000000',
                                                      label: {
                                                        style: {
                                                          color: '#000000',
                                                        },
                                                        text: 'Lead Time'
                                                      }
                                                    }
                                            );
                                          }

                                          function updateDashboard() {
                                            $.getJSON(
                                                    "?action=api_dashboard_pooling",
                                                    {device_id: '<?= $_SERVER["REMOTE_ADDR"] ?>', tanggal: $("#tanggal").val(), shift: $("#shift").val()},
                                                    function (data) {
                                                      //var data_per_jam = data.data_per_jam;
                                                      $("#lead_time").val(data.lead_time);
                                                      /*chart.updateSeries([{
                                                       name : "pulling",
                                                       data: data.data_chart
                                                       }]);*/

                                                      chart.updateOptions({
                                                        series: data.data_chart
                                                      });

                                                      var data_abnormal = data.data_abnormal;
                                                      //var append_data = "";
                                                      abn_tbl.clear();
                                                      $.each(data_abnormal, function (index, value) {
                                                        if (value.sts == "0") {
                                                        } else {
                                                          //append_data += "<tr><td>"+value.ldnum+"</td><td>"+value.status+"</td></tr>";
                                                          abn_tbl.row.add([value.customer, value.recv_area, value.ldnum, value.cycle, value.dtime, value.status]);
                                                        }
                                                      });

                                                      //$("#dt_abnormal").html(append_data);
                                                      abn_tbl.draw();

                                                      var is_abnormal = data.is_abnormal;
                                                      if (is_abnormal == 1) {
                                                        openAbnormalityModal(data.abnormal_popup.ldnum, data.abnormal_popup.cycle, data.abnormal_popup.customer, data.abnormal_popup.status);
                                                      } else {
                                                        closeAbnormalityModal();
                                                      }

                                                      $("#tgl_jam").html(data.server_date);
                                                    });
                                          }

                                          var elem = document.getElementById("fs");

                                          function fullscreen() {
                                            //document.body.style.zoom = '75%';
                                            $("#btn-exit-fullscreen").removeClass("d-none");
                                            $("#tab-button").hide();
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
                                            $("#tab-button").show();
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

                                          $("#show_abn").change(function () {
                                            if ($(this).is(":checked")) {
                                              $("#tbl_abn_container").removeClass("d-none");
                                              window.localStorage.setItem("show_abn", "1");
                                            } else {
                                              $("#tbl_abn_container").addClass("d-none");
                                              window.localStorage.setItem("show_abn", "0");
                                            }
                                          });

                                          function openAbnormalityModal(ldnum, cycle, customer, status) {
                                            $("#ldnum_pop").html(ldnum);
                                            $("#cycle_pop").html(cycle);
                                            $("#customer_pop").html(customer);
                                            $("#status_pop").html(status);
                                            $('#abnormalModal').modal('show');
                                          }

                                          function closeAbnormalityModal() {
                                            $("#ldnum_pop").html("");
                                            $("#cycle_pop").html("");
                                            $("#customer_pop").html("");
                                            $("#status_pop").html("");
                                            $('#abnormalModal').modal('hide');
                                          }
    </script>
  </body>

</html>