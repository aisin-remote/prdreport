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
          if (isset($_GET["success"])) {
            echo '<div class="alert alert-success" role="alert">
                      ' . $_GET["success"] . '
                    </div>';
          }
          ?>
          <?php
          if (isset($_GET["error"])) {
            echo '<div class="alert alert-danger" role="alert">
                      Error : ' . $_GET["error"] . '
                    </div>';
          }
          ?>
          <form method="post" id="my-form" enctype="multipart/form-data" action="?action=<?php echo $action; ?>&id=0">

            <div class="row">
              <div class="col-12">
                <div class="card mt-2">
                  <div class="card-body">
                    <!-- Edit Here -->
                    <div class="row">
                      <div class="col-6">
                        <div class="form-group row">
                          <label class="col-form-label col-lg-3 col-md-3 col-sm-12">Line</label>
                          <div class="col-lg-5 col-md-5 col-sm-12">
                            <select name="line_id" class="form-control select2" required>
                              <?php
                              foreach ($lines as $row) {
                                ?>
                                <option value="<?= $row["line_id"] ?>"><?= $row["name1"] ?></option>
                                <?php
                              }
                              ?>
                            </select>
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="col-form-label col-lg-3 col-md-3 col-sm-12">Type</label>
                          <div class="col-lg-5 col-md-5 col-sm-12">
                            <div class="d-flex">
                              <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" class="custom-control-input" value="ok" id="option1" name="type"
                                  checked required>
                                <label class="custom-control-label" for="option1">OK</label>
                              </div>
                              <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" class="custom-control-input" value="ng" id="option2" name="type"
                                  required>
                                <label class="custom-control-label" for="option2">NG</label>
                              </div>
                              <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" class="custom-control-input" value="stop" id="option3" name="type"
                                  required>
                                <label class="custom-control-label" for="option3">STOP</label>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="col-form-label col-lg-3 col-md-3 col-sm-12">Start Date</label>
                          <div class="col-lg-5 col-md-5 col-sm-12">
                            <input type="datetime-local" name="str_dt" class="form-control"
                              value="<?= date("Y-m-d H:i") ?>" required>
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="col-form-label col-lg-3 col-md-3 col-sm-12">End Date</label>
                          <div class="col-lg-5 col-md-5 col-sm-12">
                            <input type="datetime-local" name="end_dt" class="form-control" value="">
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="col-form-label col-lg-3 col-md-3 col-sm-12">Material</label>
                          <div class="col-lg-8 col-md-5 col-sm-12">
                            <select name="matnr" class="form-control select2">
                              <?php
                              foreach ($matnr as $row) {
                                ?>
                                <option value="<?= $row["matnr"] ?>"><?= $row["matnr"] ?> - <?= $row["name1"] ?></option>
                                <?php
                              }
                              ?>
                            </select>
                          </div>
                        </div>
                        <div id="ok">
                          <div class="form-group row">
                            <label class="col-form-label col-lg-3 col-md-3 col-sm-12">Qty</label>
                            <div class="col-lg-5 col-md-5 col-sm-12">
                              <input type="number" name="qty_ok" class="form-control">
                            </div>
                          </div>
                        </div>
                        <div id="ng">
                          <div class="form-group row">
                            <label class="col-form-label col-lg-3 col-md-3 col-sm-12">Qty</label>
                            <div class="col-lg-5 col-md-5 col-sm-12">
                              <input type="number" name="qty_ng" class="form-control">
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-form-label col-lg-3 col-md-3 col-sm-12">NG List</label>
                            <div class="col-lg-8 col-md-5 col-sm-12">
                              <select name="ng_id" class="form-control select2">
                                <?php
                                foreach ($ngs as $row) {
                                  ?>
                                  <option value="<?= $row["pval1"] ?>"><?= $row["pval2"] ?>
                                  </option>
                                  <?php
                                }
                                ?>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div id="stop">
                          <div class="form-group row">
                            <label class="col-form-label col-lg-3 col-md-3 col-sm-12">Stop List</label>
                            <div class="col-lg-8 col-md-5 col-sm-12">
                              <select name="srna_id" class="form-control select2">
                                <?php
                                foreach ($stops as $row) {
                                  ?>
                                  <option value="<?= $row["srna_id"] ?>"><?= $row["name1"] ?>
                                  </option>
                                  <?php
                                }
                                ?>
                              </select>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-form-label col-lg-3 col-md-3 col-sm-12">Deskripsi</label>
                            <div class="col-lg-8 col-md-5 col-sm-12">
                              <input type="text" name="desc1" id="desc1" class="form-control">
                            </div>
                          </div>
                        </div>

                        <div class="form-group row">
                          <div class="col-lg-3 col-md-3 col-sm-12 d-sm-none d-md-block"></div>
                          <div class="col-lg-8 col-md-5 col-sm-12">
                            <button type="button" name="save" value="save" onclick="submitInbound()"
                              class="btn btn-dark-blue"><span class="material-icons">save</span> Save</button>
                          </div>
                        </div>
                      </div>

                    </div>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </main>
      <?php include 'common/t_footer.php'; ?>
    </div>
  </div>
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
  <script>
    let type = "ok";
    $(document).ready(function () {
      $("#ok").show();
      $("#ng").hide();
      $("#stop").hide();
      $("input[name='type']").change(function () {
        type = $(this).val();
        if (type == "ok") {
          $("#ok").show();
          $("#ng").hide();
          $("#stop").hide();

          $("input[name='qty_ng']").val("");
        } else if (type == "ng") {
          $("#ok").hide();
          $("#ng").show();
          $("#stop").hide();

          $("input[name='qty_ok']").val("");
        } else if (type == "stop") {
          $("#ok").hide();
          $("#ng").hide();
          $("#stop").show();
          $("input[name='qty_ok']").val("");
          $("input[name='qty_ng']").val("");
        }
      });
    });

    $("#my-form").submit(function (event) {
      $("#group_id, #model_id").removeAttr("disabled");
    });

    function submitInbound() {
      // var type = $("input[name='type']").val();
      if (type == "ok") {
        console.log("ok")
        $.ajax({
          type: "POST",
          url: "?action=api_insert_inbound",
          dataType: "json",
          data: {
            data: [
              {
                "line_id": $("select[name='line_id']").val(),
                "prd_dt": "<?= date("Y-m-d") ?>",
                "str_dt": $("input[name='str_dt']").val(),
                "end_dt": $("input[name='end_dt']").val(),
                "matnr": $("select[name='matnr']").val(),
                "menge": $("input[name='qty_ok']").val(),
                "crtby": "<?= $_SESSION[LOGIN_SESSION] ?>",
              },
            ],
          },
          success: function (data) {
            if (data.status == true) {
              alert("Data Saved");
            } else {
              alert("Error : " + data.message);
            }
          },
          error: function (data) {
            alert("Error : " + data);
          },
        });
      } else if (type == "ng") {
        console.log("ng")
        $.ajax({
          type: "POST",
          url: "?action=api_insert_inb_ng",
          dataType: "json",
          data: {
            data: [
              {
                "line_id": $("select[name='line_id']").val(),
                "prd_dt": "<?= date("Y-m-d") ?>",
                "str_dt": $("input[name='str_dt']").val(),
                "end_dt": $("input[name='end_dt']").val(),
                "matnr": $("select[name='matnr']").val(),
                "ng_id": $("select[name='ng_id']").val(),
                "menge": $("input[name='qty_ng']").val(),
                "crtby": "<?= $_SESSION[LOGIN_SESSION] ?>",
              },
            ],
          },
          success: function (data) {
            if (data.status == true) {
              alert("Data Saved");
            } else {
              alert("Error : " + data.message);
            }
          },
          error: function (data) {
            alert("Error : " + data);
          },
        });
      } else if (type == "stop") {
        console.log("stop")
        $.ajax({
          type: "POST",
          url: "?action=api_insert_inb_stop",
          dataType: "json",
          data: {
            data: [
              {
                "line_id": $("select[name='line_id']").val(),
                "prd_dt": "<?= date("Y-m-d") ?>",
                "str_dt": $("input[name='str_dt']").val(),
                "end_dt": $("input[name='end_dt']").val(),
                "desc1": $("#desc1").val(),
                "matnr": $("select[name='matnr']").val(),
                "srna_id": $("select[name='srna_id']").val(),
                "crtby": "<?= $_SESSION[LOGIN_SESSION] ?>"
              },
            ],
          },
          success: function (data) {
            if (data.status == true) {
              alert("Data Saved");
            } else {
              alert("Error : " + data.message);
            }
          },
          error: function (data) {
            alert("Error : " + data);
          },
        });
      }
    }

    var loadFile = function (event) {
      var reader = new FileReader();
      reader.onload = function () {
        var output = document.getElementById('output');
        output.src = reader.result;
      };
      reader.readAsDataURL(event.target.files[0]);
    };
  </script>
</body>

</html>