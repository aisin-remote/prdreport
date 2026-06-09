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
                            <th class="align-middle pl-2"><input id='checkAll' type='checkbox'
                                style='height: 18px; width: 18px;' /></th>
                            <th class="text-nowrap">Document No.</th>
                            <th class="text-nowrap">Temuan 4S</th>
                            <th class="text-nowrap">TAG</th>
                            <th class="text-nowrap">TAG No.</th>
                            <th class="text-nowrap">Dept</th>
                            <th class="text-nowrap">Tanggal Temuan</th>
                            <th class="text-nowrap">Penemu</th>
                            <th class="text-nowrap">Plant</th>
                            <th class="text-nowrap">Area Temuan</th>
                            <th class="text-nowrap">Status</th>
                            <th class="text-nowrap">Remarks</th>
                            <th class="text-nowrap"></th>
                            <!-- <th class="">Status</th> -->
                            <!-- <th class="">Edit PIC</th> -->
                          </tr>
                        </thead>
                        <!-- <tbody> -->
                        <?php
                        // if (!empty($data["list"])) {
                        // foreach ($data["list"] as $list) {
                        // $btn_approve = "";
                        // $tr_color = "";
                        // $disable = "";
                        // if ($list["status"] == "N") {
                        // $btn_approve = "";
                        // } else {
                        // $btn_approve = "disabled";
                        // }
                        // if ($list["tag"] == "biru") {
                        // $tr_color = "table-primary";
                        // $disable = "disabled";
                        // } else {
                        // $tr_color = "table-danger";
                        // $disabled = "";
                        // }
                        // echo "<tr>"
                        // . "<td class='align-middle chkbox pl-2'><input name='chk_id[]' type='checkbox' value='" . $list["docno"] . "' style='height: 18px; width: 18px;' /></td>"
                        // . "<td class=''>" . $list["docno"] . "</td>"
                        // . "<td class='text-left text-nowrap'>" . $list["abnormal"] . "</td>"
                        // . "<td class='" . $tr_color . "'>" . ucfirst($list["tag"]) . "</td>"
                        // . "<td class=''>" . $list["dept_id"] . "</td>"
                        // . "<td class=''>" . $list["date1"] . "</td>"
                        // . "<td class=''>" . $list["finder"] . "</td>"
                        // . "<td class=''>" . $list['desc1'] . "</td>"
                        // . "<td class='text-nowrap'>" . $list['loc_code'] . "</td>"
                        // . "<td class='text-nowrap'>" . $list['status2'] . "</td>"
                        // . "<td class='text-center d-flex text-nowrap'>"
                        // . "<a href='?action=" . $action . "&plant=mach&proses=" . $list["docno"] . "' class='btn btn-sm btn-success mr-2'><i class='fa-solid fa-timeline'></i> Proses</a>"
                        // . "<a href='?action=" . $action . "&plant=" . $list["plant"] . "&sign=" . $list["docno"] . "' class='btn btn-sm btn-success mr-2'><i class='fa-solid fa-magnifying-glass'></i> Cek Leader</a>"
                        // . "<a href='?action=" . $action . "&plant=" . $list["plant"] . "&spv=" . $list["docno"] . "' class='btn btn-sm btn-success'><i class='fa-solid fa-comment'></i> SPV Comment</a>"
                        // . "</td>"
                        // . "<td class=''>" . $list['status2'] . "</td>"
                        // . "<td class='text-center'>"
                        // . "<button type='button' class='btn btn-sm btn-primary " . $btn_approve . "' onclick='openEdit(\"" . $list["docno"] . "\")' $disable><i class='material-icons'>edit</i></button>"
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
  <div class="modal fade" id="modal_plan" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="modal_plan_label" aria-hidden="true">
    <div class="modal-dialog">
      <form method="POST" action="?action=<?php echo $action; ?>&plan=close" enctype="multipart/form-data">
        <div class="modal-content">
          <div class="modal-header">
            <h6 class="modal-title" id="modal_plan_label"><span class="material-icons">event</span>
              Plan Closing TAG - <span id="docno1"></span></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group mb-1">
              <label class="col-form-label">Tanggal Planning Close</label>
              <div class="">
                <input type="text" name="plan_dt" id="plan_dt" class="form-control form-control-md" value="" required />
              </div>
            </div>
            <div class="form-group mb-1">
              <label class="col-form-label">Ide Improvement</label>
              <div class="">
                <input type="text" name="improve" id="improve" class="form-control form-control-md" rows="3" value=""
                  required />
              </div>
            </div>
            <div class="form-group mb-1">
              <label class="col-form-label">PIC</label>
              <div class="">
                <input type="text" name="pic" id="pic" class="form-control form-control-md" value="" required />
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
  <div class="modal fade" id="modal_edit" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="modal_edit_label" aria-hidden="true">
    <div class="modal-dialog">
      <form method="POST" action="?action=<?php echo $action; ?>&edit=true">
        <div class="modal-content">
          <div class="modal-header">
            <h6 class="modal-title" id="modal_edit_label"><span class="material-icons">event</span>
              Edit PIC - <span id="docno2"></span></h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group mb-1" id="merah">
              <label class="col-form-label">Departement/PIC</label>
              <div class="">
                <select name="dept" id="dept" class="form-control form-control-md">
                  <option value="">Pilih Departement</option>
                  <?php
                  foreach ($data["dept"] as $row) {
                    ?>
                    <option value="<?= $row["dept_id"] ?>">
                      <?= $row["desc1"] ?>
                    </option>
                    <?php
                  }
                  ?>
                </select>
              </div>
            </div>
            <input type="hidden" name="docno" id="docnos2" value="" required />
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
    console.log('<?= $userRoles ?>');
    $(document).ready(function () {
      table = $("#data-table-x").DataTable({
        stateSave: true,
        "aoColumnDefs": [{
          'bSortable': false,
          'aTargets': [0, 10]
        }],
        order: [[1, 'desc']],
        ajax: {
          url: '?action=api_dt_list_finding3',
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
        dom: "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-2'l><'col-sm-12 col-md-4'f>>" +
          "<'row'<'col-sm-12'tr>>" +
          "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        buttons: [{
          className: 'btn btn-primary btn-sm ml-1',
          text: '<i class="material-icons">download</i> Download Excel',
          action: function () {
            window.location.href = window.location.href + "&excel=true";
          }
        },
        {
          className: 'btn btn-pale-green btn-sm ml-1',
          text: '<i class="material-icons">print</i> Print',
          action: printQrCode,
        }
        ]
      });

      // $(".view-image").EZView();

      $("#checkAll").change(function () {
        $("input[type='checkbox']").prop("checked", this.checked);
      });

      $("#plan_dt").flatpickr({
        defaultDate: "today",
        altInput: true,
        altFormat: "d-m-Y",
        dateFormat: "Y-m-d"
      });
    });

    function openPlan(docno) {
      $("#docno1").html(docno);
      $("#docno").val(docno);
      $("#modal_plan").modal("show");
    }

    function openNG(docno) {
      window.location.href = "?action=<?= $action ?>&ng=" + docno;
    }

    function openEdit(docno) {
      $("#docno2").html(docno);
      $("#docnos2").val(docno);
      $("#modal_edit").modal("show");
    }

    function openModal(empid) {
      $("#empid").val(empid);
      $("#modal_delete").modal("show");
    }

    $('input[type="file"]').change(function (e) {
      var fileName = e.target.files[0].name;
      $('.custom-file-label').html(fileName);
    });

    function printQrCode() {
      let arr = [];
      let checkboxes = document.querySelectorAll("input[name='chk_id[]']:checked");
      for (let i = 0; i < checkboxes.length; i++) {
        arr.push(checkboxes[i].value)
      }
      var data_cb = arr.join(";");
      window.open("?action=<?= $action ?>&print=true&docno=" + data_cb);
    }

    $('td').each(function () {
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