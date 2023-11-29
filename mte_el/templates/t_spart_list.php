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
                    <form id="my_form" method="post" action="?action=<?= $action ?>&update_status_dashboard=true">
                      <table class="table" id="data-table-x">
                        <thead class="bg-light text-uppercase">
                          <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th class="text-center">Supplier</th>
                            <th class="text-center">Price</th>
                            <th class="text-center">Dashboard</th>
                            <th class="text-center">Delete</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          if (!empty($data["list"])) {
                            foreach ($data["list"] as $list) {
                              $selected = "";
                              if ($list["dash"] == "X") {
                                $selected = "checked";
                              }
                              $cb_dash = '<div class="custom-control custom-switch">
                                          <input type="checkbox" ' . $selected . ' name="dash[' . $list["part_id"] . ']" class="custom-control-input" id="dash_' . $list["part_id"] . '">
                                          <label class="custom-control-label" for="dash_' . $list["part_id"] . '">&nbsp</label>
                                        </div>';
                              echo "<tr>"
                              . "<td><a href='?action=$action&id=" . $list["part_id"] . "'><u>" . $list["part_id"] . "</u></a></td>"
                              . "<td>" . $list["name1"] . "</td>"
                              . "<td>" . $list["type1"] . "</td>"
                              . "<td class='text-center'>" . $list["vendor"] . "</td>"
                              . "<td class='text-center'>" . $list["price"] . "</td>"
                              . "<td class='text-center'>" . $cb_dash . "</td>"
                              . "<td class='text-center'><a href='?action=$action&id=" . $list["part_id"] . "&delete=true' class='btn btn-danger btn-xs'><i class='material-icons'>delete</i></a></td>"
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
            <div class="row">

            </div>
          </div>
        </main>
        <?php include 'common/t_footer.php'; ?>
      </div>
    </div>
    <?php include 'common/t_js.php'; ?>
    <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
    <script>
      $("#my_form").submit(function () {
        $(".btn").attr("disabled", "disabled");
        $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
      });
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
              className: 'btn btn-primary btn-sm',
              text: '<i class="material-icons">add</i> New',
              action: function () {
                window.location.href = '?action=<?php echo $action ?>&id=0';
              }
            }, {
              className: 'btn btn-info btn-sm',
              text: '<i class="material-icons">refresh</i> Refresh from SATO',
              action: function () {
                $(".btn").attr("disabled", "disabled");
                $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
                window.location.href = '?action=<?php echo $action ?>&refresh_from_sato=true';
              }
            }, {
              className: 'btn btn-secondary btn-sm',
              text: '<i class="material-icons">refresh</i> Update Status Dahsboard',
              action: function () {
                $("#my_form").submit();
              }
            }
          ]
        });
      });
    </script>
  </body>
</html>
