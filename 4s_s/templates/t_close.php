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
                            <th class="text-nowrap align-middle" rowspan="2">Close</th>
                            <th class="text-nowrap align-middle" rowspan="2">Close By</th>
                            <th class="text-nowrap align-middle" rowspan="2">Close Date</th>
                            <th class="text-nowrap align-middle" rowspan="2">NG</th>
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
                              $btn_close = "";
                              $ttda = "";
                              $ttdb = "";
                              $ttdc = "";
                              $tr_color = "";
                              if (!empty($list["signa_dt"]) && !empty($list["signb_dt"]) && !empty($list["signb_dt"])) {
                                $btn_close = "";
                              } else {
                                $btn_close = "disabled";
                              }
                              if (!empty($list["signa"])) {
                                $ttda = "<img width='70' height='50' src='" . $list["signa"] . "'></img>";
                              } else {
                                $ttda = "";
                              }

                              if (!empty($list["signb"])) {
                                $ttdb = "<img width='70' height='50' src='" . $list["signb"] . "'></img>";
                              } else {
                                $ttdb = "";
                              }

                              if (!empty($list["signc"])) {
                                $ttdc = "<img width='70' height='50' src='" . $list["signc"] . "'></img>";
                              } else {
                                $ttdc = "";
                              }
                              if ($list["tag"] == "biru") {
                                $tr_color = "table-primary";
                              } else {
                                $tr_color = "table-danger";
                              }
                              echo "<tr>"
                                . "<td class=''>" . $list["docno"] . "</td>"
                                . "<td class='text-left text-nowrap'>" . $list["abnormal"] . "</td>"
                                . "<td class='" . $tr_color . "'>" . ucfirst($list["tag"]) . "</td>"
                                . "<td class=''>" . $list["dept_id"] . "</td>"
                                . "<td class=''>" . $list["date1"] . "</td>"
                                . "<td class=''>" . $list["finder"] . "</td>"
                                . "<td class=''>" . $list['desc1'] . "</td>"
                                . "<td class='text-nowrap'>" . $list['loc_code'] . "</td>"
                                . "<td class=''>" . $list['pic'] . "</td>"
                                . "<td class=' text-nowrap'>" . $list['improve'] . "</td>"
                                . "<td class=''>" . $list['date2'] . "</td>"
                                . "<td class=''><a class='view-image btn btn-sm btn-primary' href='data:image/jpg;base64," . $list["img"] . "'>View Image</a></td>"
                                . "<td class='text-center'>" . $ttda . "</td>"
                                . "<td class='text-center'>" . $ttdb . "</td>"
                                . "<td class='text-center'>" . $ttdc . "</td>"
                                . "<td class='text-center'>"
                                . "<button type='button' class='btn btn-sm btn-success' " . $btn_close . " onclick='openPlan(\"" . $list["docno"] . "\")'><i class='material-icons'>done_outline</i></button>"
                                . "</td>"
                                . "<td class=''>" . $list['close_by'] . "</td>"
                                . "<td class=''>" . $list['closedt'] . "</td>"
                                . "<td class='text-center'>"
                                . "<button type='button' class='btn btn-sm btn-warning' onclick='openNG(\"" . $list["docno"] . "\")'><i class='material-icons'>sync_problem</i></button>"
                                . "</td>"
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
  <div class="modal fade" id="modal_close" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="modal_close_label" aria-hidden="true">
    <div class="modal-dialog">
      <form method="POST" action="?action=<?php echo $action; ?>&close=true" enctype="multipart/form-data">
        <div class="modal-content">
          <div class="modal-header">
            <h6 class="modal-title" id="modal_close_label"><span class="material-icons">event</span>
              Closing TAG - <span id="docno1"></span></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group mb-1">
              <label class="col-form-label">Tanggal Close</label>
              <div class="">
                <input type="text" name="close_dt" id="close_dt" class="form-control form-control-md" value="" required />
              </div>
            </div>
            <div class="form-group mb-1">
              <label class="col-form-label">Comment Atasan</label>
              <div class="">
                <input type="text" name="comment1" id="comment1" class="form-control form-control-md" rows="3" value="" required />
              </div>
            </div>
            <input type="hidden" name="docno" id="docno" value="" required />
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-outline-primary">Submit</button>
          </div>
        </div>
      </form>
    </div>
  </div>
  <div class="modal fade" id="modal_ng" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="modal_ng_label" aria-hidden="true">
    <div class="modal-dialog">
      <form method="POST" action="?action=<?php echo $action; ?>&ng=true" enctype="multipart/form-data">
        <div class="modal-content">
          <div class="modal-header">
            <h6 class="modal-title" id="modal_ng_label"><span class="material-icons">close</span>
              Konfirmasi - <span id="docno2"></span></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group mb-1">
              <label class="col-form-label">Remarks</label>
              <div class="">
                <textarea type="text" name="remarks" id="remarks" class="form-control form-control-md" rows="3" value="" required></textarea>
              </div>
            </div>
            <input type="hidden" name="docno" id="docno3" value="" required />
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-outline-primary">Submit</button>
          </div>
        </div>
      </form>
    </div>
  </div>
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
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

      $("#close_dt").flatpickr({
        defaultDate: "today",
        altInput: true,
        altFormat: "d-m-Y",
        dateFormat: "Y-m-d"
      });
    });

    function openPlan(docno) {
      $("#docno1").html(docno);
      $("#docno").val(docno);
      $("#modal_close").modal("show");
    }

    function openNG(docno) {
      $("#docno2").html(docno);
      $("#docno3").val(docno);
      $("#modal_ng").modal("show");
    }

    function openModal(empid) {
      $("#empid").val(empid);
      $("#modal_delete").modal("show");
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