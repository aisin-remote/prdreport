<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>

  <head>
    <?php include "common/t_css.php"; ?>
    <link href="vendors/flatpickr/plugins/confirmDate/confirmDate.css" rel="stylesheet" type="text/css" />
    <link href="vendors/ega/css/styles.css" rel="stylesheet" type="text/css" />
    <link href="vendors/ega/css/fab.css" rel="stylesheet" type="text/css"/>
    <link href="vendors/ega/css/esign.css" rel="stylesheet" type="text/css"/>
  </head>

  <body>
    <?php include "common/t_nav_top.php"; ?>
    <div id="layoutSidenav">
      <?php include "common/t_nav_left.php"; ?>
      <div id="layoutSidenav_content">
        <main>
          <div class="container-fluid">
            <ol class="breadcrumb mb-1 mt-2 bg-transparent">
              <li class="breadcrumb-item">
                <?php echo $template["group"]; ?>
              </li>
              <li class="breadcrumb-item">
                <a href="?action=<?= $action ?>">
                  <?php echo $template["menu"]; ?>
                </a>
              </li>
              <li class="breadcrumb-item active">
                Edit
              </li>
              <li class="breadcrumb-item">
                <a href="javascript:void(0)" data-toggle="modal" data-target="#modal01">View Repair Request</a>
              </li>
            </ol>
            <?php
            if (isset($_GET["error"])) {
              echo '<div class="alert alert-danger mb-1 alert-dismissible fade show" role="alert">
                      Error : ' . $_GET["error"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
            }
            ?>
            <form id="my_form" method="post" action="?action=<?php echo $action; ?>&id=<?php echo $id; ?>" enctype="multipart/form-data">
              <div class="fab-wrapper">
                <input id="fabCheckbox" type="checkbox" class="fab-checkbox" />
                <label class="fab" for="fabCheckbox">
                  <span class="fab-dots fab-dots-1"></span>
                  <span class="fab-dots fab-dots-2"></span>
                  <span class="fab-dots fab-dots-3"></span>
                </label>
                <div class="fab-wheel">
                  <button type="submit" name="btn-save" class="fab-action fab-action-1 bg-primary">
                    <i class="material-icons">save</i>
                  </button>
                </div>
              </div>
              <input type="hidden" name="save" value="save">
              <input type="hidden" name="act_id" value="<?= $act_id ?>">
              <div class="row">
                <div class="col-12">
                  <div class="card mt-0">
                    <div class="card-body">
                      <!-- Edit Here -->
                      <div class="d-flex justify-content-center border py-2">
                        <b class="m-0">No. Form : <?= $frm_no ?></b>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">STOP 6</label>
                        <div class="col-lg-10 col-md-9 col-sm-12 pt-2">
                          <?php
                          if (!empty($list_stop6)) {
                            foreach ($list_stop6 as $grp) {
                              $checked = "";
                              if ($grp["type1"] == $data["data"]["stop6"]) {
                                $checked = "checked";
                              }
                              echo '<div class="custom-control custom-radio custom-control-inline">';
                              echo '<input class="custom-control-input" type="radio" name="stop6" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" required ' . $checked . '>';
                              echo '<label class="custom-control-label" for="radio_' . $grp["type1"] . '">
                                        ' . $grp["name1"] . '
                                      </label>';
                              echo '</div>';
                            }
                          }
                          ?>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Leader/JP</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="text" name="emp_jp" maxlength="40" class="form-control" value="<?= $data["data"]["emp_jp"] ?>" readonly>
                        </div>
                        <div class="col-lg-2 col-md-6 col-sm-12">
                          <?php
                          $view_jp_ttd = (!empty($data["data"]["emp_jp_ttd"])) ? "<a class='view_img btn btn-outline-primary text-nowrap btn-block' href='" . $data["data"]["emp_jp_ttd"] . "'>View Sign</a>" : "";
                          echo $view_jp_ttd;
                          ?>
                        </div>
                        <div class="col-lg-2 col-md-6 col-sm-12">
                          <?php
                          $view_jp_img = (!empty($data["data"]["emp_jp_img"])) ? "<a class='view_img btn btn-outline-primary text-nowrap btn-block' href='" . $data["data"]["emp_jp_img"] . "'>View Foto</a>" : "";
                          echo $view_jp_img;
                          ?>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Man Power</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="text" name="emp_mp" maxlength="40" class="form-control" value="<?= $data["data"]["emp_mp"] ?>">
                        </div>
                      </div>
                      <hr>
                      <h6>Analisa Potensi Bahaya</h6>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Potensi Bahaya</label>
                        <div class="col-lg-5 col-md-9 col-sm-12">
                          <textarea required rows="3" maxlength="1000" name="pot_bhy"
                                    class="form-control"><?php echo $data["data"]["pot_bhy"]; ?></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Cara penanggulangan</label>
                        <div class="col-lg-5 col-md-9 col-sm-12">
                          <textarea required rows="3" maxlength="1000" name="cpn_bhy"
                                    class="form-control"><?php echo $data["data"]["cpn_bhy"]; ?></textarea>
                        </div>
                      </div>
                      <hr>

                      <div class="row">
                        <div class="d-none d-md-block d-lg-block col-lg-2 col-md-3">&nbsp;</div>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <button type="submit" name="save_btn" value="save" id="save_btn" class="btn btn-primary"><span
                              class="material-icons">save</span> Save</button>
                        </div>
                      </div>
                      <hr>
                      <h6>Klasifikasi Proses Repair</h6>
                      <div class="table-responsive">
                        <?php
                        if (!empty($list_class)) {
                          echo "<table class='table table-bordered table-sm'>";
                          echo "<tbody><tr>";
                          $colspan = 1;
                          $temp_data = "";
                          $i = 0;
                          foreach ($list_class as $row) {
                            if ($i == 0) {
                              $temp_data = $row["cgrup"];
                            } else {
                              if ($temp_data == $row["cgrup"]) {
                                $colspan++;
                              } else {
                                echo "<td class='text-center' colspan='$colspan'>";
                                echo '<label>' . $temp_data . '</label>';
                                echo "</td>";
                                $temp_data = $row["cgrup"];
                                $colspan = 1;
                              }
                            }
                            $i++;
                          }
                          echo "<td class='text-center' colspan='$colspan'>";
                          echo '<label>' . $temp_data . '</label>';
                          echo "</td>";
                          echo "</tr>";

                          echo "<tr>";
                          foreach ($list_class as $row) {
                            $checked = "";
                            if (!empty($data["act_cls"])) {
                              foreach ($data["act_cls"] as $row2) {
                                if ($row2["rclas"] == $row["rclas"]) {
                                  $checked = "checked";
                                  break;
                                }
                              }
                            }
                            echo "<td class='text-center'>";
                            echo '<div class="custom-control custom-checkbox custom-control-inline">';
                            echo '<input ' . $checked . ' type="checkbox" class="custom-control-input" id="rclas_' . $row["rclas"] . '" name="rclas[' . $row["rclas"] . ']">';
                            echo '<label class="custom-control-label" for="rclas_' . $row["rclas"] . '">' . $row["rclas"] . '</label>';
                            echo '</div>';
                            echo "</td>";
                          }
                          echo "</tr>";
                          echo "<tr>";
                          foreach ($list_class as $row) {
                            echo "<td class='text-center'>";
                            echo '<div class="label_rclas"><label>' . $row["name1"] . '</label></div>';
                            echo "</td>";
                          }
                          echo "</tr></tbody>";
                          echo "</table>";
                        }
                        ?>
                      </div>

                      <hr>
                      <h6>Penggantian Sparepart</h6>
                      <div class="table-responsive">
                        <table class='table table-bordered table-sm' id='data-table-x'>
                          <thead>
                            <tr>
                              <th>Part ID.</th>
                              <th>Nama Part</th>
                              <th>Maker</th>
                              <th>Type</th>
                              <th>Baru</th>
                              <th>Bekas</th>
                              <th>Qty</th>
                              <th>Satuan</th>
                              <th>Harga</th>
                              <th>Delete</th>
                            </tr>
                          </thead>
                          <tbody id='spart_tbl'>
                            <?php
                            if (!empty($data["act_spr"])) {
                              foreach ($data["act_spr"] as $row) {
                                $baru = "<input class='form-control-plaintext text-center' type='text' name='new[" . $row["part_id"] . "]' value='" . $row["ty_new"] . "' readonly>";
                                $old = "<input class='form-control-plaintext text-center' type='text' name='old[" . $row["part_id"] . "]' value='" . $row["ty_old"] . "' readonly>";
                                $del = "<i class='material-icons text-danger icon-delete'>delete</i>";
                                echo '<tr><td><input class="form-control-plaintext" type="text" readonly id="part_id_' . $row["part_id"] . '" name="part_id[]" value="' . $row["part_id"] . '"></td>' .
                                '<td><input class="form-control-plaintext" type="text" readonly id="name1_' . $row["part_id"] . '" name="name1[' . $row["part_id"] . ']" value="' . $row["name1"] . '"></td>' .
                                '<td><p class="mb-0 pt-2">' . $row["vendor"] . '</p></td>' .
                                '<td><p class="mb-0 pt-2">' . $row["type1"] . '</p></td>' .
                                '<td>' . $baru . '</td>' .
                                '<td>' . $old . '</td>' .
                                '<td><input class="form-control-plaintext text-right" type="number" name="part_qty[' . $row["part_id"] . ']" value="' . $row["qty"] . '"></td>' .
                                '<td><p class="mb-0 pt-2 text-center">' . $row["meins"] . '</p></td>' .
                                '<td><input readonly class="form-control-plaintext text-right" type="number" name="part_price[' . $row["part_id"] . ']" value="' . $row["price"] . '"></td>' .
                                '<td><p class="mb-0 pt-2 text-center">' . $del . '</p></td></tr>';
                              }
                            }
                            ?>
                          </tbody>
                        </table>
                      </div>

                      <hr>
                      <h6>Konten Kerja</h6>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Kondisi Aktual</label>
                        <div class="col-lg-6 col-md-9 col-sm-12">
                          <textarea name="cond_act" id="cond_act" maxlength="1000"
                                    class="form-control"><?php echo $data["data"]["cond_act"]; ?></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Penyebab 1</label>
                        <div class="col-lg-6 col-md-9 col-sm-12">
                          <textarea name="reason_1" id="reason_1" maxlength="1000"
                                    class="form-control"><?php echo $data["data"]["reason_1"]; ?></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Penyebab 2</label>
                        <div class="col-lg-6 col-md-9 col-sm-12">
                          <textarea name="reason_2" id="reason_2" maxlength="1000"
                                    class="form-control"><?php echo $data["data"]["reason_2"]; ?></textarea>
                        </div>
                      </div>
                      <hr>
                      <h6>Penanganan/Repair Abnormal</h6>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Tipe Penanganan</label>
                        <div class="col-lg-10 col-md-9 col-sm-12 pt-2">
                          <?php
                          if (!empty($list_hndty)) {
                            foreach ($list_hndty as $grp) {
                              $checked = "";
                              if ($grp["type1"] == $data["data"]["hndl_typ"]) {
                                $checked = "checked";
                              }
                              echo '<div class="custom-control custom-radio custom-control-inline">';
                              echo '<input class="custom-control-input" type="radio" name="hndl_typ" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" ' . $checked . '>';
                              echo '<label class="custom-control-label" for="radio_' . $grp["type1"] . '">
                                        ' . $grp["name1"] . '
                                      </label>';
                              echo '</div>';
                            }
                          }
                          ?>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Detail Penanganan</label>
                        <div class="col-lg-6 col-md-9 col-sm-12">
                          <textarea name="hndl_det" id="hndl_det" maxlength="1000"
                                    class="form-control"><?php echo $data["data"]["hndl_det"]; ?></textarea>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Foto Penanganan</label>
                        <div class="col-lg-6 col-md-9 col-sm-12">
                          <input type="file" class="form-control-file" id="hndl_img" name="hndl_img" accept=".png,.jpg,.jpeg">
                          <input type="hidden" name="hndl_imgx" value="<?= $data["data"]["hndl_img"] ?>">
                        </div>
                        <div class="col-lg-2 col-md-6 col-sm-12">
                          <?php
                          $view_hndl = (!empty($data["data"]["hndl_img"])) ? "<a class='view_img btn btn-outline-primary text-nowrap btn-block' href='" . $data["data"]["hndl_img"] . "'>View Foto</a>" : "";
                          echo $view_hndl;
                          ?>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">&nbsp;</label>
                        <div class="col-lg-6 col-md-9 col-sm-12 pt-1">
                          <input type="file" class="form-control-file" id="hndl_img2" name="hndl_img2" accept=".png,.jpg,.jpeg">
                          <input type="hidden" name="hndl_imgx2" value="<?= $data["data"]["hndl_img2"] ?>">
                        </div>
                        <div class="col-lg-2 col-md-6 col-sm-12">
                          <?php
                          $view_hndl = (!empty($data["data"]["hndl_img2"])) ? "<a class='view_img btn btn-outline-primary text-nowrap btn-block' href='" . $data["data"]["hndl_img2"] . "'>View Foto</a>" : "";
                          echo $view_hndl;
                          ?>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">&nbsp;</label>
                        <div class="col-lg-6 col-md-9 col-sm-12 pt-1">
                          <input type="file" class="form-control-file" id="hndl_img3" name="hndl_img3" accept=".png,.jpg,.jpeg">
                          <input type="hidden" name="hndl_imgx3" value="<?= $data["data"]["hndl_img3"] ?>">
                        </div>
                        <div class="col-lg-2 col-md-6 col-sm-12">
                          <?php
                          $view_hndl = (!empty($data["data"]["hndl_img3"])) ? "<a class='view_img btn btn-outline-primary text-nowrap btn-block' href='" . $data["data"]["hndl_img3"] . "'>View Foto</a>" : "";
                          echo $view_hndl;
                          ?>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">&nbsp;</label>
                        <div class="col-lg-6 col-md-9 col-sm-12 pt-1">
                          <input type="file" class="form-control-file" id="hndl_img4" name="hndl_img4" accept=".png,.jpg,.jpeg">
                          <input type="hidden" name="hndl_imgx4" value="<?= $data["data"]["hndl_img4"] ?>">
                        </div>
                        <div class="col-lg-2 col-md-6 col-sm-12">
                          <?php
                          $view_hndl = (!empty($data["data"]["hndl_img4"])) ? "<a class='view_img btn btn-outline-primary text-nowrap btn-block' href='" . $data["data"]["hndl_img4"] . "'>View Foto</a>" : "";
                          echo $view_hndl;
                          ?>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">&nbsp;</label>
                        <div class="col-lg-6 col-md-9 col-sm-12 pt-1">
                          <input type="file" class="form-control-file" id="hndl_img5" name="hndl_img5" accept=".png,.jpg,.jpeg">
                          <input type="hidden" name="hndl_imgx5" value="<?= $data["data"]["hndl_img5"] ?>">
                        </div>
                        <div class="col-lg-2 col-md-6 col-sm-12">
                          <?php
                          $view_hndl = (!empty($data["data"]["hndl_img5"])) ? "<a class='view_img btn btn-outline-primary text-nowrap btn-block' href='" . $data["data"]["hndl_img5"] . "'>View Foto</a>" : "";
                          echo $view_hndl;
                          ?>
                        </div>
                      </div>
                      <hr>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Responsibility</label>
                        <div class="col-lg-10 col-md-9 col-sm-12 pt-2">
                          <?php
                          if (!empty($list_respn)) {
                            foreach ($list_respn as $grp) {
                              $checked = "";
                              if ($grp["type1"] == $data["data"]["respn"]) {
                                $checked = "checked";
                              }
                              echo '<div class="custom-control custom-radio custom-control-inline">';
                              echo '<input class="custom-control-input" type="radio" name="respn" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" ' . $checked . '>';
                              echo '<label class="custom-control-label" for="radio_' . $grp["type1"] . '">
                                        ' . $grp["name1"] . '
                                      </label>';
                              echo '</div>';
                            }
                          }
                          ?>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Korelasi Preventive</label>
                        <div class="col-lg-10 col-md-9 col-sm-12 pt-2">
                          <?php
                          if (!empty($list_kprev)) {
                            foreach ($list_kprev as $grp) {
                              $checked = "";
                              if ($grp["type1"] == $data["data"]["kprev"]) {
                                $checked = "checked";
                              }
                              echo '<div class="custom-control custom-radio custom-control-inline">';
                              echo '<input class="custom-control-input" type="radio" name="kprev" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" ' . $checked . '>';
                              echo '<label class="custom-control-label" for="radio_' . $grp["type1"] . '">
                                        ' . $grp["name1"] . '
                                      </label>';
                              echo '</div>';
                            }
                          }
                          ?>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Diterima Jam</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="text" name="dt_recv" id="dt_recv" class="form-control date_time"
                                 value="<?= (!empty($data["data"]["dt_recv"]) ? $data["data"]["dt_recv"] : $data["req"]["created_date"]); ?>">
                        </div>
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Wait Time (menit)</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="number" step="1" name="wait_tm" id="wait_tm" class="form-control"
                                 value="<?php echo $data["data"]["wait_tm"]; ?>" readonly>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Proses Repair Start</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="text" name="dt_rprs" id="dt_rprs" class="form-control date_time"
                                 value="<?php echo $data["data"]["dt_rprs"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Proses Repair Finish</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="text" name="dt_rprf" id="dt_rprf" class="form-control date_time"
                                 value="<?php echo $data["data"]["dt_rprf"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Line Stop (menit)</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="number" step="any" name="ln_stop" id="ln_stop" class="form-control"
                                 value="<?php echo $data["data"]["ln_stop"]; ?>">
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Tidak Line Stop (menit)</label>
                        <div class="col-lg-3 col-md-5 col-sm-12">
                          <input type="number" step="any" name="no_stop" id="no_stop" class="form-control"
                                 value="<?php echo $data["data"]["no_stop"]; ?>" readonly>
                        </div>
                      </div>

                      <hr>
                      <h6>Waktu Repair</h6>
                      <div class="table-responsive">
                        <table class="table table-striped table-bordered table-sm">
                          <thead>
                            <tr>
                              <th class="text-center">Activity</th>
                              <th class="text-center">Time</th>
                              <th class="text-center" colspan="2">Man Power</th>
                              <th class="text-center" colspan="2">Total Waktu Kerja</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class='align-middle'>Diagnosa</td>
                              <td><input value="<?= $data["data"]["wk1_tm"]; ?>" class="form-control form-control-sm" type="number" id="wk1_tm" name="wk1_tm" onChange="calculateWaktuKerja('1')">
                              </td>
                              <td class='align-middle text-center'>M</td>
                              <td><input value="<?= $data["data"]["wk1_mp"]; ?>" class="form-control form-control-sm" type="number" id="wk1_mp" name="wk1_mp" onChange="calculateWaktuKerja('1')">
                              </td>
                              <td class='align-middle text-center'>MP</td>
                              <td><input class="form-control form-control-sm" type="number" id="wk1_tot"></td>
                            </tr>
                            <tr>
                              <td class='align-middle'>Dissasembly</td>
                              <td><input value="<?= $data["data"]["wk2_tm"]; ?>" class="form-control form-control-sm" type="number" id="wk2_tm" name="wk2_tm" onChange="calculateWaktuKerja('2')">
                              </td>
                              <td class='align-middle text-center'>M</td>
                              <td><input value="<?= $data["data"]["wk2_mp"]; ?>" class="form-control form-control-sm" type="number" id="wk2_mp" name="wk2_mp" onChange="calculateWaktuKerja('2')">
                              </td>
                              <td class='align-middle text-center'>MP</td>
                              <td><input class="form-control form-control-sm" type="number" id="wk2_tot"></td>
                            </tr>
                            <tr>
                              <td class='align-middle'>Spare part</td>
                              <td><input value="<?= $data["data"]["wk3_tm"]; ?>" class="form-control form-control-sm" type="number" id="wk3_tm" name="wk3_tm" onChange="calculateWaktuKerja('3')">
                              </td>
                              <td class='align-middle text-center'>M</td>
                              <td><input value="<?= $data["data"]["wk3_mp"]; ?>" class="form-control form-control-sm" type="number" id="wk3_mp" name="wk3_mp" onChange="calculateWaktuKerja('3')">
                              </td>
                              <td class='align-middle text-center'>MP</td>
                              <td><input class="form-control form-control-sm" type="number" id="wk3_tot"></td>
                            </tr>
                            <tr>
                              <td class='align-middle'>Analysis</td>
                              <td><input value="<?= $data["data"]["wk4_tm"]; ?>" class="form-control form-control-sm" type="number" id="wk4_tm" name="wk4_tm" onChange="calculateWaktuKerja('4')">
                              </td>
                              <td class='align-middle text-center'>M</td>
                              <td><input value="<?= $data["data"]["wk4_mp"]; ?>" class="form-control form-control-sm" type="number" id="wk4_mp" name="wk4_mp" onChange="calculateWaktuKerja('4')">
                              </td>
                              <td class='align-middle text-center'>MP</td>
                              <td><input class="form-control form-control-sm" type="number" id="wk4_tot"></td>
                            </tr>
                            <tr>
                              <td class='align-middle'>Repair + Assy</td>
                              <td><input value="<?= $data["data"]["wk5_tm"]; ?>" class="form-control form-control-sm" type="number" id="wk5_tm" name="wk5_tm" onChange="calculateWaktuKerja('5')">
                              </td>
                              <td class='align-middle text-center'>M</td>
                              <td><input value="<?= $data["data"]["wk5_mp"]; ?>" class="form-control form-control-sm" type="number" id="wk5_mp" name="wk5_mp" onChange="calculateWaktuKerja('5')">
                              </td>
                              <td class='align-middle text-center'>MP</td>
                              <td><input class="form-control form-control-sm" type="number" id="wk5_tot"></td>
                            </tr>
                            <tr>
                              <td class='align-middle'>Trial</td>
                              <td><input value="<?= $data["data"]["wk6_tm"]; ?>" class="form-control form-control-sm" type="number" id="wk6_tm" name="wk6_tm" onChange="calculateWaktuKerja('6')">
                              </td>
                              <td class='align-middle text-center'>M</td>
                              <td><input value="<?= $data["data"]["wk6_mp"]; ?>" class="form-control form-control-sm" type="number" id="wk6_mp" name="wk6_mp" onChange="calculateWaktuKerja('6')">
                              </td>
                              <td class='align-middle text-center'>MP</td>
                              <td><input class="form-control form-control-sm" type="number" id="wk6_tot"></td>
                            </tr>
                            <tr>
                              <td class='align-middle'>Total</td>
                              <td><input class="form-control form-control-sm" type="number" id="tot_tm">
                              </td>
                              <td class='align-middle text-center'>M</td>
                              <td colspan='3'><input class="form-control form-control-sm" type="number" id="tot_all">
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                      <hr>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-3 col-md-3 col-sm-12 h6">Kind problem</label>
                        <div class="col-lg-9 col-md-9 col-sm-12">
                          <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="knprob1" name="knprob" value="Electric" class="custom-control-input" <?= ($data["data"]["knprob"] == "Electric") ? "Checked" : "" ?>>
                            <label class="custom-control-label" for="knprob1">Electric</label>
                          </div>
                          <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="knprob2" name="knprob" value="Mechanic" class="custom-control-input" <?= ($data["data"]["knprob"] == "Mechanic") ? "Checked" : "" ?>>
                            <label class="custom-control-label" for="knprob2">Mechanic</label>
                          </div>
                        </div>
                      </div>
                      <h6>Pencegahan terjadinya kembali abnormality</h6>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12 h6">Item request</label>
                        <div class="col-lg-9 col-md-9 col-sm-12">
                          <textarea name="prev_ir" class="form-control" rows="3" maxlength="1000"><?= $data["data"]["prev_ir"] ?></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12 h6">Content jawaban</label>
                        <div class="col-lg-9 col-md-9 col-sm-12">
                          <textarea name="prev_ac" class="form-control" rows="3" maxlength="1000"><?= $data["data"]["prev_ac"] ?></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12 h6">Tanggal pelaksanaan</label>
                        <div class="col-lg-9 col-md-9 col-sm-12">
                          <input type="text" name="prev_dt" class="form-control date-picker" value="<?= $data["data"]["prev_dt"] ?>">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12 h6">Approve By</label>
                        <div class="col-lg-9 col-md-9 col-sm-12">
                          <input type="text" name="prev_apr" class="form-control" maxlength="255" value="<?= $data["data"]["prev_apr"] ?>">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12 h6">Divisi</label>
                        <div class="col-lg-9 col-md-9 col-sm-12">
                          <input type="text" name="prev_div" class="form-control" maxlength="255" value="<?= $data["data"]["prev_div"] ?>">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12 h6">Section</label>
                        <div class="col-lg-9 col-md-9 col-sm-12">
                          <input type="text" name="prev_sec" class="form-control" maxlength="255" value="<?= $data["data"]["prev_sec"] ?>">
                        </div>
                      </div>
                      <hr>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-3 col-md-3 col-sm-12 h6">∆ Konfirmasi setelah proses
                          repair</label>
                        <div class="col-lg-9 col-md-9 col-sm-12">
                          <div class="custom-control custom-checkbox custom-control-inline pt-2">
                            <input type="checkbox" class="custom-control-input" id="cf_qas" name="cf_qas"
                                   <?= ($data["data"]["cf_qas"] == 'X') ? "checked" : ""; ?>>
                            <label class="custom-control-label" for="cf_qas">Quality Product</label>
                          </div>
                          <div class="custom-control custom-checkbox custom-control-inline pt-2">
                            <input type="checkbox" class="custom-control-input" id="cf_mac" name="cf_mac"
                                   <?= ($data["data"]["cf_mac"] == 'X') ? "checked" : ""; ?>>
                            <label class="custom-control-label" for="cf_mac">Trial auto machine</label>
                          </div>
                          <div class="custom-control custom-checkbox custom-control-inline pt-2">
                            <input type="checkbox" class="custom-control-input" id="cf_mqa" name="cf_mqa"
                                   <?= ($data["data"]["cf_mqa"] == 'X') ? "checked" : ""; ?>>
                            <label class="custom-control-label" for="cf_mqa">5S mesin equipment dan area</label>
                          </div>
                        </div>
                      </div>
                      <?php
                      $sign_prd = (!empty($data["data"]["cek_prd_ttd"])) ? "<a class='view_img btn btn-outline-primary text-nowrap btn-block' href='" . $data["data"]["cek_prd_ttd"] . "'>View Sign</a>" : "";
                      $sign_qas = (!empty($data["data"]["cek_qas_ttd"])) ? "<a class='view_img btn btn-outline-primary text-nowrap btn-block' href='" . $data["data"]["cek_qas_ttd"] . "'>View Sign</a>" : "";
                      $sign_mte = (!empty($data["data"]["cek_mte_ttd"])) ? "<a class='view_img btn btn-outline-primary text-nowrap btn-block' href='" . $data["data"]["cek_mte_ttd"] . "'>View Sign</a>" : "";
                      $img_prd = (!empty($data["data"]["cek_prd_img"])) ? "<a class='view_img btn btn-outline-primary text-nowrap btn-block' href='" . $data["data"]["cek_prd_img"] . "'>View Foto</a>" : "";
                      $img_qas = (!empty($data["data"]["cek_qas_img"])) ? "<a class='view_img btn btn-outline-primary text-nowrap btn-block' href='" . $data["data"]["cek_qas_img"] . "'>View Foto</a>" : "";
                      $img_mte = (!empty($data["data"]["cek_mte_img"])) ? "<a class='view_img btn btn-outline-primary text-nowrap btn-block' href='" . $data["data"]["cek_mte_img"] . "'>View Foto</a>" : "";
                      ?>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Checked Prod</label>
                        <div class="col-lg-6 col-md-9 col-sm-12">
                          <input type="text" maxlength="40" name="cek_prd" id="cek_prd" class="form-control"
                                 value="<?php echo $data["data"]["cek_prd"]; ?>" readonly>
                        </div>
                        <div class="col-lg-2 col-md-6 col-sm-12"><?= $sign_prd ?></div>
                        <div class="col-lg-2 col-md-6 col-sm-12"><?= $img_prd ?></div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Checked QA</label>
                        <div class="col-lg-6 col-md-9 col-sm-12">
                          <input type="text" maxlength="40" name="cek_qas" id="cek_qas" class="form-control"
                                 value="<?php echo $data["data"]["cek_qas"]; ?>" readonly>
                        </div>
                        <div class="col-lg-2 col-md-6 col-sm-12"><?= $sign_qas ?></div>
                        <div class="col-lg-2 col-md-6 col-sm-12"><?= $img_qas ?></div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Checked MTE</label>
                        <div class="col-lg-6 col-md-9 col-sm-12">
                          <input type="text" maxlength="40" name="cek_mte" id="cek_mte" class="form-control"
                                 value="<?php echo $data["data"]["cek_mte"]; ?>" readonly>
                        </div>
                        <div class="col-lg-2 col-md-6 col-sm-12"><?= $sign_mte ?></div>
                        <div class="col-lg-2 col-md-6 col-sm-12"><?= $img_mte ?></div>
                      </div>
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Dominant Cause</label>
                        <div class="col-lg-10 col-md-9 col-sm-12">
                          <?php
                          if (!empty($list_dcause)) {
                            foreach ($list_dcause as $row) {
                              $checked = "";
                              if ($row["type1"] == $data["data"]["dom_cause"]) {
                                $checked = "checked";
                              }
                              echo '<div class="custom-control custom-radio custom-control-inline">
                                      <input ' . $checked . ' type="radio" id="dom_cause_' . $row["type1"] . '" name="dom_cause" value="' . $row["type1"] . '" class="custom-control-input">
                                      <label class="custom-control-label" for="dom_cause_' . $row["type1"] . '">' . $row["name1"] . '</label>
                                    </div>';
                            }
                          }
                          ?>
                        </div>
                      </div>
                      <div class="row">
                        <div class="d-none d-md-block d-lg-block col-lg-2 col-md-3">&nbsp;</div>
                        <div class="col-lg-10 col-md-9 col-sm-12">
                          <button type="submit" name="save_btn" value="save" id="save_btn" class="btn btn-primary mr-2"><span
                              class="material-icons">save</span> Save</button>
                          <button type="button" id="sign_btn" class="btn btn-success mr-2"><span
                              class="material-icons">check</span> Sign</button>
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
    <div class="modal fade" id="modal01" tabindex="-1" data-backdrop="static" data-keyboard="false"
         aria-labelledby="modal01Label" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modal01Label">Repair Request</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group row">
              <label class="col-form-label col-lg-2 col-md-3 col-sm-12 text-nowrap">Kriteria Pekerjaan</label>
              <div class="col-lg-10 col-md-9 col-sm-12 pt-2">
                <?php
                if (!empty($list_type1)) {
                  foreach ($list_type1 as $grp) {
                    if ($grp["type1"] == $data["req"]["type1"]) {
                      echo '<div class="custom-control custom-radio custom-control-inline">';
                      echo '<input disabled class="custom-control-input" type="radio" name="type1" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" required checked>';
                      echo '<label class="custom-control-label" for="radio_' . $grp["type1"] . '">
                                        ' . $grp["name1"] . '
                                      </label>';
                      echo '</div>';
                    } else {
                      echo '<div class="custom-control custom-radio custom-control-inline">';
                      echo '<input disabled class="custom-control-input" type="radio" name="type1" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" required>';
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
              <label class="col-form-label col-lg-2 col-md-3 col-sm-12">Section</label>
              <div class="col-lg-10 col-md-9 col-sm-12 pt-2">
                <?php
                if (!empty($list_sctn1)) {
                  foreach ($list_sctn1 as $grp) {
                    if ($grp["type1"] == $data["req"]["sctn1"]) {
                      echo '<div class="custom-control custom-radio custom-control-inline">';
                      echo '<input disabled class="custom-control-input" type="radio" name="sctn1" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" required checked>';
                      echo '<label class="custom-control-label" for="radio_' . $grp["type1"] . '">
                                        ' . $grp["name1"] . '
                                      </label>';
                      echo '</div>';
                    } else {
                      echo '<div class="custom-control custom-radio custom-control-inline">';
                      echo '<input disabled class="custom-control-input" type="radio" name="sctn1" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" required>';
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
            <hr>
            <h6>Departement Request</h6>
            <div class="form-group row">
              <label class="col-form-label col-lg-3 col-md-5 col-sm-12">Departement Request</label>
              <div class="col-lg-3 col-md-5 col-sm-12">
                <select disabled name="dept1" class="form-control select2">
                  <?php
                  if (!empty($list_dept)) {
                    foreach ($list_dept as $grp) {
                      if ($grp["dept1"] == $data["req"]["dept1"]) {
                        echo "<option value='" . $grp["dept1"] . "' selected>" . $grp["name1"] . "</option>";
                      } else {
                        echo "<option value='" . $grp["dept1"] . "'>" . $grp["name1"] . "</option>";
                      }
                    }
                  }
                  ?>
                </select>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-form-label col-lg-3 col-md-5 col-sm-12">PIC Departement</label>
              <div class="col-lg-3 col-md-5 col-sm-12">
                <input disabled type="text" name="emp_dept" class="form-control"
                       value="<?php echo $data["req"]["emp_dept"]; ?>">
              </div>
            </div>
            <hr>
            <div class="form-group row">
              <label class="col-form-label col-lg-3 col-md-5 col-sm-12 text-nowrap">Waktu Terjadinya Kerusakan</label>
              <div class="col-lg-3 col-md-5 col-sm-12">
                <input disabled type="text" name="prob_dt" class="form-control date_time"
                       value="<?php echo $data["req"]["prob_dtx"]; ?>">
              </div>
            </div>

            <div class="form-group row">
              <label class="col-form-label col-lg-3 col-md-5 col-sm-12 text-nowrap">Waktu Request Repair</label>
              <div class="col-lg-3 col-md-5 col-sm-12">
                <input disabled type="text" name="req_dt" class="form-control date_time"
                       value="<?php echo $data["req"]["req_dtx"]; ?>">
              </div>
            </div>

            <div class="form-group row">
              <label class="col-form-label col-lg-3 col-md-5 col-sm-12">Content Request</label>
              <div class="col-lg-7 col-md-7 col-sm-12">
                <textarea disabled class="form-control"
                          name="req_content"><?php echo $data["req"]["req_content"]; ?></textarea>
              </div>
            </div>

            <div class="form-group row">
              <label class="col-form-label col-lg-3 col-md-5 col-sm-12 text-nowrap">Waktu Pelaksanaan</label>
              <div class="col-lg-9 col-md-7 col-sm-12 pt-2">
                <?php
                if (!empty($list_time1)) {
                  foreach ($list_time1 as $grp) {
                    if ($grp["type1"] == $data["req"]["time1"]) {
                      echo '<div class="custom-control custom-radio custom-control-inline">';
                      echo '<input disabled class="custom-control-input" type="radio" name="time1" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" required checked>';
                      echo '<label class="custom-control-label" for="radio_' . $grp["type1"] . '">
                                        ' . $grp["name1"] . '
                                      </label>';
                      echo '</div>';
                    } else {
                      echo '<div class="custom-control custom-radio custom-control-inline">';
                      echo '<input disabled class="custom-control-input" type="radio" name="time1" id="radio_' . $grp["type1"] . '" value="' . $grp["type1"] . '" required>';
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
              <label class="col-form-label col-lg-3 col-md-5 col-sm-12 text-nowrap">Tanggal Kejadian</label>
              <div class="col-lg-3 col-md-5 col-sm-12">
                <input disabled type="text" name="date1" class="form-control date_time"
                       value="<?php echo $data["req"]["date1"]; ?>">
              </div>
            </div>

            <div class="form-group row">
              <label class="col-form-label col-lg-3 col-md-5 col-sm-12 text-nowrap">Line Code</label>
              <div class="col-lg-3 col-md-5 col-sm-12">
                <input disabled type="text" name="line_code" id="line_code" class="form-control"
                       value="<?php echo $data["req"]["line_code"]; ?>">
              </div>
            </div>

            <div class="form-group row">
              <label for="mach_id" class="col-form-label col-lg-3 col-md-5 col-sm-12 text-nowrap">Mesin</label>
              <div class="col-lg-6 col-md-7 col-sm-12">
                <select disabled name="mach_id" id="mach_id" class="form-control">
                  <option value="" selected disabled>Select Mesin</option>
                  <?php
                  if (!empty($list_mach)) {
                    foreach ($list_mach as $row) {
                      if ($row["mach_id"] == $data["req"]["mach_id"]) {
                        echo '<option value=' . $row["mach_id"] . ' selected>' . $row["line_name"] . ' - ' . $row["mach_id"] . " - " . $row["name1"] . '</option>';
                      } else {
                        echo '<option value=' . $row["mach_id"] . '>' . $row["line_name"] . ' - ' . $row["mach_id"] . " - " . $row["name1"] . '</option>';
                      }
                      ?>
                      <?php
                    }
                  }
                  ?>
                </select>
              </div>
            </div>

            <div class="form-group row">
              <label class="col-form-label col-lg-3 col-md-5 col-sm-12 text-nowrap">Nama Mesin</label>
              <div class="col-lg-6 col-md-7 col-sm-12">
                <input disabled type="text" name="mach_name" id="mach_name" class="form-control"
                       value="<?php echo $data["req"]["mach_name"]; ?>">
              </div>
            </div>

            <div class="form-group row">
              <label class="col-form-label col-lg-3 col-md-5 col-sm-12 text-nowrap">Maker</label>
              <div class="col-lg-3 col-md-5 col-sm-12">
                <input disabled type="text" name="mach_vndr" id="mach_vndr" class="form-control"
                       value="<?php echo $data["req"]["mach_vndr"]; ?>">
              </div>
            </div>

            <div class="form-group row">
              <label class="col-form-label col-lg-3 col-md-5 col-sm-12 text-nowrap">Produksi</label>
              <div class="col-lg-3 col-md-5 col-sm-12">
                <input disabled type="text" name="prod_tx" class="form-control"
                       value="<?php echo $data["req"]["prod_tx"]; ?>">
              </div>
            </div>

            <div class="form-group row">
              <label class="col-form-label col-lg-3 col-md-5 col-sm-12 text-nowrap">Tipe Mold/Model</label>
              <div class="col-lg-3 col-md-5 col-sm-12">
                <input disabled type="text" name="mold_tx" class="form-control"
                       value="<?php echo $data["req"]["mold_tx"]; ?>">
              </div>
            </div>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="modal_spart" tabindex="-1" data-backdrop="static" data-keyboard="false"
         aria-labelledby="modal_spartLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modal_spartLabel">Add Spare Part</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group row">
              <label class="col-form-label col-lg-3 col-md-5 col-sm-12">Spare Part</label>
              <div class="col-lg-9 col-md-7 col-sm-12">
                <select id="mspart" class="form-control select2_spart">
                  <?php
                  if (!empty($list_mspart)) {
                    foreach ($list_mspart as $grp) {
                      echo "<option value='" . $grp["part_id"] . "'>" . $grp["type1"] . " | " . $grp["name1"] . "</option>";
                    }
                  }
                  ?>
                </select>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-form-label col-lg-3 col-md-5 col-sm-12">Baru/Bekas</label>
              <div class="col-lg-9 col-md-7 col-sm-12">
                <div class="form-check form-check-inline pt-2">
                  <input class="form-check-input" type="radio" name="new_old" id="inlineRadio1" value="new">
                  <label class="form-check-label" for="inlineRadio1">Baru</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="new_old" id="inlineRadio2" value="old">
                  <label class="form-check-label" for="inlineRadio2">Bekas</label>
                </div>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-form-label col-lg-3 col-md-5 col-sm-12">Qty</label>
              <div class="col-lg-9 col-md-7 col-sm-12">
                <input class="form-control" type="number" id="qty" step="any">
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-primary" onclick="addSparePart()" id="btn-add-spart">Add</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="modal_cek" tabindex="-1" data-backdrop="static" data-keyboard="false"
         aria-labelledby="modal_spartLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <form id="form_cek" method="post" action="?action=<?= $action ?>&cek_ttd=true" enctype="multipart/form-data">
            <input type="hidden" class="enabled" name="id" id="id" value="<?= $id ?>">
            <input type="hidden" class="enabled" name="save_ttd" id="save_ttd" value="true">
            <input type="hidden" class="enabled" id="sig-dataUrl" name="cek_ttd">
            <div class="modal-header">
              <h5 class="modal-title" id="modal_spartLabel">Please Check Before Sign</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label for="cek_name">Nama</label>
                <input class="form-control" type="text" id="cek_name" name="cek_name" required="required">
              </div>
              <div class="form-group">
                <label for="sig-canvas">Sign Here</label><br>
                <canvas id="sig-canvas" >
                  Browser Not Supported
                </canvas>
              </div>
              <div class="form-group">
                <label for="cek_img">Foto</label>
                <input type="file" class="form-control-file enabled" id="cek_img" name="cek_img" accept=".png,.jpg,.jpeg">
              </div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary enabled spnr" data-dismiss="modal">Close</button>
              <button type="button" class="btn btn-secondary enabled spnr" onclick="clearCanvas()">Clear</button>
              <button type="button" class="btn btn-primary enabled spnr" onclick="submitTTD()">Submit</button>
            </div>
          </form>
        </div>
      </div>
      <canvas id='blank' style='display:none'></canvas>
    </div>
    <input type="hidden" id="editable" value="<?= $editable ?>">
    <?php include 'common/t_js.php'; ?>
    <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
    <script src="vendors/flatpickr/plugins/confirmDate/confirmDate.js"></script>
    <script src="vendors/ega/js/esign.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
    <script type="text/javascript">
                var table_spart = $("#data-table-x").DataTable({
                  stateSave: true,
                  ordering: false,
                  searching: false,
                  paging: false,
                  dom: "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-2'l><'col-sm-12 col-md-4'f>>" +
                          "<'row'<'col-sm-12'tr>>" +
                          "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                  buttons: [
                    {
                      className: 'btn btn-info btn-sm',
                      text: '<i class="material-icons">add</i> Add Spare Part',
                      action: function () {
                        $('#modal_spart').modal("show");
                      }
                    }
                  ]
                });

                $(document).ready(function () {
                  if ($("#editable").val() == true) {

                  } else {
                    $(".btn").attr("disabled", "disabled");
                    $(".fab-action").attr("disabled", "disabled");
                    $("input, textarea").attr("disabled", "disabled");
                    $("#sign_btn, #cek_name, #sig-canvas, .enabled").removeAttr("disabled");
                  }
                  $(".date_time").flatpickr({
                    allowInput: true,
                    enableTime: true,
                    time_24hr: true,
                    altInput: true,
                    defaultHour: 6,
                    altFormat: "d-m-Y | H:i",
                    dateFormat: "Y-m-d H:i",
                    plugins: [new confirmDatePlugin({
                        confirmIcon: "<i class='material-icons'>check</i>", // your icon's html, if you wish to override
                        confirmText: "",
                        showAlways: true,
                        theme: "light" // or "dark"
                      })]
                  });

                  $(".date-picker").flatpickr({
                    allowInput: false,
                    altInput: true,
                    defaultHour: 6,
                    altFormat: "d-m-Y",
                    dateFormat: "Y-m-d",
                    plugins: [new confirmDatePlugin({
                        confirmIcon: "<i class='material-icons'>check</i>", // your icon's html, if you wish to override
                        confirmText: "",
                        showAlways: true,
                        theme: "light" // or "dark"
                      })]
                  });

                  $(".select2_spart").select2({
                    dropdownParent: $('#modal_spart'),
                    theme: 'bootstrap4',
                    width: '100%'
                  });

                  // jQuery.fn.rotate = function (degrees) {
                  //   $(this).css({ 'transform': 'rotate(' + degrees + 'deg)' });
                  // };
                  // $('.label_rclas').rotate("-90");
                  for (var i = 1; i <= 6; i++) {
                    calculateWaktuKerja(i);
                  }

                  if ($('.view_img').length > 0) {
                    $('.view_img').EZView();
                  }

                });

                $("#my_form").submit(function () {
                  $(".btn").attr("disabled", "disabled");
                  $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
                  $(".fab-action").attr("disabled", "disabled");
                  $(".fab-action").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                });

                function addSparePart() {
                  var part_id = $("#mspart").val();
                  var old_new = $('input[name="new_old"]:checked').val();
                  var qty = $("#qty").val();
                  if ($("#part_id_" + part_id).val()) {
                    alert("Part " + part_id + " sudah pernah ada");
                    return false;
                  }
                  if (part_id && old_new && qty) {
                    var baru = "";
                    if (old_new == "new") {
                      baru = "<input class='form-control-plaintext text-center' type='text' name='new[" + part_id + "]' value='X' readonly>";
                    } else {
                      baru = "<input class='form-control-plaintext text-center' type='text' name='new[" + part_id + "]' value='' readonly>";
                    }
                    var old = "";
                    if (old_new == "old") {
                      old = "<input class='form-control-plaintext text-center' type='text' name='old[" + part_id + "]' value='X' readonly>";
                    } else {
                      old = "<input class='form-control-plaintext text-center' type='text' name='old[" + part_id + "]' value='' readonly>";
                    }
                    var name1 = "";
                    var vendor = "";
                    var uom = "";
                    var type1 = "";
                    var price = 0;
                    var del = "<i class='material-icons text-danger icon-delete'>delete</i>";
                    $("#btn-add-spart").attr("disabled", "disabled");
                    $("#btn-add-spart").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
                    $.getJSON("?action=api_get_mspart", {part_id: part_id}, function (data, textStatus, jqXHR) {
                      if (data.name1) {
                        name1 = data.name1;
                      }
                      if (data.vendor) {
                        vendor = data.vendor;
                      }
                      if (data.type1) {
                        type1 = data.type1;
                      }
                      if (data.meins) {
                        uom = data.meins;
                      }
                      if (data.price) {
                        price = data.price;
                      }
                      table_spart.row
                              .add([
                                '<input class="form-control-plaintext" type="text" readonly id="part_id_' + part_id + '" name="part_id[]" value="' + part_id + '">',
                                '<input class="form-control-plaintext" type="text" readonly id="name1_' + part_id + '" name="name1[' + part_id + ']" value="' + name1 + '">',
                                '<p class="mb-0 pt-2">' + vendor + '</p>',
                                '<p class="mb-0 pt-2">' + type1 + '</p>',
                                baru, old,
                                '<input class="form-control-plaintext text-right" type="number" name="part_qty[' + part_id + ']" value="' + qty + '">',
                                '<p class="mb-0 pt-2 text-center">' + uom + '</p>',
                                '<input readonly class="form-control-plaintext text-right" type="number" name="part_price[' + part_id + ']" value="' + price + '">',
                                '<p class="mb-0 pt-2 text-center">' + del + '</p>'
                              ]).draw(true);
                      $('#modal_spart').modal('hide');
                      $("#btn-add-spart").removeAttr("disabled");
                      $("#btn-add-spart").html("Add");
                    }).fail(function () {
                      $("#btn-add-spart").removeAttr("disabled");
                      $("#btn-add-spart").html("Add");
                      alert("Request Error!");
                    });

                  } else {
                    alert("Semua field harus diisi!");
                  }
                }

                $('#data-table-x tbody').on('click', 'i.icon-delete', function () {
                  table_spart
                          .row($(this).parents('tr'))
                          .remove()
                          .draw();
                });

                function calculateWaktuKerja(col_no) {
                  var time = parseFloat($("#wk" + col_no + "_tm").val());
                  var mp = parseFloat($("#wk" + col_no + "_mp").val());
                  var total = time * mp;
                  $("#wk" + col_no + "_tot").val(total);
                  calculateWaktuKerjaTotal();
                }

                function calculateWaktuKerjaTotal() {
                  var total_time = 0;
                  var grand_total = 0;
                  for (var i = 1; i <= 6; i++) {
                    if ($("#wk" + i + "_tm").val()) {
                      total_time += parseFloat($("#wk" + i + "_tm").val());
                    }
                    if ($("#wk" + i + "_tot").val()) {
                      grand_total += parseFloat($("#wk" + i + "_tot").val());
                    }
                  }
                  $("#tot_tm").val(total_time);
                  $("#tot_all").val(grand_total);
                }

                $("#dt_rprs").change(function () {
                  calculateWaitTime();
                  calculateNoLineStop();
                });

                $("#dt_rprf").change(function () {
                  calculateNoLineStop();
                });

                $("#ln_stop").change(function () {
                  calculateNoLineStop();
                });

                function calculateNoLineStop() {
                  if ($("#dt_rprs").val() && $("#dt_rprf").val()) {
                    var dt_rprs = new Date($("#dt_rprs").val()).getTime();
                    var dt_rprf = new Date($("#dt_rprf").val()).getTime();
                    var tidak_linestop = (dt_rprf - dt_rprs) / 60000;
                    if ($("#ln_stop").val()) {
                      var ln_stop = $("#ln_stop").val();
                      tidak_linestop -= ln_stop;
                    }
                    $("#no_stop").val(tidak_linestop);
                  }
                }

                function calculateWaitTime() {
                  if ($("#dt_recv").val() && $("#dt_rprs").val()) {
                    var dt_recv = new Date($("#dt_recv").val()).getTime();
                    var dt_rprs = new Date($("#dt_rprs").val()).getTime();
                    $("#wait_tm").val((dt_rprs - dt_recv) / 60000);
                  }
                }



                var canvas = document.getElementById("sig-canvas");
                var sigText = document.getElementById("sig-dataUrl");

                $("#sign_btn").click(openModalCek);

                function openModalCek() {
                  $('#modal_cek').modal("show");
                }

                function submitTTD() {
                  processCanvas();
                  console.log(document.getElementById('blank').toDataURL());
                  if (canvas.toDataURL() == document.getElementById('blank').toDataURL()) {
                    alert("Sign Required");
                    canvas.focus();
                  } else {
                    $("#form_cek").submit();
                  }
                }

                function processCanvas() {
                  var dataUrl = canvas.toDataURL();
                  sigText.value = dataUrl;
                }

                function clearCanvas() {
                  canvas.width = canvas.width;
                  sigText.value = "";
                }

                $("#form_cek").on("submit", function () {
                  $(".spnr").attr("disabled", "disabled");
                  $(".spnr").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
                });
    </script>
  </body>

</html>