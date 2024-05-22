<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>

  <head>
    <?php include "common/t_css.php"; ?>
    <link href="vendors/flatpickr/plugins/confirmDate/confirmDate.css" rel="stylesheet" type="text/css" />
    <link href="vendors/ega/css/styles.css" rel="stylesheet" type="text/css" />
  </head>

  <body>
    <?php include "common/t_nav_top.php"; ?>
    <div id="layoutSidenav">
      <?php include "common/t_nav_left.php"; ?>
      <div id="layoutSidenav_content">
        <main>
          <div class="container-fluid">
            <ol class="breadcrumb mb-1 mt-2 bg-transparent">
              <li class="breadcrumb-item">
                <?php echo $template["group"]; ?>
              </li>
              <li class="breadcrumb-item">
                <a href="?action=<?= $action ?>">
                  <?php echo $template["menu"]; ?>
                </a>
              </li>
              <li class="breadcrumb-item active">
                Edit
              </li>
            </ol>
            <?php
            if (isset($_GET["error"])) {
              echo '<div class="alert alert-danger mb-1 alert-dismissible fade show" role="alert">
                      Error : ' . $_GET["error"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
            }
            ?>
            <form id="my_form" method="post" action="?action=<?php echo $action; ?>&id=<?php echo $id; ?>">
              <input type="hidden" name="save" value="save">
              <div class="row">
                <div class="col-12">
                  <div class="card mt-0">
                    <div class="card-body">
                      <!-- Edit Here -->
                      <div class="d-flex justify-content-center border py-2">
                        <b class="m-0">No. Form : <?= $frm_no ?></b>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Kriteria Pekerjaan</label>
                        <div class="col-lg-10 col-md-9 col-sm-12 pt-2">
                          <?php
                          if (!empty($list_type1)) {
                            foreach ($list_type1 as $grp) {
                              if ($grp["type1"] == $data["data"]["type1"]) {
                                echo '<div class="custom-control custom-radio custom-control-inline">';
                                echo '<input class="custom-control-input" type="radio" name="type1" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" required checked>';
                                echo '<label class="custom-control-label" for="radio_' . $grp["type1"] . '">
                                        ' . $grp["name1"] . '
                                      </label>';
                                echo '</div>';
                              } else {
                                echo '<div class="custom-control custom-radio custom-control-inline">';
                                echo '<input class="custom-control-input" type="radio" name="type1" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" required>';
                                echo '<label class="custom-control-label" for="radio_' . $grp["type1"] . '">
                                        ' . $grp["name1"] . '
                                      </label>';
                                echo '</div>';
                              }
                            }
                          }
                          ?>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Section</label>
                        <div class="col-lg-10 col-md-9 col-sm-12 pt-2">
                          <?php
                          if (!empty($list_sctn1)) {
                            foreach ($list_sctn1 as $grp) {
                              if ($grp["type1"] == $data["data"]["sctn1"]) {
                                echo '<div class="custom-control custom-radio custom-control-inline">';
                                echo '<input class="custom-control-input" type="radio" name="sctn1" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" required checked>';
                                echo '<label class="custom-control-label" for="radio_' . $grp["type1"] . '">
                                        ' . $grp["name1"] . '
                                      </label>';
                                echo '</div>';
                              } else {
                                echo '<div class="custom-control custom-radio custom-control-inline">';
                                echo '<input class="custom-control-input" type="radio" name="sctn1" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" required>';
                                echo '<label class="custom-control-label" for="radio_' . $grp["type1"] . '">
                                        ' . $grp["name1"] . '
                                      </label>';
                                echo '</div>';
                              }
                            }
                          }
                          ?>
                        </div>
                      </div>
                      <hr>
                      <h6>Departement Request</h6>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Departement Request</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <select name="dept1" class="form-control select2">
                            <?php
                            if (!empty($list_dept)) {
                              foreach ($list_dept as $grp) {
                                if ($grp["dept1"] == $data["data"]["dept1"]) {
                                  echo "<option value='" . $grp["dept1"] . "' selected>" . $grp["name1"] . "</option>";
                                } else {
                                  echo "<option value='" . $grp["dept1"] . "'>" . $grp["name1"] . "</option>";
                                }
                              }
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">PIC Departement</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input required type="text" name="emp_dept" class="form-control"
                                 value="<?php echo $data["data"]["emp_dept"]; ?>">
                        </div>
                      </div>
                      <hr>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Waktu Terjadinya Kerusakan</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input required type="text" name="prob_dt" id="prob_dt" class="form-control date_time"
                                 value="<?php echo $data["data"]["prob_dtx"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Waktu Request Repair</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input required type="text" name="req_dt" class="form-control date_time"
                                 value="<?php echo $data["data"]["req_dtx"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Content Request</label>
                        <div class="col-lg-5 col-md-6 col-sm-12">
                          <textarea required class="form-control"
                                    name="req_content"><?php echo $data["data"]["req_content"]; ?></textarea>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Waktu Pelaksanaan</label>
                        <div class="col-lg-10 col-md-9 col-sm-12 pt-2">
                          <?php
                          if (!empty($list_time1)) {
                            foreach ($list_time1 as $grp) {
                              if ($grp["type1"] == $data["data"]["time1"]) {
                                echo '<div class="custom-control custom-radio custom-control-inline">';
                                echo '<input class="custom-control-input" type="radio" name="time1" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" required checked>';
                                echo '<label class="custom-control-label" for="radio_' . $grp["type1"] . '">
                                        ' . $grp["name1"] . '
                                      </label>';
                                echo '</div>';
                              } else {
                                echo '<div class="custom-control custom-radio custom-control-inline">';
                                echo '<input class="custom-control-input" type="radio" name="time1" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" required>';
                                echo '<label class="custom-control-label" for="radio_' . $grp["type1"] . '">
                                        ' . $grp["name1"] . '
                                      </label>';
                                echo '</div>';
                              }
                            }
                          }
                          ?>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Tanggal Kejadian</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input required type="text" name="date1" id="date1" class="form-control date_time"
                                 value="<?php echo $data["data"]["date1"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-5 col-sm-12 text-nowrap">Line Code</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <select name="line_code" id="line_code" class="form-control select2">
                            <option value="" selected disabled>Select Line</option>
                            <?php
                            if (!empty($list_line)) {
                              foreach ($list_line as $row) {
                                if ($row["line_name"] == $data["data"]["line_code"]) {
                                  echo '<option value=' . $row["line_name"] . ' selected>' . $row["line_name"] . '</option>';
                                } else {
                                  echo '<option value=' . $row["line_name"] . '>' . $row["line_name"] . '</option>';
                                }
                                ?>
                                <?php
                              }
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label for="mach_id" class="col-form-label col-lg-2 col-md-3 col-sm-12 ">Mesin</label>
                        <div class="col-lg-6 col-md-9 col-sm-12">
                          <select name="mach_id" id="mach_id" class="form-control select2" data-live-search="true">
                            <option value="" selected disabled>Select Mesin</option>
                            <?php
                            if (!empty($list_mach)) {
                              foreach ($list_mach as $row) {
                                if ($row["mach_id"] == $data["data"]["mach_id"]) {
                                  echo '<option value=' . $row["mach_id"] . ' selected>' . $row["line_name"] . ' - ' . $row["mach_id"] . " - " . $row["name1"] . '</option>';
                                } else {
                                  echo '<option value=' . $row["mach_id"] . '>' . $row["line_name"] . ' - ' . $row["mach_id"] . " - " . $row["name1"] . '</option>';
                                }
                                ?>
                                <?php
                              }
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Nama Mesin</label>
                        <div class="col-lg-6 col-md-7 col-sm-12">
                          <input type="text" name="mach_name" id="mach_name" class="form-control"
                                 value="<?php echo $data["data"]["mach_name"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Maker</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="text" name="mach_vndr" id="mach_vndr" class="form-control"
                                 value="<?php echo $data["data"]["mach_vndr"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Produksi</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="text" name="prod_tx" class="form-control"
                                 value="<?php echo $data["data"]["prod_tx"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Tipe Mold / Model</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="text" name="mold_tx" class="form-control"
                                 value="<?php echo $data["data"]["mold_tx"]; ?>">
                        </div>
                      </div>

                      <div class="row">
                        <div class="d-none d-md-block d-lg-block col-lg-2 col-md-3">&nbsp;</div>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <button type="submit" name="save_btn" value="save" id="save_btn" class="btn btn-primary"><span
                              class="material-icons">save</span> Save</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">

              </div>
            </form>
          </div>
        </main>
        <?php include 'common/t_footer.php'; ?>
      </div>
    </div>
    <?php include 'common/t_js.php'; ?>
    <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
    <script src="vendors/flatpickr/plugins/confirmDate/confirmDate.js"></script>
    <script>
      $(document).ready(function () {
        $(".date_time").flatpickr({
          allowInput: true,
          enableTime: true,
          time_24hr: true,
          altInput: true,
          defaultHour: 6,
          altFormat: "d-m-Y | H:i",
          dateFormat: "Y-m-d H:i",
          plugins: [new confirmDatePlugin({
              confirmIcon: "<i class='material-icons'>check</i>", // your icon's html, if you wish to override
              confirmText: "",
              showAlways: true,
              theme: "light" // or "dark"
            })]
        });
      });

      $("#my_form").submit(function () {
        $(".btn").attr("disabled", "disabled");
        $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
      });

      $("#mach_id").change(function () {
        $("#mach_name").val("");
        $("#mach_vndr").val("");
//        $("#line_code").val("");
        $.getJSON("?action=api_get_mach", {mach_id: $("#mach_id").val()}, function (data, textStatus, jqXHR) {
          if (data.name1) {
            $("#mach_name").val(data.name1);
          }
          if (data.vendor) {
            $("#mach_vndr").val(data.vendor);
          }
//          if (data.line_name) {
//            $("#line_code").val(data.line_name);
//          }
        });
      });

      $("#prob_dt").change(function () {
        const fp = flatpickr("#date1", {allowInput: true,
          enableTime: true,
          time_24hr: true,
          altInput: true,
          defaultHour: 6,
          altFormat: "d-m-Y | H:i",
          dateFormat: "Y-m-d H:i",
          plugins: [new confirmDatePlugin({
              confirmIcon: "<i class='material-icons'>check</i>", // your icon's html, if you wish to override
              confirmText: "",
              showAlways: true,
              theme: "light" // or "dark"
            })]});
        fp.setDate(new Date($(this).val()));
      });

      $("#line_code").change(function () {
        getMachine();
      });

      function getMachine() {
        $("#mach_name").val("");
        $("#mach_vndr").val("");
        $.getJSON(
                "?action=api_getmachbyline",
                {device_id: '<?= $_SERVER["REMOTE_ADDR"] ?>', line_name: $("#line_code").val()},
                function (data) {
                  $("#mach_id").empty();
                  var append_data = "<option value='' selected disabled>Select Machine</option>";
                  $.each(data, function (index, value) {
                    append_data += "<option value='" + value.mach_id + "'>" + value.line_name + " - " + value.mach_id + " - " + value.name1 + "</option>";
                  });
                  $("#mach_id").html(append_data);
                }
        );
      }
    </script>
  </body>

</html>