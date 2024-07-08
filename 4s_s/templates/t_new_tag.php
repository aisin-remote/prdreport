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
                    <table class="table table-sm table-striped text-center" id="data-table-x">
                      <thead>
                        <tr>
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
                          <th class="text-nowrap"></th>
                        </tr>
                      </thead>
                      <!-- <tbody class=""> -->
                      <?php
                      // foreach ($data["list"] as $list) {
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
                      // . "<td class=''>" . $list["docno"] . "</td>"
                      // . "<td class='text-left text-nowrap'>" . $list["abnormal"] . "</td>"
                      // . "<td class='" . $tr_color . "'>" . ucfirst($list["tag"]) . "</td>"
                      // . "<td class=''>" . $list["dept_id"] . "</td>"
                      // . "<td class=''>" . $list["date1"] . "</td>"
                      // . "<td class=''>" . $list["finder"] . "</td>"
                      // . "<td class=''>" . $list['desc1'] . "</td>"
                      // . "<td class='text-nowrap'>" . $list['loc_code'] . "</td>"
                      // . "<td class='text-nowrap'>" . $list['status2'] . "</td>"
                      // . "<td class='text-nowrap align-middle text-center'><a href='?action=t_new&plant=" . $list["plant"] . "&acc=" . $list["docno"] . "' class='btn btn-sm btn-primary'>Proses</a></td>"
                      // . "</tr>";
                      // }
                      ?>
                      <!-- </tbody> -->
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
    <div class="modal-dialog modal-dialog-centered">
      <input type="hidden" name="action" value="<?= $action ?>">
      <div class="modal-content">
        <form method="get" action="#">
          <div class="modal-header">
            <h5 class="modal-title" id="modal_filter_label"><span class="material-icons">filter_alt</span> Filter</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row my-2">
              <div class="col-4"><label class="col-form-label">Date</label></div>
              <div class="col"><input type="text" name="date_from" class="form-control datepicker"
                  value="<?php echo $date_from; ?>"></div>
              <label class="col-form-label px-3">to</label>
              <div class="col"><input type="text" name="date_to" class="form-control datepicker"
                  value="<?php echo $date_to; ?>"></div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-pale-green" name="filter" value="filter" onclick="applyFilter()">Apply Filter</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
  <script>
    var table = "";
    $(document).ready(function () {
      table = $("#data-table-x").DataTable({
        stateSave: true,
        "aoColumnDefs": [{
          'bSortable': false,
          'aTargets': [9]
        }],
        ajax: {
          url: '?action=api_dt_new_finding',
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
          className: 'btn btn-primary btn-sm',
          text: '<i class="material-icons">download</i>Download Excel',
          action: function () {
            window.location.href = window.location.href + "&excel=true";
            // window.location.href = "?action=<?php echo $action; ?>&download=true";
          }
        },
        // {
        //   className: 'btn btn-pale-green-outlined btn-sm',
        //   text: '<i class="material-icons">filter_alt</i> Filter',
        //   action: function () {
        //     $('#modal_filter').modal("show");

        //   }
        // }
        ]
      });

      $(".datepicker").flatpickr({
        altInput: true,
        altFormat: "d-m-Y",
        dateFormat: "Ymd"
      });

      $('td').each(function () {
        if ($(this).html() == 'Completed') {
          $(this).css('color', 'green');
        } else if ($(this).html() == 'On Progress') {
          $(this).css('color', 'red');
        }
      });
    });

    function applyFilter() {
      table.draw();
      $("#modal_filter").modal("hide");
    }
  </script>
</body>

</html>