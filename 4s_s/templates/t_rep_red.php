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
                          <th class="text-nowrap align-middle" rowspan="2">Document No.</th>
                          <th class="text-nowrap align-middle" rowspan="2">Temuan 4S</th>
                          <th class="text-nowrap align-middle" rowspan="2">Tanggal Temuan</th>
                          <th class="text-nowrap align-middle" rowspan="2">Penemu</th>
                          <th class="text-nowrap align-middle" rowspan="2">Plant</th>
                          <th class="text-nowrap align-middle" rowspan="2">Area Temuan</th>
                          <th class="text-nowrap align-middle" rowspan="2">Ide Improvement</th>
                          <th class="text-nowrap align-middle" colspan="4">PIC Dept</th>
                          <th class="text-nowrap align-middle" rowspan="2">PIC</th>
                          <th class="text-nowrap align-middle" colspan="3">Sign Leader</th>
                          <th class="text-nowrap align-middle" rowspan="2">Tanggal Close</th>
                          <th class="text-nowrap align-middle" rowspan="2">Comment Atasan</th>
                        </tr>
                        <tr>
                          <th>MTE</th>
                          <th>ENG</th>
                          <th>ITD</th>
                          <th>OMD</th>
                          <th>Grup A</th>
                          <th>Grup B</th>
                          <th>Grup C</th>
                        </tr>
                      </thead>
                      <tbody class="">
                        <?php if (!empty($data["list"])) {
                          foreach ($data["list"] as $list) {
                            $mte = "";
                            $eng = "";
                            $itd = "";
                            $omd = "";
                            $ttda = "";
                            $ttdb = "";
                            $ttdc = "";
                            if ($list["dept_id"] == "MTE") {
                              $mte = "<i class='material-icons'>check</i>";
                            } else {
                              $mte = "-";
                            }
                            if ($list["dept_id"] == "ENG") {
                              $eng = "<i class='material-icons'>check</i>";
                            } else {
                              $eng = "-";
                            }
                            if ($list["dept_id"] == "ITD") {
                              $itd = "<i class='material-icons'>check</i>";
                            } else {
                              $itd = "-";
                            }
                            if ($list["dept_id"] == "OMD") {
                              $omd = "<i class='material-icons'>check</i>";
                            } else {
                              $omd = "-";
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
                            echo "<tr>"
                              . "<td class=''>" . $list["docno"] . "</td>"
                              . "<td class='text-left text-nowrap'>" . $list["abnormal"] . "</td>"
                              . "<td class=''>" . $list["date1"] . "</td>"
                              . "<td class=''>" . $list["finder"] . "</td>"
                              . "<td class=''>" . $list['desc1'] . "</td>"
                              . "<td class=''>" . $list['loc_code'] . "</td>"
                              . "<td class=' text-nowrap'>" . $list['improve'] . "</td>"
                              . "<td class=''>" . $mte . "</td>"
                              . "<td class=''>" . $eng . "</td>"
                              . "<td class=''>" . $itd . "</td>"
                              . "<td class=''>" . $omd . "</td>"
                              . "<td class=''>" . $list['pic'] . "</td>"
                              . "<td class='text-center'>" . $ttda . "</td>"
                              . "<td class='text-center'>" . $ttdb . "</td>"
                              . "<td class='text-center'>" . $ttdc . "</td>"
                              . "<td class=''>" . $list['date2'] . "</td>"
                              . "<td class='text-left'>" . $list['comment1'] . "</td>"
                              . "</tr>";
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
              <div class="col-4"><label class="col-form-label">Start Date</label></div>
              <div class="col"><input type="text" name="date_from" class="form-control datepicker"
                  value="<?php echo $date_from; ?>"></div>
              <label class="col-form-label px-3">to</label>
              <div class="col"><input type="text" name="date_to" class="form-control datepicker"
                  value="<?php echo $date_to; ?>"></div>
            </div>
            <!-- <div class="row my-2">
              <div class="col-4"><label class="col-form-label">Shift</label></div>
              <div class="col"><select name="shift" id="shift" class="form-control select2" style="width: 300px">
                  <option value="" selected>Pilih Shift</option>
                  <?php
                  foreach ($data_shift as $shift) {
                    ?>
                    <option value="<?php echo $shift["seq"]; ?>" <?= ($shift["seq"] == $_GET["shift"]) ? 'selected' : '' ?>>
                      <?php echo $shift["pval1"]; ?>
                    </option>
                    <?php
                  }
                  ?>
                </select></div>
            </div>
            <div class="row my-2">
              <div class="col-4"><label class="col-form-label">Part Name</label></div>
              <div class="col">
                <select name="partname" id="partname" class="form-control select2" style="width: 300px">
                  <option value="" selected>Pilih Part Name</option>
                  <?php
                  foreach ($data_part as $row) {
                    ?>
                    <option value="<?php echo $row["partno"]; ?>" <?= ($row["partno"] == $_GET["partname"]) ? 'selected' : '' ?>>
                      <?= $row["partno"] ?> -
                      <?php echo $row["name1"]; ?>
                    </option>
                    <?php
                  }
                  ?>
                </select>
              </div>
            </div>
            <div class="row my-2">
              <div class="col-4"><label class="col-form-label">Part Name</label></div>
              <div class="col">
                <select name="status" id="status" class="form-control select2" style="width: 300px">
                  <option value="" selected>All</option>
                  <option value="C">Completed</option>
                  <option value="N">On Progress</option>

                </select>
              </div>
            </div> -->
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-pale-green" name="filter" value="filter">Apply Filter</button>
          </div>
        </div>
      </form>
    </div>
  </div>
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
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
          extend: 'excelHtml5',
          title: "report_tag_merah",
          className: 'btn btn-pale-green btn-sm',
          text: '<i class="material-icons">download</i>Download Excel',
          customize: function (xlsx) {

            //copy _createNode function from source
            function _createNode(doc, nodeName, opts) {
              var tempNode = doc.createElement(nodeName);

              if (opts) {
                if (opts.attr) {
                  $(tempNode).attr(opts.attr);
                }

                if (opts.children) {
                  $.each(opts.children, function (key, value) {
                    tempNode.appendChild(value);
                  });
                }

                if (opts.text !== null && opts.text !== undefined) {
                  tempNode.appendChild(doc.createTextNode(opts.text));
                }
              }

              return tempNode;
            }

            var sheet = xlsx.xl.worksheets['sheet1.xml'];
            var mergeCells = $('mergeCells', sheet);
            mergeCells[0].children[0].remove(); // remove merge cell 1st row

            var rows = $('row', sheet);
            rows[0].children[0].remove(); // clear header cell

            // create new cell
            rows[0].appendChild(_createNode(sheet, 'c', {
              attr: {
                t: 'inlineStr',
                r: 'G1', //address of new cell
                s: 51 // center style - https://www.datatables.net/reference/button/excelHtml5
              },
              children: {
                row: _createNode(sheet, 'is', {
                  children: {
                    row: _createNode(sheet, 't', {
                      text: 'PIC Dept'
                    })
                  }
                })
              }
            }));


            // set new cell merged
            mergeCells[0].appendChild(_createNode(sheet, 'mergeCell', {
              attr: {
                ref: 'G1:J1' // merge address
              }
            }));

            mergeCells.attr('count', mergeCells.attr('count') + 1);

            // create new cell
            rows[0].appendChild(_createNode(sheet, 'c', {
              attr: {
                t: 'inlineStr',
                r: 'L1', //address of new cell
                s: 51 // center style - https://www.datatables.net/reference/button/excelHtml5
              },
              children: {
                row: _createNode(sheet, 'is', {
                  children: {
                    row: _createNode(sheet, 't', {
                      text: 'Sign Leader'
                    })
                  }
                })
              }
            }));


            // set new cell merged
            mergeCells[0].appendChild(_createNode(sheet, 'mergeCell', {
              attr: {
                ref: 'L1:N1' // merge address
              }
            }));

            mergeCells.attr('count', mergeCells.attr('count') + 1);
          }
        },
        {
          className: 'btn btn-pale-green-outlined btn-sm',
          text: '<i class="material-icons">filter_alt</i> Filter',
          action: function () {
            $('#modal_filter').modal("show");
          }
        }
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
  </script>
</body>

</html>