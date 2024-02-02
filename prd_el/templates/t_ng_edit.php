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
              <li class="breadcrumb-item">
                <?php echo $template["menu"]; ?>
              </li>
              <li class="breadcrumb-item active">
                <?php echo $template["submenu"]; ?>
              </li>
            </ol>
            <?php
            if (isset($_GET["error"])) {
              echo '<div class="alert alert-danger" role="alert">
                      Error : ' . $_GET["error"] . '
                    </div>';
            }
            ?>
            <form id="my_form" method="post" action="?action=<?php echo $action; ?>&id=<?php echo $id; ?>">
              <input type="hidden" name="save" value="save">
              <div class="row">
                <div class="col-12">
                  <div class="card mt-2">
                    <div class="card-body">
                      <!-- Edit Here -->

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">ID</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="text" name="ng_type_id" class="form-control" maxlength="100"
                                 value="<?php echo $data["data"]["ng_type_id"]; ?>" <?php
                                 if (!empty($data["data"]["ng_type_id"])) {
                                   echo "readonly";
                                 }
                                 ?> required>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Line</label>
                        <div class="col-lg-4 col-md-5 col-sm-12">
                          <select id="line_id" name="line_id" class="select2 form-control" data-live-search="true">
                            <option value="">Please select Line</option>
                            <?php
                            if (!empty($data["list_line"])) {
                              foreach ($data["list_line"] as $row) {
                                $selected = "";
                                if ($row["line_id"] == $data["data"]["line_id"]) {
                                  $selected = "selected";
                                }
                                echo '<option ' . $selected . ' value="' . $row["line_id"] . '">' . $row["name1"] . '</option>';
                              }
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Group</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <select id="ng_type_grp" name="ng_type_grp" class="select2 form-control" data-live-search="true">
                            <option value="">Please select group</option>
                            <option value="RIL" <?= ($data["data"]["ng_type_grp"] == "RIL") ? "selected" : "" ?>>Reject In Line</option>
                            <option value="ROL" <?= ($data["data"]["ng_type_grp"] == "ROL") ? "selected" : "" ?>>Reject Out Line</option>
                          </select>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Part No. NG.</label>
                        <div class="col-lg-4 col-md-5 col-sm-12">
                          <select id="ng_matnr" name="ng_matnr" class="select2 form-control" data-live-search="true">
                            <option value="">Please select Part No NG.</option>
                            <?php
                            if (!empty($data["mat_ng"])) {
                              foreach ($data["mat_ng"] as $row) {
                                $selected = "";
                                if ($row["matnr"] == $data["data"]["ng_matnr"]) {
                                  $selected = "selected";
                                }
                                echo '<option ' . $selected . ' value="' . $row["matnr"] . '">' . $row["matnr"] . ' - ' . $row["name1"] . '</option>';
                              }
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Part No. FG.</label>
                        <div class="col-lg-4 col-md-5 col-sm-12">
                          <select id="fg_matnr" name="fg_matnr" class="select2 form-control" data-live-search="true">
                            <option value="">Please select Part No FG.</option>
                            <?php
                            if (!empty($data["mat_fg"])) {
                              foreach ($data["mat_fg"] as $row) {
                                $selected = "";
                                if ($row["matnr"] == $data["data"]["fg_matnr"]) {
                                  $selected = "selected";
                                }
                                echo '<option ' . $selected . ' value="' . $row["matnr"] . '">' . $row["matnr"] . ' - ' . $row["name1"] . '</option>';
                              }
                            }
                            ?>
                          </select>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Description</label>
                        <div class="col-lg-6 col-md-5 col-sm-12">
                          <input type="text" name="name1" class="form-control" maxlength="100"
                                 value="<?php echo $data["data"]["name1"]; ?>" required>
                        </div>
                      </div>


                      <div class="form-group row">
                        <div class="col-lg-2 col-md-3 col-sm-12 d-sm-none d-md-block"></div>
                        <div class="col-lg-5 col-md-5 col-sm-12">
                          <button type="submit" name="save" value="save" class="btn btn-pale-green"><span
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
    <script>
      $(document).ready(function () {
        checklabel("enable_alarm");
      });

      $('#enable_alarm').on("change", function () {
        checklabel("enable_alarm");
      });

      function checklabel(id) {
        $("#fl-" + id).empty();
        if ($('#' + id).is(':checked')) {
          $("#fl-" + id).append("Active");
        } else {
          $("#fl-" + id).append("Inactive");
        }
      }

      $("#my_form").submit(function () {
        $(".btn").attr("disabled", "disabled");
        $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
      });
    </script>
  </body>

</html>