<?php

if ($action == "daily_production_entry") {
  $template["group"] = "Production Entry";
  $template["menu"] = "Daily Production Entry";
  $data["list"];
  $class = new Production();
  $member = new Member();
  $dies = new Dies();
  $stop = new Stop();
  $user = new User();
  $zona = new Zona();
  if (isset($_GET["line"])) {
    $line = $_GET["line"];
    $date = $_GET["date"];
    $shift = $_GET["shift"];

    if (isset($_GET["prd_seq"])) {
      $seq = $_GET["prd_seq"];
      //lanjut ke step 3
      $input_prd_qty = $class->getInputProductionParameter($line);

      if (isset($_POST["save"])) {
        $param = $_POST;
        if (empty($param["prd_qty"])) {
          $param["prd_qty"] = 0;
        }
        if (empty($param["wip"])) {
          $param["wip"] = 0;
        }
        if (empty($param["dcqcp"])) {
          $param["dcqcp"] = 0;
        }
        if (empty($param["qaqcp"])) {
          $param["qaqcp"] = 0;
        }
        if (empty($param["scn_qty_ok"])) {
          $param["scn_qty_ok"] = 0;
        }
        if (empty($param["scn_qty_ng"])) {
          $param["scn_qty_ng"] = 0;
        }
        //update data stroke
        $prev_data = $class->getItemById($line, $date, $shift, $seq);
        $prev_dies_id = $prev_data["dies_id"];
        $prev_prd_qty = $prev_data["prd_qty"];
        if (empty($prev_prd_qty)) {
          $prev_prd_qty = 0;
        }

        $save = $class->updateItem($param);
        if ($save["status"] == true) {
          // $dies->updateStroke($prev_dies_id, $param["dies_id"], $prev_prd_qty, $param["prd_qty"]);
          // Update data item dibawahnya
          //update data item di bawahnya
          // $data_after = $class->getItemListAfter($line, $date, $shift, $prev_data["time_end"], $prev_data["real_dt"]);

          // foreach ($data_after as $row) {
          //   //mulai update 1 per 1
          //   if (empty($row["prd_qty"])) {
          //     $row["prd_qty"] = 0;
          //   }
          //   if (empty($row["dcqcp"])) {
          //     $row["dcqcp"] = 0;
          //   }
          //   if (empty($row["qaqcp"])) {
          //     $row["qaqcp"] = 0;
          //   }
          //   if (empty($row["scn_qty_ok"])) {
          //     $row["scn_qty_ok"] = 0;
          //   }
          //   if (empty($row["scn_qty_ng"])) {
          //     $row["scn_qty_ng"] = 0;
          //   }
          //   if (empty($row["wip"])) {
          //     $row["wip"] = 0;
          //   }

          //   $param_x = $row;

          //   $prd_time = $row["prd_time"];
          //   $dies_id = $param["dies_id"];
          //   $data_dies = $dies->getDiesById($dies_id);
          //   $cctime = $param["cctime"];
          //   $plan_qty = round($prd_time / $cctime * 60, 0, PHP_ROUND_HALF_UP);
          //   $param_x["pln_qty"] = $plan_qty;
          //   $param_x["dies_id"] = $dies_id;
          //   $param_x["cctime"] = $cctime;
          //   $class->updateItem($param_x);
          // }
          $success = "Data Saved";
          header("Location: ?action=" . $action . "&line=" . $line . "&date=" . $date . "&shift=" . $shift . "&prd_seq=" . $seq . "&success=" . $success);
        } else {
          $error = $save["message"];
          header("Location: ?action=" . $action . "&line=" . $line . "&date=" . $date . "&shift=" . $shift . "&prd_seq=" . $seq . "&error=" . $error);
        }
      }

      $data_item_dtl = $class->getItemById($line, $date, $shift, $seq);
      $data_stop = $class->getStopList($line, $date, $shift, $seq);
      if (isset($_GET["dandori"])) {
        $time_start = $data_item_dtl["time_start"];
        $time_end = $data_item_dtl["time_end"];
        $dandori_time = $_GET["dandori_time"];
        $cctime_input = $_GET["cctime"];
        if ($dandori_time == $data_item_dtl["time_start"] || $dandori_time == $data_item_dtl["time_end"]) {
          header("location: ?action=" . $action . "&line=" . $line . "&date=" . $date . "&shift=" . $shift . "&error=Dandori Time tidak boleh sama dengan time start / time end");
        } else {
          //step 1
          //update item end time = dandori_time dan kalkulasikan prd_time - jumlah stop time
          $param_1 = $data_item_dtl;
          if (empty($param_1["prd_qty"])) {
            $param_1["prd_qty"] = 0;
          }
          if (empty($param_1["dcqcp"])) {
            $param_1["dcqcp"] = 0;
          }
          if (empty($param_1["qaqcp"])) {
            $param_1["qaqcp"] = 0;
          }
          if (empty($param_1["scn_qty_ok"])) {
            $param_1["scn_qty_ok"] = 0;
          }
          if (empty($param_1["scn_qty_ng"])) {
            $param_1["scn_qty_ng"] = 0;
          }
          if (empty($param_1["wip"])) {
            $param_1["wip"] = 0;
          }
          $param_1["time_end"] = $dandori_time;
          //$r_time_start = explode(":", $time_start);
          $min_time_start = strtotime(date("Y-m-d") . " " . $time_start); //$r_time_start[0] * 60 + $r_time_start[1];
          //$r_time_dan = explode(":", $dandori_time);
          $min_time_dan = strtotime(date("Y-m-d") . " " . $dandori_time);

          $prd_time = ($min_time_dan - $min_time_start) / 60;
          if ($prd_time < 0) {
            $min_time_dan = strtotime(date("Y-m-d") . " " . $dandori_time . " +1 day");
            $prd_time = ($min_time_dan - $min_time_start) / 60;
          }
          $stop_time = 0;
          // print_r($data_stop);
          // die();
          foreach ($data_stop as $ds) {
            if ($ds["stop_type"] == "P") {
              $stop_time += $ds["stop_time"];
            } else {
              $stop_time += 0;
            }
          }
          $param_1["prd_time"] = round($prd_time - $stop_time);
          $param_1["pln_qty"] = round(($param_1["prd_time"] * 60) / floatval($param_1["cctime"]), 0, PHP_ROUND_HALF_UP);
          $save1 = $class->updateItem($param_1);
          if ($save1["status"] == false) {
            $error = $save1["message"];
            header("Location: ?action=" . $action . "&line=" . $line . "&date=" . $date . "&shift=" . $shift . "&error=" . $error);
            die();
          }
          //step 2
          //tambahkan list baru dengan start time = dandori_time dan end_time = time_end

          $cls_dies = new Dies();
          $data_dies = $cls_dies->getDiesById($_GET["dies_id"]);
          $r_time_end = explode(":", $time_end);
          $min_time_end = strtotime(date("Y-m-d") . " " . $time_end);

          $prd_time = ($min_time_end - $min_time_dan) / 60;
          if ($prd_time < 0) {
            $min_time_end = strtotime(date("Y-m-d") . " " . $time_end . " +1 day ");
            $prd_time = ($min_time_end - $min_time_dan) / 60;
          }
          $param_2 = $data_item_dtl;
          $param_2["dies_id"] = $_GET["dies_id"];
          $param_2["cctime"] = $cctime_input; //$data_dies["ctsec"];
          $param_2["time_start"] = $dandori_time;
          $param_2["time_end"] = $time_end;
          $param_2["prd_seq"] = $seq;
          $param_2["prd_time"] = round($prd_time);
          $param_2["pln_qty"] = round(($param_2["prd_time"] * 60) / floatval($param_2["cctime"]), 0, PHP_ROUND_HALF_UP);
          if (empty($param_2["prd_qty"])) {
            $param_2["prd_qty"] = 0;
          }
          if (empty($param_2["dcqcp"])) {
            $param_2["dcqcp"] = 0;
          }
          if (empty($param_2["qaqcp"])) {
            $param_2["qaqcp"] = 0;
          }
          if (empty($param_2["scn_qty_ok"])) {
            $param_2["scn_qty_ok"] = 0;
          }
          if (empty($param_2["scn_qty_ng"])) {
            $param_2["scn_qty_ng"] = 0;
          }
          if (empty($param_2["wip"])) {
            $param_2["wip"] = 0;
          }
          // $save3 = $class->deleteStop($line, $date, $shift, $seq, null);
          $save3 = $class->dandoriUntilLastItem($param_2);
          $save2 = $class->appendItem($param_2);
          // $cek_data = $class->getPrdStop($line_id, date('Y-m-d', $date), $shift, $seq, null);
          // if ($cek_data["type2"] == "P") {
          //   //e-calculate production time dan planning Qty
          //   $fdate = str_replace("-", "", $prd_dt);
          //   $daily_i = $class->getItemById($line_id, $date, $shift, $seq);
          //   $cctime = $daily_i["cctime"];
          //   $prd_time = floatval($daily_i["prd_time"]);
          //   $prd_time += floatval($cek_data["stop_time"]);
          //   $target_per_jam = ($prd_time * 60) / floatval($cctime);
          //   $pln_qty = round($target_per_jam, 0, PHP_ROUND_HALF_UP);
          //   $del = $class->updateTargetDailyI($line_id, $date, $shift, $seq, $prd_time, $pln_qty);
          // }
          //var_dump($param_2); die();
          if ($save2["status"] == false) {
            $error = $save2["message"];
            header("Location: ?action=" . $action . "&line=" . $line . "&date=" . $date . "&shift=" . $shift . "&error=" . $error);
            die();
          }

          if ($save1["status"] == true && $save2["status"] == true) {
            //update data item di bawahnya
            $data_after = $class->getItemListAfter($line, $date, $shift, $time_end, $data_item_dtl["real_dt"]);
            foreach ($data_after as $row) {
              //mulai update 1 per 1
              if (empty($row["prd_qty"])) {
                $row["prd_qty"] = 0;
              }
              if (empty($row["dcqcp"])) {
                $row["dcqcp"] = 0;
              }
              if (empty($row["qaqcp"])) {
                $row["qaqcp"] = 0;
              }
              if (empty($row["scn_qty_ok"])) {
                $row["scn_qty_ok"] = 0;
              }
              if (empty($row["scn_qty_ng"])) {
                $row["scn_qty_ng"] = 0;
              }
              if (empty($row["wip"])) {
                $row["wip"] = 0;
              }
              $param_x = $row;
              $prd_time = $row["prd_time"];
              $dies_id = $_GET["dies_id"];
              $data_dies = $dies->getDiesById($dies_id);
              $cctime = $cctime_input;
              $plan_qty = round($prd_time / $cctime * 60, 0, PHP_ROUND_HALF_UP);
              $param_x["pln_qty"] = $plan_qty;
              $param_x["dies_id"] = $dies_id;
              $param_x["cctime"] = $cctime;
              $class->updateItem($param_x);
            }
            header("Location: ?action=" . $action . "&line=" . $line . "&date=" . $date . "&shift=" . $shift . "&success=Dandori Success");
            die();
          }
        }
      }

      $list_stop = $stop->getList('S', null);
      $list_action = $stop->getList('A', null);
      //$list_person = $class->getPersonById($line, $date, $shift);
      $list_person = $member->getList(null, "A");

      $line_name = $data_item_dtl["line_name"];
      $date_time_start = $data_item_dtl["prd_dt"] . "%20" . $data_item_dtl["time_start"];
      $date_time_end = $data_item_dtl["prd_dt"] . "%20" . $data_item_dtl["time_end"];
      //$data_scn = $class->getDataScan($line_name, $date_time_start, $date_time_end);

      // $data_item_dtl["scn_qty_ok"] = 0;
      // $data_item_dtl["scn_qty_ng"] = 0;
      // if (!empty($data_scn["dcQty"])) {
      //   $data_item_dtl["scn_qty_ok"] = $data_scn["dcQty"];
      // }
      // if (!empty($data_scn["ngQty"])) {
      //   $data_item_dtl["scn_qty_ng"] = $data_scn["ngQty"];
      // }

      $list_ng_type = $class->getNGType();
      $data_ng = $class->getNGList($line, $date, $shift, $seq);
      $template["submenu"] = $data_item_dtl["line_name"];

      $dies_list = $dies->getListDies($line, "A");
      $exe_stop = $class->getStopExe($line, $date, $shift, $seq);
      $mach_stop = $class->getStopMesin($line, $date, $shift, $seq);
      $model_list = $dies->getListModel();
      $ng_pos_list = $class->getNGPosByGroup($data_item_dtl["group_id"], $data_item_dtl["model_id"]);
      $list_cat = $class->getCatStop();
      $mach_list = $class->getListMach($line);
      $line1 = substr($line, 0, 2);
      $type4 = $stop->getKategoriStop($line1);

      require(TEMPLATE_PATH . "/t_production_entry_step3.php");
    } else {
      //check if data already created
      $is_exist = $class->isDailyHeaderExist($line, $date, $shift);
      if ($is_exist === true) {
        //lanjut ke step 2
        $data_header = $class->getHeaderById($line, $date, $shift);
        $data_item = $class->getListItemById($line, $date, $shift);
        $dies_list = $dies->getListDies($line, "A");
        $template["submenu"] = $data_header["line_name"];
        //cek apakah user ada role leader
        $op_role = "OPERATOR";
        $ld_list = $member->getList("LD");
        $jp_list = $member->getList("JP");
        $op_list = $member->getList("OP");
        $cek_user = $user->getUserRole($_SESSION[LOGIN_SESSION]);
        if (!empty($cek_user)) {
          foreach ($cek_user as $usr) {
            if ($usr == "LEADER") {
              $op_role = "LEADER";
              break;
            } else if ($usr == "SUPERVISOR") {
              $op_role = "SUPERVISOR";
              break;
            } else if ($usr == "ADMIN") {
              $op_role = "ADMIN";
              break;
            }
          }
        }
        if (isset($_POST["save"])) {
          $param = $_POST;
          $save = $class->updateHeader($line, $date, $shift, $param);
          if ($save["status"] == true) {
            $success = "Data Saved";
            header("Location: ?action=" . $action . "&line=" . $line . "&date=" . $date . "&shift=" . $shift . "&success=" . $success);
          } else {
            $error = $save["message"];
            header("Location: ?action=" . $action . "&line=" . $line . "&date=" . $date . "&shift=" . $shift . "&error=" . $error);
          }
        }

        if (isset($_GET["delete"])) {
          $save = $class->deletePrd($line, $date, $shift);
          if ($save["status"] == true) {
            $success = "Data Deleted";
            header("Location: ?action=" . $action . "&success=" . $success);
          } else {
            $error = "Data Failed to Delete";
            header("Location: ?action=" . $action . "&error=" . $error);
          }
        }
        if (isset($_GET["revert"])) {
          $seq1 = $class->getItemSeq($line, $date, $shift, $_GET["seq"]);
          $seq2 = $class->getItemSeqReal($line, $date, $shift, $seq1["time_start"]);
          $param["line_id"] = $line;
          $param["prd_dt"] = $date;
          $param["shift"] = $shift;
          $param["time_end"] = $seq1["time_end"];
          $param["pln_qty"] = round((intval($seq1["prd_time"]) + intval($seq2["prd_time"])) / $seq2["cctime"] * 60, 0, PHP_ROUND_HALF_UP);
          $param["prd_time"] = intval($seq1["prd_time"]) + intval($seq2["prd_time"]);
          $param["prd_seq"] = $seq2["prd_seq"];
          $param["prd_seq1"] = $_GET["seq"];
          // print_r($param);
          // die();
          $update = $class->updateItemSeq($param);
          if ($update["status"] == true) {
            $success = "Revert dandori success!";
            header("Location: ?action=" . $action . "&line=" . $line . "&date=" . $date . "&shift=" . $shift . "&success=" . $success);
          } else {
            $error = $update["message"];
            header("Location: ?action=" . $action . "&line=" . $line . "&date=" . $date . "&shift=" . $shift . "&error=" . $error);
          }
        }
        //end of cek apakah user ada role leader
        require(TEMPLATE_PATH . "/t_production_entry_step2.php");
      } else {
        //step 1 bila belum ada data
        if (isset($_POST["save"])) {
          //mulai generate data
          $param = $_POST;
          // print_r($param);
          // die();
          $shift = $_POST["shift"];
          // $dies->updateZonaByLine($param["line_id"]);
          $save_header = $class->insertHeader($param);
          if ($save_header["status"] == true) {
            //insert item
            $cctime = $param["cctime"];
            $dies_id = $param["dies_id"];
            //update zona dies sesuai line id
            // $dies->updateZonaId($param["dies_id"], $param["line_id"]);
            $get_item = $class->getItemTemplateByShift($shift);
            $jml_item = count($get_item);
            if ($_POST["line_id"] == "AS001" || $_POST["line_id"] == "AS002" || $_POST["line_id"] == "AS003" || $_POST["line_id"] == "AS004") {
              $planned_stops = $stop->getPlannedStopByShift2($shift, $line);
            } else {
              $planned_stops = $stop->getPlannedStopByShift($shift, $line);
            }
            $cctime_per_jam = $cctime; // / $jml_item;

            $total_target = $param["total_target"];
            //$target_per_jam = $total_target / $jml_item;
            $param_item = array();
            $i = 0;
            foreach ($get_item as $itm) {
              $param_item[$i]["line_id"] = $param["line_id"];
              $param_item[$i]["prd_dt"] = $param["prd_dt"];
              $param_item[$i]["shift"] = $param["shift"];
              $param_item[$i]["prd_seq"] = $itm["time_id"];
              $param_item[$i]["dies_id"] = $dies_id;
              $param_item[$i]["time_start"] = $itm["time_start"];
              $param_item[$i]["time_end"] = $itm["time_end"];
              $param_item[$i]["date_add"] = $itm["date_add"];
              $param_item[$i]["cctime"] = $cctime_per_jam;

              //calculate pengurang production time
              $prd_time = floatval($itm["prd_time"]);
              $stop_time = 0;
              foreach ($planned_stops as $ps) {
                if ($itm["time_id"] == $ps["time_id"] && $ps["type2"] == "P") {
                  $stop_time += floatval($ps["stop_time"]);
                }
              }
              $prd_time -= $stop_time;
              $param_item[$i]["prd_time"] = $prd_time;
              //di formulasikan lagi dari production time
              $target_per_jam = ($prd_time * 60) / floatval($cctime);
              // $target_per_jam = 0;
              $param_item[$i]["pln_qty"] = round($target_per_jam, 0, PHP_ROUND_HALF_UP);
              if ($param_item[$i]["pln_qty"] == 0) {
                $class->rollBackHeader($line, $date, $shift);
                header("Location: ?action=daily_production_entry&date=" . $date . "&shift=" . $shift . "&line=" . $line . "&error=Planning Qty tidak boleh 0");
                die();
              }
              $i++;
            }
            $save_item = $class->insertItem($param_item);
            if ($save_item["status"] == true) {
              //auto insert planned stop
              foreach ($planned_stops as $ps) {
                $param_stop = [];
                $param_stop["line_id"] = $param["line_id"];
                $param_stop["prd_dt"] = $param["prd_dt"];
                $param_stop["shift"] = $param["shift"];
                $param_stop["prd_seq"] = $ps["time_id"];
                $param_stop["start_time"] = $ps["start_time"];
                $param_stop["end_time"] = $ps["end_time"];
                $param_stop["stop_time"] = $ps["stop_time"];
                $param_stop["qty_stc"] = "0";
                $param_stop["stop_id"] = $ps["srna_id"];
                $param_stop["action_id"] = null;
                $param_stop["exe_empid"] = null;
                $param_stop["cat_stop"] = $ps["type4"];
                $class->insertStop($param_stop);
              }
              header("Location: ?action=" . $action . "&line=" . $line . "&date=" . $date . "&shift=" . $shift);
            } else {
              $class->rollBackHeader($line, $date, $shift);
              $error = "Item - " . $save_item["message"];
              header("Location: ?action=" . $action . "&line=" . $line . "&date=" . $date . "&shift=" . $shift . "&error=" . $error);
            }
          } else {
            $error = "Header - " . $save_header["message"];
            header("Location: ?action=" . $action . "&line=" . $line . "&date=" . $date . "&shift=" . $shift . "&error=" . $error);
          }
        } else {
          $ld_list = $member->getList("LD");
          $jp_list = $member->getList("JP");
          $op_list = $member->getList("OP");
          $line_data = $class->getLineById($line);
          $template["submenu"] = $line_data["name1"];
          $shift_list = $class->getListShift();
          $shift_count = $class->getShiftCount($shift);
          $dies_list = $dies->getListDies($line, "A");
          require(TEMPLATE_PATH . "/t_production_entry_step1.php");
        }
      }
    }
  } else {
    $template["submenu"] = "Line Selection";
    //$data["list"] = $class->getList();
    $date = date("Ymd");
    if (isset($_GET["date"])) {
      $date = $_GET["date"];
    }
    $shift_ori = $class->getShiftOri();
    $shift = $shift_ori[0]["seq"];
    if (isset($_GET["shift"])) {
      $shift = $_GET["shift"];
    }
    $shift_list = $class->getListShift();
    $line_list = $class->getListLine();
    //check data
    $i = 0;
    foreach ($line_list as $row) {
      $cek_data_production = $class->isDailyHeaderExist($row["line_id"], $date, $shift);
      if ($cek_data_production === true) {
        $line_list[$i]["color"] = "btn-pale-green";
      } else {
        $line_list[$i]["color"] = "btn-dark-blue";
      }
      $i++;
    }
    require(TEMPLATE_PATH . "/t_production_entry.php");
  }
}
