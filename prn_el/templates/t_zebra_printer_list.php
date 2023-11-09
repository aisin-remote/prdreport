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
                          <th>IP Address</th>
                          <th>Port</th>
                          <th>Description</th>
                          <th>Printer DPI</th>
                          <th>Label Width (mm)</th>
                          <th>Label Height (mm)</th>
                          <th>Label Top</th>
                          <th>Label Shift</th>
                          <th class="text-center">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (!empty($data["list"])) {
                          foreach ($data["list"] as $list) {
                            echo "<tr>"
                            . "<td>" . $list["printer_ip"] . "</td>"
                            . "<td>" . $list["printer_port"] . "</td>"
                            . "<td>" . $list["printer_name"] . "</td>"
                            . "<td>" . $list["printer_dpi"] . "</td>"
                            . "<td>" . $list["label_width"] . "</td>"
                            . "<td>" . $list["label_height"] . "</td>"
                            . "<td>" . $list["lt"] . "</td>"
                            . "<td>" . $list["ls"] . "</td>"
                            . "<td class='text-center'>"
                            . "<a href='?action=$action&id=" . $list["printer_ip"] . "' class='btn btn-outline-dark btn-xs mr-1'><i class='material-icons'>edit</i> edit</a>"
                            . "<a href='?action=$action&id=" . $list["printer_ip"] . "&delete=delete' class='btn btn-outline-danger btn-xs mr-1'><i class='material-icons'>delete</i> delete</a>"
                            . "<button type='button' class='btn btn-outline-warning btn-xs mr-1' onclick='resetPrinter(\"" . $list["printer_ip"] . "\",\"" . $list["printer_port"] . "\")'><i class='material-icons'>refresh</i> reset printer</button>"
                            . "<button type='button' class='btn btn-outline-info btn-xs' onclick='testPrinter(\"" . $list["printer_ip"] . "\",\"" . $list["printer_port"] . "\")'><i class='material-icons'>print</i> test printer</button>"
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
      $(document).ready(function () {
        $("#data-table-x").DataTable({
          stateSave: true,
          dom: "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-2'l><'col-sm-12 col-md-4'f>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
          buttons: [{
              extend: 'excel',
              title: "master_menu",
              className: 'btn btn-success btn-sm',
              text: '<i class="material-icons">download</i>Download Excel',
              exportOptions: {
                columns: [0, 1, 2]
              }
            }, {
              className: 'btn btn-primary btn-sm',
              text: '<i class="material-icons">add</i> New',
              action: function () {
                window.location.href = '?action=<?php echo $action ?>&id=0';
              }
            }
          ]
        });
      });

      function resetPrinter(printer_ip, printer_port) {
        $.ajax({
          type: "POST",
          url: "?action=reset_zebra_printer",
          crossDomain: true,
          data: {
            ip_addr: printer_ip,
            port: printer_port,
            device_id: "LOCALHOST"
          },
          success: function (data) {
            var isJson = true;
            try {
              var result = $.parseJSON(data);
            } catch (err) {
              isJson = false;
              alert(err);
            }
            if (isJson === true) {
              if (result.status == true) {
                alert(result.message);
              } else {
                alert(result.message);
              }
            }
          },
          error: function () {
            alert("Connection Failed");
          }
        });
      }

      function testPrinter(printer_ip, printer_port) {
        $.ajax({
          type: "POST",
          url: "?action=test_zebra_printer",
          crossDomain: true,
          data: {
            ip_addr: printer_ip,
            port: printer_port,
            device_id: "LOCALHOST"
          },
          success: function (data) {
            var isJson = true;
            try {
              var result = $.parseJSON(data);
            } catch (err) {
              isJson = false;
              alert(err);
            }
            if (isJson === true) {
              if (result.status == true) {
                alert(result.message);
              } else {
                alert(result.message);
              }
            }
          },
          error: function () {
            alert("Connection Failed");
          }
        });
      }
    </script>
  </body>
</html>
