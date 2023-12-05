<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
  <head>
    <?php include "common/t_css.php"; ?>
    <link href="vendors/ega/css/styles.css" rel="stylesheet" type="text/css"/>
  </head>
  <body>
    <?php include "common/t_nav_top.php"; ?>
    <div id="layoutSidenav">
      <?php include "common/t_nav_left.php"; ?>
      <div id="layoutSidenav_content">
        <main>
          <div class="container-fluid">
            <ol class="breadcrumb mb-2 mt-2 bg-transparent">
              <li class="breadcrumb-item"><?php echo $template["group"]; ?></li>
              <li class="breadcrumb-item">
                <a href="?action=<?= $action ?>"><?php echo $template["menu"]; ?></a>
              </li>
              <li class="breadcrumb-item active">
                Edit
              </li>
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
                            <button type="submit" name="save" value="save" class="btn btn-primary"><span class="material-icons">save</span> Save</button>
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
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Section</label>
                        <div class="col-lg-10 col-md-9 col-sm-12 pt-2">
                          <?php
                          if (!empty($list_sctn1)) {
                            foreach ($list_sctn1 as $grp) {
                              if ($grp["type1"] == $data["data"]["sctn1"]) {
                                echo '<div class="custom-control custom-radio custom-control-inline">';
                                echo '<input class="custom-control-input" type="radio" name="sctn1" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" required checked>';
                                echo '<label class="custom-control-label" for="radio_' . $grp["type1"] . '">
                                        ' . $grp["name1"] . '
                                      </label>';
                                echo '</div>';
                              } else {
                                echo '<div class="custom-control custom-radio custom-control-inline">';
                                echo '<input class="custom-control-input" type="radio" name="sctn1" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" required>';
                                echo '<label class="custom-control-label" for="radio_' . $grp["type1"] . '">
                                        ' . $grp["name1"] . '
                                      </label>';
                                echo '</div>';
                              }
                            }
                          }
                          ?>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Phone No</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="text" name="phone_no" class="form-control" maxlength="20" value="<?php echo $data["data"]["phone_no"]; ?>" <?php
                          if (!empty($data["data"]["phone_no"])) {
                            echo "readonly";
                          }
                          ?>>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Name</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="text" name="name1" class="form-control" maxlength="255" value="<?php echo $data["data"]["name1"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Menu</label>
                        <div class="col-lg-10 col-md-9 col-sm-12">
                          <select name="menus[]" class="form-control select2" multiple="">
                            <?php
                            foreach ($data["menu"] as $val) {
                              ?>
                              <option value="<?php echo $val["menuid"]; ?>"
                              <?php
                              if (!empty($data["rolemenu"])) {
                                foreach ($data["rolemenu"] as $val2) {
                                  if ($val2 == $val["menuid"]) {
                                    echo "selected";
                                    break;
                                  }
                                }
                              }
                              ?>><?php echo "[" . $val["grp_name"] . "] " . $val["name1"]; ?></option>
                                      <?php
                                    }
                                    ?>
                          </select>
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
