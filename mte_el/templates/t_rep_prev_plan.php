<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
  <head>
    <?php include "common/t_css.php"; ?>
    <link href="vendors/ega/css/styles.css" rel="stylesheet" type="text/css"/>
  </head>
  <body>
    <?php include "common/t_nav_top.php"; ?>
    <div id="layoutSidenav">
      <?php include "common/t_nav_left.php"; ?>
      <div id="layoutSidenav_content">
        <main>
          <div class="container-fluid">
            <ol class="breadcrumb mb-2 mt-2 bg-transparent">
              <li class="breadcrumb-item"><?php echo $template["group"]; ?></li>
              <li class="breadcrumb-item active"><?php echo $template["menu"]; ?></li>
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
                    <table class="table" id="data-table-x">
                      <thead class="bg-light text-uppercase">
                        <tr>
                          <th>Preventive ID</th>
                          <th>Line Code</th>
                          <th>Machine</th>
                          <th class='text-center'>Date</th>
                          <th class='text-center'>Est. Time</th>
                          <th class='text-center'>Status</th>
                          <th class='text-center'>Reschedule Date</th>
                          <th class='text-center'>Reschedule Time</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (!empty($data["list"])) {
                          foreach ($data["list"] as $list) {
                            echo "<tr>"
                            . "<td>" . $list["prev_id"] . "</td>"
                            . "<td>" . $list["line_code"] . "</td>"
                            . "<td>" . $list["mach_name"] . "</td>"
                            . "<td class='text-center'>" . $list["tanggal"] . "</td>"
                            . "<td class='text-center'>" . $list["est_time"] . "</td>"
                            . "<td class='text-center'>" . $list["status"] . "</td>"
                            . "<td class='text-center'>" . $list["tanggal2"] . "</td>"
                            . "<td class='text-center'>" . $list["jam2"] . "</td>"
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
          <form method="get" action="#">
            <input type="hidden" name="action" value="<?= $action ?>">
            <div class="modal-header">
              <h5 class="modal-title" id="modal_filter_label"><span class="material-icons">filter_alt</span> Filter</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group row">
                <label for="date_from" class="col-sm-3 col-form-label">Date</label>
                <div class="col-sm-3">
                  <input type="text" id="date_from" name="date_from" class="form-control datepicker" value="<?= $date_from ?>">
                </div>
                <label for="date_to" class="col-sm-3 col-form-label">To</label>
                <div class="col-sm-3">
                  <input type="text" id="date_to" name="date_to" class="form-control datepicker" value="<?= $date_to ?>">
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

    <?php include 'common/t_js.php'; ?>
    <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
    <script>
      $(document).ready(function () {
        $("#data-table-x").DataTable({
          stateSave: true,
          order: [
            [2, 'asc']
          ],
          dom: "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-2'l><'col-sm-12 col-md-4'f>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
          buttons: [{
              extend: 'excel',
              title: "master_menu",
              className: 'btn btn-success btn-sm',
              text: '<i class="material-icons">download</i>Download Excel'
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

        $('.modal_select2').select2({
          dropdownParent: $('#modal_filter'),
          theme: 'bootstrap4',
          width: '100%'
        });

        $(".datepicker").flatpickr({
          altInput: true,
          altFormat: "d-m-Y",
          dateFormat: "Y-m-d"
        });
      });

      $("input, select").change(function () {
        $(":submit").removeAttr("disabled");
      });
    </script>
  </body>
</html>
