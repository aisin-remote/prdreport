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
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 1) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 1) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 1) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 1) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 2) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 2) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 2) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 2) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 3) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 3) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 3) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 3) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 4) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 4) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 4) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 4) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 5) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 5) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 5) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 5) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 6) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 6) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 6) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 6) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 7) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 7) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 7) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 7) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 8) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 8) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "Last") {
                                echo $row["ok_qty"];
                                if (!empty($row["ok_qty"])) {
                                  echo "/";
                                }
                                echo $row["tot_qty"];
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 8) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo $row["ok_qty"];
                                if (!empty($row["ok_qty"])) {
                                  echo "/";
                                }
                                echo $row["tot_qty"];
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 8) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo $row["ok_qty"];
                                if (!empty($row["ok_qty"])) {
                                  echo "/";
                                }
                                echo $row["tot_qty"];
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                      </tr>
                      <tr>
                        <td>Judgement</td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 1) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 1) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 1) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 1) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 2) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 2) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 2) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 2) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 3) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 3) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 3) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 3) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 4) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 4) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 4) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 4) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 5) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 5) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 5) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 5) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 6) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 6) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 6) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 6) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 7) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 7) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 7) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 7) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 8) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data1["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 8) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 8) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data1["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 8) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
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
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 9) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 9) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 9) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 9) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 10) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 10) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 10) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 10) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 11) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 11) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 11) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 11) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 12) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 12) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 12) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 12) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 13) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 13) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 13) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 13) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 14) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 14) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 14) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 14) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 15) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 15) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 15) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 15) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 16) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 16) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "Last") {
                                echo $row["ok_qty"];
                                if (!empty($row["ok_qty"])) {
                                  echo "/";
                                }
                                echo $row["tot_qty"];
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 16) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo $row["ok_qty"];
                                if (!empty($row["ok_qty"])) {
                                  echo "/";
                                }
                                echo $row["tot_qty"];
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 16) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo $row["ok_qty"];
                                if (!empty($row["ok_qty"])) {
                                  echo "/";
                                }
                                echo $row["tot_qty"];
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                      </tr>
                      <tr>
                        <td>Judgement</td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 9) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 9) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 9) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 9) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 10) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 10) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 10) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 10) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 11) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 11) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 11) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 11) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 12) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 12) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 12) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 12) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 13) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 13) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 13) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 13) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 14) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 14) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 14) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 14) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 15) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 15) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 15) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 15) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 16) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data2["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 16) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 16) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data2["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 16) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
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
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 17) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 17) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 17) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 17) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 18) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 18) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 18) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 18) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 19) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 19) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 19) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 19) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 20) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 20) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 20) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 20) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 21) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 21) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 21) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 21) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 22) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 22) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 22) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 22) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 23) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 23) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 23) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 23) {
                              if ($row["shift"] === "2") {
                                if ($row["type1"] === "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 24) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 24) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "Last") {
                                echo $row["ok_qty"];
                                if (!empty($row["ok_qty"])) {
                                  echo "/";
                                }
                                echo $row["tot_qty"];
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 24) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo $row["ok_qty"];
                                if (!empty($row["ok_qty"])) {
                                  echo "/";
                                }
                                echo $row["tot_qty"];
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 24) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo $row["ok_qty"];
                                if (!empty($row["ok_qty"])) {
                                  echo "/";
                                }
                                echo $row["tot_qty"];
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                      </tr>
                      <tr>
                        <td>Judgement</td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 17) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 17) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 17) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 17) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 18) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 18) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 18) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 18) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 19) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 19) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 19) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 19) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 20) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 20) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 20) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 20) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 21) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 21) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 21) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 21) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 22) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 22) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 22) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 22) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 23) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 23) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 23) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 23) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 24) {
                            if ($row["shift"] === "1") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                          <?php foreach ($data3["list"] as $key => $row) {
                            if (intval($row["tanggal"]) == 24) {
                              if ($row["shift"] === "1") {
                                if ($row["type1"] === "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                    . $row["icon"]
                                    . '</span>';
                                  break;
                                }
                              }
                            }
                          } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 24) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "First") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
                        </td>
                        <td class="text-center">
                        <?php foreach ($data3["list"] as $key => $row) {
                          if (intval($row["tanggal"]) == 24) {
                            if ($row["shift"] === "2") {
                              if ($row["type1"] === "Last") {
                                echo '<span class="material-icons" style="color: ' . $row["color"] . '">'
                                  . $row["icon"]
                                  . '</span>';
                                break;
                              }
                            }
                          }
                        } ?>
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
                        $date = floatval(date("d", strtotime(date($end_date3) . '+1 day')));
                        for ($i = 0; $i <= $week4_days; $i++) {
                          echo '<td class="text-center">';
                          foreach ($data4["list"] as $key => $row) {
                            if ($row["tanggal"] == $date) {
                              if ($row["shift"] == "1") {
                                if ($row["type1"] == "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                }
                              }
                            }
                          }
                          echo '</td>';
                          echo '<td class="text-center">';
                          foreach ($data4["list"] as $key => $row) {
                            if ($row["tanggal"] == $date) {
                              if ($row["shift"] == "1") {
                                if ($row["type1"] == "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                }
                              }
                            }
                          }
                          echo '</td>';
                          echo '<td class="text-center">';
                          foreach ($data4["list"] as $key => $row) {
                            if ($row["tanggal"] == $date) {
                              if ($row["shift"] == "2") {
                                if ($row["type1"] == "First") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                }
                              }
                            }
                          }
                          echo '</td>';
                          echo '<td class="text-center">';
                          foreach ($data4["list"] as $key => $row) {
                            if ($row["tanggal"] == $date) {
                              if ($row["shift"] == "2") {
                                if ($row["type1"] == "Last") {
                                  echo $row["ok_qty"];
                                  if (!empty($row["ok_qty"])) {
                                    echo "/";
                                  }
                                  echo $row["tot_qty"];
                                }
                              }
                            }
                          }
                          echo '</td>';
                          $date++;
                        }
                        ?>
                      </tr>
                      <tr>
                        <td>Judgement</td>
                        <?php
                        $date = floatval(date("d", strtotime(date($end_date3) . '+1 day')));
                        for ($i = 0; $i <= $week4_days; $i++) {
                          echo '<td class="text-center">';
                          foreach ($data4["list"] as $key => $row) {
                            if ($row["tanggal"] == $date) {
                              if ($row["shift"] == "1") {
                                if ($row["type1"] == "First") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . ' ">';
                                  echo $row["icon"];
                                  echo '</span>';
                                }
                              }
                            }
                          }
                          echo '</td>';
                          echo '<td class="text-center">';
                          foreach ($data4["list"] as $key => $row) {
                            if ($row["tanggal"] == $date) {
                              if ($row["shift"] == "1") {
                                if ($row["type1"] == "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . ' ">';
                                  echo $row["icon"];
                                  echo '</span>';
                                }
                              }
                            }
                          }
                          echo '</td>';
                          echo '<td class="text-center">';
                          foreach ($data4["list"] as $key => $row) {
                            if ($row["tanggal"] == $date) {
                              if ($row["shift"] == "2") {
                                if ($row["type1"] == "First") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . ' ">';
                                  echo $row["icon"];
                                  echo '</span>';
                                }
                              }
                            }
                          }
                          echo '</td>';
                          echo '<td class="text-center">';
                          foreach ($data4["list"] as $key => $row) {
                            if ($row["tanggal"] == $date) {
                              if ($row["shift"] == "2") {
                                if ($row["type1"] == "Last") {
                                  echo '<span class="material-icons" style="color: ' . $row["color"] . ' ">';
                                  echo $row["icon"];
                                  echo '</span>';
                                }
                              }
                            }
                          }
                          echo '</td>';
                          $date++;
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
      var imonth = $("#imonth").val();
      window.location.href = "?action=home2&imonth="+imonth+"&excel=excel";
    });
  </script>
</body>

</html>