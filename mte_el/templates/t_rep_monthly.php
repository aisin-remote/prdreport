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
  <style>
    .thead-color1 {
      background-color: #CCFF66;
    }

    .thead-color2 {
      background-color: #FF9999;
    }

    .thead-color3 {
      background-color: #00FFFF;
    }

    table.table-bordered>thead>tr>th {
      border: 1px solid gray;
    }
  </style>

  <body>
    <?php include "common/t_nav_top.php"; ?>
    <div id="layoutSidenav">
      <?php include "common/t_nav_left.php"; ?>
      <div id="layoutSidenav_content">
        <main>
          <div class="container-fluid">
            <ol class="breadcrumb mb-2 mt-2 bg-transparent">
              <li class="breadcrumb-item">
                <?php echo $template["group"]; ?>
              </li>
              <li class="breadcrumb-item active">
                <?php echo $template["menu"]; ?>
              </li>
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

                    <!-- Filter -->
                    <form id="myForm" method="GET" action="#">
                      <!-- Edit Here -->
                      <div class="form-group row mb-2">
                        <label class="col-form-label col-lg-1 col-md-2 col-sm-12 font-weight-bold">Bulan</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="hidden" name="action" value="<?= $action; ?>">
                          <input type="text" name="date" id="date" class="form-control form-control-sm pl-1 datepicker"
                                 value="<?= $month ?>">
                        </div>
                      </div>
                    </form>

                    <!-- Table -->
                    <div class="table-responsive">
                      <table class="table table-bordered table-sm border-dark text-nowrap" id="data-table-x">
                        <thead class="bg-light">
                          <tr>
                            <th rowspan="2" class="align-middle text-center thead-color1">Kategori request</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Section'</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Department request</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Requestor</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Waktu terjadinya kerusakan</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Waktu request dimulainya repair
                            </th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Content Request</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Waktu Pelaksanaan</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">STOP 6</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Potensi Bahaya</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Cara Penanggulangan</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Tanggal (Angka)</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Tanggal Details</th>
                            <th rowspan="2" class="align-middle text-center thead-color2">Week</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Produksi</th>
                            <th rowspan="2" class="align-middle text-center thead-color2">Line</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Nama Mesin</th>
                            <th rowspan="2" class="align-middle text-center thead-color2">Nomer Mesin</th>
                            <th rowspan="2" class="align-middle text-center thead-color2">Maker</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Kind Problem</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Klasifikasi proses maintenance
                            </th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Line Status</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">PIC Repair</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Kondisi Actual</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Penyebab 1</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Penyebab 2</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Repair Status</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Penganganan/Repair abnormal</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">Responsibility Problem</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">Korelasi Preventive</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Waktu form di terima</th>
                            <th colspan="2" class="align-middle text-center thead-color1">Jam Kerja</th>
                            <th rowspan="2" class="align-middle text-center thead-color2">Durasi total (Menit)</th>
                            <th rowspan="2" class="align-middle text-center thead-color2">Working Time</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Konversi stop</th>
                            <th rowspan="2" class="align-middle text-center thead-color1">Line Stop</th>
                            <th rowspan="2" class="align-middle text-center thead-color2">Konversi</th>
                            <th rowspan="2" class="align-middle text-center thead-color2">Tidak Stop</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">Waktu diagnosa</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">MP diagnosa</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">Waktu Disassembly</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">MP Disassembly</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">Waktu Analysis</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">MP Analysis</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">Waktu Sparepart</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">MP Sparepart</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">Waktu Repair Assy</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">MP Repair Assy</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">Waktu Trial</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">MP Trial</th>
                            <th rowspan="2" class="align-middle text-center thead-color2">Total Waktu</th>
                            <th rowspan="2" class="align-middle text-center thead-color2">Total Man Hours</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">Status Action</th>
                            <th rowspan="2" class="align-middle text-center thead-color3">Dominant Cause</th>
                            <th colspan="2" class="align-middle text-center thead-color1">Konfirmasi Setelah
                              repair</th>
                            <th colspan="6" class="align-middle text-center thead-color1">Part yang rusak/di ganti</th>
                            <th colspan="6" class="align-middle text-center thead-color3">PENCEGAHAN TERJADI KEMBALI</th>
                          </tr>
                          <tr>
                            <th class="text-center align-middle thead-color1">Mulai</th>
                            <th class="text-center align-middle thead-color1">Finish</th>
                            <th class="text-center align-middle thead-color1">Quality Product</th>
                            <th class="text-center align-middle thead-color1">Trial Machine</th>
                            <th class="text-center align-middle thead-color1">Nama Part</th>
                            <th class="text-center align-middle thead-color1">Type</th>
                            <th class="text-center align-middle thead-color1">Maker</th>
                            <th class="text-center align-middle thead-color1">Status Part</th>
                            <th class="text-center align-middle thead-color1">Quantity</th>
                            <th class="text-center align-middle thead-color1">Harga Total</th>
                            <th class="text-center align-middle thead-color3">Item Request</th>
                            <th class="text-center align-middle thead-color3">Dept Request</th>
                            <th class="text-center align-middle thead-color3">Content Jawaban</th>
                            <th class="text-center align-middle thead-color3">Tanggal</th>
                            <th class="text-center align-middle thead-color3">Divisi Pelaksana</th>
                            <th class="text-center align-middle thead-color3">Section</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          if (!empty($data["list"])) {
                            foreach ($data["list"] as $list) {
                              echo "<tr>"
                              . "<td class='text-center align-middle'>" . $list["type_name"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["sctn_name"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["dept_name"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["emp_dept"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["prob_dt"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["req_dt"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["req_content"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["time_name"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["stop_name"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["pot_bhy"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["cpn_bhy"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["numbers_dt"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["details_dt"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["numbers_week"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["prod_tx"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["line_code"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["mach_name"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["mach_id"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["mach_vndr"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["knprob"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["rclas_list"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["line_list"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["pic_list"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["cond_act"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["reason_1"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["reason_2"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["handle_name"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["hndl_det"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["resp_name"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["kprev_name"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["dt_recv"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["dt_rprs"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["dt_rprf"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["diff_format"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["diff_minutes"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["konv_stop"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["ln_stop"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["konv"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["not_stop"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["wk1_tm"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["wk1_mp"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["wk2_tm"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["wk2_mp"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["wk4_tm"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["wk4_mp"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["wk3_tm"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["wk3_mp"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["wk5_tm"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["wk5_mp"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["wk6_tm"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["wk6_mp"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["tot_waktu"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["tot_man_h"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["line_list"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["dom_name"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["qas"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["mac"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["part_name"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list[""] . "</td>"
                              . "<td class='text-center align-middle'>" . $list[""] . "</td>"
                              . "<td class='text-center align-middle'>" . $list[""] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["part_qty"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["part_price"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["prev_ir"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["prev_apr"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["prev_ac"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["prev_dt"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["prev_div"] . "</td>"
                              . "<td class='text-center align-middle'>" . $list["prev_sec"] . "</td>"
                              . "</tr>";
                            }
                          } else {
                            echo "<tr>"
                            . "<td class='text-center' colspan='63'>No data available</td>"
                            . "</tr>";
                          }
                          ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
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
          order: [[2, 'asc']],
          dom: "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-2'l><'col-sm-12 col-md-4'f>>" + "<'row'<'col-sm-12'tr>>" + "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
          buttons: [
            {
              extend: 'excel',
              title: "Monthly Problem",
              className: 'btn btn-success btn-sm',
              text: '<i class="material-icons">download</i>Download Excel'
            },
          ]
        });
      });

      $(".datepicker").flatpickr({
        altInput: true,
        altFormat: "M Y",
        plugins: [
          new monthSelectPlugin({
            shorthand: true,
            dateFormat: "m-Y",
            altInput: true,
            altFormat: "M Y",
            theme: "dark"
          })
        ]
      });

      $("#date").on("change", function () {
        $("#myForm").submit();
      });
    </script>
  </body>

</html>