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
                    <table class="table table-sm table-striped text-center" id="data-table-z">
                      <thead>
                        <tr>
                          <th class="align-middle pl-2" rowspan="2"><input id='checkAll' type='checkbox'
                              style='height: 18px; width: 18px;' /></th>
                          <th class="text-nowrap align-middle" rowspan="2">Document No.</th>
                          <th class="text-nowrap align-middle" rowspan="2">Temuan 4S</th>
                          <th class="text-nowrap align-middle" rowspan="2">Tanggal Temuan</th>
                          <th class="text-nowrap align-middle" rowspan="2">Penemu</th>
                          <th class="text-nowrap align-middle" rowspan="2">Plant</th>
                          <th class="text-nowrap align-middle" rowspan="2">Area Temuan</th>
                          <th class="text-nowrap align-middle" rowspan="2">Ide Improvement</th>
                          <th class="text-nowrap align-middle" rowspan="2">Planning Close</th>
                          <th class="text-nowrap align-middle" colspan="5">PIC Dept</th>
                          <th class="text-nowrap align-middle" rowspan="2">PIC</th>
                          <th class="text-nowrap align-middle" colspan="3">Sign Leader</th>
                          <th class="text-nowrap align-middle" rowspan="2">Tanggal Close</th>
                          <th class="text-nowrap align-middle" rowspan="2">Status</th>
                          <th class="text-nowrap align-middle" rowspan="2">Remarks Reject</th>
                          <th class="text-nowrap align-middle" rowspan="2">Remarks Extend</th>
                          <th class="text-nowrap align-middle" rowspan="2">Comment Leader</th>
                          <th class="text-nowrap align-middle" rowspan="2">Comment Atasan</th>
                        </tr>
                        <tr>
                          <th>MTE</th>
                          <th>ENG</th>
                          <th>ITD</th>
                          <th>STY</th>
                          <th>UTY</th>
                          <th>Grup A</th>
                          <th>Grup B</th>
                          <th>Grup C</th>
                        </tr>
                      </thead>
                      <!-- <tbody class=""> -->
                        <?php 
                        // if (!empty($data["list"])) {
                          // foreach ($data["list"] as $list) {
                            // $mte = "";
                            // $eng = "";
                            // $itd = "";
                            // $omd = "";
                            // $ws = "";
                            // $sft = "";
                            // $util = "";
                            // $ttda = "";
                            // $ttdb = "";
                            // $ttdc = "";
                            // $status = "";
                            // $date1 = new DateTime($list["plan_dt"]);
                            // $date2 = new DateTime("now");
                            // if ($list["dept_id"] == "MTE") {
                              // $mte = "<i class='material-icons'>check</i>";
                            // } else {
                              // $mte = "-";
                            // }
                            // if ($list["dept_id"] == "ENG") {
                              // $eng = "<i class='material-icons'>check</i>";
                            // } else {
                              // $eng = "-";
                            // }
                            // if ($list["dept_id"] == "ITD") {
                              // $itd = "<i class='material-icons'>check</i>";
                            // } else {
                              // $itd = "-";
                            // }
                            // if ($list["dept_id"] == "OMD") {
                              // $omd = "<i class='material-icons'>check</i>";
                            // } else {
                              // $omd = "-";
                            // }
                            // if ($list["dept_id"] == "WS") {
                              // $ws = "<i class='material-icons'>check</i>";
                            // } else {
                              // $ws = "-";
                            // }
                            // if ($list["dept_id"] == "SFT") {
                              // $sft = "<i class='material-icons'>check</i>";
                            // } else {
                              // $sft = "-";
                            // }
                            // if ($list["dept_id"] == "UTIL") {
                              // $util = "<i class='material-icons'>check</i>";
                            // } else {
                              // $util = "-";
                            // }
                            // if (!empty($list["signa"])) {
                              // $ttda = "<img width='70' height='50' src='" . $list["signa"] . "'></img>";
                            // } else {
                              // $ttda = "";
                            // }
// 
                            // if (!empty($list["signb"])) {
                              // $ttdb = "<img width='70' height='50' src='" . $list["signb"] . "'></img>";
                            // } else {
                              // $ttdb = "";
                            // }
// 
                            // if (!empty($list["signc"])) {
                              // $ttdc = "<img width='70' height='50' src='" . $list["signc"] . "'></img>";
                            // } else {
                              // $ttdc = "";
                            // }
// 
                            // if ($list["status"] == "N") {
                              // $status = "New";
                            // } else if ($list["status"] == "P" || $list["status"] == "P1" && ($date2 < $date1)) {
                              // $status = "Progress";
                            // } else if ($list["status"] == "C") {
                              // $status = "Closed";
                            // } else if ($list["status"] == "P" || $list["status"] == "P1" && ($date2 > $date1)) {
                              // $status = "Delay";
                            // } else if ($list["status"] == "R") {
                              // $status = "Received";
                            // } else if ($list["status"] == "F") {
                              // $status = "Finish";
                            // }
                            // echo "<tr>"
                              // . "<td class='align-middle chkbox pl-2'><input name='chk_id[]' type='checkbox' value='" . $list["docno"] . "' style='height: 18px; width: 18px;' /></td>"
                              // . "<td class=''>" . $list["docno"] . "</td>"
                              // . "<td class='text-left text-nowrap'>" . $list["abnormal"] . "</td>"
                              // . "<td class=''>" . $list["date1"] . "</td>"
                              // . "<td class=''>" . $list["finder"] . "</td>"
                              // . "<td class=''>" . $list['desc1'] . "</td>"
                              // . "<td class='text-nowrap'>" . $list['loc_code'] . "</td>"
                              // . "<td class=' text-nowrap'>" . $list['improve'] . "</td>"
                              // . "<td class=''>" . $mte . "</td>"
                              // . "<td class=''>" . $eng . "</td>"
                              // . "<td class=''>" . $itd . "</td>"
                              // . "<td class=''>" . $omd . "</td>"
                              // . "<td class=''>" . $ws . "</td>"
                              // . "<td class=''>" . $sft . "</td>"
                              // . "<td class=''>" . $util . "</td>"
                              // . "<td class=''>" . $list['pic'] . "</td>"
                              // . "<td class='text-center'>" . $ttda . "</td>"
                              // . "<td class='text-center'>" . $ttdb . "</td>"
                              // . "<td class='text-center'>" . $ttdc . "</td>"
                              // . "<td class=''>" . $list['date2'] . "</td>"
                              // . "<td class='text-left'>" . $status . "</td>"
                              // . "<td class='text-left text-nowrap'><button class='btn btn-sm btn-primary' onclick='openLdr(\"" . $list["ldr_com"] . "\")'>View Comment</button></td>"
                              // . "<td class='text-left text-nowrap'><button class='btn btn-sm btn-primary' onclick='openSpv(\"" . $list["spv_com"] . "\")'>View Comment</button></td>"
                              // . "</tr>";
                          // }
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
      <form method="get" action="#">
        <input type="hidden" name="action" value="<?= $action ?>">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modal_filter_label"><span class="material-icons">filter_alt</span> Filter</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row my-2">
              <div class="col-4"><label class="col-form-label">Date</label></div>
              <div class="col"><input type="text" name="date_from" id="date_from" class="form-control datepicker"
                  value="<?php echo $date_from; ?>"></div>
              <label class="col-form-label px-3">to</label>
              <div class="col"><input type="text" name="date_to" id="date_to" class="form-control datepicker"
                  value="<?php echo $date_to; ?>"></div>
            </div>
            <!-- <div class="row my-2">
              <div class="col-4"><label class="col-form-label">Plant</label></div>
              <div class="col">
                <select name="plant" id="plant" class="form-control select2" style="width: 300px">
                  <option value="" selected>Pilih Plant</option>
                  <?php
                  foreach ($data["plant"] as $plant) {
                    ?>
                    <option value="<?php echo $plant["plant_id"]; ?>" <?= ($plant["plant_id"] == $_GET["plant"]) ? 'selected' : '' ?>>
                      <?php echo $plant["desc1"]; ?>
                    </option>
                    <?php
                  }
                  ?>
                </select>
              </div>
            </div> -->
            <!-- <div class="row my-2">
              <div class="col-4"><label class="col-form-label">Line</label></div>
              <div class="col">
                <select name="line" id="line" class="form-control select2" style="width: 300px">
                </select>
              </div>
            </div> -->
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-pale-green" name="filter" value="filter" onclick="applyFilter()">Apply Filter</button>
          </div>
        </div>
      </form>
    </div>
  </div>
  <div class="modal fade" id="modal_ldr" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="modal_ldr_label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modal_ldr_label"><span class="material-icons">chat</span> Comment Leader
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <table class="table table-sm table-striped">
            <thead>
              <tr>
                <th>No.</th>
                <th>Leader</th>
                <th>Comment</th>
              </tr>
            </thead>
            <tbody id="comldr">

            </tbody>
          </table>
        </div>
        <!-- <div class="modal-footer">
            <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-pale-green" name="filter" value="filter">Apply Filter</button>
          </div> -->
      </div>
    </div>
  </div>
  <div class="modal fade" id="modal_spv" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="modal_spv_label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modal_spv_label"><span class="material-icons">chat</span> Comment Atasan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <table class="table table-sm table-striped">
            <thead>
              <tr>
                <th>No.</th>
                <th>Supervisor</th>
                <th>Comment</th>
              </tr>
            </thead>
            <tbody id="comspv">

            </tbody>
          </table>
        </div>
        <!-- <div class="modal-footer">
            <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-pale-green" name="filter" value="filter">Apply Filter</button>
          </div> -->
      </div>
    </div>
  </div>
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
  <script>
    var table = "";
    $(document).ready(function () {
      table = $("#data-table-z").DataTable({
        stateSave: true,
        "aoColumnDefs": [{
          'bSortable': false,
          'aTargets': [0, 8, 9, 10, 11, 12, 13, 14, 16,17,18, 21]
        }],
        order: [[1, 'desc']],
        ajax: {
          url: '?action=api_dt_rep_red',
          data: function (d) {
            return $.extend({}, d, {
              date_from: $("#date_from").val(),
              date_to: $("#date_to").val(),
              plant: $("#plant").val(),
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
          className: 'btn btn-pale-green btn-sm',
          text: '<i class="material-icons">download</i> Download Excel',
          action: function () {
            window.location.href = "?action=<?= $action ?>&date_from=" + $("#date_from").val() + "&date_to=" + $("#date_to").val() + "&plant=" + $("#plant").val() + "&line=" + $("#line").val() + "&excel=true";
          }
        },
        {
          className: 'btn btn-pale-green-outlined btn-sm',
          text: '<i class="material-icons">filter_alt</i> Filter',
          action: function () {
            $('#modal_filter').modal("show");
          }
        },
        {
          className: 'btn btn-pale-green btn-sm',
          text: '<i class="material-icons">print</i> Print',
          action: printQrCode,
        }
        ]
      });

      $("#checkAll").change(function () {
        $("input[type='checkbox']").prop("checked", this.checked);
      });

      $("#plant").change(function () {
        getLine($("#plant").val())
      })

      function getLine(line) {
        console.log(line)
        $.ajax({
          type: "GET",
          url: "?action=api_get_line",
          dataType: "json",
          data: {
            "plant": line,
          }, success: function (data) {
            console.log(data)
            let html = "";
            $.each(data, function (index, val) {
              html += "<option value='" + val.line1 + "'>" + val.line1 + "</option>";
            });
            $("#line").html(html);
          }
        })
      }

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

    function openLdr(text) {
      let comment = text.split(";");
      console.log(comment);
      let html = "";
      let i = 1;
      if (comment) {
        comment.map(function (val) {
          let comment2 = val.split("-");
          html += "<tr>" +
            "<td>" + i + "</td>" +
            "<td>" + comment2[1] + "</td>" +
            "<td>" + comment2[0] + "</td>"
          "</tr>";
          i++;
        });
        $("#comldr").html(html);
      }
      $("#modal_ldr").modal("show");
    }
    function openSpv(text) {
      let comment = text.split(";");
      console.log(comment);
      let html = "";
      let i = 1;
      if (comment) {
        comment.map(function (val) {
          let comment2 = val.split("-");
          html += "<tr>" +
            "<td>" + i + "</td>" +
            "<td>" + comment2[1] + "</td>" +
            "<td>" + comment2[0] + "</td>"
          "</tr>";
          i++;
        });
        $("#comspv").html(html);
      }
      $("#modal_spv").modal("show");
    }

    function printQrCode() {
      let arr = [];
      let checkboxes = document.querySelectorAll("input[name='chk_id[]']:checked");
      for (let i = 0; i < checkboxes.length; i++) {
        arr.push(checkboxes[i].value)
      }
      var data_cb = arr.join(";");
      window.open("?action=<?= $action ?>&print=true&docno=" + data_cb);
    }

    function applyFilter() {
      table.draw();
      $("#modal_filter").modal("hide");
    }
  </script>
</body>

</html>