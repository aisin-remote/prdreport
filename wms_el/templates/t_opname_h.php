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
                        <li class="breadcrumb-item">
                            <?php echo $template["group"]; ?>
                        </li>
                        <li class="breadcrumb-item active">
                            <?php echo $template["menu"]; ?>
                        </li>
                    </ol>
                    <?php
                    if (isset($_GET["error"])) {
                        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                      Error : ' . $_GET["error"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
                    }
                    ?>

                    <?php
                    if (isset($_GET["success"])) {
                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                      Success : ' . $_GET["success"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
                    }
                    ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body" style="background-color: #F0F0F0;">
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12">
                                            <!-- filter placement -->

                                        </div>
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="d-flex justify-content-end">
                                                <!-- button placement -->
                                                <a class="btn btn-pale-green" id="btn_upload_item1"><span
                                                        class="material-icons">upload</span>Upload Excel</a>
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
                                    <div class="table-responsive">
                                        <!-- Edit Here -->
                                        <form action="?action=<?php echo $action; ?>" method="POST">
                                            <table class="table table-sm table-striped" id="data-table-x">
                                                <thead>
                                                    <tr>
                                                        <th class="">Doc No.</th>
                                                        <th class="">Plant</th>
                                                        <th class="">Status</th>
                                                        <th class="">Date</th>
                                                        <th class="">Created By</th>
                                                        <th class="text-center pr-2">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    if (!empty($data["list"])) {
                                                        foreach ($data["list"] as $row) {
                                                            if ($row["stats"] == "N") {
                                                                $status = "New";
                                                                $disabled = "";
                                                            } else {
                                                                $status = "Complete";
                                                                $disabled = "disabled";
                                                            }
                                                            echo "<tr>"
                                                                . "<td class=''><a href='?action=$action&id=" . $row["docno"] . "'>" . $row["docno"] . "</a></td>"
                                                                . "<td class=''>" . $row["werks"] . "</td>"
                                                                . "<td class=''>" . $status . "</td>"
                                                                . "<td class=''>" . $row["dats"] . "</td>"
                                                                . "<td class=''>" . $row["name1"] . "</td>"
                                                                . "<td class='text-center'>"
                                                                . "<a onclick='deletes(\"" . $row["docno"] . "\")' class='btn btn-danger btn-sm $disabled'><i class='material-icons'>delete</i>Delete</a>"
                                                                . "</td>"
                                                                . "</tr>";
                                                        }
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                    </div>
                </div>
            </main>
            <div class="modal fade" id="modal_upload1" data-backdrop="static" data-keyboard="false" tabindex="-1"
                aria-labelledby="modal_upload_label" aria-hidden="true">
                <div class="modal-dialog">
                    <form id="my_form" method="POST" action="?action=<?php echo $action; ?>&upload=excel"
                        enctype="multipart/form-data">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal_upload_label"><span
                                        class="material-icons">upload_file</span> Upload
                                    Data</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <a href="media/template/template_opname.xlsx?date=<?= date("YmdHis") ?>">Download
                                    Template</a>
                                <div class="input-group mb-3">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="excel" name="excel"
                                            accept=".xls, .xlsx">
                                        <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-outline-primary">Upload</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal fade" id="modal_upload" data-backdrop="static" data-keyboard="false" tabindex="-1"
                aria-labelledby="modal_upload_label" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <form method="GET" action="#" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="<?= $action ?>">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal_upload_label"><span
                                        class="material-icons">filter_alt</span> Filter</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="form-group row">
                                        <label class="col-form-label col-lg-2 col-md-6 col-sm-12">Posting Date</label>
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <input type="date" name="date_from" class="form-control"
                                                value="<?= $date_from ?>">
                                        </div>
                                        <label class="col-form-label col-lg-2 col-md-6 col-sm-12">To</label>
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <input type="date" name="date_to" class="form-control"
                                                value="<?= $date_to ?>">
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-outline-primary">Apply</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
            <?php include 'common/t_footer.php'; ?>
        </div>
    </div>

    <input type="hidden" name="id" id="empid">
    <?php include 'common/t_js.php'; ?>
    <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
    <script>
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
                    extend: 'excel',
                    title: "Member/Operator List",
                    className: 'btn btn-pale-green btn-sm',
                    text: '<i class="material-icons">download</i>Download Excel',
                }, {
                    className: 'btn btn-outline-success btn-sm',
                    text: '<i class="material-icons">filter_alt</i> Filter',
                    action: function () {
                        $('#modal_upload').modal("show");
                    }
                }]
            });

            $("#checkAll").change(function () {
                $("input[type='checkbox']").prop("checked", this.checked);
            });

            $('#checkDelete').on('click', function () {
                $.ajax({
                    type: "GET",
                    url: "?action=api_delete_material",
                    data: {
                        matnr: $('#empid').val()
                    },
                    success: function (response) {
                        var result = $.parseJSON(response);
                        var empid2 = $('#empid').val()
                        // console.log(empid2)
                        if (result.count > 0) {
                            var alertDiv = $('<div>')
                                .addClass('alert alert-danger mb-2')
                                .attr('role', 'alert')
                                .text("Tidak bisa dihapus!. Data ini sudah digunakan dalam transaksi produksi.");
                            $('#alert-container').append(alertDiv);
                            $('.alert').fadeOut(4000);
                        } else {
                            window.location.href = '<?php echo $action; ?>?id=' + empid2 + '&delete=delete';
                        }
                    }
                });
            });
        });

        $('input[type="file"]').change(function (e) {
            var fileName = e.target.files[0].name;
            $('.custom-file-label').html(fileName);
        });

        $("#btn_upload_item1").on("click", function () {
            $('#modal_upload1').modal("show");
        });

        function deletes(docno) {
            if (confirm("Apakah anda yakin hapus data ini?")) {
                window.location.href = "?action=<?= $action ?>&delete=" + docno;
            }
        }

        function openModal(empid) {
            $("#empid").val(empid);
            $("#modal_delete").modal("show");
        }

        $('td').each(function () {
            if ($(this).html() == 'Active') {
                $(this).css('color', 'green');
            } else if ($(this).html() == 'Inactive') {
                $(this).css('color', 'red');
            }
        });
    </script>
</body>

</html>