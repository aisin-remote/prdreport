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
  <style>
    #mapdiv {
      width: 500px;
      height: 534px;
      margin: 0 auto;
      /* border: 1px solid #6e5332;
            border-radius: 10px; */
    }
  </style>
</head>

<body>
  <?php include "common/t_nav_top.php"; ?>
  <div id="layoutSidenav">
    <?php include "common/t_nav_left.php"; ?>
    <div id="layoutSidenav_content">
      <main>
        <div class="container-fluid">
          <ol class="breadcrumb mb-1 mt-1">
            <li class="breadcrumb-item">
              <?php echo $template["group"]; ?>
            </li>
            <li class="breadcrumb-item active">
              <a href="?action=<?= $action ?>"><?php echo $template["menu"]; ?></a>
            </li>
          </ol>
          <?php
          if (isset($_GET["error"])) {
            echo '<div class="alert alert-danger alert-dismissible fade show mb-1" role="alert">
                      ' . $_GET["error"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
          }

          if (isset($_GET["success"])) {
            echo '<div class="alert alert-success alert-dismissible fade show mb-1" role="alert">
                      ' . $_GET["success"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
          }
          ?>
          <form id="my_form" method="post" enctype="multipart/form-data"
            action="?action=<?php echo $action; ?>&id=<?= $_GET["id"] ?>">
            <input type="hidden" name="save" value="post">
            <div class="row">
              <div class="col-12">
                <div class="card mt-1">
                  <div class="card-body">
                    <!-- Edit Here -->
                    <div class="row">
                      <div class="col-6">
                        <div id="mapdiv"></div>
                      </div>
                      <div class="col-6">
                        <div class="row">
                          <div class="form-group col-6 mb-1">
                            <label class="col-form-label">Warna TAG</label>
                            <div class="">
                              <select name="color" id="color" class="form-control form-control-md" disabled>
                                <option value="">Pilih Warna TAG</option>
                                <option value="biru" <?php if ($data["data"]["tag"] == "biru") {
                                  echo "selected";
                                } else {
                                  echo "";
                                } ?>>Biru</option>
                                <option value="merah" <?php if ($data["data"]["tag"] == "merah") {
                                  echo "selected";
                                } else {
                                  echo "";
                                } ?>>Merah</option>
                              </select>
                            </div>
                          </div>
                          <div class="form-group col-6 mb-1" id="merah">
                            <label class="col-form-label">Dept.</label>
                            <div class="">
                              <select name="dept" id="dept" class="form-control form-control-md" disabled>
                                <?php
                                if ($data["data"]["tag"] == "biru") {
                                  ?>
                                  <option value="">Production</option>
                                  <?php
                                } else {
                                  ?>
                                  <option value="">Pilih Dept.</option>
                                  <?php
                                  foreach ($data["dept"] as $row) {
                                    ?>
                                    <option value="<?= $row["dept_id"] ?>" <?php if ($row["dept_id"] == $data["data"]["dept_id"]) {
                                        echo "selected";
                                      } else {
                                        echo "";
                                      } ?>>
                                      <?= $row["desc1"] ?>
                                    </option>
                                    <?php
                                  }
                                  ?>
                                  <?php
                                }
                                ?>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="form-group mb-1">
                          <label class="col-form-label">Penemu</label>
                          <div class="">
                            <input type="text" name="finder" id="finder" class="form-control form-control-md"
                              value="<?= $data["data"]["finder"] ?>" readonly />
                          </div>
                        </div>
                        <div class="row">
                          <div class="form-group col-4 mb-1">
                            <label class="col-form-label">No. TAG</label>
                            <div class="">
                              <input type="text" name="notag" id="notag" class="form-control form-control-md"
                                value="<?= $data["data"]["no_tag"] ?>" readonly />
                            </div>
                          </div>
                          <div class="col-4">
                            <label class="col-form-label">Type</label>
                            <div class="">
                              <select name="type1" id="type1" class="form-control form-control-md" disabled>
                                <option value="">Pilih Type</option>
                                <option value="U" <?php if ($data["data"]["type1"] == "U") {echo "selected";} else {echo "";} ?>>Urgent</option>
                                <option value="S" <?php if ($data["data"]["type1"] == "S") {echo "selected";} else {echo "";} ?>>Safety</option>
                              </select>
                            </div>
                          </div>
                          <div class="form-group col-4 mb-1">
                            <label class="col-form-label">Tanggal Temuan</label>
                            <div class="">
                              <input type="text" name="date" id="date" class="form-control form-control-md"
                                value="<?= $data["data"]["date1"] ?>" readonly />
                            </div>
                          </div>
                        </div>
                        <div class="form-group mb-1">
                          <label class="col-form-label">Temuan Abnormal</label>
                          <div class="">
                            <input type="text" name="abnormal" id="abnormal" class="form-control form-control-md"
                              value="<?= $data["data"]["abnormal"] ?>" readonly />
                          </div>
                        </div>
                        <div class="row">
                          <!-- <div class="col-6">
                            <div class="form-group mb-1">
                              <label class="col-form-label">Gambar Temuan</label>
                              <div class="">
                                <a class='view-image btn btn-sm btn-primary'
                                  href='data:image/jpg;base64,<?= $data["data"]["img"] ?>'>View Image</a>
                              </div>
                            </div>
                          </div> -->
                          <div class="col-12">
                            <div class="form-group mb-1">
                              <label class="col-form-label">Gambar Temuan & Gambar Improve</label>
                              <div class="">
                                <a class='view-image btn btn-sm btn-primary' onclick="viewImage()">View Image</a>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="row form-group mb-1">
                          <div class="col-4">
                            <label class="col-form-label">Line</label>
                            <div class="">
                              <select name="line" id="line" class="form-control form-control-md" disabled>
                                <option value="">Pilih Line</option>
                                <?php
                                foreach ($data["line"] as $row) {
                                  ?>
                                  <option value="<?= $row["line1"] ?>" <?php if ($row["line1"] == $data["data"]["line"]) {
                                      echo "selected";
                                    } else {
                                      echo "";
                                    } ?>>
                                    <?= $row["line1"] ?>
                                  </option>
                                  <?php
                                }
                                ?>
                              </select>
                            </div>
                          </div>
                          <div class="col-4">
                            <label class="col-form-label">&nbsp;</label>
                            <div class="">
                              <select name="type" id="type" class="form-control form-control-md" disabled>
                                <option value="n" <?php if (empty($data["data"]["mach"])) {
                                  echo "selected";
                                } else {
                                  echo "";
                                } ?>>Non Mesin</option>
                                <option value="m" <?php if (!empty($data["data"]["mach"])) {
                                  echo "selected";
                                } else {
                                  echo "";
                                } ?>>Mesin</option>
                              </select>
                            </div>
                          </div>
                          <div class="col-4">
                            <label class="col-form-label">Mesin</label>
                            <div class="">
                              <input type="text" name="finder" id="finder" class="form-control form-control-md"
                                value="<?= $data["data"]["mach"] ?>" readonly />
                            </div>
                          </div>
                        </div>
                        <div class="form-group mb-1">
                          <label class="col-form-label">Area</label>
                          <div class="">
                            <input type="text" name="area" id="area" class="form-control form-control-md"
                              value="<?= $data["data"]["area"] ?>" readonly />
                          </div>
                        </div>
                        <input type="hidden" name="plant" id="plant" class="form-control form-control-md"
                          value="<?= $_GET["id"] ?>" />
                        <input type="hidden" name="lat" id="lat" class="form-control form-control-md" value="" />
                        <input type="hidden" name="long" id="long" class="form-control form-control-md" value="" />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group mb-1">
              <label class="col-form-label">Ide Improvement</label>
              <div class="">
                <textarea type="text" name="improve" id="improve" class="form-control form-control-md" rows="3" value=""
                  required readonly><?= $data["data"]["improve"] ?></textarea>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-6 mb-1">
                <label class="col-form-label">Tanggal Planning Close</label>
                <div class="">
                  <input type="text" name="plan_dt" id="plan_dt4" class="form-control form-control-md"
                    value="<?= $data["data"]["planval"] ?>" required disabled />
                </div>
              </div>
              <div class="form-group col-6 mb-1">
                <label class="col-form-label">PIC</label>
                <div class="">
                  <input type="text" name="pic" id="pic" class="form-control form-control-md"
                    value="<?= $data["data"]["pic"] ?>" required readonly />
                </div>
              </div>
            </div>
            <?php
            if ($data["data"]["status"] == "R") {
              ?>
              <button type="button" onclick='openPlan("<?= $data["data"]["docno"] ?>")' value="save"
                class="btn mt-2 w-100 btn-pale-green">Ide Improvement</button>
              <?php
            } else {
              ?>
              <div class="row">
                <div class="col-6">
                  <button type="button" onclick='openUpdate("<?= $data["data"]["docno"] ?>")' value="save"
                    class="btn mt-2 w-100 btn-primary">Update</button>
                </div>
                <div class="col-6">
                  <button type="button" onclick='openFinish("<?= $data["data"]["docno"] ?>")' value="save"
                    class="btn mt-2 w-100 btn-pale-green">Finish</button>
                </div>
              </div>
              <?php
            }
            ?>
            <div class="row">

            </div>
          </form>
        </div>
      </main>
      <div class="modal fade" id="modal_plan" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="modal_plan_label" aria-hidden="true">
        <div class="modal-dialog">
          <form method="POST"
            action="?action=<?php echo $action; ?>&plant=<?= $_GET["plant"] ?>&proses=<?= $_GET["proses"] ?>&plan=close"
            enctype="multipart/form-data">
            <div class="modal-content">
              <div class="modal-header">
                <h6 class="modal-title" id="modal_plan_label"><i class="fa-solid fa-calendar-days"></i>
                  Ide Improvement - <span id="docno1"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="form-group col-6 mb-1">
                    <label class="col-form-label">Tanggal Planning Close</label>
                    <div class="">
                      <input type="text" name="plan_dt" id="plan_dt" class="form-control form-control-md" value=""
                        required />
                    </div>
                  </div>
                  <div class="form-group col-6 mb-1">
                    <label class="col-form-label">PIC</label>
                    <div class="">
                      <input type="text" name="pic" id="pic" class="form-control form-control-md" value="" required />
                    </div>
                  </div>
                </div>
                <div class="form-group mb-1">
                  <label class="col-form-label">Ide Improvement</label>
                  <div class="">
                    <textarea type="text" name="improve" id="improve" class="form-control form-control-md" rows="3"
                      value="" required></textarea>
                  </div>
                </div>
                <input type="hidden" name="docno" id="docno" value="" required />
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-outline-primary">Submit</button>
              </div>
            </div>
          </form>
        </div>
      </div>
      <!-- <div class="modal fade" id="modal_conf" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="modal_conf_label" aria-hidden="true">
        <div class="modal-dialog">
          <form method="POST"
            action="?action=<?php echo $action; ?>&plant=<?= $_GET["plant"] ?>&acc=<?= $_GET["acc"] ?>&conf=true">
            <div class="modal-content">
              <div class="modal-header">
                <h6 class="modal-title" id="modal_conf_label"><i class="fa-regular fa-circle-xmark"></i>
                  Decline - <span id="docno2"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <h6>Apakah anda yakin menolak temuan ini?</h6>
                <input type="hidden" name="docno" id="docnos2" value="" required />
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-outline-primary">Tolak</button>
              </div>
            </div>
          </form>
        </div>
      </div> -->
      <div class="modal fade" id="modal_update" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="modal_update_label" aria-hidden="true">
        <div class="modal-dialog">
          <form method="POST"
            action="?action=<?php echo $action; ?>&plant=<?= $_GET["plant"] ?>&proses=<?= $_GET["progres"] ?>&update=true"
            enctype="multipart/form-data">
            <div class="modal-content">
              <div class="modal-header">
                <h6 class="modal-title" id="modal_update_label"><i class="fa-solid fa-calendar-days"></i>
                  Update Improvement - <span id="docno2"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="form-group col-6 mb-1">
                    <label class="col-form-label">Tanggal Planning Close</label>
                    <div class="">
                      <input type="text" name="plan_dt" id="plan_dt2" class="form-control form-control-md"
                        value="<?= $data["data"]["planval"] ?>" required />
                    </div>
                  </div>
                  <div class="form-group col-6 mb-1">
                    <label class="col-form-label">PIC</label>
                    <div class="">
                      <input type="text" name="pic" id="pic" class="form-control form-control-md"
                        value="<?= $data["data"]["pic"] ?>" required />
                    </div>
                  </div>
                </div>
                <div class="form-group mb-1">
                  <label class="col-form-label">Ide Improvement</label>
                  <div class="">
                    <textarea type="text" name="improve" id="improve" class="form-control form-control-md" rows="3"
                      value="" required><?= $data["data"]["improve"] ?></textarea>
                  </div>
                </div>
                <div class="row">
                  <div class="form-group col-9 mb-1">
                    <label class="col-form-label">Gambar Improvement</label>
                    <div class="">
                      <div class="input-group">
                        <div class="custom-file">
                          <input type="file" class="custom-file-input" id="img" name="img" accept=".jpg, .jpeg, .png">
                          <label class="custom-file-label excel-label" for="inputFile01">Choose
                            file</label>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-3">
                    <label class="col-form-label">&nbsp;</label>
                    <div class="">
                      <a class='view-image btn btn-sm btn-primary'
                        href='data:image/jpg;base64,<?= $data["data"]["img2"] ?>'>View Image</a>
                    </div>
                  </div>
                </div>
                <?php
                if (date('Y-m-d') >= $data["data"]["planval"]) {
                  ?>
                  <div class="form-group mb-1">
                    <label class="col-form-label">Alasan Extend</label>
                    <div class="">
                      <textarea type="text" name="reason" id="reason" class="form-control form-control-md" rows="3"
                        value=""><?= $data["data"]["remark_delay"] ?></textarea>
                    </div>
                  </div>
                  <?php
                }
                ?>
                <input type="hidden" name="imgx" id="imgx" value="<?= $data["data"]["img2"] ?>" />
                <input type="hidden" name="docno" id="docno3" value="" />
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-outline-primary" name="update">Update</button>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="modal fade" id="modal_finish" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="modal_finish_label" aria-hidden="true">
        <div class="modal-dialog">
          <form method="POST"
            action="?action=<?php echo $action; ?>&plant=<?= $_GET["plant"] ?>&proses=<?= $_GET["progres"] ?>&close=true"
            enctype="multipart/form-data">
            <div class="modal-content">
              <div class="modal-header">
                <h6 class="modal-title" id="modal_finish_label"><i class="fa-solid fa-calendar-days"></i>
                  Finish Improvement - <span id="docno4"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body text-center">
                <h5>Apakah anda yakin ingin menyelesaikan temuan ini?</h5>
                <!-- <div class="row">
                  <div class="form-group col-6 mb-1">
                    <label class="col-form-label">Tanggal Planning Close</label>
                    <div class="">
                      <input type="text" name="plan_dt" id="plan_dt3" class="form-control form-control-md"
                        value="<?= $data["data"]["planval"] ?>" required readonly />
                    </div>
                  </div>
                  <div class="form-group col-6 mb-1">
                    <label class="col-form-label">PIC</label>
                    <div class="">
                      <input type="text" name="pic" id="pic" class="form-control form-control-md"
                        value="<?= $data["data"]["pic"] ?>" required readonly />
                    </div>
                  </div>
                </div>
                <div class="form-group mb-1">
                  <label class="col-form-label">Ide Improvement</label>
                  <div class="">
                    <textarea type="text" name="improve" id="improve" class="form-control form-control-md" rows="3"
                      value="" required readonly><?= $data["data"]["improve"] ?></textarea>
                  </div>
                </div>
                <div class="row">
                  <div class="form-group col-9 mb-1">
                    <label class="col-form-label">Gambar Improvement</label>
                    <div class="">
                      <div class="input-group">
                        <div class="custom-file">
                          <input type="file" class="custom-file-input" id="img" name="img1" accept=".jpg, .jpeg, .png"
                            required>
                          <label class="custom-file-label excel-label" for="inputFile01">Choose
                            file</label>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-3">
                    <label class="col-form-label">&nbsp;</label>
                    <div class="">
                      <a class='view-image btn btn-sm btn-primary'
                        href='data:image/jpg;base64,<?= $data["data"]["img2"] ?>'>View Image</a>
                    </div>
                  </div>
                </div> -->
                <input type="hidden" name="imgx" id="imgx" value="<?= $data["data"]["img2"] ?>" />
                <input type="hidden" name="docno" id="docno5" value="" />
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-outline-success" name="finish" <?= (($data["data"]["status"] == "F" || empty($data["data"]["img2"])) ? "disabled" : "") ?>>Finish</button>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="modal fade" id="modal_image" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="modal_image_label" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h6 class="modal-title" id="modal_image_label"><i class="fa-solid fa-images"></i>
                Gambar Temuan vs Gambar Improve</h6>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-6">
                  <p>Gambar Temuan</p>
                  <img src="data:image/jpg;base64,<?= $data["data"]["img"] ?>" alt="" width="350">
                </div>
                <div class="col-6">
                  <p>Gambar Improve</p>
                  <img src="data:image/jpg;base64,<?= $data["data"]["img2"] ?>" alt="" width="350">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php include 'common/t_footer.php'; ?>
    </div>
  </div>
  <input type="hidden" name="partid" value="<?= $_GET["id"] ?>">
  <input type="hidden" id="grupid" value="">
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
  <script>
    let dataArray = [{
      "latitude": parseFloat(<?= $data["data"]["lat1"] ?>),
      "longitude": parseFloat(<?= $data["data"]["long1"] ?>),
      "flag": "media/images/<?= $data["data"]["tag"] ?>.gif"
    }];

    $(document).ready(function () {
      // $("#merah").hide();
      $("#table-x").DataTable({
        dom: "<'row'<'col-sm-12 col-md-4 text-right'f>>" +
          "<'row'<'col-sm-12'tr>>" +
          "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
      })

      bsCustomFileInput.init();

      $(".view-image").EZView();

      // $("#date").flatpickr({
      //   defaultDate: "today",
      //   altInput: true,
      //   altFormat: "d-m-Y",
      //   dateFormat: "Y-m-d"
      // });
      let yearNow = new Date().getFullYear();
      let yearNext = yearNow + 1;
      // console.log(yearNext);
      let dateFrom = new Date("<?= $data["data"]["planval"] ?>");
      let dateTo = new Date();

      $("#plan_dt").flatpickr({
        defaultDate: "today",
        minDate: "today",
        maxDate: yearNext + "-03-31",
        altInput: true,
        altFormat: "d-m-Y",
        dateFormat: "Y-m-d"
      });
      if (dateTo >= dateFrom) {
        $("#plan_dt2").flatpickr({
          // defaultDate: "today",
          // clickOpens: false,
          altInput: true,
          altFormat: "d-m-Y",
          dateFormat: "Y-m-d"
        });
      } else {
        $("#plan_dt2").flatpickr({
          // defaultDate: "today",
          clickOpens: false,
          altInput: true,
          altFormat: "d-m-Y",
          dateFormat: "Y-m-d"
        });
      }
      $("#plan_dt3").flatpickr({
        // defaultDate: "today",
        altInput: true,
        altFormat: "d-m-Y",
        dateFormat: "Y-m-d"
      });
      $("#plan_dt4").flatpickr({
        // defaultDate: "today",
        altInput: true,
        altFormat: "d-m-Y",
        dateFormat: "Y-m-d"
      });
    });

    $("#line").change(function () {
      getLine($("#line").val())
    })

    function getLine(line) {
      $.ajax({
        type: "GET",
        url: "?action=api_get_loc",
        dataType: "json",
        data: {
          "plant": '<?= $_GET["id"] ?>',
          "line": line
        },
        success: function (data) {
          let html = "";
          $.each(data, function (index, val) {
            html += "<option value='" + val.loc + "'>" + val.loc + "</option>"
          });
          $("#loc").html(html);
        }
      })
    }

    // $("#color").change(function () {
    //   if ($("#color").val() == "merah") {
    //     $("#merah").show();
    //   } else {
    //     $("#merah").hide();
    //   }
    // })

    /**
     * ---------------------------------------
     * Map Atas
     * ---------------------------------------
     */

    // Create map instance
    var chart1 = am4core.create("mapdiv", am4maps.MapChart);
    chart1.geodata = am4geodata_worldLow;
    chart1.projection = new am4maps.projections.Miller();
    chart1.seriesContainer.draggable = true;
    chart1.seriesContainer.resizable = true;

    // Create map polygon series
    var polygonSeries = chart1.series.push(new am4maps.MapPolygonSeries());
    polygonSeries.fillOpacity = 0;
    polygonSeries.useGeodata = true;
    polygonSeries.exclude = ["AQ"];

    var bgSeries = chart1.series.push(new am4maps.MapImageSeries());
    var bgImage = bgSeries.mapImages.template.createChild(am4core.Image);
    bgImage.propertyFields.href = "src";
    bgImage.width = 520;
    bgImage.height = 514;
    bgSeries.data = [{
      src: "data:image/jpeg;base64,<?= $data["plant"]["img"] ?>"
      // src: "media/images/map.jpg"
    }];
    // Create image series
    var imageSeries = chart1.series.push(new am4maps.MapImageSeries());
    imageSeries.toFront();
    var bgImage = imageSeries.mapImages.template.createChild(am4core.Image);
    bgImage.propertyFields.href = "src";
    bgImage.width = 520;
    bgImage.height = 514;

    // Create image
    var imageSeriesTemplate = imageSeries.mapImages.template;
    var marker = imageSeriesTemplate.createChild(am4core.Image);
    marker.width = 16;
    marker.height = 16;
    marker.nonScaling = true;
    // marker.tooltipText = "{line} - {mach}";
    marker.horizontalCenter = "middle";
    marker.verticalCenter = "middle";
    marker.propertyFields.href = "flag";

    // Create hover state and set alternative fill color
    // var hs = marker.states.create("hover");
    // hs.properties.fill = am4core.color("#367B25");

    // Set property fields
    imageSeriesTemplate.propertyFields.latitude = "latitude";
    imageSeriesTemplate.propertyFields.longitude = "longitude";

    // Add data for the three cities
    imageSeries.data = dataArray;

    /**
     * ---------------------------------------
     * End Map Atas
     * ---------------------------------------
     */

    // $("#save").click(function () {
    //     $("button").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please Wait...');
    //     $("button").attr("disabled", "disabled");
    // });

    function viewImage() {
      $("#modal_image").modal("show");
    }

    function openPlan(docno) {
      $("#docno1").html(docno);
      $("#docno").val(docno);
      $("#modal_plan").modal("show");
    }

    function openConf(docno) {
      $("#docno2").html(docno);
      $("#docnos2").val(docno);
      $("#modal_conf").modal("show");
    }

    function openUpdate(docno) {
      $("#docno2").html(docno);
      $("#docno3").val(docno);
      $("#modal_update").modal("show");
    }
    function openFinish(docno) {
      <?php
      if (empty($data["data"]["img2"])) {
        ?>
        alert("Gambar improvement belum diupload!");
        return;
        <?php
      }
      ?>
      $("#docno4").html(docno);
      $("#docno5").val(docno);
      $("#modal_finish").modal("show");
    }

    function updatePlan(docno) {
      window.location.href = "?action=t_close2&plant=<?= $_GET["plant"] ?>&progres=<?= $_GET["progres"] ?>&update=true";
    }

    function insertMap() {
      $.ajax({
        type: "POST",
        url: "?action=api_insert_map",
        data: {
          "locid": $("#locid").val(),
          "desc": $("#desc").val(),
          "line": $("#line").val(),
          "lat": $("#lat").val(),
          "long": $("#long").val()
        },
        dataType: "json",
        success: function (data) {
          $("button").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please Wait...');
          $("button").attr("disabled", "disabled");
          $("#modal_map").modal("hide");
          if (data.status == true) {
            window.location.href = '?action=<?= $action ?>';
          }
        }
      })
    }

    $("#partname").change(function () {
      $("#btn_save").removeAttr("disabled");
    });

    $("#sign").change(function () {
      $("#btn_save").removeAttr("disabled");
    });

    $("#rasio").change(function () {
      $("#btn_save").removeAttr("disabled");
    });

    $('#img').change(function (e) {
      var fileName = e.target.files[0].name;
      $('.excel-label').html(fileName);
    });
  </script>
</body>

</html>