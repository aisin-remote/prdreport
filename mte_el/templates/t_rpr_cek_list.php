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
    <link href="vendors/ega/css/esign.css" rel="stylesheet" type="text/css"/>
  </head>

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
                    <div class="table-responsive">
                      <table class="table table-sm" id="data-table-x">
                        <thead class="bg-light text-uppercase">
                          <tr>
                            <th class='text-nowrap'>ID</th>
                            <th class='text-nowrap'>Kriteria</th>
                            <th class='text-nowrap'>Section</th>
                            <th class='text-nowrap'>Line Code</th>
                            <th class='text-nowrap'>Waktu Terjadinya Kerusakan</th>
                            <th class='text-nowrap'>Waktu Request Repair</th>
                            <th class='text-nowrap'>Sign Approve MTE</th>
                            <th class='text-nowrap'>Foto Approve MTE</th>
                            <th class='text-nowrap'>Sign PRD</th>
                            <th class='text-nowrap'>Foto PRD</th>
                            <th class='text-nowrap'>Sign QA</th>
                            <th class='text-nowrap'>Foto QA</th>
                            <th class='text-nowrap'>Sign MTE</th>
                            <th class='text-nowrap'>Foto MTE</th>
                            <th class='text-nowrap'>Status</th>
                            <!--<th class='text-nowrap text-center'>Check Sign</th>-->
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          if (!empty($data["list"])) {
                            foreach ($data["list"] as $list) {
                              if (!empty($list["act_id"])) {
                                $btn_cek = "<button type='button' class='btn btn-xs btn-success' onclick='openModalCek(\"" . $list["req_id"] . "\")'><i class='material-icons'>check</i></button>";
                                $sign_prd = (!empty($list["cek_prd_ttd"])) ? "<a class='view_img btn btn-outline-primary btn-xs text-nowrap' href='" . $list["cek_prd_ttd"] . "'>View Sign</a>" : "";
                                $sign_qas = (!empty($list["cek_qas_ttd"])) ? "<a class='view_img btn btn-outline-primary btn-xs text-nowrap' href='" . $list["cek_qas_ttd"] . "'>View Sign</a>" : "";
                                $sign_mte = (!empty($list["cek_mte_ttd"])) ? "<a class='view_img btn btn-outline-primary btn-xs text-nowrap' href='" . $list["cek_mte_ttd"] . "'>View Sign</a>" : "";
                                $img_prd = (!empty($list["cek_prd_img"])) ? "<a class='view_img btn btn-outline-primary btn-xs text-nowrap' href='" . $list["cek_prd_img"] . "'>View Foto</a>" : "";
                                $img_qas = (!empty($list["cek_qas_img"])) ? "<a class='view_img btn btn-outline-primary btn-xs text-nowrap' href='" . $list["cek_qas_img"] . "'>View Foto</a>" : "";
                                $img_mte = (!empty($list["cek_mte_img"])) ? "<a class='view_img btn btn-outline-primary btn-xs text-nowrap' href='" . $list["cek_mte_img"] . "'>View Foto</a>" : "";
                                $sign_apr_mte = (!empty($list["emp_jp_ttd"])) ? "<a class='view_img btn btn-outline-primary btn-xs text-nowrap' href='" . $list["emp_jp_ttd"] . "'>View Sign</a>" : "";
                                $img_apr_mte = (!empty($list["emp_jp_img"])) ? "<a class='view_img btn btn-outline-primary btn-xs text-nowrap' href='" . $list["emp_jp_img"] . "'>View Foto</a>" : "";

                                echo "<tr>"
                                . "<td class='text-nowrap'><a href='?action=$action&id=" . $list["req_id"] . "'><u>" . $list["req_id"] . "</u></a></td>"
                                . "<td class='text-nowrap'><a href='?action=$action&id=" . $list["req_id"] . "'><u>" . $list["type1_tx"] . "</u></a></td>"
                                . "<td class='text-nowrap'><a href='?action=$action&id=" . $list["req_id"] . "'><u>" . $list["sctn1_tx"] . "</u></a></td>"
                                . "<td class='text-nowrap'><a href='?action=$action&id=" . $list["req_id"] . "'><u>" . $list["line_code"] . "</u></a></td>"
                                . "<td class='text-nowrap'><a href='?action=$action&id=" . $list["req_id"] . "'><u>" . $list["prob_dt"] . "</u></a></td>"
                                . "<td class='text-nowrap'><a href='?action=$action&id=" . $list["req_id"] . "'><u>" . $list["req_dt"] . "</u></a></td>"
                                . "<td class='text-nowrap text-center'>" . $sign_apr_mte . "</td>"
                                . "<td class='text-nowrap text-center'>" . $img_apr_mte . "</td>"
                                . "<td class='text-nowrap text-center'>" . $sign_prd . "</td>"
                                . "<td class='text-nowrap text-center'>" . $img_prd . "</td>"
                                . "<td class='text-nowrap text-center'>" . $sign_qas . "</td>"
                                . "<td class='text-nowrap text-center'>" . $img_qas . "</td>"
                                . "<td class='text-nowrap text-center'>" . $sign_mte . "</td>"
                                . "<td class='text-nowrap text-center'>" . $img_mte . "</td>"
                                . "<td class='text-nowrap'>" . $list["stats_tx"] . "</td>"
                                //. "<td class='text-nowrap text-center'>" . $btn_cek . "</td>"
                                . "</tr>";
                              }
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
            <div class="row">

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
          <form id="form_filter" method="get" action="#">
            <input type="hidden" name="action" value="<?= $action ?>">
            <div class="modal-header">
              <h5 class="modal-title" id="modal_filter_label"><span class="material-icons">filter_alt</span> Filter</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="row my-2">
                <div class="col-3"><label class="col-form-label">Start Date</label></div>
                <div class="col-4"><input type="text" name="date_from" class="form-control datepicker"
                                          value="<?php echo $date_from; ?>"></div>
                <label class="col-form-label px-3 col-1">to</label>
                <div class="col-4"><input type="text" name="date_to" class="form-control datepicker"
                                          value="<?php echo $date_to; ?>"></div>
              </div>
              <div class="form-group row">
                <label for="type1" class="col-sm-3 col-form-label">Kriteria</label>
                <div class="col-sm-9">
                  <select name="type1" class="form-control modal_select2" data-live-search="true">
                    <option value="">All Kriteria</option>
                    <?php
                    if (!empty($list_type1)) {
                      foreach ($list_type1 as $row) {
                        if ($row["type1"] == $type1) {
                          echo '<option value=' . $row["type1"] . ' selected>' . $row["name1"] . '</option>';
                        } else {
                          echo '<option value=' . $row["type1"] . '>' . $row["name1"] . '</option>';
                        }
                        ?>
                        <?php
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>

              <div class="form-group row">
                <label for="sctn1" class="col-sm-3 col-form-label">Section</label>
                <div class="col-sm-9">
                  <select name="sctn1" class="form-control modal_select2" data-live-search="true">
                    <option value="">All Section</option>
                    <?php
                    if (!empty($list_sctn1)) {
                      foreach ($list_sctn1 as $row) {
                        if ($row["type1"] == $sctn1) {
                          echo '<option value=' . $row["type1"] . ' selected>' . $row["name1"] . '</option>';
                        } else {
                          echo '<option value=' . $row["type1"] . '>' . $row["name1"] . '</option>';
                        }
                        ?>
                        <?php
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>

              <div class="form-group row">
                <label for="cek" class="col-sm-3 col-form-label">Approval</label>
                <div class="col-sm-9">
                  <select name="cek" class="form-control modal_select2" data-live-search="true">
                    <option value="">All</option>
                    <option value="Y" <?= ($cek == "Y") ? "selected" : "" ?>>Yes</option>
                    <option value="N" <?= ($cek == "N") ? "selected" : "" ?>>No</option>
                  </select>
                </div>
              </div>

              <div class="form-group row">
                <label for="stats" class="col-sm-3 col-form-label">Status</label>
                <div class="col-sm-9">
                  <select name="stats" class="form-control modal_select2" data-live-search="true">
                    <option value="">All Status</option>
                    <?php
                    if (!empty($list_stats)) {
                      foreach ($list_stats as $row) {
                        if ($row["stats"] == $stats) {
                          echo '<option value=' . $row["stats"] . ' selected>' . $row["name1"] . '</option>';
                        } else {
                          echo '<option value=' . $row["stats"] . '>' . $row["name1"] . '</option>';
                        }
                        ?>
                        <?php
                      }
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
    <div class="modal fade" id="modal_cek" tabindex="-1" data-backdrop="static" data-keyboard="false"
         aria-labelledby="modal_spartLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <form id="form_cek" method="post" action="?action=<?= $action ?>&cek_ttd=true" enctype="multipart/form-data">
            <input type="hidden" name="id" id="id" value="">
            <input type="hidden" name="save_ttd" id="save_ttd" value="true">
            <input type="hidden" id="sig-dataUrl" name="cek_ttd">
            <div class="modal-header">
              <h5 class="modal-title" id="modal_spartLabel">Please Check Before Sign</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label for="cek_name">Nama</label>
                <input class="form-control" type="text" id="cek_name" name="cek_name" required="required">
              </div>
              <div class="form-group">
                <label for="sig-canvas">Sign Here</label><br>
                <canvas id="sig-canvas" >
                  Browser Not Supported
                </canvas>
              </div>
              <div class="form-group">
                <label for="cek_img">Foto</label>
                <input type="file" class="form-control-file" id="cek_img" name="cek_img" accept=".png,.jpg,.jpeg">
              </div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <button type="button" class="btn btn-secondary" onclick="clearCanvas()">Clear</button>
              <button type="button" class="btn btn-primary" onclick="submitTTD()">Submit</button>
            </div>
          </form>
        </div>
      </div>
      <canvas id='blank' style='display:none'></canvas>
    </div>

    <?php include 'common/t_js.php'; ?>
    <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
    <script src="vendors/ega/js/esign.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
    <script>
                $(document).ready(function () {

                  $("#data-table-x").DataTable({
                    stateSave: true,
                    order: [
                      [0, 'desc']
                    ],
                    dom: "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-2'l><'col-sm-12 col-md-4'f>>" +
                            "<'row'<'col-sm-12'tr>>" +
                            "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                    buttons: [{
                        extend: 'excel',
                        title: "master_menu",
                        className: 'btn btn-success btn-sm',
                        text: '<i class="material-icons">download</i>Download Excel',
                        exportOptions: {
                          columns: [0, 1, 2]
                        }
                      },
                      // {
                      //   className: 'btn btn-primary btn-sm',
                      //   text: '<i class="material-icons">add</i> New',
                      //   action: function () {
                      //     window.location.href = '?action=<?php echo $action ?>& id=0';
                      //   }
                      // },
                      {
                        className: 'btn btn-pale-green-outlined btn-sm',
                        text: '<i class="material-icons">filter_alt</i> Filter',
                        action: function () {
                          $('#modal_filter').modal("show");
                        }
                      }
                    ]
                  });

                  if ($('.view_img').length > 0) {
                    $('.view_img').EZView();
                  }

                  $(".datepicker").flatpickr({
                    altInput: true,
                    altFormat: "d-m-Y",
                    dateFormat: "Ymd"
                  });

                  $('.modal_select2').select2({
                    dropdownParent: $('#modal_filter'),
                    theme: 'bootstrap4',
                    width: '100%'
                  });
                });

                $("#form_filter, #form_cek").on("submit", function () {
                  $(":submit").attr("disabled", "disabled");
                  $(":submit").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
                });

                $("input, select").change(function () {
                  $(":submit").removeAttr("disabled");
                });

                var canvas = document.getElementById("sig-canvas");
                var sigText = document.getElementById("sig-dataUrl");

                function openModalCek(id) {
                  $("#id").val(id);
                  $('#modal_cek').modal("show");
                }

                function submitTTD() {
                  processCanvas();
                  console.log(document.getElementById('blank').toDataURL());
                  if (canvas.toDataURL() == document.getElementById('blank').toDataURL()) {
                    alert("Sign Required");
                    canvas.focus();
                  } else {
                    $("#form_cek").submit();
                  }
                }



                function processCanvas() {
                  var dataUrl = canvas.toDataURL();
                  sigText.value = dataUrl;
                }

                function clearCanvas() {
                  canvas.width = canvas.width;
                  sigText.value = "";
                }

    </script>
  </body>

</html>