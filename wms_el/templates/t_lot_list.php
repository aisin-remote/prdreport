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
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12">
                                            <!-- filter placement -->

                                        </div>
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="d-flex justify-content-end">
                                                <!-- button placement -->
                                                <a class="btn btn-primary"
                                                    href="?action=<?php echo $action ?>&id=0"><span
                                                        class="material-icons">add</span>New</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card mt-2">
                                <div class="card-body">
                                    <!-- Edit Here -->
                                    <table class="table table-sm" id="data-table">
                                        <thead>
                                            <tr>
                                                <th class="text-center">LOT</th>
                                                <th>Material No.</th>
                                                <th>Description</th>
                                                <th class="text-center">Exp Date</th>
                                                <th class="text-center">Diff (day)</th>
                                                <th class="text-center">Delete</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (!empty($data["list"])) {
                                                foreach ($data["list"] as $list) {
                                                    $date1 = new DateTime(date("Y-m-d"));
                                                    $date2 = new DateTime($list["date"]);

                                                    // Calculate the difference
                                                    $interval = $date1->diff($date2);
                                                    $diff = $interval->days;
                                                    if ($diff <= 61 && $diff > 31) {
                                                        $color = "bg-warning";
                                                    } else if ($diff <= 31) {
                                                        $color = "bg-danger";
                                                    } else {
                                                        $color = "";
                                                    }
                                                    echo "<tr class='$color'>"
                                                        . "<td class='text-center'><a href='?action=$action&id=".$list["lot"]."&matnr=".$list["matnr"]."'>" . $list["lot"] . "</a></td>"
                                                        . "<td>" . $list["matnr"] . "</td>"
                                                        . "<td>" . $list["name1"] . "</td>"
                                                        . "<td>" . $list["date"] . "</td>"
                                                        . "<td>" . $diff . "</td>"
                                                        . "<td class='text-center'><a href='?action=$action&delete=".$list["lot"]."&matnr=".$list["matnr"]."' class='btn btn-xs'><i class='material-icons'>delete</i></a></td>"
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