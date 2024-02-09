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
                <div class="card mt-2">
                  <div class="card-body">
                    <!-- Edit Here -->
                    <table class="table table-sm table-bordered" id="data-table">
                      <thead>
                        <tr>
                          <th class="text-center">Material</th>
                          <th class="text-center">Str. Loc</th>
                          <th class="text-center">From Date</th>
                          <th class="text-center">To Date</th>
                          <th class="text-center">Opening Stock</th>
                          <th class="text-center">Total Receipt</th>
                          <th class="text-center">Total Issue</th>
                          <th class="text-center">Closing Stock</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="text-center"><?= $matnr ?></td>
                          <td class="text-center"><?= $lgort ?></td>
                          <td class="text-center"><?= $date_from ?></td>
                          <td class="text-center"><?= $date_to ?></td>
                          <td class="text-right"><?= $qty_open ?></td>
                          <td class="text-right"><?= $qty_plus ?></td>
                          <td class="text-right"><?= $qty_min ?></td>
                          <td class="text-right"><?= $qty_close ?></td>
                        </tr>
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
      });
    </script>
  </body>
</html>
