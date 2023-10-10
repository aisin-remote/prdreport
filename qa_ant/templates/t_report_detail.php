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
                                    <div class="table-responsive">
                                        <table class="table" id="data-table-x">
                                            <thead class="bg-light text-uppercase">
                                                <tr>
                                                    <th class="text-nowrap">Date</th>
                                                    <th class="text-nowrap">Shift</th>
                                                    <th class="text-nowrap">Type</th>
                                                    <th class="text-nowrap">Part No.</th>
                                                    <th class="text-center text-nowrap">Process Name</th>
                                                    <th class="text-center text-nowrap">Check Item</th>
                                                    <th class="text-center text-nowrap">Device</th>
                                                    <th class="text-center text-nowrap">Min</th>
                                                    <th class="text-center text-nowrap">Max</th>
                                                    <th class="text-center text-nowrap">UOM</th>
                                                    <th class="text-center text-nowrap">Value</th>
                                                    <th class="text-center text-nowrap">Judgement</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (!empty($data["list"])) {
                                                    foreach ($data["list"] as $list) {
                                                        if ($list["result1"] == "OK") {
                                                            $color = "text-success"; //green color
                                                        } else {
                                                            $color = "text-danger";
                                                        }
                                                        echo "<tr>"
                                                            . "<td class='text-nowrap'>" . $list["date"] . "</td>"
                                                            . "<td class='text-nowrap'>" . $list["shift_name"] . "</td>"
                                                            . "<td class='text-nowrap'>" . $list["type_name"] . "</td>"
                                                            . "<td class='text-nowrap'>" . $list["part_no"] . "</td>"
                                                            . "<td class='text-center text-nowrap'>" . $list["groups"] . "</td>"
                                                            . "<td class='text-center text-nowrap'>" . $list["items"] . "</td>"
                                                            . "<td class='text-center text-nowrap'>" . $list["device"] . "</td>"
                                                            . "<td class='text-center text-nowrap'>" . $list["std_min"] . "</td>"
                                                            . "<td class='text-center text-nowrap'>" . $list["std_max"] . "</td>"
                                                            . "<td class='text-center text-nowrap'>" . $list["std_uom"] . "</td>"
                                                            . "<td class='text-center text-nowrap'>" . $list["actual"] . "</td>"
                                                            . "<td class='text-center text-nowrap $color'>" . $list["result1"] . "</td>"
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
                    </div>
                    <div class="row">

                    </div>
                </div>
            </main>
            <?php include 'common/t_footer.php'; ?>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="modal_filter" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="modal_filter_label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="get" action="#">
                <input type="hidden" name="action" value="<?= $action ?>">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal_filter_label"><span class="material-icons">filter_alt</span>
                            Filter</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row my-2">
                            <div class="col-4"><label class="col-form-label">Start Date</label></div>
                            <div class="col"><input type="text" name="date_from" class="form-control datepicker"
                                    value="<?php echo $date_from; ?>"></div>
                            <label class="col-form-label px-3">to</label>
                            <div class="col"><input type="text" name="date_to" class="form-control datepicker"
                                    value="<?php echo $date_to; ?>"></div>
                        </div>
                        <div class="row my-2">
                            <div class="col-4"><label class="col-form-label">Shift</label></div>
                            <div class="col"><select name="shift" id="shift" class="form-control select2"
                                    style="width: 300px">
                                    <option value="" selected>Pilih Shift</option>
                                    <?php
                                    foreach ($data_shift as $shift) {
                                        ?>
                                        <option value="<?php echo $shift["shift"]; ?>" <?= ($shift["shift"] == $_GET["shift"]) ? 'selected' : '' ?>>
                                            <?php echo $shift["name1"]; ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                </select></div>
                        </div>
                        <div class="row my-2">
                            <div class="col-4"><label class="col-form-label">Type</label></div>
                            <div class="col">
                                <select name="type" id="type" class="form-control select2" style="width: 300px">
                                    <option value="" selected>Pilih Type</option>
                                    <?php
                                    foreach ($data_type as $row) {
                                        ?>
                                        <option value="<?php echo $row["type1"]; ?>" <?= ($row["type1"] == $_GET["type"]) ? 'selected' : '' ?>>
                                            <?php echo $row["name1"]; ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-pale-green" name="filter" value="filter">Apply
                            Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?php include 'common/t_js.php'; ?>
    <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
    <script>
        $("#modal_form_01").submit(function () {
            $(".btn").attr("disabled", "disabled");
            $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
        });

        $(document).ready(function () {
            $("#data-table-x").DataTable({
                stateSave: true,
                order: [
                    [0, 'asc']
                ],
                dom: "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-2'l><'col-sm-12 col-md-4'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                buttons: [{
                    className: 'btn btn-success btn-sm',
                    text: '<i class="material-icons">download</i>Download Excel',
                    action: function () {
                        window.location.href = '?action=report&date=<?= $_GET["date"] ?>&shift=<?= $_GET["shift"] ?>&type=<?= $_GET["type"] ?>&excel=true'
                    }
                }, {
                    className: 'btn btn-pale-green-outlined btn-sm',
                    text: '<i class="material-icons">filter_alt</i> Filter',
                    action: function () {
                        $('#modal_filter').modal("show");
                    }
                }
                ]
            });

            $(".datepicker").flatpickr({
                altInput: true,
                altFormat: "d-m-Y",
                dateFormat: "Ymd"
            });
        });

    </script>
</body>

</html>