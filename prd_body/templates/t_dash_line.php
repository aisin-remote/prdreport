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
</head>

<body>
  <?php include "common/t_nav_top.php"; ?>
  <div id="layoutSidenav">
    <?php include "common/t_nav_left.php"; ?>
    <div id="layoutSidenav_content">
      <main>
        <div class="container-fluid mt-2">
          <ol class="breadcrumb mb-2">
            <li class="breadcrumb-item"><?php echo $template["group"]; ?></li>
            <li class="breadcrumb-item active"><?php echo $template["menu"]; ?></li>
          </ol>

          <div class="row justify-content-center">
            <?php
            foreach ($data["line"] as $line) {
              if ($line["line_st"] == "2" || $line["line_st"] == "0") {
                ?>
                <div class="col-2 mb-2">
                  <div class="card">
                    <div class="card-body bg-danger text-center" id="card-body-<?= str_replace(" ","", $line["line_id"]) ?>">
                      <p class="mb-2 font-weight-bold h4 text-white" id="title-<?= str_replace(" ","", $line["line_id"]) ?>"><?= $line["name1"] ?></p>
                      <p class="mb-2 text-white" id="status-<?= str_replace(" ","", $line["line_id"]) ?>">STOP</p>
                      <p class="mb-1 text-ega-abu">Material</p>
                      <p class="mb-1 text-white" id="matnr-<?= str_replace(" ","", $line["line_id"]) ?>" style="font-size: 12px">-</p>
                      <p class="mb-1 text-ega-abu">Start Date</p>
                      <p class="mb-1 text-white" id="start-<?= str_replace(" ","", $line["line_id"]) ?>" style="font-size: 12px">-</p>
                      <p class="mb-1 text-ega-abu">QTY OK</p>
                      <p class="mb-0 text-white" id="ok-<?= str_replace(" ","", $line["line_id"]) ?>" style="font-size: 12px">-</p>
                    </div>
                  </div>
                </div>
                <?php
              } else {
                foreach ($data["list"] as $data) {
                  if ($data["line_id"] == $line["line_id"] && $line["line_st"] == "1" && $data["matnr"] == $line["matnr_dash"]) {
                  ?>
                  <div class="col-2">
                    <div class="card">
                      <div class="card-body bg-ega-blue text-center" id="card-body-<?= str_replace(" ","", $line["line_id"]) ?>">
                        <p class="mb-2 font-weight-bold h4" id="title-<?= str_replace(" ","", $line["line_id"]) ?>"><?= $line["name1"] ?></p>
                        <p class="mb-2" id="status-<?= str_replace(" ","", $line["line_id"]) ?>">RUNNING</p>
                        <p class="mb-1 text-ega-abu">Material</p>
                        <p class="mb-1" id="matnr-<?= str_replace(" ","", $line["line_id"]) ?>" style="font-size: 12px"><?= $data["maktx"] ?> (<?= $data["backno"] ?>)</p>
                        <p class="mb-1 text-ega-abu">Start Date</p>
                        <p class="mb-1" id="start-<?= str_replace(" ","", $line["line_id"]) ?>" style="font-size: 12px"><?= $data["str_dt"] ?></p>
                        <p class="mb-1 text-ega-abu">QTY OK</p>
                        <p class="mb-0" id="ok-<?= str_replace(" ","", $line["line_id"]) ?>" style="font-size: 12px"><?= $data["menge"] ?></p>
                      </div>
                    </div>
                  </div>
                  <?php
                  }
                }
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
    setInterval(updateDashboard, 5000);

    $(document).ready(function () {
      updateDashboard();
    });

    function updateDashboard() {
      $.getJSON(
        "?action=api_dash_line", {},
        function (data) {
          let line = data.line;
          let list = data.list;

          line.map(function (row1) {
            console.log(row1.line_st);
            const lineIdClean = row1.line_id.replace(/\s+/g, '');

            if (row1.line_st == "2" || row1.line_st == "0") {
              // Gunakan attribute selector [id="..."] dan method chaining
              $(`[id="card-body-${lineIdClean}"]`).removeClass("bg-ega-blue").addClass("bg-danger");
              $(`[id="title-${lineIdClean}"]`).addClass("text-white");
              
              // Update elemen status dan tambahkan class dalam satu baris
              $(`[id="status-${lineIdClean}"]`).html("STOP").addClass("text-white");
              
              // Update elemen lainnya dan tambahkan class
              $(`[id="matnr-${lineIdClean}"]`).html("-").addClass("text-white");
              $(`[id="start-${lineIdClean}"]`).html("-").addClass("text-white");
              $(`[id="ok-${lineIdClean}"]`).html("-").addClass("text-white");

            } else {
              list.map(function (row2) {
                if (row1.line_id === row2.line_id && row1.line_st == "1" && row2.matnr === row1.matnr_dash) {
                  // Gunakan attribute selector [id="..."] dan method chaining
                  $(`[id="card-body-${lineIdClean}"]`).removeClass("bg-danger").addClass("bg-ega-blue");
                  
                  // Hapus class 'text-white' dari semua elemen teks saat RUNNING
                  $(`[id*="${lineIdClean}"]`).removeClass("text-white");
                  
                  // Update elemen dengan informasi baru
                  $(`[id="status-${lineIdClean}"]`).html("RUNNING");
                  $(`[id="matnr-${lineIdClean}"]`).html(`${row2.maktx} (${row2.backno})`);
                  $(`[id="start-${lineIdClean}"]`).html(row2.str_dt);
                  $(`[id="ok-${lineIdClean}"]`).html(row2.menge);
                }
              });
            }
          })
        }
      );
    }

    var elem = document.getElementById("fs");

    function fullscreen() {
      //document.body.style.zoom = '75%';
      $("#btn-exit-fullscreen").removeClass("d-none");
      if (elem.requestFullscreen) {
        elem.requestFullscreen();
      } else if (elem.mozRequestFullScreen) {
        /* Firefox */
        elem.mozRequestFullScreen();
      } else if (elem.webkitRequestFullscreen) {
        /* Chrome, Safari and Opera */
        elem.webkitRequestFullscreen();
      } else if (elem.msRequestFullscreen) {
        /* IE/Edge */
        elem.msRequestFullscreen();
      }
    }

    /* Close fullscreen */
    function closeFullscreen() {
      $("#btn-exit-fullscreen").addClass("d-none");
      if (document.exitFullscreen) {
        document.exitFullscreen();
      } else if (document.webkitExitFullscreen) {
        /* Safari */
        document.webkitExitFullscreen();
      } else if (document.msExitFullscreen) {
        /* IE11 */
        document.msExitFullscreen();
      }
    }

    $("#fs-btn").click(fullscreen);

    $(document).bind('webkitfullscreenchange mozfullscreenchange fullscreenchange', function (e) {
      var state = document.fullScreen || document.mozFullScreen || document.webkitIsFullScreen;
      var event = state ? 'FullscreenOn' : 'FullscreenOff';

      // Now do something interesting
      if (event == "FullscreenOff") {
        closeFullscreen();
      }

    });
  </script>
</body>

</html>