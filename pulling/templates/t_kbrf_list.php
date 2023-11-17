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
            <ol class="breadcrumb mb-4 mt-4">
              <li class="breadcrumb-item"><?php echo $template["group"]; ?></li>
              <li class="breadcrumb-item active"><?php echo $template["menu"]; ?></li>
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
                <div class="card">
                  <div class="card-body">
                    <!-- Edit Here -->
                    <table class="table table-sm" id="data-table-x">
                      <thead>
                        <tr>
                          <th>Kanban Tag</th>
                          <th>Customer</th>
                          <th>Customer Name</th>
                          <th>Part No.</th>
                          <th>Cust Part No.</th>
                          <th>Part Description</th>
                          <th class='text-center'>Registered Date</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (!empty($data["list"])) {
                          foreach ($data["list"] as $list) {
                            echo "<tr>"
                            . "<td>" . $list["rfid_tag"] . "</td>"
                            . "<td>" . $list["lifnr"] . "</td>"
                            . "<td>" . $list["cust_name"] . "</td>"
                            . "<td>" . $list["matnr"] . "</td>"
                            . "<td>" . $list["matn1"] . "</td>"
                            . "<td>" . $list["mat_name"] . "</td>"
                            . "<td class='text-center'>" . $list["reg_dt"] . "</td>"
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
    <div class="modal fade" id="modal_upload" data-backdrop="static" data-keyboard="false" tabindex="-1"
         aria-labelledby="modal_upload_label" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form id="my_form" method="post" action="?action=<?= $action; ?>&upload_excel=true" enctype="multipart/form-data">
            <div class="modal-header">
              <h5 class="modal-title" id="modal_upload_label"><span class="material-icons">upload</span> Upload RFID</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body pb-1">
              <div class="row">
                <div class="col-12">
                  <a href="media/template/template_upload_kanban_rfid.xlsx" class="btn btn-block btn-info">Download Template</a>
                </div>
                <div class="col-12 input-group input-group-sm mt-3 mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="inputGroupFileAddon01">Upload</span>
                  </div>
                  <div class="custom-file">
                    <input accept=".xls, .xlsx" name="excel" type="file" class="custom-file-input" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01">
                    <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary" name="filter" id="filter" value="filter">Upload</button>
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
            [1, 'asc']
          ],
          dom: "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-2'l><'col-sm-12 col-md-4'f>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
          buttons: [{
              extend: 'excel',
              title: "master_menu",
              className: 'btn btn-success btn-sm',
              text: '<i class="material-icons">download</i>Download Excel'
            }, {
              className: 'btn btn-info btn-sm',
              text: '<i class="material-icons">upload</i> Upload Excel',
              action: function () {
                $("#modal_upload").modal("show");
              }
            }
          ]
        });

        bsCustomFileInput.init();
      });

      $("#my_form").submit(function () {
        $(".btn").attr("disabled", "disabled");
        $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
      });
    </script>
  </body>
</html>
