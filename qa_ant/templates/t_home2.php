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
  <link href="vendors/apexchart/apexcharts.css" rel="stylesheet" type="text/css" />
</head>

<body>
  <?php include "common/t_nav_top.php"; ?>
  <div id="layoutSidenav">
    <?php include "common/t_nav_left.php"; ?>
    <div id="layoutSidenav_content">
      <main>
        <div class="container-fluid mt-2">
          <ol class="breadcrumb mb-2 bg-transparent">
            <li class="breadcrumb-item">
              <?php echo $template["group"]; ?>
            </li>
            <li class="breadcrumb-item active">
              <?php echo $template["menu"]; ?>
            </li>
          </ol>
          <div class="card mb-3" id="fs">
            <div class="card-body">
              <div class="container-fluid mb-2">
                <div class='row'>
                  <!-- Filter -->
                  <div class='col-12'>
                    <form action="#" method="GET" id="myForm">
                      <input type="hidden" name="action" value="<?= $action ?>">
                      <table class='table table-bordered'>
                        <tr>
                          <td class='align-middle text-center'>Bulan</td>
                          <td class='align-middle text-center'><input type="text" class="form-control month-picker"
                              id="imonth" name="imonth" value="<?= $date ?>">
                          </td>
                          <td class='align-middle text-center'><button type="button" class="btn btn-success btn-sm"
                              name="excel" value="excel" id="excel"><span class="material-icons">download</span>
                              Download
                              Excel</button>
                          </td>
                        </tr>
                      </table>
                    </form>
                  </div>
                </div>
                <div class='row'>
                  <!-- Filter -->
                  <div class='col-12 table-responsive mb-2' id="table-container">
                    <table class='table table-bordered text-nowrap table-sm' id="week1">
                      <tr>
                        <td>Month</td>
                        <td colspan="32" class="text-center font-weight-bold h2 month">Sep-23</td>
                      </tr>
                      <tr>
                        <td>Periode</td>
                        <td colspan="32" class="text-center font-weight-bold h2">Weeks 1</td>
                      </tr>
                      <tr>
                        <td>Date</td>
                        <td colspan="4" class="text-center">1</td>
                        <td colspan="4" class="text-center">2</td>
                        <td colspan="4" class="text-center">3</td>
                        <td colspan="4" class="text-center">4</td>
                        <td colspan="4" class="text-center">5</td>
                        <td colspan="4" class="text-center">6</td>
                        <td colspan="4" class="text-center">7</td>
                        <td colspan="4" class="text-center">8</td>
                      </tr>
                      <tr>
                        <td>Shift</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                      </tr>
                      <tr>
                        <td>Waktu Check</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                      </tr>
                      <tr>
                        <td>Result</td>
                        <td class="text-center">
                          <?= $data1["list"][0]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][0]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][0]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][1]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][1]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][1]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][2]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][2]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][2]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][3]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][3]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][3]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][4]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][4]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][4]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][5]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][5]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][5]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][6]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][6]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][6]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][7]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][7]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][7]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][8]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][8]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][8]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][9]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][9]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][9]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][10]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][10]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][10]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][11]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][11]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][11]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][12]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][12]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][12]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][13]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][13]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][13]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][14]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][14]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][14]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][15]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][15]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][15]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][16]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][16]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][16]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][17]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][17]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][17]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][18]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][18]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][18]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][19]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][19]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][19]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][20]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][20]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][20]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][21]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][21]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][21]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][22]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][22]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][22]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][23]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][23]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][23]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][24]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][24]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][24]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][25]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][25]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][25]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][26]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][26]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][26]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][27]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][27]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][27]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][28]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][28]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][28]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][29]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][29]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][29]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][30]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][30]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][30]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data1["list"][31]["ok_qty"] ?>
                          <?php if (!empty($data1["list"][31]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data1["list"][31]["tot_qty"] ?>
                        </td>
                      </tr>
                      <tr>
                        <td>Judgement</td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][0]["color"] ?>;">
                            <?= $data1["list"][0]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][1]["color"] ?>;">
                            <?= $data1["list"][1]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][2]["color"] ?>;">
                            <?= $data1["list"][2]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][3]["color"] ?>;">
                            <?= $data1["list"][3]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][4]["color"] ?>;">
                            <?= $data1["list"][4]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][5]["color"] ?>;">
                            <?= $data1["list"][5]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][6]["color"] ?>;">
                            <?= $data1["list"][6]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][7]["color"] ?>;">
                            <?= $data1["list"][7]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][8]["color"] ?>;">
                            <?= $data1["list"][8]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][9]["color"] ?>;">
                            <?= $data1["list"][9]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][10]["color"] ?>;">
                            <?= $data1["list"][10]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][11]["color"] ?>;">
                            <?= $data1["list"][11]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][12]["color"] ?>;">
                            <?= $data1["list"][12]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][13]["color"] ?>;">
                            <?= $data1["list"][13]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][14]["color"] ?>;">
                            <?= $data1["list"][14]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][15]["color"] ?>;">
                            <?= $data1["list"][15]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][16]["color"] ?>;">
                            <?= $data1["list"][16]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][17]["color"] ?>;">
                            <?= $data1["list"][17]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][18]["color"] ?>;">
                            <?= $data1["list"][18]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][19]["color"] ?>;">
                            <?= $data1["list"][19]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][20]["color"] ?>;">
                            <?= $data1["list"][20]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][21]["color"] ?>;">
                            <?= $data1["list"][21]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][22]["color"] ?>;">
                            <?= $data1["list"][22]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][23]["color"] ?>;">
                            <?= $data1["list"][23]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][24]["color"] ?>;">
                            <?= $data1["list"][24]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][25]["color"] ?>;">
                            <?= $data1["list"][25]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][26]["color"] ?>;">
                            <?= $data1["list"][26]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][27]["color"] ?>;">
                            <?= $data1["list"][27]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][28]["color"] ?>;">
                            <?= $data1["list"][28]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][29]["color"] ?>;">
                            <?= $data1["list"][29]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data1["list"][30]["color"] ?>;">
                            <?= $data1["list"][30]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data1["list"][31]["color"] ?>;">
                            <?= $data1["list"][31]["icon"] ?>
                          </span>
                        </td>
                      </tr>
                    </table>
                  </div>
                  <div class='col-12 table-responsive mb-2' id="table-container">
                    <table class='table table-bordered text-nowrap table-sm' id="week2">
                      <tr>
                        <td>Month</td>
                        <td colspan="32" class="text-center font-weight-bold h2 month">Sep-23</td>
                      </tr>
                      <tr>
                        <td>Periode</td>
                        <td colspan="32" class="text-center font-weight-bold h2">Weeks 2</td>
                      </tr>
                      <tr>
                        <td>Date</td>
                        <td colspan="4" class="text-center">9</td>
                        <td colspan="4" class="text-center">10</td>
                        <td colspan="4" class="text-center">11</td>
                        <td colspan="4" class="text-center">12</td>
                        <td colspan="4" class="text-center">13</td>
                        <td colspan="4" class="text-center">14</td>
                        <td colspan="4" class="text-center">15</td>
                        <td colspan="4" class="text-center">16</td>
                      </tr>
                      <tr>
                        <td>Shift</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                      </tr>
                      <tr>
                        <td>Waktu Check</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                      </tr>
                      <tr>
                        <td>Result</td>
                        <td class="text-center">
                          <?= $data2["list"][0]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][0]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][0]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][1]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][1]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][1]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][2]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][2]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][2]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][3]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][3]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][3]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][4]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][4]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][4]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][5]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][5]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][5]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][6]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][6]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][6]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][7]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][7]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][7]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][8]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][8]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][8]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][9]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][9]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][9]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][10]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][10]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][10]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][11]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][11]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][11]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][12]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][12]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][12]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][13]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][13]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][13]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][14]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][14]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][14]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][15]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][15]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][15]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][16]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][16]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][16]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][17]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][17]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][17]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][18]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][18]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][18]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][19]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][19]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][19]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][20]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][20]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][20]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][21]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][21]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][21]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][22]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][22]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][22]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][23]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][23]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][23]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][24]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][24]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][24]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][25]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][25]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][25]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][26]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][26]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][26]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][27]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][27]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][27]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][28]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][28]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][28]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][29]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][29]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][29]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][30]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][30]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][30]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data2["list"][31]["ok_qty"] ?>
                          <?php if (!empty($data2["list"][31]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data2["list"][31]["tot_qty"] ?>
                        </td>
                      </tr>
                      <tr>
                        <td>Judgement</td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][0]["color"] ?>;">
                            <?= $data2["list"][0]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][1]["color"] ?>;">
                            <?= $data2["list"][1]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][2]["color"] ?>;">
                            <?= $data2["list"][2]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][3]["color"] ?>;">
                            <?= $data2["list"][3]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][4]["color"] ?>;">
                            <?= $data2["list"][4]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][5]["color"] ?>;">
                            <?= $data2["list"][5]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][6]["color"] ?>;">
                            <?= $data2["list"][6]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][7]["color"] ?>;">
                            <?= $data2["list"][7]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][8]["color"] ?>;">
                            <?= $data2["list"][8]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][9]["color"] ?>;">
                            <?= $data2["list"][9]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][10]["color"] ?>;">
                            <?= $data2["list"][10]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][11]["color"] ?>;">
                            <?= $data2["list"][11]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][12]["color"] ?>;">
                            <?= $data2["list"][12]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][13]["color"] ?>;">
                            <?= $data2["list"][13]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][14]["color"] ?>;">
                            <?= $data2["list"][14]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][15]["color"] ?>;">
                            <?= $data2["list"][15]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][16]["color"] ?>;">
                            <?= $data2["list"][16]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][17]["color"] ?>;">
                            <?= $data2["list"][17]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][18]["color"] ?>;">
                            <?= $data2["list"][18]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][19]["color"] ?>;">
                            <?= $data2["list"][19]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][20]["color"] ?>;">
                            <?= $data2["list"][20]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][21]["color"] ?>;">
                            <?= $data2["list"][21]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][22]["color"] ?>;">
                            <?= $data2["list"][22]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][23]["color"] ?>;">
                            <?= $data2["list"][23]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][24]["color"] ?>;">
                            <?= $data2["list"][24]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][25]["color"] ?>;">
                            <?= $data2["list"][25]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][26]["color"] ?>;">
                            <?= $data2["list"][26]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][27]["color"] ?>;">
                            <?= $data2["list"][27]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][28]["color"] ?>;">
                            <?= $data2["list"][28]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][29]["color"] ?>;">
                            <?= $data2["list"][29]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data2["list"][30]["color"] ?>;">
                            <?= $data2["list"][30]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data2["list"][31]["color"] ?>;">
                            <?= $data2["list"][31]["icon"] ?>
                          </span>
                        </td>
                      </tr>
                    </table>
                  </div>
                  <div class='col-12 table-responsive mb-2' id="table-container">
                    <table class='table table-bordered text-nowrap table-sm' id="week3">
                      <tr>
                        <td>Month</td>
                        <td colspan="32" class="text-center font-weight-bold h2 month">Sep-23</td>
                      </tr>
                      <tr>
                        <td>Periode</td>
                        <td colspan="32" class="text-center font-weight-bold h2">Weeks 3</td>
                      </tr>
                      <tr>
                        <td>Date</td>
                        <td colspan="4" class="text-center">17</td>
                        <td colspan="4" class="text-center">18</td>
                        <td colspan="4" class="text-center">19</td>
                        <td colspan="4" class="text-center">20</td>
                        <td colspan="4" class="text-center">21</td>
                        <td colspan="4" class="text-center">22</td>
                        <td colspan="4" class="text-center">23</td>
                        <td colspan="4" class="text-center">24</td>
                      </tr>
                      <tr>
                        <td>Shift</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                        <td colspan="2" class="text-center">Pagi</td>
                        <td colspan="2" class="text-center">Malam</td>
                      </tr>
                      <tr>
                        <td>Waktu Check</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                        <td class="text-center">First</td>
                        <td class="text-center">Last</td>
                      </tr>
                      <tr>
                        <td>Result</td>
                        <td class="text-center">
                          <?= $data3["list"][0]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][0]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][0]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][1]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][1]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][1]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][2]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][2]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][2]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][3]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][3]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][3]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][4]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][4]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][4]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][5]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][5]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][5]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][6]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][6]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][6]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][7]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][7]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][7]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][8]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][8]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][8]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][9]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][9]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][9]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][10]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][10]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][10]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][11]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][11]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][11]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][12]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][12]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][12]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][13]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][13]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][13]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][14]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][14]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][14]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][15]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][15]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][15]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][16]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][16]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][16]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][17]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][17]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][17]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][18]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][18]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][18]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][19]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][19]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][19]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][20]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][20]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][20]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][21]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][21]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][21]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][22]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][22]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][22]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][23]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][23]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][23]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][24]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][24]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][24]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][25]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][25]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][25]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][26]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][26]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][26]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][27]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][27]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][27]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][28]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][28]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][28]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][29]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][29]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][29]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][30]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][30]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][30]["tot_qty"] ?>
                        </td>
                        <td class="text-center">
                          <?= $data3["list"][31]["ok_qty"] ?>
                          <?php if (!empty($data3["list"][31]["ok_qty"])) {
                            echo "/";
                          } ?>
                          <?= $data3["list"][31]["tot_qty"] ?>
                        </td>
                      </tr>
                      <tr>
                        <td>Judgement</td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][0]["color"] ?>;">
                            <?= $data3["list"][0]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][1]["color"] ?>;">
                            <?= $data3["list"][1]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][2]["color"] ?>;">
                            <?= $data3["list"][2]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][3]["color"] ?>;">
                            <?= $data3["list"][3]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][4]["color"] ?>;">
                            <?= $data3["list"][4]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][5]["color"] ?>;">
                            <?= $data3["list"][5]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][6]["color"] ?>;">
                            <?= $data3["list"][6]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][7]["color"] ?>;">
                            <?= $data3["list"][7]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][8]["color"] ?>;">
                            <?= $data3["list"][8]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][9]["color"] ?>;">
                            <?= $data3["list"][9]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][10]["color"] ?>;">
                            <?= $data3["list"][10]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][11]["color"] ?>;">
                            <?= $data3["list"][11]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][12]["color"] ?>;">
                            <?= $data3["list"][12]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][13]["color"] ?>;">
                            <?= $data3["list"][13]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][14]["color"] ?>;">
                            <?= $data3["list"][14]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][15]["color"] ?>;">
                            <?= $data3["list"][15]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][16]["color"] ?>;">
                            <?= $data3["list"][16]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][17]["color"] ?>;">
                            <?= $data3["list"][17]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][18]["color"] ?>;">
                            <?= $data3["list"][18]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][19]["color"] ?>;">
                            <?= $data3["list"][19]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][20]["color"] ?>;">
                            <?= $data3["list"][20]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][21]["color"] ?>;">
                            <?= $data3["list"][21]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][22]["color"] ?>;">
                            <?= $data3["list"][22]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][23]["color"] ?>;">
                            <?= $data3["list"][23]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][24]["color"] ?>;">
                            <?= $data3["list"][24]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][25]["color"] ?>;">
                            <?= $data3["list"][25]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][26]["color"] ?>;">
                            <?= $data3["list"][26]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][27]["color"] ?>;">
                            <?= $data3["list"][27]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][28]["color"] ?>;">
                            <?= $data3["list"][28]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][29]["color"] ?>;">
                            <?= $data3["list"][29]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="material-icons" style="color: <?= $data3["list"][30]["color"] ?>;">
                            <?= $data3["list"][30]["icon"] ?>
                          </span>
                        </td>
                        <td class="text-center"><span class="material-icons"
                            style="color: <?= $data3["list"][31]["color"] ?>;">
                            <?= $data3["list"][31]["icon"] ?>
                          </span>
                        </td>
                      </tr>
                    </table>
                  </div>
                  <div class='col-12 table-responsive mb-2' id="table-container">
                    <table class='table table-bordered text-nowrap table-sm' id="week4">
                      <tr>
                        <td>Month</td>
                        <td colspan="<?= ($week4_days * 5) ?>" class="text-center font-weight-bold h2 month">Sep-23</td>
                      </tr>
                      <tr>
                        <td>Periode</td>
                        <td colspan="<?= ($week4_days * 5) ?>" class="text-center font-weight-bold h2">Weeks 4</td>
                      </tr>
                      <tr>
                        <td>Date</td>
                        <?php
                        for ($i = 0; $i <= $week4_days; $i++) {
                          echo '<td colspan="4" class="text-center">' . $week4_start_day . '</td>';
                          $week4_start_day++;
                        }
                        ?>
                      </tr>
                      <tr>
                        <td>Shift</td>
                        <?php
                        for ($i = 0; $i <= $week4_days; $i++) {
                          echo '<td colspan="2" class="text-center">Pagi</td>'
                            . '<td colspan="2" class="text-center">Malam</td>';
                        }
                        ?>
                      </tr>
                      <tr>
                        <td>Waktu Check</td>
                        <?php
                        for ($i = 0; $i <= $week4_days; $i++) {
                          echo '<td class="text-center">First</td>'
                            . '<td class="text-center">Last</td>'
                            . '<td class="text-center">First</td>'
                            . '<td class="text-center">Last</td>';
                        }
                        ?>
                      </tr>
                      <tr>
                        <td>Result</td>
                        <?php
                        for ($i = 0; $i <= $week4_days; $i++) {
                          ?>
                          <td class="text-center">
                            <?= $data4["list"][$i]["ok_qty"] ?>
                            <?php if (!empty($data4["list"][$i]["ok_qty"])) {
                              echo "/";
                            } ?>
                            <?= $data4["list"][$i]["tot_qty"] ?>
                          </td>
                          <td class="text-center">
                            <?= $data4["list"][$i]["ok_qty"] ?>
                            <?php if (!empty($data4["list"][$i]["ok_qty"])) {
                              echo "/";
                            } ?>
                            <?= $data4["list"][$i]["tot_qty"] ?>
                          </td>
                          <td class="text-center">
                            <?= $data4["list"][$i]["ok_qty"] ?>
                            <?php if (!empty($data4["list"][$i]["ok_qty"])) {
                              echo "/";
                            } ?>
                            <?= $data4["list"][$i]["tot_qty"] ?>
                          </td>
                          <td class="text-center">
                            <?= $data4["list"][$i]["ok_qty"] ?>
                            <?php if (!empty($data4["list"][$i]["ok_qty"])) {
                              echo "/";
                            } ?>
                            <?= $data4["list"][$i]["tot_qty"] ?>
                          </td>
                          <?php
                        }
                        ?>
                      </tr>
                      <tr>
                        <td>Judgement</td>
                        <?php
                        for ($i = 0; $i <= $week4_days; $i++) {
                          ?>
                          <td class="text-center">
                            <span class="material-icons" style="color: <?= $data3["list"][$i]["color"] ?>;">
                              <?= $data3["list"][$i]["icon"] ?>
                            </span>
                          </td>
                          <td class="text-center"><span class="material-icons"
                              style="color: <?= $data3["list"][$i]["color"] ?>;">
                              <?= $data3["list"][$i]["icon"] ?>
                            </span>
                          </td>
                          <td class="text-center">
                            <span class="material-icons" style="color: <?= $data3["list"][$i]["color"] ?>;">
                              <?= $data3["list"][$i]["icon"] ?>
                            </span>
                          </td>
                          <td class="text-center"><span class="material-icons"
                              style="color: <?= $data3["list"][$i]["color"] ?>;">
                              <?= $data3["list"][$i]["icon"] ?>
                            </span>
                          </td>
                          <?php
                        }
                        ?>
                      </tr>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
      <?php include 'common/t_footer.php'; ?>
    </div>
  </div>
  <input type="hidden" id="usrid" value="<?php echo $_SESSION[LOGIN_SESSION]; ?>">
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
  <script src="vendors/apexchart/apexcharts.min.js" type="text/javascript"></script>
  <script>
    $(document).ready(function () {
      $("#imonth").flatpickr({
        altInput: true,
        plugins: [
          new monthSelectPlugin({
            shorthand: true,
            dateFormat: "Y-m",
            altFormat: "M Y",
          })
        ]
      });

      var month = $("#imonth").val();
      var parts = month.split("-");
      var monthAbbreviation = new Date(parts[0], parts[1] - 1, 1).toLocaleDateString("en-US", {
        month: "short"
      });
      var yearLastTwoDigits = parts[0].slice(-2);
      var formattedMonth = monthAbbreviation + "-" + yearLastTwoDigits;
      $(".month").text(formattedMonth)
      $(".month").text(formattedMonth)
    });

    $("#imonth").change(function () {
      $("#myForm").submit();
    });

    $("#excel").click(function () {
      window.location.href = "?action=home2&imonth=<?= $date ?>&excel=excel";
    });
  </script>
</body>

</html>