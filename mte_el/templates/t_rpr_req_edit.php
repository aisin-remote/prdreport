<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
  <head>
    <?php include "common/t_css.php"; ?>
    <link href="vendors/flatpickr/plugins/confirmDate/confirmDate.css" rel="stylesheet" type="text/css"/>
    <link href="vendors/ega/css/styles.css" rel="stylesheet" type="text/css"/>
  </head>
  <body>		
    <?php include "common/t_nav_top.php"; ?>
    <div id="layoutSidenav">
      <?php include "common/t_nav_left.php"; ?>
      <div id="layoutSidenav_content">
        <main>
          <div class="container-fluid">
            <ol class="breadcrumb mb-1 mt-2 bg-transparent">
              <li class="breadcrumb-item"><?php echo $template["group"]; ?></li>
              <li class="breadcrumb-item">
                <a href="?action=<?=$action?>"><?php echo $template["menu"]; ?></a>
              </li>
              <li class="breadcrumb-item active">
                Edit
              </li>
            </ol>
            <?php 
            if(isset($_GET["error"])) {
              echo '<div class="alert alert-danger mb-1 alert-dismissible fade show" role="alert">
                      Error : '.$_GET["error"].'
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
            }
            ?>
            <form id="my_form" method="post" action="?action=<?php echo $action; ?>&id=<?php echo $id; ?>">
              <input type="hidden" name="save" value="save">
            <div class="row">
              <div class="col-12">
                <div class="card mt-0">
                  <div class="card-body">
                    <!-- Edit Here -->
                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Kriteria Pekerjaan</label>
                      <div class="col-lg-10 col-md-9 col-sm-12 pt-2">                        
                        <?php 
                          if(!empty($list_type1)) {
                            foreach($list_type1 as $grp) {
                              if($grp["type1"] == $data["data"]["type1"]) {
                                echo '<div class="custom-control custom-radio custom-control-inline">';
                                echo '<input class="custom-control-input" type="radio" name="type1" id="radio_'.$grp["type1"].'" value="'.$grp["type1"].'" required checked>';
                                echo '<label class="custom-control-label" for="radio_'.$grp["type1"].'">
                                        '.$grp["name1"].'
                                      </label>';
                                echo '</div>';
                              } else {
                                echo '<div class="custom-control custom-radio custom-control-inline">';
                                echo '<input class="custom-control-input" type="radio" name="type1" id="radio_'.$grp["type1"].'" value="'.$grp["type1"].'" required>';
                                echo '<label class="custom-control-label" for="radio_'.$grp["type1"].'">
                                        '.$grp["name1"].'
                                      </label>';
                                echo '</div>';
                              }
                            }
                          }
                        ?>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Section</label>
                      <div class="col-lg-10 col-md-9 col-sm-12 pt-2">
                        <?php 
                          if(!empty($list_sctn1)) {
                            foreach($list_sctn1 as $grp) {
                              if($grp["sctn1"] == $data["data"]["sctn1"]) {
                                echo '<div class="custom-control custom-radio custom-control-inline">';
                                echo '<input class="custom-control-input" type="radio" name="sctn1" id="radio_'.$grp["sctn1"].'" value="'.$grp["sctn1"].'" required checked>';
                                echo '<label class="custom-control-label" for="radio_'.$grp["sctn1"].'">
                                        '.$grp["name1"].'
                                      </label>';
                                echo '</div>';
                              } else {
                                echo '<div class="custom-control custom-radio custom-control-inline">';
                                echo '<input class="custom-control-input" type="radio" name="sctn1" id="radio_'.$grp["sctn1"].'" value="'.$grp["sctn1"].'" required>';
                                echo '<label class="custom-control-label" for="radio_'.$grp["sctn1"].'">
                                        '.$grp["name1"].'
                                      </label>';
                                echo '</div>';
                              }
                            }
                          }
                        ?>
                      </div>
                    </div>
                    <hr>
                    <h6>Departement Pelaksana</h6>
                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Leader/JP</label>
                      <div class="col-lg-3 col-md-5 col-sm-12">
                        <select name="emp_jp" class="form-control select2">
                          <?php 
                          if(!empty($list_jp)) {
                            foreach($list_jp as $grp) {
                              if($grp["empid"] == $data["data"]["emp_jp"]) {
                                echo "<option value='".$grp["empid"]."' selected>".$grp["name1"]."</option>";
                              } else {
                                echo "<option value='".$grp["empid"]."'>".$grp["name1"]."</option>";
                              }
                            }
                          }
                          if(!empty($list_ld)) {
                            foreach($list_ld as $grp) {
                              if($grp["empid"] == $data["data"]["emp_jp"]) {
                                echo "<option value='".$grp["empid"]."' selected>".$grp["name1"]."</option>";
                              } else {
                                echo "<option value='".$grp["empid"]."'>".$grp["name1"]."</option>";
                              }
                            }
                          }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Man Power</label>
                      <div class="col-lg-3 col-md-5 col-sm-12">
                        <select name="emp_mp" class="form-control select2">
                          <?php 
                          if(!empty($list_mp)) {
                            foreach($list_mp as $grp) {
                              if($grp["empid"] == $data["data"]["emp_mp"]) {
                                echo "<option value='".$grp["empid"]."' selected>".$grp["name1"]."</option>";
                              } else {
                                echo "<option value='".$grp["empid"]."'>".$grp["name1"]."</option>";
                              }
                            }
                          }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Departement Request</label>
                      <div class="col-lg-3 col-md-5 col-sm-12">
                        <select name="dept1" class="form-control select2">
                          <?php 
                          if(!empty($list_dept)) {
                            foreach($list_dept as $grp) {
                              if($grp["dept1"] == $data["data"]["dept1"]) {
                                echo "<option value='".$grp["dept1"]."' selected>".$grp["name1"]."</option>";
                              } else {
                                echo "<option value='".$grp["dept1"]."'>".$grp["name1"]."</option>";
                              }
                            }
                          }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">PIC Departement</label>
                      <div class="col-lg-3 col-md-5 col-sm-12">
                        <input required type="text" name="emp_dept" class="form-control" value="<?php echo $data["data"]["emp_dept"]; ?>">
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Waktu Terjadinya Kerusakan</label>
                      <div class="col-lg-3 col-md-5 col-sm-12">
                        <input required type="text" name="prob_dt" class="form-control date_time" value="<?php echo $data["data"]["prob_dtx"]; ?>">
                      </div>
                    </div>
                    
                     <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Waktu Request Repair</label>
                      <div class="col-lg-3 col-md-5 col-sm-12">
                        <input required type="text" name="req_dt" class="form-control date_time" value="<?php echo $data["data"]["req_dtx"]; ?>">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Content Request</label>
                      <div class="col-lg-5 col-md-6 col-sm-12">
                        <textarea required class="form-control" name="req_content"><?php echo $data["data"]["req_content"]; ?></textarea>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Waktu Pelaksanaan</label>
                      <div class="col-lg-10 col-md-9 col-sm-12 pt-2">
                        <?php 
                          if(!empty($list_time1)) {
                            foreach($list_time1 as $grp) {
                              if($grp["time1"] == $data["data"]["time1"]) {
                                echo '<div class="custom-control custom-radio custom-control-inline">';
                                echo '<input class="custom-control-input" type="radio" name="time1" id="radio_'.$grp["time1"].'" value="'.$grp["time1"].'" required checked>';
                                echo '<label class="custom-control-label" for="radio_'.$grp["time1"].'">
                                        '.$grp["name1"].'
                                      </label>';
                                echo '</div>';
                              } else {
                                echo '<div class="custom-control custom-radio custom-control-inline">';
                                echo '<input class="custom-control-input" type="radio" name="time1" id="radio_'.$grp["time1"].'" value="'.$grp["time1"].'" required>';
                                echo '<label class="custom-control-label" for="radio_'.$grp["time1"].'">
                                        '.$grp["name1"].'
                                      </label>';
                                echo '</div>';
                              }
                            }
                          }
                        ?>
                      </div>
                    </div>
                    <div class="row">
                      <div class="d-none d-md-block d-lg-block col-lg-2 col-md-3">&nbsp;</div>
                      <div class="col-lg-3 col-md-5 col-sm-12">
                        <button type="submit" name="save_btn" value="save" id="save_btn" class="btn btn-primary"><span class="material-icons">save</span> Save</button>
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
    <script src="vendors/flatpickr/plugins/confirmDate/confirmDate.js"></script>
    <script>
      $(document).ready(function () {
        $(".date_time").flatpickr({
          allowInput: true,
          enableTime: true,
          time_24hr:true,
          altInput: true,
          defaultHour: 6,
          altFormat: "F j, Y H:i",
          dateFormat: "Y-m-d H:i",
          plugins: [new confirmDatePlugin({
            confirmIcon: "<i class='material-icons'>check</i>", // your icon's html, if you wish to override
            confirmText: "",
            showAlways: true,
            theme: "light" // or "dark"
          })]            
        });
      });
      
      $("#my_form").submit(function(){
        $(".btn").attr("disabled","disabled");
        $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
      });
    </script>
  </body>
</html>
