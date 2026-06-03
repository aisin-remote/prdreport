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
          <ol class="breadcrumb mb-0 mt-2">
            <li class="breadcrumb-item">
              <?php echo $template["group"]; ?>
            </li>
            <li class="breadcrumb-item active">
              <?php echo $template["menu"]; ?>
            </li>
            <li class="breadcrumb-item active">
              <?php echo $template["submenu"]; ?>
            </li>
            <li class="breadcrumb-item active">Edit</li>
            <li class="breadcrumb-item active">Detail</li>
            <li class="breadcrumb-item active"><a
                href="?action=<?php echo $action; ?>&line=<?php echo $data_item_dtl["line_id"]; ?>&date=<?php echo $data_item_dtl["xdate"]; ?>&shift=<?php echo $data_item_dtl["shift"]; ?>">back
                <i class="material-icons">arrow_back</i></a></li>
          </ol>
          <?php
          if (isset($_GET["error"])) {
            echo '<div class="mt-1 mb-0 alert alert-danger alert-dismissible fade show" role="alert">
                      Error : ' . $_GET["error"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
          }
          ?>

          <?php
          if (isset($_GET["success"])) {
            echo '<div class="mt-1 mb-0 alert alert-success alert-dismissible fade show" role="alert">
                      Success : ' . $_GET["success"] . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
          }
          ?>
          <div class="row mt-1">
            <div class="col-12">
              <div class="card">
                <div class="card-header" style="background-color: #E4E4E4;">
                  <h6 class="mb-0">Header Information</h6>
                </div>
                <div class="card-body" style="background-color: #F5F5F5;">
                  <div class="row">
                    <div class="col-md-3 col-sm-12">
                      <div class="row">
                        <div class="col-4">Line</div>
                        <div class="col-8">:
                          <?php echo $data_item_dtl["line_name"]; ?>
                        </div>
                        <div class="col-4">Date</div>
                        <div class="col-8">:
                          <?php echo $data_item_dtl["prod_date"]; ?>
                        </div>
                        <div class="col-4">Shift</div>
                        <div class="col-8">:
                          <?php echo $data_item_dtl["shift_name"]; ?>
                        </div>
                        <div class="col-4">Hour</div>
                        <div class="col-8">:
                          <?php echo $data_item_dtl["time_start"] . " - " . $data_item_dtl["time_end"]; ?>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-12">
                      <div class="row">
                        <div class="col-4">Leader</div>
                        <div class="col-8">:
                          <?php echo $data_item_dtl["ld_name"]; ?>
                        </div>
                        <div class="col-4">JP</div>
                        <div class="col-8" :>:
                          <?php echo $data_item_dtl["jp_name"]; ?>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-12">
                      <div class="row">
                        <div class="col-4 text-nowrap">Operator 1</div>
                        <div class="col-8">:
                          <?= (!empty($data_item_dtl["op1_name"])) ? $data_item_dtl["op1_name"] : " -" ?>
                        </div>
                        <div class="col-4 text-nowrap">Operator 2</div>
                        <div class="col-8">:
                          <?= (!empty($data_item_dtl["op2_name"])) ? $data_item_dtl["op2_name"] : " -" ?>
                        </div>
                        <div class="col-4 text-nowrap">Operator 3</div>
                        <div class="col-8">:
                          <?= (!empty($data_item_dtl["op3_name"])) ? $data_item_dtl["op3_name"] : " -" ?>
                        </div>
                        <div class="col-4 text-nowrap">Operator 4</div>
                        <div class="col-8">:
                          <?= (!empty($data_item_dtl["op4_name"])) ? $data_item_dtl["op4_name"] : " -" ?>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-12">
                      <div class="row">
                        <div class="col-4">Operator 5</div>
                        <div class="col-8">:
                          <?= (!empty($data_item_dtl["op5_name"])) ? $data_item_dtl["op5_name"] : " -" ?>
                        </div>
                        <div class="col-4">Operator 6</div>
                        <div class="col-8">:
                          <?= (!empty($data_item_dtl["op6_name"])) ? $data_item_dtl["op6_name"] : " -" ?>
                        </div>
                        <div class="col-4">Operator 7</div>
                        <div class="col-8">:
                          <?= (!empty($data_item_dtl["op7_name"])) ? $data_item_dtl["op7_name"] : " -" ?>
                        </div>
                        <div class="col-4">Operator 8</div>
                        <div class="col-8">:
                          <?= (!empty($data_item_dtl["op8_name"])) ? $data_item_dtl["op8_name"] : " -" ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <form id="myForm" class="w-100" method="post"
              action="?action=<?php echo $action; ?>&line=<?php echo $data_item_dtl["line_id"]; ?>&date=<?php echo $data_item_dtl["xdate"]; ?>&shift=<?php echo $data_item_dtl["shift"]; ?>&prd_seq=<?php echo $data_item_dtl["prd_seq"]; ?>">
              <div class="col-12 mt-1">
                <div class="card">
                  <div class="card-header" style="background-color: #E4E4E4;">
                    <h6 class="mb-0">Hour
                      <?php echo $data_item_dtl["time_start"] . " - " . $data_item_dtl["time_end"]; ?>
                    </h6>
                  </div>
                  <div class="card-body" style="background-color: #F5F5F5;">

                    <!-- Required input parameter -->
                    <input type="hidden" name="line_id" id="line_id" value="<?php echo $data_item_dtl["line_id"]; ?>">
                    <input type="hidden" name="prd_dt" id="prd_dt" value="<?php echo $data_item_dtl["prd_dt"]; ?>">
                    <input type="hidden" name="shift" id="shift" value="<?php echo $data_item_dtl["shift"]; ?>">
                    <input type="hidden" name="prd_seq" id="prd_seq" value="<?php echo $data_item_dtl["prd_seq"]; ?>">
                    <input type="hidden" name="dies1" id="dies1" value="<?php echo $data_item_dtl["dies1"]; ?>">

                    <div class="row">
                      <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-form-label">Model</div>
                      <div class="col-xl-4 col-lg-4 col-md-5 col-sm-6">
                        <select name="dies_id" id="dies_id" class="form-control select2" data-live-search="true">
                          <?php
                          foreach ($dies_list as $row) {
                          ?>
                            <option value="<?php echo $row["dies_id"]; ?>" <?php
                                                                            if ($row["dies_id"] == $data_item_dtl["dies_id"]) {
                                                                              echo "selected";
                                                                            }
                                                                            ?>><?php echo $row["group_id"] . " - " . $row["model_id"] . " - " . $row["dies_no"]; ?>
                            </option>
                          <?php
                          }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="row mt-1">
                      <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-form-label">Cycle Time</div>
                      <div class="col-xl-2 col-lg-3 col-md-5 col-sm-6">
                        <input class="form-control form-control-sm" type="number" name="cctime" id="cctime"
                          value="<?php echo $data_item_dtl["cctime"]; ?>" />
                      </div>
                    </div>
                    <div class="row mt-1">
                      <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-form-label">Planning Qty</div>
                      <div class="col-xl-2 col-lg-3 col-md-5 col-sm-6">
                        <input class="form-control form-control-sm" type="number" name="pln_qty" id="pln_qty"
                          value="<?php echo $data_item_dtl["pln_qty"]; ?>" readonly />
                      </div>
                    </div>
                    <div class="row mt-1">
                      <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-form-label">Scan Qty OK</div>
                      <div class="col-xl-2 col-lg-3 col-md-5 col-sm-6">
                        <input class="form-control form-control-sm" type="number" id="scn_qty_ok" name="scn_qty_ok"
                          value="<?php echo $data_item_dtl["scn_qty_ok"]; ?>" readonly />
                      </div>
                    </div>
                    <div class="row mt-1">
                      <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-form-label">Scan Qty NG</div>
                      <div class="col-xl-2 col-lg-3 col-md-5 col-sm-6">
                        <input class="form-control form-control-sm" type="number" id="scn_qty_ng" name="scn_qty_ng"
                          value="<?php echo $data_item_dtl["scn_qty_ng"]; ?>" readonly />
                      </div>
                    </div>
                    <div class="row mt-1">
                      <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-form-label">Production Qty</div>
                      <div class="col-xl-2 col-lg-3 col-md-5 col-sm-6">
                        <input class="form-control form-control-sm" type="number" name="prd_qty" id="prd_qty"
                          value="<?php echo $data_item_dtl["prd_qty"]; ?>" />
                      </div>
                    </div>
                    <div class="row mt-1">
                      <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-form-label">WIP</div>
                      <div class="col-xl-2 col-lg-3 col-md-5 col-sm-6">
                        <input class="form-control form-control-sm" type="number" name="wip" id="wip"
                          value="<?php echo $data_item_dtl["wip"]; ?>" />
                      </div>
                    </div>
                    <div class="row mt-1">
                      <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-form-label">Production Time</div>
                      <div class="col-xl-2 col-lg-3 col-md-5 col-sm-6">
                        <input class="form-control form-control-sm" type="number" name="prd_time" id="prd_time"
                          value="<?php echo $data_item_dtl["prd_time"]; ?>" readonly />
                      </div>
                      <div class="col-xl-2 col-lg-3 col-md-9 col-sm-12">
                        <input type="hidden" name="save" value="true">
                        <button type="submit" name="btn_save" id="btn_save" value="save"
                          class="btn btn-pale-green btn-block mt-sm-2 mt-xs-2 mt-md-0"><i
                            class="material-icons">save</i> Save</button>
                      </div>
                    </div>

                  </div>
                </div>
              </div>
              <div class="col-12 mt-1">
                <div class="card">
                  <div class="card-header" style="background-color: #E4E4E4;">
                    <h6 class="mb-0">Detailing</h6>
                  </div>
                  <div class="card-body" style="background-color: #F5F5F5;">
                    <div class="row">
                      <div class="col-12 mb-2">
                        <textarea name="detail_text" rows="3"
                          class="form-control"><?php echo $data_item_dtl["detail_text"]; ?></textarea>
                      </div>
                      <div class="col-xl-2 col-lg-3 col-md-6 col-sm-12">
                        <label class="col-form-label">DC Quality Check Part</label>
                      </div>
                      <div class="col-xl-2 col-lg-3 col-md-6 col-sm-12">
                        <input type="number" name="dcqcp" class="form-control"
                          value="<?php echo $data_item_dtl["dcqcp"]; ?>">
                      </div>
                      <div class="col-xl-2 col-lg-3 col-md-6 col-sm-12">
                        <label class="col-form-label">QA Quality Check Part</label>
                      </div>
                      <div class="col-xl-2 col-lg-3 col-md-6 col-sm-12">
                        <input type="number" name="qaqcp" class="form-control"
                          value="<?php echo $data_item_dtl["qaqcp"]; ?>">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
            <div class="col-12 mt-1">
              <button type="button" id="add_content_stop_btn" class="btn btn-magenta" onclick="openModal01()">Add
                Content Stop</button>
            </div>
            <div class="col-12 mt-1">
              <div class="table-responsive">
                <table class="table table-striped table-sm">
                  <thead>
                    <tr class="table-secondary">
                      <th>Start Time</th>
                      <th>End Time</th>
                      <th class='text-center'>Stop Time(m)</th>
                      <th class='text-center'>Mesin</th>
                      <th class='text-center'>Remarks Mesin</th>
                      <th>Kategori</th>
                      <th>Konten Stop</th>
                      <th>Konten Penanganan (Action)</th>
                      <th>Remarks</th>
                      <th style="width: 20%;">Eksekutor</th>
                      <th class='text-center'>Action</th>
                    </tr>
                  </thead>
                  <tbody id="data_stop">
                    <?php
                    if (!empty($data_stop)) {
                      foreach ($data_stop as $row) {
                        $button_del = "";
                        //if ($row["stop_type"] == "U") {
                        $button_edit = "<button type='button' class='btn btn-xs btn-outline-primary mr-1' onclick='openModalEditStop(\"" . $row["line_id"] . "\",\"" . $row["prd_dt"] . "\",\"" . $row["shift"] . "\",\"" . $row["prd_seq"] . "\",\"" . $row["stop_seq"] . "\")'><i class='material-icons'>edit</i></button>";
                        $button_del = "<button type='button' class='btn btn-xs btn-outline-dark' onclick='delStop(\"" . $row["line_id"] . "\",\"" . $row["prd_dt"] . "\",\"" . $row["shift"] . "\",\"" . $row["prd_seq"] . "\",\"" . $row["stop_seq"] . "\")'><i class='material-icons'>delete</i></button>";
                        //}
                        echo "<tr>"
                          . "<td class='text-center text-nowrap'>" . $row["start_time"] . "</td>"
                          . "<td class='text-center text-nowrap'>" . $row["end_time"] . "</td>"
                          . "<td class='text-center'>" . $row["stop_time"] . "</td>"
                          . "<td class='text-center text-nowrap'>";
                        foreach ($mach_stop as $mesin) {
                          if ($mesin["stop_seq"] == $row["stop_seq"] && $mesin["prd_seq"] == $row["prd_seq"]) {
                            echo $mesin["mach_id"] . ", ";
                          }
                        }
                        echo "</td>"
                          . "<td class='text-nowrap'>" . $row["remarks_m"] . "</td>"
                          . "<td class='text-center text-nowrap'>" . $row["cat_stop_id"] . "</td>"
                          . "<td class='text-center text-nowrap'>" . $row["stop_name"] . "</td>"
                          . "<td class='text-center text-nowrap'>" . $row["action_name"] . "</td>"
                          . "<td class='text-nowrap'>" . $row["remarks"] . "</td>"
                          . "<td class='text-center text-nowrap'>";
                        foreach ($exe_stop as $exe) {
                          if ($exe["stop_seq"] == $row["stop_seq"] && $exe["prd_seq"] == $row["prd_seq"]) {
                            echo $exe["name1"] . ", ";
                          }
                        }
                        echo "</td>"
                          . "<td class='text-center'>$button_edit $button_del</td>"
                          . "</tr>";
                      }
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="col-12 mt-1">
              <button type="button" id="add_ng" class="btn btn-magenta" onclick="openModal02()">Add NG &
                Visualization</button>
            </div>
            <div class="col-12 mt-1">
              <div class="table-responsive">
                <table class="table table-striped table-sm">
                  <thead>
                    <tr class="table-secondary">
                      <th>No</th>
                      <th>NG Type</th>
                      <th class='text-center'>NG Position</th>
                      <th class='text-center'>Quantity</th>
                      <th class='text-center'>Remarks</th>
                      <th class='text-center'>Part No.</th>
                      <th class='text-center'>Lot No.</th>
                      <th>Created By</th>
                      <th class='text-center'>Action</th>
                    </tr>
                  </thead>
                  <tbody id="data_ng">
                    <?php
                    if (!empty($data_ng)) {
                      foreach ($data_ng as $row) {
                        // Tombol Edit
                        $button_edit = "<button type='button' class='btn btn-xs btn-outline-primary mr-1' onclick='openModalEditNg(\"" . $row["line_id"] . "\",\"" . $row["prd_dt"] . "\",\"" . $row["shift"] . "\",\"" . $row["prd_seq"] . "\",\"" . $row["ng_seq"] . "\")'><i class='material-icons'>edit</i></button>";
                        
                        // Tombol Delete
                        $button_del = "<button type='button' class='btn btn-xs btn-outline-dark' onclick='delNG(\"" . $row["line_id"] . "\",\"" . $row["prd_dt"] . "\",\"" . $row["shift"] . "\",\"" . $row["prd_seq"] . "\",\"" . $row["ng_seq"] . "\")'><i class='material-icons'>delete</i></button>";
                        
                        echo "<tr>"
                          . "<td>" . $row["ng_seq"] . "</td>"
                          . "<td>" . $row["ng_type"] . "</td>"
                          . "<td class='text-center'>" . $row["ng_pos_no"] . ". " . $row["desc1"] . "</td>"
                          . "<td class='text-center'>" . $row["ng_qty"] . "</td>"
                          . "<td>" . $row["remarks"] . "</td>"
                          . "<td>" . $row["partno"] . "</td>"
                          . "<td>" . $row["lotno"] . "</td>"
                          . "<td>" . $row["crt_by_name"] . "</td>"
                          . "<td class='text-center'>$button_edit $button_del</td>"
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
      </main>

      <!-- Modal -->
      <div class="modal fade" id="mymodal01" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="mymodal01Label" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="mymodal01Label">Add Content</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group row">
                <label for="stop_id" class="col-sm-3 col-form-label">Konten Stop</label>
                <div class="col-sm-9">
                  <select id="stop_id" class="form-control modalSelect01" data-live-search="true"
                    onChange="getStopTime()">
                    <option value="">Select Stop</option>
                    <?php
                    if (!empty($list_stop)) {
                      foreach ($list_stop as $row) {
                    ?>
                        <option value="<?php echo $row["srna_id"]; ?>">
                          <?php echo $row["type2_text"] . " - " . $row["type4"] . " - " . $row["name1"]; ?>
                        </option>
                    <?php
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <label for="cat_stop" class="col-sm-3 col-form-label">Kategori Stop</label>
                <div class="col-sm-9">
                  <input type="text" id="cat_stop" value="" class="form-control" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label for="mesin_id" class="col-sm-3 col-form-label">Mesin</label>
                <div class="col-sm-9">
                  <select id="mesin_id" name="mesin_id[]" class="form-control modalSelect01" multiple=""
                    data-live-search="true">
                    <option value="">Select Mesin</option>
                    <?php
                    if (!empty($mach_list)) {
                      foreach ($mach_list as $row) {
                    ?>
                        <option value="<?php echo $row["mach_id"]; ?>">
                          <?php echo $row["name1"]; ?>
                        </option>
                    <?php
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <label for="remarks_m" class="col-sm-3 col-form-label">Remarks Mesin</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" id="remarks_m">
                </div>
              </div>
              <div class="form-group row">
                <label for="action_id" class="col-sm-3 col-form-label">Action</label>
                <div class="col-sm-9">
                  <select id="action_id" class="form-control modalSelect01" data-live-search="true">
                    <option value="">Select Action</option>
                    <?php
                    if (!empty($list_action)) {
                      foreach ($list_action as $row) {
                    ?>
                        <option value="<?php echo $row["srna_id"]; ?>">
                          <?php echo $row["name1"]; ?>
                        </option>
                    <?php
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <label for="remarks" class="col-sm-3 col-form-label">Remarks</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" id="remarks">
                </div>
              </div>
              <div class="form-group row">
                <label for="action_id" class="col-sm-3 col-form-label">Eksekutor</label>
                <div class="col-sm-9">
                  <select id="exe_empid" name="exe_empid[]" class="form-control modalSelect01" multiple=""
                    data-live-search="true">
                    <option value="">Select Eksekutor</option>
                    <?php
                    if (!empty($list_person)) {
                      foreach ($list_person as $row) {
                    ?>
                        <option value="<?php echo $row["empid"]; ?>">
                          <?php echo $row["name1"]; ?>
                        </option>
                    <?php
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <label for="start_time" class="col-sm-3 col-form-label">Time From</label>
                <div class="col-sm-3">
                  <input type="text" class="form-control jam_picker_start" id="start_time">
                </div>
                <label for="end_time" class="col-sm-3 col-form-label">Time To</label>
                <div class="col-sm-3">
                  <input type="text" class="form-control" id="end_time" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label for="stop_time" class="col-sm-3 col-form-label">Stop Time(m)</label>
                <div class="col-sm-3">
                  <input type="number" step="any" class="form-control" id="stop_time">
                </div>
                <div class="col-sm-6">
                  <button type="button" class="btn btn-primary" id="calculate_end_time">Calculate Time</button>
                </div>
              </div>
              <!-- <div class="form-group row">
                    <label for="qty_stc" class="col-sm-3 col-form-label">Qty Steuchi</label>
                    <div class="col-sm-3">
                      <input type="number" class="form-control" id="qty_stc">
                    </div>
                  </div> -->

            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary" onclick="saveDataStop()">Submit</button>
            </div>
          </div>
        </div>
      </div>
      <div class="modal fade" id="mymodal04" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="mymodal04Label" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="mymodal04Label">Edit Content</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group row">
                <label for="stop_id" class="col-sm-3 col-form-label">Konten Stop</label>
                <div class="col-sm-9">
                  <select id="stop_id_edit" class="form-control modalSelect04" data-live-search="true"
                    onChange="getStopTime()">
                    <option value="">Select Stop</option>
                    <?php
                    if (!empty($list_stop)) {
                      foreach ($list_stop as $row) {
                    ?>
                        <option value="<?php echo $row["srna_id"]; ?>">
                          <?php echo $row["type2_text"] . " - " . $row["type4"] . " - " . $row["name1"]; ?>
                        </option>
                    <?php
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <label for="cat_stop" class="col-sm-3 col-form-label">Kategori Stop</label>
                <div class="col-sm-9">
                  <input type="text" id="cat_stop_edit" value="" class="form-control" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label for="mesin_id" class="col-sm-3 col-form-label">Mesin</label>
                <div class="col-sm-9">
                  <select id="mesin_id_edit" name="mesin_id[]" class="form-control modalSelect04" multiple=""
                    data-live-search="true">
                    <option value="">Select Mesin</option>
                    <?php
                    if (!empty($mach_list)) {
                      foreach ($mach_list as $row) {
                    ?>
                        <option value="<?php echo $row["mach_id"]; ?>">
                          <?php echo $row["name1"]; ?>
                        </option>
                    <?php
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <label for="remarks_m" class="col-sm-3 col-form-label">Remarks Mesin</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" id="remarks_m_edit">
                </div>
              </div>
              <div class="form-group row">
                <label for="action_id" class="col-sm-3 col-form-label">Action</label>
                <div class="col-sm-9">
                  <select id="action_id_edit" class="form-control modalSelect04" data-live-search="true">
                    <option value="">Select Action</option>
                    <?php
                    if (!empty($list_action)) {
                      foreach ($list_action as $row) {
                    ?>
                        <option value="<?php echo $row["srna_id"]; ?>">
                          <?php echo $row["name1"]; ?>
                        </option>
                    <?php
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <label for="remarks" class="col-sm-3 col-form-label">Remarks</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" id="remarks_edit">
                </div>
              </div>
              <div class="form-group row">
                <label for="action_id" class="col-sm-3 col-form-label">Eksekutor</label>
                <div class="col-sm-9">
                  <select id="exe_empid_edit" name="exe_empid[]" class="form-control modalSelect04" multiple=""
                    data-live-search="true">
                    <option value="">Select Eksekutor</option>
                    <?php
                    if (!empty($list_person)) {
                      foreach ($list_person as $row) {
                    ?>
                        <option value="<?php echo $row["empid"]; ?>">
                          <?php echo $row["name1"]; ?>
                        </option>
                    <?php
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <label for="start_time" class="col-sm-3 col-form-label">Time From</label>
                <div class="col-sm-3">
                  <input type="text" class="form-control jam_picker_start" id="start_time_edit">
                </div>
                <label for="end_time" class="col-sm-3 col-form-label">Time To</label>
                <div class="col-sm-3">
                  <input type="text" class="form-control" id="end_time_edit" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label for="stop_time_edit" class="col-sm-3 col-form-label">Stop Time(m)</label>
                <div class="col-sm-3">
                  <input type="number" step="any" class="form-control" id="stop_time_edit">
                </div>
                <div class="col-sm-6">
                  <button type="button" class="btn btn-primary" id="calculate_end_time_edit">Calculate Time</button>
                </div>
              </div>
              <!-- <div class="form-group row">
                    <label for="qty_stc" class="col-sm-3 col-form-label">Qty Steuchi</label>
                    <div class="col-sm-3">
                      <input type="number" class="form-control" id="qty_stc">
                    </div>
                  </div> -->
              <input type="hidden" id="stop_seq" value="">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary" onclick="editDataStop()">Submit</button>
            </div>
          </div>
        </div>
      </div>

      <div class="modal fade" id="mymodal02" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="mymodal02Label" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="mymodal02Label">Not Good Visualization</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group row">
                <label for="ng_type" class="col-sm-3 col-form-label">NG Type</label>
                <div class="col-sm-9">
                  <select id="ng_type" class="form-control modalSelect02" data-live-search="true">
                    <option value="">Select NG Type</option>
                    <?php
                    if (!empty($list_ng_type)) {
                      foreach ($list_ng_type as $row) {
                    ?>
                        <option value="<?php echo $row["ng_type_id"]; ?>">
                          <?php echo $row["ng_type_grp"] . " - " . $row["name1"]; ?>
                        </option>
                    <?php
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <label for="loc_x" class="col-sm-3 col-form-label">NG Position</label>
                <div class="col-sm-7">
                  <select id="loc_x" class="form-control modalSelect02" data-live-search="true">
                    <option value="">Select NG Position</option>
                    <?php
                    if (!empty($ng_pos_list)) {
                      foreach ($ng_pos_list as $row) {
                    ?>
                        <option value="<?php echo $row["ng_pos_id"]; ?>">
                          <?= $row["ng_pos_no"] ?>.
                          <?php echo $row["desc1"]; ?>
                        </option>
                    <?php
                      }
                    }
                    ?>
                  </select>
                </div>
                <div class="col-sm-2">
                  <button type="button" class="btn btn-primary btn-block" onclick="showImage()"><i
                      class="material-icons">image</i></button>
                </div>
              </div>
              <div class="form-group row">
                <label for="ng_qty" class="col-sm-3 col-form-label">Quantity</label>
                <div class="col-sm-4">
                  <input type="number" class="form-control" id="ng_qty">
                </div>
              </div>
              <div class="form-group row">
                <label for="remark" class="col-sm-3 col-form-label">Remarks</label>
                <div class="col-sm-4">
                  <input type="text" class="form-control" id="remark">
                </div>
              </div>
              <div class="form-group row">
                <label for="partno" class="col-sm-3 col-form-label">Part No.</label>
                <div class="col-sm-4">
                  <input type="text" class="form-control" id="partno">
                </div>
              </div>
              <div class="form-group row">
                <label for="lotno" class="col-sm-3 col-form-label">Lot No.</label>
                <div class="col-sm-4">
                  <input type="text" class="form-control" id="lotno">
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary" onclick="saveDataNG()">Submit</button>
            </div>
          </div>
        </div>
      </div>
      <div class="modal fade" id="mymodal03" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="mymodal03Label" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="mymodal03Label">Not Good Visualization</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group row">
                <label for="ng_type1" class="col-sm-3 col-form-label">NG Type</label>
                <div class="col-sm-9">
                  <select id="ng_type1" class="form-control modalSelect03" data-live-search="true">
                    <option value="">Select NG Type</option>
                    <?php
                    if (!empty($list_ng_type)) {
                      foreach ($list_ng_type as $row) {
                    ?>
                        <option value="<?php echo $row["ng_type_id"]; ?>">
                          <?php echo $row["ng_type_grp"] . " - " . $row["name1"]; ?>
                        </option>
                    <?php
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <label for="loc_x1" class="col-sm-3 col-form-label">NG Position</label>
                <div class="col-sm-7">
                  <select id="loc_x1" class="form-control modalSelect03" data-live-search="true">
                    <option value="">Select NG Position</option>
                    <?php
                    if (!empty($ng_pos_list)) {
                      foreach ($ng_pos_list as $row) {
                    ?>
                        <option value="<?php echo $row["ng_pos_id"]; ?>">
                          <?= $row["ng_pos_no"] ?>.
                          <?php echo $row["desc1"]; ?>
                        </option>
                    <?php
                      }
                    }
                    ?>
                  </select>
                </div>
                <div class="col-sm-2">
                  <button type="button" class="btn btn-primary btn-block" onclick="showImage()"><i
                      class="material-icons">image</i></button>
                </div>
              </div>
              <div class="form-group row">
                <label for="ng_qty1" class="col-sm-3 col-form-label">Quantity</label>
                <div class="col-sm-4">
                  <input type="number" class="form-control" id="ng_qty1">
                </div>
              </div>
              <div class="form-group row">
                <label for="remark1" class="col-sm-3 col-form-label">Remarks</label>
                <div class="col-sm-4">
                  <input type="text" class="form-control" id="remark1">
                </div>
              </div>
              <div class="form-group row">
                <label for="partno1" class="col-sm-3 col-form-label">Part No.</label>
                <div class="col-sm-4">
                  <input type="text" class="form-control" id="partno1">
                </div>
              </div>
              <div class="form-group row">
                <label for="lotno1" class="col-sm-3 col-form-label">Lot No.</label>
                <div class="col-sm-4">
                  <input type="text" class="form-control" id="lotno1">
                </div>
              </div>
              <input type="hidden" id="ng_seq" value="">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary" onclick="editDataNG()">Submit</button>
            </div>
          </div>
        </div>
      </div>

      <div class="modal fade" id="visual" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="visualLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="visualLabel">Not Good Visualization</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <center>
                <?php
                foreach ($model_list as $row) {
                  if ($data_item_dtl["group_id"] == $row["group_id"] && $data_item_dtl["model_id"] == $row["model_id"]) {
                    echo "<img id='output' class='cropit-preview' width='1000' src='data:image/jpeg;base64," . $row["img"] . "'>";
                  }
                }
                ?>
              </center>
            </div>
          </div>
        </div>
      </div>
      <?php include 'common/t_footer.php'; ?>
    </div>
  </div>
  <input type="hidden" id="crt_by" value="<?php echo $_SESSION[LOGIN_SESSION]; ?>">
  <input type="hidden" id="input_prd_qty" value="<?php echo $input_prd_qty; ?>">
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
  <script>
    $(document).ready(function() {
      setInputPrdQtyStatus();
      $(".jam_picker_start").flatpickr({
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i:S", // Format to include hours, minutes, and seconds
        time_24hr: true, // Use 24-hour format
        enableSeconds: true, // Enable seconds in the time picker
        defaultHour: "<?php echo explode(":", $data_item_dtl["time_end"])[0] ?>",
        defaultMinute: "<?php echo explode(":", $data_item_dtl["time_end"])[1] ?>",
        defaultSeconds: 0,
        disableMobile: true,
      });

      $(".jam_picker_end").flatpickr({
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i:S", // Format to include hours, minutes, and seconds
        time_24hr: true, // Use 24-hour format
        enableSeconds: true, // Enable seconds in the time picker
        //                      minTime: "<?php echo $data_item_dtl["time_start"] ?>",
        //                      maxTime: "<?php echo $data_item_dtl["time_end"] ?>",
        defaultHour: "<?php echo explode(":", $data_item_dtl["time_end"])[0] ?>",
        defaultMinute: "<?php echo explode(":", $data_item_dtl["time_end"])[1] ?>",
        defaultSeconds: 0,
        disableMobile: true,
      });

      $(".cropit-preview").EZView();
      //getDataScan();
    });

    function setInputPrdQtyStatus() {
      if (parseInt($("#input_prd_qty").val()) == 0) {
        $("#prd_qty").attr("readonly", true);
      } else {
        $("#prd_qty").removeAttr("readonly");
      }
    }

    $("#myForm").submit(function(event) {
      $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please Wait...');
      $(".btn").attr("disabled", "disabled");
    });

    $('.modalSelect01').select2({
      dropdownParent: $('#mymodal01'),
      theme: 'bootstrap4',
      width: '100%'
    });

    $('.modalSelect02').select2({
      dropdownParent: $('#mymodal02'),
      theme: 'bootstrap4',
      width: '100%'
    });
    $('.modalSelect03').select2({
      dropdownParent: $('#mymodal03'),
      theme: 'bootstrap4',
      width: '100%'
    });
    $('.modalSelect04').select2({
      dropdownParent: $('#mymodal04'),
      theme: 'bootstrap4',
      width: '100%'
    });

    function openModal01() {
      $('#mymodal01').modal({
        keyboard: false
      });
    }

    function openModal02() {
      $('#mymodal02').modal({
        keyboard: false
      });
    }
    function openModalEditNg(line_id, prd_dt, shift, prd_seq, ng_seq) {
      $.ajax({
        type: 'GET',
        url: '?action=api_get_daily_ng',
        data: {
          line_id: line_id,
          prd_dt: prd_dt,
          shift: shift,
          prd_seq: prd_seq,
          ng_seq: ng_seq
        },
        success: function(response) {
          // handle the response here
          $("#ng_seq").val(ng_seq);
          $("#remark1").val(response.remarks);
          $("#ng_qty1").val(response.ng_qty);
          $("#partno1").val(response.partno);
          $("#lotno1").val(response.lotno);
          // 1. Set value untuk Select
          // (Pastikan 'ng_type_id' dan 'ng_pos_id' sesuai dengan key dari JSON backend Anda)
          $("#ng_type1").val(response.ng_type);
          $("#loc_x1").val(response.loc_x);

          // 2. Refresh UI Select2
          $("#ng_type1").trigger('change');
          $("#loc_x1").trigger('change');
          $('#mymodal03').modal({
            keyboard: false
          });
        },
        error: function(error) {
          // handle the error here
          alert(error);
        },
        dataType: 'json'
      });
    }
    function openModalEditStop(line_id, prd_dt, shift, prd_seq, stop_seq) {
      $.ajax({
        type: 'GET',
        url: '?action=api_get_daily_stop',
        data: {
          line_id: line_id,
          prd_dt: prd_dt,
          shift: shift,
          prd_seq: prd_seq,
          stop_seq: stop_seq
        },
        success: function(response) {
          // handle the response here
          $("#stop_seq").val(stop_seq);
          $("#start_time_edit").val(response.start_time);
          $("#end_time_edit").val(response.end_time);
          $("#stop_time_edit").val(response.stop_time);
          $("#stop_id_edit").val(response.stop_id);
          $("#remarks_edit").val(response.remarks);
          $("#remarks_m_edit").val(response.remarks_m);
          $("#action_id_edit").val(response.action_id);
          $("#cat_stop_edit").val(response.cat_stop_id);

          // 2. Refresh UI Select2
          $("#stop_id_edit").trigger('change');
          $("#action_id_edit").trigger('change');
          $('#mymodal04').modal({
            keyboard: false
          });
        },
        error: function(error) {
          // handle the error here
          alert(error);
        },
        dataType: 'json'
      });
    }

    function showImage() {
      $('#visual').modal({
        keyboard: false
      });
    }

    // $("#start_time").change(function () {
    //   calculateDate();
    // });

    // $("#end_time").change(function () {
    //   calculateDate();
    // });

    $("#calculate_end_time").click(function() {
      // Get the start time and duration
      var dateStartInput = $("#start_time").val(); // Example: "07:00:00"
      var durationInput = $("#stop_time").val(); // Example: "5.30" (5 minutes, 30 seconds)
      console.log(dateStartInput)
      console.log(durationInput)
      if (!dateStartInput || !durationInput) {
        alert("Please enter both the start time and duration.");
        return;
      }

      // Parse the start time (H:i:S format)
      var [startHour, startMinute, startSecond] = dateStartInput.split(":").map(Number);

      // Create a Date object using today's date with the start time
      var today = new Date();
      today.setHours(startHour, startMinute, startSecond);

      // Parse the duration (minute.second)
      var [durMinutes, durSeconds] = durationInput.split(".").map(Number);
      durMinutes = durMinutes || 0; // Handle missing parts
      durSeconds = durSeconds || 0;

      // Convert duration to total seconds and add to the start time
      //      var totalSeconds = durMinutes * 60 + durSeconds;
      var totalSeconds = durationInput * 60;
      today.setSeconds(today.getSeconds() + totalSeconds);

      // Format the end time (H:i:S)
      var endHours = today.getHours().toString().padStart(2, "0");
      var endMinutes = today.getMinutes().toString().padStart(2, "0");
      var endSeconds = today.getSeconds().toString().padStart(2, "0");
      var endTime = `${endHours}:${endMinutes}:${endSeconds}`;

      // Display the end time
      $("#end_time").val(endTime);
    });
    $("#calculate_end_time_edit").click(function() {
      // Get the start time and duration
      var dateStartInput = $("#start_time_edit").val(); // Example: "07:00:00"
      var durationInput = $("#stop_time_edit").val(); // Example: "5.30" (5 minutes, 30 seconds)
      console.log(dateStartInput)
      console.log(durationInput)
      if (!dateStartInput || !durationInput) {
        alert("Please enter both the start time and duration.");
        return;
      }

      // Parse the start time (H:i:S format)
      var [startHour, startMinute, startSecond] = dateStartInput.split(":").map(Number);

      // Create a Date object using today's date with the start time
      var today = new Date();
      today.setHours(startHour, startMinute, startSecond);

      // Parse the duration (minute.second)
      var [durMinutes, durSeconds] = durationInput.split(".").map(Number);
      durMinutes = durMinutes || 0; // Handle missing parts
      durSeconds = durSeconds || 0;

      // Convert duration to total seconds and add to the start time
      //      var totalSeconds = durMinutes * 60 + durSeconds;
      var totalSeconds = durationInput * 60;
      today.setSeconds(today.getSeconds() + totalSeconds);

      // Format the end time (H:i:S)
      var endHours = today.getHours().toString().padStart(2, "0");
      var endMinutes = today.getMinutes().toString().padStart(2, "0");
      var endSeconds = today.getSeconds().toString().padStart(2, "0");
      var endTime = `${endHours}:${endMinutes}:${endSeconds}`;

      // Display the end time
      $("#end_time_edit").val(endTime);
    });
    // function calculateDate() {
    //   if ($("#start_time").val().length > 0 && $("#end_time").val().length > 0) {
    //     // Parse the start and end times as Date objects
    //     var start_time = new Date('1900-01-01 ' + $("#start_time").val());
    //     var end_time = new Date('1900-01-01 ' + $("#end_time").val());

    //     // Convert the times to integers for comparison
    //     var int_start_time = parseInt($("#start_time").val().replaceAll(":", ""));
    //     var int_end_time = parseInt($("#end_time").val().replaceAll(":", ""));

    //     // Handle the case where end time is "00:00" or less than the start time (crossing midnight)
    //     if ($("#end_time").val() == "00:00" || (int_end_time < int_start_time)) {
    //       end_time = new Date('1900-01-02 ' + $("#end_time").val());
    //     }

    //     // Calculate the difference in milliseconds
    //     var diff = Math.abs(end_time - start_time);

    //     // Convert to minutes and seconds
    //     var totalSeconds = Math.floor(diff / 1000);
    //     var minutes = Math.floor(totalSeconds / 60);
    //     var seconds = totalSeconds % 60;

    //     // Display the result in the desired format (minutes:seconds)
    //     $("#stop_time").val(minutes + "." + seconds);
    //   }
    // }

    function saveDataStop() {
      if ($("#stop_id").val().length > 0) {
        var start_time = new Date('1900-01-01 ' + $("#start_time").val());
        var end_time = new Date('1900-01-01 ' + $("#end_time").val());
        if ($("#end_time").val() == "00:00") {
          end_time = new Date('1900-01-02 ' + $("#end_time").val());
        }
        if (end_time < start_time) {
          alert("End time kurang dari Start time!");
        } else {
          $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please Wait...');
          $(".btn").attr("disabled", "disabled");
          $.ajax({
            type: 'POST',
            url: '?action=api_insert_daily_stop',
            data: {
              line_id: $("#line_id").val(),
              prd_dt: $("#prd_dt").val(),
              shift: $("#shift").val(),
              prd_seq: $("#prd_seq").val(),
              start_time: $("#start_time").val(),
              end_time: $("#end_time").val(),
              stop_time: $("#stop_time").val(),
              qty_stc: $("#qty_stc").val(),
              remarks: $("#remarks").val(),
              stop_id: $("#stop_id").val(),
              action_id: $("#action_id").val(),
              exe_empid: $("#exe_empid").val(),
              mach_id: $("#mesin_id").val(),
              cat_stop: $("#cat_stop").val(),
              remarks_m: $("#remarks_m").val()
            },
            success: function(response) {
              // handle the response here
              if (response.status == true) {
                location.reload();
              } else {
                alert(response.message);
              }
            },
            error: function(error) {
              // handle the error here
              console.log(error.responseText);
            },
            dataType: 'json'
          });
          console.log("lolos")
        }
      } else {
        alert("Jam dan Stop Reason Harus Diisi!");
      }

    }

    function saveDataNG() {
      $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please Wait...');
      $(".btn").attr("disabled", "disabled");
      let group = $("#dies1").val().split(" ")[0];
      let model = $("#dies1").val().split(" ")[1];
      // console.log("https://rts.aiia.co.id/api/ng-part/"+$("#line_id").val()+"/"+group+" "+model+"/"+$("#ng_qty").val());
      // $.ajax({
      //   type: "GET",
      //   url: "https://rts.aiia.co.id/api/ng-part/"+$("#line_id").val()+"/"+group+" "+model+"/"+$("#ng_qty").val(),
      //   crossDomain: true,
      //   dataType: "json",
      //   success: function (res) {
      $.ajax({
        type: 'POST',
        url: '?action=api_insert_daily_ng',
        data: {
          line_id: $("#line_id").val(),
          prd_dt: $("#prd_dt").val(),
          shift: $("#shift").val(),
          prd_seq: $("#prd_seq").val(),

          ng_type: $("#ng_type").val(),
          ng_qty: $("#ng_qty").val(),
          remark: $("#remark").val(),
          loc_x: $("#loc_x").val(),
          loc_y: $("#loc_y").val(),
          partno: $("#partno").val(),
          lotno: $("#lotno").val(),
          crt_by: $("#crt_by").val(),
        },
        success: function(response) {
          // handle the response here
          if (response.status == true) {
            location.reload();
          } else {
            alert(response.message);
          }
        },
        error: function(error) {
          // handle the error here
          alert(error);
        },
        dataType: 'json'
      });
      //   },
      //   error: function (error) {
      //     alert(error);
      //   }
      // });
    }
    function editDataNG() {
      $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please Wait...');
      $(".btn").attr("disabled", "disabled");
      let group = $("#dies1").val().split(" ")[0];
      let model = $("#dies1").val().split(" ")[1];
      // console.log("https://rts.aiia.co.id/api/ng-part/"+$("#line_id").val()+"/"+group+" "+model+"/"+$("#ng_qty").val());
      // $.ajax({
      //   type: "GET",
      //   url: "https://rts.aiia.co.id/api/ng-part/"+$("#line_id").val()+"/"+group+" "+model+"/"+$("#ng_qty").val(),
      //   crossDomain: true,
      //   dataType: "json",
      //   success: function (res) {
      $.ajax({
        type: 'POST',
        url: '?action=api_update_daily_ng',
        data: {
          line_id: $("#line_id").val(),
          prd_dt: $("#prd_dt").val(),
          shift: $("#shift").val(),
          prd_seq: $("#prd_seq").val(),
          ng_seq: $("#ng_seq").val(),

          ng_type: $("#ng_type1").val(),
          ng_qty: $("#ng_qty1").val(),
          remark: $("#remark1").val(),
          loc_x: $("#loc_x1").val(),
          loc_y: $("#loc_y1").val(),
          partno: $("#partno1").val(),
          lotno: $("#lotno1").val(),
          crt_by: $("#crt_by").val(),
        },
        success: function(response) {
          // handle the response here
          if (response.status == true) {
            location.reload();
          } else {
            alert(response.message);
          }
        },
        error: function(error) {
          // handle the error here
          alert(error);
        },
        dataType: 'json'
      });
      //   },
      //   error: function (error) {
      //     alert(error);
      //   }
      // });
    }

    function delStop(line_id, prd_dt, shift, prd_seq, stop_seq) {
      $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please Wait...');
      $(".btn").attr("disabled", "disabled");
      $.ajax({
        type: 'POST',
        url: '?action=api_delete_daily_stop',
        data: {
          line_id: line_id,
          prd_dt: prd_dt,
          shift: shift,
          prd_seq: prd_seq,
          stop_seq: stop_seq
        },
        success: function(response) {
          // handle the response here
          if (response.status == true) {
            location.reload();
          } else {
            alert(response.message);
          }
        },
        error: function(error) {
          // handle the error here
          alert(error);
        },
        dataType: 'json'
      });
    }
    function editDataStop() {
      $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please Wait...');
      $(".btn").attr("disabled", "disabled");
      $.ajax({
        type: 'POST',
        url: '?action=api_update_daily_stop',
        data: {
          line_id: $("#line_id").val(),
          prd_dt: $("#prd_dt").val(),
          shift: $("#shift").val(),
          prd_seq: $("#prd_seq").val(),
          stop_seq: $("#stop_seq").val(),

          start_time: $("#start_time_edit").val(),
          end_time: $("#end_time_edit").val(),
          stop_time: $("#stop_time_edit").val(),
          stop_id: $("#stop_id_edit").val(),
          remarks: $("#remarks_edit").val(),
          remarks_m: $("#remarks_m_edit").val(),
          action_id: $("#action_id_edit").val(),
          exe_empid: $("#exe_empid_edit").val(),
          cat_stop: $("#cat_stop_edit").val(),
          mach_id: $("#mesin_id_edit").val(),
        },
        success: function(response) {
          // handle the response here
          if (response.status == true) {
            location.reload();
          } else {
            alert(response.message);
          }
        },
        error: function(error) {
          // handle the error here
          alert(error);
        },
        dataType: 'json'
      });
    }

    function delNG(line_id, prd_dt, shift, prd_seq, ng_seq) {
      $(".btn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please Wait...');
      $(".btn").attr("disabled", "disabled");
      $.ajax({
        type: 'POST',
        url: '?action=api_delete_daily_ng',
        data: {
          line_id: line_id,
          prd_dt: prd_dt,
          shift: shift,
          prd_seq: prd_seq,
          ng_seq: ng_seq
        },
        success: function(response) {
          // handle the response here
          if (response.status == true) {
            location.reload();
          } else {
            alert(response.message);
          }
        },
        error: function(error) {
          // handle the error here
          alert(error);
        },
        dataType: 'json'
      });
    }

    function getStopTime() {
      var shift = $("#shift").val();
      var srna_id = $("#stop_id").val();
      var time_id = $("#prd_seq").val();
      $.ajax({
        type: 'POST',
        url: '?action=api_get_time_stop',
        data: {
          srna_id: srna_id,
          shift: shift,
          time_id: time_id
        },
        success: function(response) {
          // handle the response here
          if (response.status == true) {
            data_stop = response.data;
            $("#start_time").val(data_stop.start_time);
            $("#end_time").val(data_stop.end_time);
            calculateDate();
          } else {
            //alert(response.message);
            $("#start_time").val("");
            $("#end_time").val("");
            $("#stop_time").val("");
          }
        },
        error: function(error) {
          // handle the error here
          alert(error);
        },
        dataType: 'json'
      });
    }

    function getDataScan() {
      var line = '<?= $data_item_dtl["line_name"] ?>';
      var time_start = "<?= $data_item_dtl["prd_dt"] ?> <?= $data_item_dtl["time_start"] ?>";
      var time_end = "<?= $data_item_dtl["prd_dt"] ?> <?= $data_item_dtl["time_end"] ?>";
      $.getJSON("http://avicenna-dev:8081/trace/api/getqty/" + line + "/" + time_start + "/" + time_end + "", function(result) {
        var ok_qty = result.dcQty;
        $("#scn_qty_ok").val(ok_qty);
        var ng_qty = result.ngQty;
        $("#scn_qty_ng").val(ng_qty);
      }).fail(function(jqxhr, textStatus, error) {
        var err = textStatus + ", " + error;
        console.log("Request Failed: " + err);
      });
    }

    $("#dies_id").change(function() {
      getDefaultCycleTime();
    });

    $("#cctime").change(function() {
      calculateTarget();
    });

    function getDefaultCycleTime() {
      $.ajax({
        type: 'POST',
        url: '?action=api_get_default_cctime',
        data: {
          dies_id: $("#dies_id").val()
        },
        success: function(response) {
          // handle the response here
          // $("#cctime").removeAttr("readonly");
          $("#cctime").val(response.cctime);
          calculateTarget();
        },
        error: function(error) {
          // handle the error here
          alert(error);
        },
        dataType: 'json'
      });
    }

    $("#stop_id").change(function() {
      getCatStop($("#stop_id").val());
    });

    function getCatStop(stop) {
      $.getJSON("?action=api_get_list_catstop", {
        stop: stop
      }, function(data) {
        var items = "";
        console.log(data)
        $("#cat_stop").val(data.type4);
      });
    }

    function calculateTarget() {
      var cctime = parseInt($("#cctime").val());
      var prd_time = parseInt($("#prd_time").val());
      var total_target = Math.ceil((prd_time * 60) / cctime);
      $("#pln_qty").val(total_target);
    }
  </script>
</body>

</html>