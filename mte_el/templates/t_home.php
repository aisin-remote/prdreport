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
    <link href="vendors/apexchart/apexcharts.css" rel="stylesheet" type="text/css" />
    <link href="vendors/ega/css/dashboard.css" rel="stylesheet" type="text/css"/>
  </head>

  <body>
    <?php include "common/t_nav_top.php"; ?>
    <div id="layoutSidenav">
      <?php include "common/t_nav_left.php"; ?>
      <div id="layoutSidenav_content">
        <main>
          <div class="container-fluid mt-2">
            <ol class="breadcrumb mb-2 bg-transparent">
              <li class="breadcrumb-item">
                <?php echo $template["group"]; ?>
              </li>
              <li class="breadcrumb-item active">
                <?php echo $template["menu"]; ?>
              </li>
            </ol>
            <div class="row" id="stock_dashboard">
              <?php
              if (!empty($shown_spart)) {
                foreach ($shown_spart as $list) {
                  echo '<div class="col-md-4 col-xl-3">
                          <div class="card ' . $list["color"] . ' order-card">
                            <div class="card-block mb-0">
                              <h6 class="m-b-20">' . $list["name1"] . '<br>' . $list["part_type"] . '</h6>
                              <h2 class="text-right"><i class="material-icons f-left">inventory_2</i><span>' . $list["stock"] . '</span></h2>
                              <p class="mb-0">Minimum Stock<span class="f-right">' . $list["min_stock"] . '</span></p>
                            </div>
                          </div>
                        </div>';
                }
              }
              ?>
            </div>
          </div>
        </main>
        <?php include 'common/t_footer.php'; ?>
      </div>
    </div>
    <input type="hidden" id="usrid" value="<?php echo $_SESSION[LOGIN_SESSION]; ?>">
    <?php include 'common/t_js.php'; ?>
    <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
    <script src="vendors/apexchart/apexcharts.min.js" type="text/javascript"></script>
    <script>
      $(document).ready(function () {
        setInterval(updateDashboard, 5000);
      });
      function updateDashboard() {
        $.getJSON(
          "?action=api_dashboard",
          {device_id: '<?= $_SERVER["REMOTE_ADDR"] ?>'},
          function (data) {
            var append_data = "";
            if (data.shown_spart) {
              $.each(data.shown_spart, function (index, value) {
                append_data += '<div class="col-md-4 col-xl-3">'
                  + '<div class="card ' + value.color + ' order-card">'
                  + '<div class="card-block mb-0">'
                  + '<h6 class="m-b-20">' + value.name1 + '<br>' + value.part_type + '</h6>'
                  + '<h2 class="text-right"><i class="material-icons f-left">inventory_2</i><span>' + value.stock + '</span></h2>'
                  + '<p class="mb-0">Minimum Stock<span class="f-right">' + value.min_stock + '</span></p>'
                  + '</div>'
                  + '</div>'
                  + '</div>';
              });
            }
            $("#stock_dashboard").html(append_data);
          });
      }
    </script>
  </body>

</html>