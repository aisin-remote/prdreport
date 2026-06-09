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
                        <div class="form-group mb-1">
                          <label class="col-form-label">Gambar Temuan & Gambar Improve</label>
                          <div class="">
                            <a class='view-image btn btn-sm btn-primary' onclick="viewImage()">View Image</a>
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
            <h6 class="font-weight-bold mt-2">CHECKING STATUS</h6>
            <table class="table table-striped table-bordered table-sm text-center mb-3">
              <thead>
                <tr>
                  <td>Checked Group A</td>
                  <td>Checked Group B</td>
                  <td>Checked Group C</td>
                </tr>
              </thead>
              <tbody>
                <tr>
                  
                    <?php
                    $abjad = ["a", "b", "c"];
                    foreach ($data["leader"] as $index => $lead) {
                      if ((in_array("LDR-PRD", $role) || in_array("LDR-SUPPORT", $role)) && $lead["usrid"] == $_SESSION[LOGIN_SESSION] || in_array("ADMIN", $role)) {
                        $disable = "";
                      } else {
                        $disable = "disabled";
                      }
                      if (empty($data["data"]["sign".$abjad[$index]])) {
                        ?>
                        <td>
                        <button type='button' class='btn btn-sm btn-success' <?= $disable ?>
                          onclick='openModalCek("<?= $data["data"]["docno"] ?>", "<?= $abjad[$index] ?>", "<?= $lead["name1"] ?>")'><i class='fa-solid fa-signature'></i>
                          Sign</button>
                          </td>
                        <?php
                      } else {
                        ?>
                        <td>
                        <img width='70' height='50' src='<?= $data["data"]["sign" . $abjad[$index]] ?>'></img>
                        <div class="row">
                          <div class="col-6 text-right">
                            <p><?= $data["data"]["sign" . $abjad[$index] . "dt"] ?></p>
                          </div>
                          <div class="col-6 text-left">
                            <p><?= $data["data"]["sign" . $abjad[$index] . "_by"] ?></p>
                          </div>
                        </div>
                        </td>
                        <?php
                      }
                    }
                    ?>
                  
                  <!-- <td>
                    <?php
                    if (in_array("LDR-PRD", $role) || in_array("LDR-SUPPORT", $role) || in_array("ADMIN", $role)) {
                      $disable = "";
                    } else {
                      $disable = "disabled";
                    }
                    if (empty($data["data"]["signb"])) {
                      ?>
                      <button type='button' class='btn btn-sm btn-success' <?= $disable ?>
                        onclick='openModalCek("<?= $data["data"]["docno"] ?>", "b")'><i class='fa-solid fa-signature'></i>
                        Sign</button>
                      <?php
                    } else {
                      ?>
                      <img width='70' height='50' src='<?= $data["data"]["signb"] ?>'></img>
                      <div class="row">
                        <div class="col-6 text-right">
                          <p><?= $data["data"]["signbdt"] ?></p>
                        </div>
                        <div class="col-6 text-left">
                          <p><?= $data["data"]["signb_by"] ?></p>
                        </div>
                      </div>
                      <?php
                    }
                    ?>
                  </td>
                  <td>
                    <?php
                    if (in_array("LDR-PRD", $role) || in_array("LDR-SUPPORT", $role) || in_array("ADMIN", $role)) {
                      $disable = "";
                    } else {
                      $disable = "disabled";
                    }
                    if (empty($data["data"]["signc"])) {
                      ?>
                      <button type='button' class='btn btn-sm btn-success' <?= $disable ?>
                        onclick='openModalCek("<?= $data["data"]["docno"] ?>", "c")'><i class='fa-solid fa-signature'></i>
                        Sign</button>
                      <?php
                    } else {
                      ?>
                      <img width='70' height='50' src='<?= $data["data"]["signc"] ?>'></img>
                      <div class="row">
                        <div class="col-6 text-right">
                          <p><?= $data["data"]["signcdt"] ?></p>
                        </div>
                        <div class="col-6 text-left">
                          <p><?= $data["data"]["signc_by"] ?></p>
                        </div>
                      </div>
                      <?php
                    }
                    ?>
                  </td> -->
                </tr>
              </tbody>
            </table>
            <div class="row">

            </div>
          </form>
          <form method="post"
            action="?action=<?= $action ?>&plant=<?= $_GET["plant"] ?>&sign=<?= $_GET["sign"] ?>&comment=true">
            <textarea class="form-control form-control-md mb-2" name="comment" placeholder="Tulis Komentar..." id=""
              rows="4" <?= (in_array("LDR-PRD", $role) || in_array("LDR-SUPPORT", $role) || in_array("ADMIN", $role)) ? "" : "readonly" ?>
              required></textarea>
            <button type="submit" class="btn btn-sm btn-primary" <?= (in_array("LDR-PRD", $role) || in_array("LDR-SUPPORT", $role) || in_array("ADMIN", $role)) ? "" : "disabled" ?>>Tambah
              Komen</button>
          </form>
          <hr>
          <?php
          foreach ($data["comment"] as $com) {
          ?>
              <div class="d-flex justify-content-start align-items-center mb-1">
                  <p class="font-weight-light mb-0 mr-3" style="font-size: 10px">
                      <?= $com["date"] ?>
                  </p>
                  <?php
                  if ($_SESSION[LOGIN_SESSION] == $com["usrid"]) {
                  ?>
                  <div>
                      <button type="button" class="btn btn-sm btn-primary py-0 px-2" style="font-size: 10px;" onclick="editComment('<?= $com["id"] ?>','<?= $com["comment"] ?>')">
                          Edit
                      </button>
                      <a href="?action=<?= $action ?>&plant=<?= $_GET["plant"] ?>&sign=<?= $_GET["sign"] ?>&del_comment=<?= $com["id"] ?>" class="btn btn-sm btn-danger py-0 px-2" style="font-size: 10px;" onclick="return confirm('Apakah Anda yakin ingin menghapus komentar ini?');">Hapus</a>
                  </div>
                  <?php
                  }
                  ?>
              </div>
              <p class="mb-1">
                  <?= $com["comment"] ?>
              </p>
              <p class="font-weight-light mb-1" style="font-size: 10px">
                  <?= $com["name1"] ?> (LEADER)
              </p>
              <hr>
          <?php
          }
          ?>
        </div>
      </main>
      <div class="modal fade" id="editModalComment" tabindex="-1" aria-labelledby="editModalLabelComment" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabelComment">Edit Komentar</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="?action=<?= $action ?>&plant=<?= $_GET["plant"] ?>&sign=<?= $_GET["sign"] ?>&edit_comment=true" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="id_komentar" value="">
                        
                        <div class="form-group">
                            <label>Isi Komentar</label>
                            <textarea class="form-control" name="comment" id="komentar_baru" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
      </div>
      <div class="modal fade" id="modal_cek" tabindex="-1" data-backdrop="static" data-keyboard="false"
        aria-labelledby="modal_spartLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
          <div class="modal-content">
            <form id="form_cek" method="post"
              action="?action=<?= $action ?>&plant=<?= $_GET["plant"] ?>&sign=<?= $_GET["sign"] ?>&cek_ttd=true"
              enctype="multipart/form-data">
              <input type="hidden" name="id" id="id" value="">
              <input type="hidden" name="grup" id="grup" value="">
              <input type="hidden" name="save_ttd" id="save_ttd" value="true">
              <input type="hidden" id="sig-dataUrl" name="cek_ttd">
              <div class="modal-header">
                <h5 class="modal-title" id="modal_spartLabel">Sign Group <span id="leader"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="form-group text-center">
                  <label for="sig-canvas">Sign Here</label><br>
                  <canvas id="sig-canvas" class="rounded" style="border: 1px solid black;">
                    Browser Not Supported
                  </canvas>
                </div>
                <div class="form-group mb-1">
                  <label class="col-form-label">Sign By</label>
                  <div class="">
                    <input type="text" name="signby" id="signby" class="form-control form-control-md" value=""
                      readonly required />
                  </div>
                </div>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-secondary" onclick="clearCanvas()">Clear</button>
                <button type="button" class="btn btn-primary" onclick="submitTTD()">Submit</button>
              </div>
            </form>
          </div>
        </div>
        <canvas id='blank' style='display:none'></canvas>
      </div>
      <div class="modal fade" id="modal_image" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="modal_image_label" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h6 class="modal-title" id="modal_image_label"><i class="fa-solid fa-images"></i>
                Gambar Temuan & Gambar Improve</h6>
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
  <script src="vendors/ega/js/esign.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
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

      $("#plan_dt").flatpickr({
        // defaultDate: "today",
        altInput: true,
        altFormat: "d-m-Y",
        dateFormat: "Y-m-d"
      });
    });

    $("#line").change(function () {
      getLine($("#line").val())
    })

    function editComment(id,comment) {
      $("#id_komentar").val(id);
      $("#komentar_baru").val(comment);
      $("#editModalComment").modal("show");
    }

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

    function openUpdate(docno) {
      $("#docno1").html(docno);
      $("#docno").val(docno);
      $("#modal_plan").modal("show");
    }

    function openFinish(docno) {
      $("#docno2").html(docno);
      $("#docnos").val(docno);
      $("#modal_finish").modal("show");
    }

    function openConf(docno) {
      $("#docno2").html(docno);
      $("#docnos2").val(docno);
      $("#modal_conf").modal("show");
    }

    function viewImage() {
      $("#modal_image").modal("show");
    }

    var canvas = document.getElementById("sig-canvas");
    var sigText = document.getElementById("sig-dataUrl");

    function openModalCek(id, grup, leader) {
      $("#leader").html(grup.toUpperCase());
      $("#id").val(id);
      $("#grup").val(grup);
      $("#signby").val(leader);
      $('#modal_cek').modal("show");
    }

    function submitTTD() {
      processCanvas();
      console.log(document.getElementById('blank').toDataURL());
      if (canvas.toDataURL() == document.getElementById('blank').toDataURL()) {
        alert("Sign Required");
        canvas.focus();
      } else {
        $("#form_cek").submit();
      }
    }

    function processCanvas() {
      var dataUrl = canvas.toDataURL();
      sigText.value = dataUrl;
    }

    function clearCanvas() {
      canvas.width = canvas.width;
      sigText.value = "";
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

    $('input[type="file"]').change(function (e) {
      var fileName = e.target.files[0].name;
      $('.custom-file-label').html(fileName);
    });
  </script>
</body>

</html>