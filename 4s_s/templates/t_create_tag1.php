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
              <?php echo $template["menu"]; ?>
            </li>
          </ol>
          <?php
          // if (isset($_GET["error"])) {
          //   echo '<div class="alert alert-danger alert-dismissible fade show mb-1" role="alert">
          //             ' . $_GET["error"] . '
          //             <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          //               <span aria-hidden="true">&times;</span>
          //             </button>
          //           </div>';
          // }

          if (isset($_GET["success"])) {
            echo '<div class="alert alert-success alert-dismissible fade show mb-1" role="alert">
                      ' . $_GET["success"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
          }
          ?>
          <form id="my_form" method="post" enctype="multipart/form-data" action="?action=<?php echo $action; ?>&id=<?= $_GET["id"] ?>">
            <input type="hidden" name="save" value="post">
            <button type="submit" name="btn_save" id="btn_save" value="save" hidden></button>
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
                              <select name="color" id="color" class="form-control form-control-md" required>
                                <option value="">Pilih Warna TAG</option>
                                <option value="biru">Biru</option>
                                <option value="merah">Merah</option>
                              </select>
                            </div>
                          </div>
                          <div class="form-group col-6 mb-1" id="merah">
                            <label class="col-form-label">Dept.</label>
                            <div class="">
                              <select name="dept" id="dept" class="form-control form-control-md">
                                <option value="">Pilih Dept.</option>
                                <?php
                                foreach ($data["dept"] as $row) {
                                  if ($row["dept_id"] != "PRD") {
                                ?>
                                  <option value="<?= $row["dept_id"] ?>">
                                    <?= $row["desc1"] ?>
                                  </option>
                                <?php
                                  }
                                }
                                ?>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="form-group mb-1">
                          <label class="col-form-label">Penemu</label>
                          <div class="">
                            <input type="text" name="finder" id="finder" class="form-control form-control-md" value="" required />
                          </div>
                        </div>
                        <div class="row">
                          <div class="form-group col-4 mb-1">
                            <label class="col-form-label">No. TAG</label>
                            <div class="">
                              <input type="text" name="notag" id="notag" class="form-control form-control-md" value="" required/>
                            </div>
                          </div>
                          <div class="col-4">
                            <label class="col-form-label">Type</label>
                            <div class="">
                              <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="type1" id="type1" value="S" <?php if ($data["data"]["type1"] == "S") echo "checked"; ?>>
                                <label class="form-check-label" for="type1" id="type1_label">Safety</label>
                              </div>
                            </div>
                          </div>
                          <div class="form-group col-4 mb-1">
                            <label class="col-form-label">Tanggal Temuan</label>
                            <div class="">
                              <input type="text" name="date" id="date" class="form-control form-control-md" value="" required />
                            </div>
                          </div>
                        </div>
                        <div class="form-group mb-1">
                          <label class="col-form-label">Temuan Abnormal</label>
                          <div class="">
                            <input type="text" name="abnormal" id="abnormal" class="form-control form-control-md" value="" required />
                          </div>
                        </div>
                        <div class="form-group mb-1">
                          <label class="col-form-label">Gambar Temuan</label>
                          <div class="">
                            <div class="input-group">
                              <div class="custom-file">
                                <input type="file" class="custom-file-input" id="img" name="img" accept=".jpg, .jpeg, .png" required>
                                <label class="custom-file-label excel-label" for="inputFile01">Choose
                                  file</label>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="row form-group mb-1">
                          <div class="col-4">
                            <label class="col-form-label">Line</label>
                            <div class="">
                              <select name="line" id="line" class="form-control form-control-md" required>
                                <option value="">Pilih Line</option>
                                <?php
                                foreach ($data["line"] as $row) {
                                ?>
                                  <option value="<?= $row["line1"] ?>">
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
                              <select name="type" id="type" class="form-control form-control-md">
                                <option value="n">Non Mesin</option>
                                <option value="m">Mesin</option>
                              </select>
                            </div>
                          </div>
                          <div class="col-4">
                            <label class="col-form-label">Mesin</label>
                            <div class="">
                              <select name="loc" id="loc" class="form-control form-control-md">
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="form-group mb-1">
                          <label class="col-form-label">Area</label>
                          <div class="">
                            <input type="text" name="area" id="area" class="form-control form-control-md" value="" required />
                          </div>
                        </div>
                        <button type="button" onclick="savefinding()" value="save" class="btn mt-2 w-100 btn-pale-green">Save
                          & Create TAG</button>
                        <input type="hidden" name="plant" id="plant" class="form-control form-control-md" value="<?= $_GET["id"] ?>" />
                        <input type="hidden" name="lat" id="lat" class="form-control form-control-md" value="" required />
                        <input type="hidden" name="long" id="long" class="form-control form-control-md" value="" required />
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
  <input type="hidden" name="partid" value="<?= $_GET["id"] ?>">
  <input type="hidden" id="grupid" value="">
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
  <script>
    let dataArray = [];

    $(document).ready(function() {
      // $("#merah").hide();
      $("#loc").attr("disabled","disabled");
      $("#dept").attr("disabled","disabled");
      $("#table-x").DataTable({
        dom: "<'row'<'col-sm-12 col-md-4 text-right'f>>" +
          "<'row'<'col-sm-12'tr>>" +
          "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
      })
      if ($('.view_img').length > 0) {
        $('.view_img').EZView();
      }
      bsCustomFileInput.init();

      $("#date").flatpickr({
        defaultDate: "today",
        altInput: true,
        altFormat: "d-m-Y",
        dateFormat: "Y-m-d"
      });

      <?php
      if (isset($_GET["error"])) {
        ?>
        alert('<?= $_GET["error"] ?>');
        <?php
      }
      ?>

      // 1. Function to update the label based on checkbox state
      function updateType1Label() {
        if ($("#type1").is(":checked")) {
            $("#type1_label").text("Urgent"); // Text when checked
        } else {
            $("#type1_label").text("Safety"); // Text when unchecked (Change this as needed)
        }
      }

      // 2. Call the function on page load to match the initial PHP checked state
      updateType1Label();

      // 3. Listen for changes when the user clicks the checkbox
      $("#type1").change(function() {
          updateType1Label();
      });
    });

    $("#line").change(function() {
      getLine($("#line").val())
    });

    $("#type").change(function () {
      if ($("#type").val() == "m") {
        $("#loc").removeAttr("disabled");
      } else {
        $("#loc").attr("disabled","disabled");
      }
    });

    function getLine(line) {
      $.ajax({
        type: "GET",
        url: "?action=api_get_loc",
        dataType: "json",
        data: {
          "plant": '<?= $_GET["id"] ?>',
          "line": line
        },
        success: function(data) {
          let html = "";
          html += "<option value=''>Pilih Mesin</option>"
          $.each(data, function(index, val) {
            html += "<option value='" + val.loc + "'>" + val.loc + "</option>"
          });
          $("#loc").html(html);
        }
      })
    }

    // $("#my_form").submit(function() {
    //   if ($("#lat").val() == "" && $("#long").val() == "") {
    //     alert("Mark pada peta terlebih dahulu!");
    //     throw new Error("Mark pada peta terlebih dahulu!");
    //   } else {
    //     $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please Wait...');
    //     $(".btn").attr("disabled", "disabled");
    //   }
    // })

    function savefinding() {
      if ($("#lat").val() == "" && $("#long").val() == "") {
        alert("Mark pada peta terlebih dahulu!");
        throw new Error("Mark pada peta terlebih dahulu!");
      } else {
        // $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please Wait...');
        // $(".btn").attr("disabled", "disabled");
        $("#btn_save").click();
      }
    }

    $("#color").change(function() {
      if ($("#color").val() == "merah") {
        $("#dept").attr("required", "required");
        $("#dept").removeAttr("disabled");
      } else {
        $("#dept").removeAttr("required");
        $("#dept").attr("disabled","disabled");
      }
    })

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
    // imageSeries.data = dataArray;

    chart1.seriesContainer.events.on("hit", function(ev) {
      var coords = chart1.svgPointToGeo(ev.svgPoint);
      dataArray.splice(0, dataArray.length);
      dataArray.push({
        "latitude": parseFloat(coords.latitude),
        "longitude": parseFloat(coords.longitude),
        "flag": "media/images/green.gif"
      })
      console.log(dataArray);
      imageSeries.data = dataArray;
      imageSeries.toFront();
      $("#lat").val(coords.latitude);
      $("#long").val(coords.longitude);
    });

    /**
     * ---------------------------------------
     * End Map Atas
     * ---------------------------------------
     */

    // $("#btn_save").click(function () {
    //   $("#btn_save").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please Wait...');
    //   $("#btn_save").attr("disabled", "disabled");

    //   if (!$("#lat").val() || !$("#long").val() || !$("#notag").val() || !$("#color").val() || !$("#date").val() || !$("#img").val() || !$("#finder").val() || !$("#line").val() || !$("#loc").val() || !$("#abnormal").val() || !$("#area").val()) {
    //     $("#btn_save").html("Save & Create TAG");
    //     $("#btn_save").removeAttr("disabled");
    //     Swal.fire({
    //       icon: "error",
    //       title: "Oops...",
    //       text: "Form tidak boleh ada yang kosong!"
    //     });
    //   }
    // });

    $("#partname").change(function() {
      $("#btn_save").removeAttr("disabled");
    });

    $("#sign").change(function() {
      $("#btn_save").removeAttr("disabled");
    });

    $("#rasio").change(function() {
      $("#btn_save").removeAttr("disabled");
    });

    $('#img').change(function(e) {
      var fileName = e.target.files[0].name;
      $('.excel-label').html(fileName);
    });
  </script>
</body>

</html>