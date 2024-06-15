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
            <ol class="breadcrumb mb-4 mt-4">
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
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-lg-6 col-sm-12">
                        <!-- filter placement -->

                      </div>
                      <div class="col-lg-6 col-sm-12">
                        <div class="d-flex justify-content-end">
                          <!-- button placement -->
                          <a class="btn btn-primary" href="?action=<?php echo $action ?>&id=0"><span
                              class="material-icons">add</span>New</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-12">
                <div class="card mt-2">
                  <div class="card-body">
                    <div class="table-responsive">
                      <!-- Edit Here -->
                      <table class="table table-sm table-striped text-center" id="data-table-x">
                        <thead>
                          <tr>
                            <th class="">Plant</th>
                            <th class="">Line</th>
                            <th class="">Mesin</th>
                            <th class="">Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          if (!empty($data["list"])) {
                            foreach ($data["list"] as $list) {
                              echo "<tr>"
                              . "<td class=''>" . $list["desc1"] . "</td>"
                              . "<td class=''>" . $list["line1"] . "</td>"
                              . "<td class=''>" . $list["loc"] . "</td>"
                              . "<td class='text-center'>"
                              . "<a href='?action=$action&id=" . $list["plant"] . "&id1=" . $list["line1"] . "&id2=" . $list["loc"] . "' class='btn btn-outline-secondary btn-sm mr-1'><i class='material-icons'>edit</i></a>"
                              . "<button type='button' onclick='modalDelete(\"" . $list["plant"] . "\",\"" . $list["line1"] . "\",\"" . $list["loc"] . "\")' class='btn btn-outline-danger btn-sm'><i class='material-icons'>delete</i></button>"
                              . "</td>"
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

    <input type="hidden" name="id" id="empid">

    <div class="modal fade" id="modal_delete" data-backdrop="static" data-keyboard="false" tabindex="-1"
         aria-labelledby="modal_upload_label" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form method="GET" action="" enctype="multipart/form-data">
            <div class="modal-header">
              <h5 class="modal-title" id="modal_upload_label"><span class="material-icons">delete</span> Delete Data
                Area</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="input-group mb-3">
                <label class="custom-label" for="delete-confirmation">Apakah Anda yakin ingin menghapus data ini ?</label>
              </div>
              <input type="hidden" id="plant" value="">
              <input type="hidden" id="line" value="">
              <input type="hidden" id="loc" value="">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-outline-danger" onclick="delData()">Delete</button>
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
                        extend: 'excel',
                        title: "Member/Operator List",
                        className: 'btn btn-primary btn-sm',
                        text: '<i class="material-icons">download</i>Download Excel',
                        exportOptions: {
                          columns: [0, 1, 2]
                        }
                      }, ]
                  });

                  $("#checkAll").change(function () {
                    $("input[type='checkbox']").prop("checked", this.checked);
                  });
                });

                function modalDelete(plant, line, loc) {
                  $("#plant").val(plant);
                  $("#line").val(line);
                  $("#loc").val(loc);
                  $("#modal_delete").modal("show");
                }

                function delData() {
                  window.location.href = "?action=<?= $action ?>&delete=" + $("#plant").val() + "&delete1=" + $("#line").val() + "&delete2=" + $("#loc").val();
                }

                $('td').each(function () {
                  if ($(this).html() == 'Active') {
                    $(this).css('color', 'green');
                  } else if ($(this).html() == 'Inactive') {
                    $(this).css('color', 'red');
                  }
                });
    </script>
  </body>

</html>