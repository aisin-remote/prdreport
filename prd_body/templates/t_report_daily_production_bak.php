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
          <ol class="breadcrumb mb-2 mt-4">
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
              <div class="card mt-2">
                <div class="card-body">
                  <div class="table-responsive">
                    <!-- Edit Here -->
                    <table class="table table-sm table-bordered" id="data-table-x">
                      <thead>
                        <tr>
                          <th class="text-center align-middle" colspan="3">WAKTU</th>
                          <th class="text-center align-middle" colspan="1">BACK NO</th>
                          <th class="text-center align-middle" colspan="1">SPCA</th>
                          <th class="text-center align-middle" colspan="1">SPCB</th>
                          <th class="text-center align-middle" colspan="1">SPCC</th>
                          <th class="text-center align-middle" colspan="1">SPCD</th>
                          <th class="text-center align-middle text-white bg-secondary" colspan="2">TOTAL</th>
                          <th class="text-center align-middle" rowspan="2">BRIEFING</th>
                          <th class="text-center align-middle" rowspan="2">CEK MESIN</th>
                          <th class="text-center align-middle" rowspan="2">5 S</th>
                          <th class="text-center align-middle" rowspan="2">DANDORY</th>
                          <th class="text-center align-middle" rowspan="2">CEK QA</th>
                          <th class="text-center align-middle" rowspan="2">NO MATERIAL</th>
                          <th class="text-center align-middle" rowspan="2">NO KANBAN</th>
                          <th class="text-center align-middle" rowspan="2">TROUBLE MESIN</th>
                          <th class="text-center align-middle" rowspan="2">TROUBLE JG</th>
                          <th class="text-center align-middle" rowspan="2">QUALITY PROBLEM</th>
                          <th class="text-center align-middle" rowspan="2">SET UP</th>
                          <th class="text-center align-middle" rowspan="2">IMPROVE</th>
                          <th class="text-center align-middle" rowspan="2">OTHER</th>
                          <th class="text-center align-middle bg-warning" rowspan="2">STOP TERENCANA</th>
                          <th class="text-center align-middle" colspan="1">KPGK</th>
                          <th class="text-center align-middle" colspan="1">KPGL</th>
                          <th class="text-center align-middle" colspan="1">KPGM</th>
                          <th class="text-center align-middle" colspan="1">KPGN</th>
                          <th class="text-center align-middle" colspan="1">KPGO</th>
                          <th class="text-center align-middle" colspan="1">KPGP</th>
                          <th class="text-center align-middle" colspan="1">KPGQ</th>
                          <th class="text-center align-middle" colspan="1">KPGR</th>
                          <th class="text-center align-middle" colspan="1">KPGS</th>
                          <th class="text-center align-middle" colspan="1">KPGT</th>
                          <th class="text-center align-middle" colspan="1">KPGU</th>
                          <th class="text-center align-middle" colspan="1">KPGW</th>
                          <th class="text-center align-middle" colspan="1">KPGX</th>
                          <th class="text-center align-middle" colspan="1">KPGY</th>
                          <th class="text-center align-middle" colspan="1">KPGZ</th>
                          <th class="text-center align-middle" colspan="1">KPL1</th>
                          <th class="text-center align-middle" colspan="1">KPL2</th>
                          <th class="text-center align-middle" colspan="1">KPL3</th>
                          <th class="text-center align-middle" colspan="1">KPL4</th>
                          <th class="text-center align-middle" colspan="1">KPL5</th>
                          <th class="text-center align-middle" colspan="1">KPL6</th>
                          <th class="text-center align-middle" colspan="1">KPL7</th>
                          <th class="text-center align-middle text-white bg-secondary" colspan="2">TOTAL</th>
                          <th class="text-center align-middle" rowspan="2">BRIEFING</th>
                          <th class="text-center align-middle" rowspan="2">CEK MESIN</th>
                          <th class="text-center align-middle" rowspan="2">5 S</th>
                          <th class="text-center align-middle" rowspan="2">DANDORY</th>
                          <th class="text-center align-middle" rowspan="2">CEK QA</th>
                          <th class="text-center align-middle" rowspan="2">NO MATERIAL</th>
                          <th class="text-center align-middle" rowspan="2">NO KANBAN</th>
                          <th class="text-center align-middle" rowspan="2">TROUBLE MESIN</th>
                          <th class="text-center align-middle" rowspan="2">TROUBLE JG</th>
                          <th class="text-center align-middle" rowspan="2">QUALITY PROBLEM</th>
                          <th class="text-center align-middle" rowspan="2">SET UP</th>
                          <th class="text-center align-middle" rowspan="2">IMPROVE</th>
                          <th class="text-center align-middle" rowspan="2">OTHER</th>
                          <th class="text-center align-middle bg-warning" rowspan="2">STOP TERENCANA</th>
                          <th class="text-center align-middle" colspan="1">KPL9</th>
                          <th class="text-center align-middle" colspan="1">KPLA</th>
                          <th class="text-center align-middle" colspan="1">KPLB</th>
                          <th class="text-center align-middle" colspan="1">KPLC</th>
                          <th class="text-center align-middle" colspan="1">KPLD</th>
                          <th class="text-center align-middle" colspan="1">KPLE</th>
                          <th class="text-center align-middle" colspan="1">KPLF</th>
                          <th class="text-center align-middle" colspan="1">KPLG</th>
                          <th class="text-center align-middle" colspan="1">KPLH</th>
                          <th class="text-center align-middle" colspan="1">KPLI</th>
                          <th class="text-center align-middle" colspan="1">KPLJ</th>
                          <th class="text-center align-middle" colspan="1">KPLL</th>
                          <th class="text-center align-middle" colspan="1">KPLM</th>
                          <th class="text-center align-middle" colspan="1">KPLN</th>
                          <th class="text-center align-middle" colspan="1">KPLO</th>
                          <th class="text-center align-middle" colspan="1">KPLP</th>
                          <th class="text-center align-middle" colspan="1">KPLQ</th>
                          <th class="text-center align-middle" colspan="1">KPLR</th>
                          <th class="text-center align-middle" colspan="1">KPLS</th>
                          <th class="text-center align-middle" colspan="1">KPLT</th>
                          <th class="text-center align-middle" colspan="1">KPLU</th>
                          <th class="text-center align-middle" colspan="1">KPLV</th>
                          <th class="text-center align-middle text-white bg-secondary" colspan="2">TOTAL</th>
                          <th class="text-center align-middle" rowspan="2">BRIEFING</th>
                          <th class="text-center align-middle" rowspan="2">CEK MESIN</th>
                          <th class="text-center align-middle" rowspan="2">5 S</th>
                          <th class="text-center align-middle" rowspan="2">DANDORY</th>
                          <th class="text-center align-middle" rowspan="2">CEK QA</th>
                          <th class="text-center align-middle" rowspan="2">NO MATERIAL</th>
                          <th class="text-center align-middle" rowspan="2">NO KANBAN</th>
                          <th class="text-center align-middle" rowspan="2">TROUBLE MESIN</th>
                          <th class="text-center align-middle" rowspan="2">TROUBLE JG</th>
                          <th class="text-center align-middle" rowspan="2">QUALITY PROBLEM</th>
                          <th class="text-center align-middle" rowspan="2">SET UP</th>
                          <th class="text-center align-middle" rowspan="2">IMPROVE</th>
                          <th class="text-center align-middle" rowspan="2">OTHER</th>
                          <th class="text-center align-middle bg-warning" rowspan="2">STOP TERENCANA</th>
                          <th class="text-center align-middle" colspan="1">KPLW</th>
                          <th class="text-center align-middle" colspan="1">KPLX</th>
                          <th class="text-center align-middle" colspan="1">KPLZ</th>
                          <th class="text-center align-middle" colspan="1">KPM1</th>
                          <th class="text-center align-middle" colspan="1">KPM2</th>
                          <th class="text-center align-middle" colspan="1">KPM3</th>
                          <th class="text-center align-middle" colspan="1">KPM4</th>
                          <th class="text-center align-middle" colspan="1">KPM5</th>
                          <th class="text-center align-middle" colspan="1">KPM6</th>
                          <th class="text-center align-middle" colspan="1">KPM7</th>
                          <th class="text-center align-middle" colspan="1">KPM8</th>
                          <th class="text-center align-middle" colspan="1">KPGH</th>
                          <th class="text-center align-middle" colspan="1">KPMC</th>
                          <th class="text-center align-middle" colspan="1">KPMD</th>
                          <th class="text-center align-middle" colspan="1">KPME</th>
                          <th class="text-center align-middle" colspan="1">KPMF</th>
                          <th class="text-center align-middle" colspan="1">KPMG</th>
                          <th class="text-center align-middle" colspan="1">KPMH</th>
                          <th class="text-center align-middle" colspan="1">KPMI</th>
                          <th class="text-center align-middle" colspan="1">KPMJ</th>
                          <th class="text-center align-middle" colspan="1">KPMK</th>
                          <th class="text-center align-middle" colspan="1">KPML</th>
                          <th class="text-center align-middle" colspan="1">KPMM</th>
                          <th class="text-center align-middle text-white bg-secondary" colspan="2">TOTAL</th>
                          <th class="text-center align-middle" rowspan="2">BRIEFING</th>
                          <th class="text-center align-middle" rowspan="2">CEK MESIN</th>
                          <th class="text-center align-middle" rowspan="2">5 S</th>
                          <th class="text-center align-middle" rowspan="2">DANDORY</th>
                          <th class="text-center align-middle" rowspan="2">CEK QA</th>
                          <th class="text-center align-middle" rowspan="2">NO MATERIAL</th>
                          <th class="text-center align-middle" rowspan="2">NO KANBAN</th>
                          <th class="text-center align-middle" rowspan="2">TROUBLE MESIN</th>
                          <th class="text-center align-middle" rowspan="2">TROUBLE JG</th>
                          <th class="text-center align-middle" rowspan="2">QUALITY PROBLEM</th>
                          <th class="text-center align-middle" rowspan="2">SET UP</th>
                          <th class="text-center align-middle" rowspan="2">IMPROVE</th>
                          <th class="text-center align-middle" rowspan="2">OTHER</th>
                          <th class="text-center align-middle bg-warning" rowspan="2">STOP TERENCANA</th>
                          <th class="text-center align-middle bg-secondary" rowspan="2">TOTAL ALL</th>
                          <th class="text-center align-middle" colspan="15">LOSS TIME</th>
                          <th class="text-center align-middle" colspan="1">WH</th>
                          <th class="text-center align-middle" rowspan="2">TOTAL NG</th>
                        </tr>
                        <tr>
                          <th class="text-center align-middle">SHIFT 1</th>
                          <th class="text-center align-middle">SHIFT 2</th>
                          <th class="text-center align-middle">SHIFT 3</th>
                          <th class="text-center align-middle">CT</th>
                          <th class="text-center align-middle">42</th>
                          <th class="text-center align-middle">42</th>
                          <th class="text-center align-middle">42</th>
                          <th class="text-center align-middle">42</th>
                          <th class="text-center align-middle text-white bg-success">OK</th>
                          <th class="text-center align-middle text-white bg-danger">NG</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle">28</th>
                          <th class="text-center align-middle text-white bg-success">OK</th>
                          <th class="text-center align-middle text-white bg-danger">NG</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle">31</th>
                          <th class="text-center align-middle text-white bg-success">OK</th>
                          <th class="text-center align-middle text-white bg-danger">NG</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle">33</th>
                          <th class="text-center align-middle text-white bg-success">OK</th>
                          <th class="text-center align-middle text-white bg-danger">NG</th>
                          <th class="text-center align-middle">BRIEFING</th>
                          <th class="text-center align-middle">CEK MESIN</th>
                          <th class="text-center align-middle">5 S</th>
                          <th class="text-center align-middle">DANDORY</th>
                          <th class="text-center align-middle">CEK QA</th>
                          <th class="text-center align-middle">NO MATERIAL</th>
                          <th class="text-center align-middle">NO KANBAN</th>
                          <th class="text-center align-middle">TROUBLE MESIN</th>
                          <th class="text-center align-middle">TROUBLE JG</th>
                          <th class="text-center align-middle">QUALITY PROBLEM</th>
                          <th class="text-center align-middle">SET UP</th>
                          <th class="text-center align-middle">IMPROVE</th>
                          <th class="text-center align-middle">OTHER</th>
                          <th class="text-center align-middle">STOP TERENCANA</th>
                          <th class="text-center align-middle">TOTAL</th>
                          <th class="text-center align-middle">TOTAL</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>06:00</td>
                          <td>14:00</td>
                          <td>18:00</td>
                          <td>QTY</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>07:00</td>
                          <td>15:00</td>
                          <td>19:00</td>
                          <td>TIME</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>07:00</td>
                          <td>15:00</td>
                          <td>19:00</td>
                          <td>QTY</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>08:00</td>
                          <td>16:00</td>
                          <td>20:00</td>
                          <td>TIME</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>08:00</td>
                          <td>16:00</td>
                          <td>20:00</td>
                          <td>QTY</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>09:00</td>
                          <td>17:00</td>
                          <td>21:00</td>
                          <td>TIME</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>09:00</td>
                          <td>17:00</td>
                          <td>21:00</td>
                          <td>QTY</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>10:00</td>
                          <td>18:00</td>
                          <td>22:00</td>
                          <td>TIME</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>10:00</td>
                          <td>18:00</td>
                          <td>22:00</td>
                          <td>QTY</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>11:00</td>
                          <td>19:00</td>
                          <td>23:00</td>
                          <td>TIME</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>11:00</td>
                          <td>19:00</td>
                          <td>23:00</td>
                          <td>QTY</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>12:00</td>
                          <td>20:00</td>
                          <td>00:00</td>
                          <td>TIME</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>12:00</td>
                          <td>20:00</td>
                          <td>00:00</td>
                          <td>QTY</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>13:00</td>
                          <td>21:00</td>
                          <td>01:00</td>
                          <td>TIME</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>13:00</td>
                          <td>21:00</td>
                          <td>01:00</td>
                          <td>QTY</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>14:00</td>
                          <td>22:00</td>
                          <td>02:00</td>
                          <td>TIME</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>14:00</td>
                          <td>22:00</td>
                          <td>02:00</td>
                          <td>QTY</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>15:00</td>
                          <td>23:00</td>
                          <td>03:00</td>
                          <td>TIME</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>15:00</td>
                          <td>23:00</td>
                          <td>03:00</td>
                          <td>QTY</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>16:00</td>
                          <td>00:00</td>
                          <td>04:00</td>
                          <td>TIME</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>16:00</td>
                          <td>00:00</td>
                          <td>04:00</td>
                          <td>QTY</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>17:00</td>
                          <td>01:00</td>
                          <td>05:00</td>
                          <td>TIME</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>17:00</td>
                          <td>01:00</td>
                          <td>05:00</td>
                          <td>QTY</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                        <tr>
                          <td>18:00</td>
                          <td>02:00</td>
                          <td>06:00</td>
                          <td>TIME</td>
                          <?php
                          for ($i = 0; $i < 153; $i++) {
                            echo '<td class="text-right">0</td>';
                          }
                          ?>
                        </tr>
                      </tbody>
                    </table>
                  </div>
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
  <div class="modal fade" id="modal_filter" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="modal_filter_label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="get" action="#">
          <input type="hidden" name="action" value="<?= $action ?>">
          <div class="modal-header">
            <h5 class="modal-title" id="modal_filter_label"><span class="material-icons">filter_alt</span> Filter</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row my-2">
              <div class="col-4"><label class="col-form-label">Date</label></div>
              <div class="col"><input type="text" name="date_from" class="form-control datepicker"
                  value="<?php echo $date_from; ?>"></div>
            </div>
            <!-- <div clas
           -->
            <div class="row my-2">
              <div class="col-4"><label class="col-form-label">Line</label></div>
              <div class="col"><select name="line_id" id="line_id" class="form-control select2" style="width: 300px">
                  <option value="" selected>Pilih Line</option>
                  <?php
                  foreach ($line as $group) {
                    ?>
                    <option value="<?php echo $group["line_id"]; ?>"><?php echo $group["name1"]; ?></option>
                    <?php
                  }
                  ?>
                </select></div>
            </div>
            <!-- <div class="row my-2">
              <div class="col-4"><label class="col-form-label">Leader</label></div>
              <div class="col"><input type="text" name="ldid" class="form-control" value="<?php echo $ldid; ?>"></div>
            </div>
            <div class="row my-2">
              <div class="col-4"><label class="col-form-label">JP</label></div>
              <div class="col"><input type="text" name="jpid" class="form-control" value="<?php echo $jpid; ?>"></div>
            </div> -->
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-pale-green" name="filter" value="filter">Apply Filter</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <?php include 'common/t_js.php'; ?>
  <script src="vendors/ega/js/scripts.js?time=<?php echo date("Ymdhis"); ?>" type="text/javascript"></script>
  <script>
    $(document).ready(function () {
      $("#data-table-x").DataTable({
        // stateSave: true,
        order: [
          [0, 'desc']
        ],
        ordering: false,
        "pageLength": 100,
        dom: "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-2'l><'col-sm-12 col-md-4'f>>" +
          "<'row'<'col-sm-12'tr>>" +
          "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        buttons: [{
          className: 'btn btn-pale-green btn-sm',
          text: '<i class="material-icons">download</i>Download Excel',
          action: function () {
            window.location.href = "?action=<?= $action ?>&print=true";
          }
        },
        {
          className: 'btn btn-pale-green-outlined btn-sm',
          text: '<i class="material-icons">filter_alt</i> Filter',
          action: function () {
            $('#modal_filter').modal("show");

          }
        }
        ]
      });

      $(".datepicker").flatpickr({
        altInput: true,
        altFormat: "d-m-Y",
        dateFormat: "Ymd"
      });

      $('td').each(function () {
        if ($(this).html() == 'Completed') {
          $(this).css('color', 'green');
        } else if ($(this).html() == 'On Progress') {
          $(this).css('color', 'red');
        }
      });
    });
  </script>
</body>

</html>