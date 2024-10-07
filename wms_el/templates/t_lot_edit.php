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
          if (isset($_GET["error"])) {
            echo '<div class="alert alert-danger" role="alert">
                      Error : ' . $_GET["error"] . '
                    </div>';
          }
          ?>
          <form method="post" action="?action=<?php echo $action; ?>&id=<?php echo $id; ?>">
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
                          <button type="submit" name="save" value="save" class="btn btn-primary"><span
                              class="material-icons">save</span> Save</button>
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

                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">LOT</label>
                      <div class="col-lg-3 col-md-5 col-sm-12">
                        <input type="text" name="lot" class="form-control" maxlength="100"
                          value="<?php echo $data["data"]["lot"]; ?>" <?php if (!empty($data["data"]["lot"])) {
                               echo "readonly";
                             } ?>>
                      </div>
                    </div>
                    <input type="hidden" name="matnr1" value="<?= $data["data"]["matnr"] ?>">
                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Material No.</label>
                      <div class="col-lg-3 col-md-5 col-sm-12">
                        <select name="matnr" id="matnr" class="form-control select2" required="required">
                          <option value="">Please Select Material</option>
                          <?php
                          // if (!empty($data["materials"])) {
                            foreach ($data["materials"] as $grp) {
                              if (!empty($grp["backno"])) {
                                $backno = " (" . $grp["backno"] . ")";
                              } else {
                                $backno = "";
                              }
                              if ($grp["matnr"] == $data["data"]["matnr"]) {
                                $select = "selected";
                              } else {
                                $select = "";
                              }
                              echo "<option value='" . $grp["matnr"] . "' $select>" . $grp["matnr"] . " - " . $grp["name1"] . $backno . "</option>";
                            }
                          // }
                          ?>
                        </select>
                      </div>
                    </div>

                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Exp Date</label>
                      <div class="col-lg-3 col-md-5 col-sm-12">
                        <input type="date" name="exp_dt" class="form-control" value="<?php if (!empty($data["data"]["date"])) {
                          echo $data["data"]["date"];
                        } else {
                          echo date("Y-m-d");
                        } ?>">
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
    });
  </script>
</body>

</html>