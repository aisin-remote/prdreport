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
  <link href="vendors/ega/css/esign.css" rel="stylesheet" type="text/css" />
</head>

<body>
  <?php include "common/t_nav_top.php"; ?>
  <div id="layoutSidenav">
    <?php include "common/t_nav_left.php"; ?>
    <div id="layoutSidenav_content">
      <main>
        <div class="container-fluid">
          <ol class="breadcrumb mb-2 mt-4">
            <li class="breadcrumb-item">
              <?php echo $template["group"]; ?>
            </li>
            <li class="breadcrumb-item active">
              <?php echo $template["menu"]; ?>
            </li>
          </ol>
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
            <div class="col-12">
              <!-- <div class="card">
                <div class="card-body">
                  <div class="row">
                    <div class="col-lg-6 col-sm-12">

                    </div>
                    <div class="col-lg-6 col-sm-12">
                      <div class="d-flex justify-content-end">
                        <a class="btn btn-primary" href="?action=<?php echo $action ?>&id=0"><span
                            class="material-icons">add</span>New</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div> -->
            </div>
          </div>
          <div class="row">
            <div class="col-12">
              <div class="card mt-2">
                <div class="card-body">
                  <div class="table-responsive">
                    <!-- Edit Here -->
                    <form action="?action=<?php echo $action; ?>" method="POST">
                      <table class="table table-sm table-striped text-center" id="data-table-x">
                        <thead>
                          <tr>
                            <th class="text-nowrap align-middle" rowspan="2">Document No.</th>
                            <th class="text-nowrap align-middle" rowspan="2">Temuan 4S</th>
                            <th class="text-nowrap align-middle" rowspan="2">TAG</th>
                            <th class="text-nowrap align-middle" rowspan="2">Dept</th>
                            <th class="text-nowrap align-middle" rowspan="2">Tanggal Temuan</th>
                            <th class="text-nowrap align-middle" rowspan="2">Penemu</th>
                            <th class="text-nowrap align-middle" rowspan="2">Plant</th>
                            <th class="text-nowrap align-middle" rowspan="2">Area Temuan</th>
                            <th class="text-nowrap align-middle" rowspan="2">PIC</th>
                            <th class="text-nowrap align-middle" rowspan="2">Ide Improvement</th>
                            <th class="text-nowrap align-middle" rowspan="2">Tanggal Plan Close</th>
                            <th class="text-nowrap align-middle" rowspan="2">Gambar Temuan</th>
                            <th class="text-nowrap align-middle" colspan="3">Sign Leader</th>
                            <th class="text-nowrap align-middle" rowspan="2">Sign Grup A By</th>
                            <th class="text-nowrap align-middle" rowspan="2">Sign Grup A Date</th>
                            <th class="text-nowrap align-middle" rowspan="2">Sign Grup B By</th>
                            <th class="text-nowrap align-middle" rowspan="2">Sign Grup B Date</th>
                            <th class="text-nowrap align-middle" rowspan="2">Sign Grup C By</th>
                            <th class="text-nowrap align-middle" rowspan="2">Sign Grup C Date</th>
                          </tr>
                          <tr>
                            <th>Grup A</th>
                            <th>Grup B</th>
                            <th>Grup C</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          if (!empty($data["list"])) {
                            foreach ($data["list"] as $list) {
                              $btn_signa = "";
                              $btn_signb = "";
                              $btn_signc = "";
                              $tr_color = "";
                              if (empty($list["signa_by"])) {
                                $btn_signa = "";
                              } else {
                                $btn_signa = "disabled";
                              }
                              if (empty($list["signb_by"])) {
                                $btn_signb = "";
                              } else {
                                $btn_signb = "disabled";
                              }
                              if (empty($list["signc_by"])) {
                                $btn_signc = "";
                              } else {
                                $btn_signc = "disabled";
                              }
                              if ($list["tag"] == "biru") {
                                $tr_color = "table-primary";
                              } else {
                                $tr_color = "table-danger";
                              }
                              echo "<tr>"
                                . "<td class='text-nowrap'>" . $list["docno"] . "</td>"
                                . "<td class='text-left text-nowrap'>" . $list["abnormal"] . "</td>"
                                . "<td class='" . $tr_color . " text-nowrap'>" . ucfirst($list["tag"]) . "</td>"
                                . "<td class='text-nowrap'>" . $list["dept_id"] . "</td>"
                                . "<td class='text-nowrap'>" . $list["date1"] . "</td>"
                                . "<td class='text-nowrap'>" . $list["finder"] . "</td>"
                                . "<td class='text-nowrap'>" . $list['desc1'] . "</td>"
                                . "<td class='text-nowrap'>" . $list['loc_code'] . "</td>"
                                . "<td class='text-nowrap'>" . $list['pic'] . "</td>"
                                . "<td class=' text-nowrap'>" . $list['improve'] . "</td>"
                                . "<td class=''>" . $list['date2'] . "</td>"
                                . "<td class=''><a class='view-image btn btn-sm btn-primary' href='data:image/jpg;base64," . $list["img"] . "'>View Image</a></td>"
                                . "<td class='text-center'>"
                                . "<button type='button' class='btn btn-sm btn-success' " . $btn_signa . " onclick='openModalCek(\"" . $list["docno"] . "\", \"a\")'><i class='material-icons'>done_outline</i></button>"
                                . "</td>"
                                . "<td class='text-center'>"
                                . "<button type='button' class='btn btn-sm btn-success' " . $btn_signb . " onclick='openModalCek(\"" . $list["docno"] . "\", \"b\")'><i class='material-icons'>done_outline</i></button>"
                                . "</td>"
                                . "<td class='text-center'>"
                                . "<button type='button' class='btn btn-sm btn-success' " . $btn_signc . " onclick='openModalCek(\"" . $list["docno"] . "\", \"c\")'><i class='material-icons'>done_outline</i></button>"
                                . "</td>"
                                . "<td class=''><a class='view-image' href='" . $list["signa"] . "'>" . $list['signa_by'] . "</a></td>"
                                . "<td class=''>" . $list['signadt'] . "</td>"
                                . "<td class=''><a class='view-image' href='" . $list["signb"] . "'>" . $list['signb_by'] . "</a></td>"
                                . "<td class=''>" . $list['signbdt'] . "</td>"
                                . "<td class=''><a class='view-image' href='" . $list["signc"] . "'>" . $list['signc_by'] . "</a></td>"
                                . "<td class=''>" . $list['signcdt'] . "</td>"
                                . "</tr>";
                            }
                          }
                          ?>
                        </tbody>
                      </table>
                    </form>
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
  <div class="modal fade" id="modal_cek" tabindex="-1" data-backdrop="static" data-keyboard="false" aria-labelledby="modal_spartLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <form id="form_cek" method="post" action="?action=<?= $action ?>&cek_ttd=true" enctype="multipart/form-data">
          <input type="hidden" name="id" id="id" value="">
          <input type="hidden" name="grup" id="grup" value="">
          <input type="hidden" name="save_ttd" id="save_ttd" value="true">
          <input type="hidden" id="sig-dataUrl" name="cek_ttd">
          <div class="modal-header">
            <h5 class="modal-title" id="modal_spartLabel">Sign</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group text-center">
              <label for="sig-canvas">Sign Here</label><br>
              <canvas id="sig-canvas">
                Browser Not Supported
              </canvas>
            </div>
            <div class="form-group mb-1">
              <label class="col-form-label">Sign By</label>
              <div class="">
                <input type="text" name="signby" id="signby" class="form-control form-control-md" value="" required />
              </div>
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
    $(document).ready(function() {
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
          title: "Member/Operator List",
          className: 'btn btn-primary btn-sm',
          text: '<i class="material-icons">download</i>Download Excel',
        }]
      });

      $(".view-image").EZView();

      $("#plan_dt").flatpickr({
        defaultDate: "today",
        altInput: true,
        altFormat: "d-m-Y",
        dateFormat: "Y-m-d"
      });
    });

    function openModal(empid) {
      $("#empid").val(empid);
      $("#modal_delete").modal("show");
    }

    var canvas = document.getElementById("sig-canvas");
    var sigText = document.getElementById("sig-dataUrl");

    function openModalCek(id, grup) {
      $("#id").val(id);
      $("#grup").val(grup);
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

    $('input[type="file"]').change(function(e) {
      var fileName = e.target.files[0].name;
      $('.custom-file-label').html(fileName);
    });

    $('td').each(function() {
      if ($(this).html() == 'Active') {
        $(this).css('color', 'green');
      } else if ($(this).html() == 'Inactive') {
        $(this).css('color', 'red');
      }
    });
  </script>
</body>

</html>