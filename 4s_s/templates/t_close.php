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
              <div class="card mt-2">
                <div class="card-body">
                  <div class="table-responsive">
                    <!-- Edit Here -->
                    <form action="?action=<?php echo $action; ?>" method="POST">
                      <table class="table table-sm table-striped text-center" id="data-table-x">
                        <thead>
                          <tr>
                            <th class="text-nowrap align-middle">Document No.</th>
                            <th class="text-nowrap align-middle">Temuan 4S</th>
                            <th class="text-nowrap align-middle">TAG</th>
                            <th class="text-nowrap align-middle">TAG No.</th>
                            <th class="text-nowrap align-middle">Dept</th>
                            <th class="text-nowrap align-middle">Tanggal Temuan</th>
                            <th class="text-nowrap align-middle">Penemu</th>
                            <th class="text-nowrap align-middle">Plant</th>
                            <th class="text-nowrap align-middle">Area Temuan</th>
                            <th class="text-nowrap align-middle">PIC</th>
                            <th class="text-nowrap align-middle">Ide Improvement</th>
                            <th class="text-nowrap align-middle">Tanggal Plan Close</th>
                            <th class="text-nowrap align-middle">Status</th>
                            <th class="text-nowrap align-middle">Option</th>
                            <!-- <th class="text-nowrap align-middle">Status</th> -->
                            <!-- <th class="text-nowrap align-middle" rowspan="2">NG</th> -->
                          </tr>
                        </thead>
                        <!-- <tbody> -->
                          <?php
                          // if (!empty($data["list"])) {
                            // foreach ($data["list"] as $list) {
                              // $btn_close = "";
                              // $ttda = "";
                              // $ttdb = "";
                              // $ttdc = "";
                              // $tr_color = "";
                              // if (!empty($list["signa_dt"]) && !empty($list["signb_dt"]) && !empty($list["signb_dt"])) {
                                // $btn_close = "";
                              // } else {
                                // $btn_close = "disabled";
                              // }
                              // if (!empty($list["signa"])) {
                                // $ttda = "<img width='70' height='50' src='" . $list["signa"] . "'></img>";
                              // } else {
                                // $ttda = "";
                              // }

                              // if (!empty($list["signb"])) {
                                // $ttdb = "<img width='70' height='50' src='" . $list["signb"] . "'></img>";
                              // } else {
                                // $ttdb = "";
                              // }

                              // if (!empty($list["signc"])) {
                                // $ttdc = "<img width='70' height='50' src='" . $list["signc"] . "'></img>";
                              // } else {
                                // $ttdc = "";
                              // }
                              // if ($list["tag"] == "biru") {
                                // $tr_color = "table-primary";
                              // } else {
                                // $tr_color = "table-danger";
                              // }
                              // echo "<tr>"
                                // . "<td class=''>" . $list["docno"] . "</td>"
                                // . "<td class='text-left text-nowrap'>" . $list["abnormal"] . "</td>"
                                // . "<td class='" . $tr_color . "'>" . ucfirst($list["tag"]) . "</td>"
                                // . "<td class=''>" . $list["dept_id"] . "</td>"
                                // . "<td class=''>" . $list["date1"] . "</td>"
                                // . "<td class=''>" . $list["finder"] . "</td>"
                                // . "<td class=''>" . $list['desc1'] . "</td>"
                                // . "<td class='text-nowrap'>" . $list['loc_code'] . "</td>"
                                // . "<td class=''>" . $list['pic'] . "</td>"
                                // . "<td class=' text-nowrap'>" . $list['improve'] . "</td>"
                                // . "<td class=''>" . $list['date2'] . "</td>"
                                // . "<td class=''>" . $list['status2'] . "</td>"
                                // . "<td class='text-center d-flex text-nowrap'>"
                                // . "<a href='?action=t_close&plant=" . $list["plant"] . "&close=" . $list["docno"] . "' class='btn btn-sm btn-success mr-2'><i class='fa-solid fa-timeline'></i> Proses</a>"
                                // . "<a href='?action=t_sign&plant=" . $list["plant"] . "&sign=" . $list["docno"] . "' class='btn btn-sm btn-success mr-2'><i class='fa-solid fa-magnifying-glass'></i> Cek Leader</a>"
                                // . "<a href='?action=t_spv&plant=" . $list["plant"] . "&spv=" . $list["docno"] . "' class='btn btn-sm btn-success'><i class='fa-solid fa-comment'></i> SPV Comment</a>"
                                // . "</td>"
                                // . "<td class=''>" . $list['status2'] . "</td>"
                                // . "<td class='text-center'>"
                                // . "<button type='button' class='btn btn-sm btn-warning' onclick='openNG(\"" . $list["docno"] . "\")'><i class='material-icons'>sync_problem</i></button>"
                                // . "</td>"
                                // . "</tr>";
                            // }
                          // }
                          ?>
                        <!-- </tbody> -->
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
              Finishing TAG - <span id="docno1"></span></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <!-- <div class="form-group mb-1">
              <label class="col-form-label">Tanggal Finish</label>
              <div class="">
                <input type="text" name="close_dt" id="close_dt" class="form-control form-control-md" value="" required />
              </div>
            </div> -->
            <!-- <div class="form-group mb-1">
              <label class="col-form-label">Comment Atasan</label>
              <div class="">
                <input type="text" name="comment1" id="comment1" class="form-control form-control-md" rows="3" value="" required />
              </div>
            </div> -->
            <div class="form-group mb-1">
              <label class="col-form-label">Gambar Improvement</label>
              <div class="">
                <div class="input-group">
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" id="img" name="img" accept=".jpg, .jpeg, .png" required>
                    <label class="custom-file-label excel-label" for="inputFile01">Choose
                      file</label>
                  </div>
                </div>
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
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
  <script>
    var table = "";
    $(document).ready(function() {
      table = $("#data-table-x").DataTable({
        stateSave: true,
        "aoColumnDefs": [{
          'bSortable': false,
          'aTargets': [12]
        }],
        ajax: {
          url: '?action=api_dt_close_finding',
          data: function (d) {
            return $.extend({}, d, {
              date_from: $("#date_from").val(),
              date_to: $("#date_to").val(),
              dept: '<?= $filter_dept ?>',
              plant: ['<?= $filter_plant ?>'],
              plant2: ['<?= $filter_plant2 ?>']
            });
          }
        },
        processing: true,
        serverSide: true,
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

      // $(".view-image").EZView();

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
      window.location.href = "?action=<?= $action ?>&ng=" + docno;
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

    function applyFilter() {
      table.draw();
      $("#modal_filter").modal("hide");
    }
  </script>
</body>

</html>