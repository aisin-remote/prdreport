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
                        action="?action=<?php echo $action; ?>&id=<?php echo $id; ?>">
                        <input type="hidden" name="save" value="post">
                        <div class="row">
                            <div class="col-12">
                                <div class="card mt-1">
                                    <div class="card-body">
                                        <!-- Edit Here -->
                                        <div class="row">
                                            <div class="col-6">
                                                <!-- <div class="form-group mb-2 row">
                                                    <label class="col-form-label col-lg-4 col-md-3 col-sm-12">Plant ID</label>
                                                    <div class="col-lg-7 col-md-6 col-sm-12">
                                                        <input type="text" name="partno"
                                                            class="form-control form-control-sm"
                                                            value="<?= $header[0]["partno"] ?>" required />
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2 row">
                                                    <label class="col-form-label col-lg-4 col-md-3 col-sm-12">Plant
                                                        Name</label>
                                                    <div class="col-lg-7 col-md-6 col-sm-12">
                                                        <input type="text" name="partname" id="partname"
                                                            class="form-control form-control-sm"
                                                            value="<?= $header[0]["name1"] ?>" required />
                                                    </div>
                                                </div>
                                                <div class="form-group mb-0 row">
                                                    <label class="col-form-label col-lg-4 col-md-3 col-sm-12">Image</label>
                                                    <div class="col-lg-7 col-md-6 col-sm-12">
                                                        <div class="input-group mb-3">
                                                            <div class="custom-file">
                                                                <input type="file" class="custom-file-input" id="excel"
                                                                    name="excel" accept=".xls, .xlsx">
                                                                <label class="custom-file-label excel-label"
                                                                    for="inputFile01">Choose
                                                                    file</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="excel1"
                                                        value="<?= $header[0]["tmpfl"] ?>">
                                                </div> -->
                                                <!-- <div class="form-group mb-2 row">
                                                    <label class="col-form-label col-lg-4 col-md-3 col-sm-12"></label>
                                                    <div class="col-lg-7 col-md-6 col-sm-12">
                                                        <button type="submit" id="btn_save" name="btn_save"
                                                            value="btn_save" class="btn btn-sm btn-primary btn-block"
                                                            disabled>
                                                            <span class="material-icons">save</span>
                                                            Save</button>
                                                    </div>
                                                </div> -->
                                                <div id="mapdiv"></div>
                                            </div>
                                            <div class="col-6">
                                                <h6>Mapping Location</h6>
                                                <hr>
                                                <table class="table table-sm table-striped" id="table-x">
                                                    <thead>
                                                        <tr>
                                                            <th>Line</th>
                                                            <th>Location</th>
                                                            <th>Latitude</th>
                                                            <th>Longitude</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        foreach ($data["list"] as $row) {
                                                            ?>
                                                            <tr>
                                                                <td>
                                                                    <?= $row["line_id"] ?>
                                                                </td>
                                                                <td>
                                                                    <?= $row["desc1"] ?>
                                                                </td>
                                                                <td>
                                                                    <?= $row["lat1"] ?>
                                                                </td>
                                                                <td>
                                                                    <?= $row["long1"] ?>
                                                                </td>
                                                            </tr>
                                                            <?php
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
    <!-- Modal Add Map -->
    <div class="modal fade" id="modal_map" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="modal_filter_label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <!-- <form method="get" action="#"> -->
            <input type="hidden" name="action" value="<?= $action ?>">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal_filter_label"><span class="material-icons">add</span>
                        Add Location</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="col-form-label">Location Code</label>
                        <div class="">
                            <input type="text" name="locid" id="locid" class="form-control form-control-md" value=""
                                required />
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label">Location Name</label>
                        <div class="">
                            <input type="text" name="desc" id="desc" class="form-control form-control-md" value=""
                                required />
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label">Line</label>
                        <div class="">
                            <input type="text" name="line" id="line" class="form-control form-control-md" value=""
                                required />
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label">Latitude</label>
                        <div class="">
                            <input type="text" name="lat" id="lat" class="form-control form-control-md" value=""
                                required readonly />
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label">Longitude</label>
                        <div class="">
                            <input type="text" name="long" id="long" class="form-control form-control-md" value=""
                                required readonly />
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
                    <button type="submit" id="save" class="btn btn-primary" onclick="insertMap()">Save</button>
                </div>
            </div>
            <!-- </form> -->
        </div>
    </div>
    <?php include 'common/t_js.php'; ?>
    <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
    <script>
        let dataArray = [];

        $(document).ready(function () {
            $("#table-x").DataTable({
                dom: "<'row'<'col-sm-12 col-md-4 text-right'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            })
            if ($('.view_img').length > 0) {
                $('.view_img').EZView();
            }
            bsCustomFileInput.init();

        });
        $.ajax({
            type: "GET",
            url: "?action=api_get_map",
            dataType: "json",
            success: function (response) {
                if (response.length > 0) {
                    response.map(function (val) {
                        console.log(val)
                        dataArray.push({
                            "line": val.line_id,
                            "mach": val.desc1,
                            "latitude": parseFloat(val.lat1),
                            "longitude": parseFloat(val.long1),
                            "flag": "media/images/mark.png"
                        })
                    })
                    imageSeries.data = dataArray
                    console.log(dataArray)
                }
            }
        });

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
            src: "media/images/map.jpg"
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
        marker.tooltipText = "{line} - {mach}";
        marker.horizontalCenter = "middle";
        marker.verticalCenter = "middle";
        marker.propertyFields.href = "flag";

        // Create hover state and set alternative fill color
        var hs = marker.states.create("hover");
        hs.properties.fill = am4core.color("#367B25");

        // Set property fields
        imageSeriesTemplate.propertyFields.latitude = "latitude";
        imageSeriesTemplate.propertyFields.longitude = "longitude";

        // Add data for the three cities
        // imageSeries.data = dataArray;

        chart1.seriesContainer.events.on("hit", function (ev) {
            var coords = chart1.svgPointToGeo(ev.svgPoint);
            dataArray.push({
                "latitude": parseFloat(coords.latitude),
                "longitude": parseFloat(coords.longitude),
                "flag": "media/images/mark.png"
            })
            console.log(dataArray);
            imageSeries.data = dataArray;
            imageSeries.toFront();
            $("#lat").val(coords.latitude);
            $("#long").val(coords.longitude);
            $("#modal_map").modal("show");
        });

        /**
       * ---------------------------------------
       * End Map Atas
       * ---------------------------------------
       */

        // $("#save").click(function () {
        //     $("button").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please Wait...');
        //     $("button").attr("disabled", "disabled");
        // });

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

        $('#excel').change(function (e) {
            var fileName = e.target.files[0].name;
            $('.excel-label').html(fileName);
            $("#btn_save").removeAttr("disabled");
        });

    </script>
</body>

</html>