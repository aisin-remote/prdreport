<div id="layoutSidenav_nav">
  <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
    <div class="sb-sidenav-menu">
      <div class="just-padding">

        <div class="list-group list-group-root well">
          <a href="?action=home" class="list-group-item <?php if ($action == "home") {
            echo "active";
          } ?>"><i
              class="material-icons">home</i> Dashboard</a>
          <?php
          if (isset($_SESSION["MENUGROUP"])) {
            foreach ($_SESSION["MENUGROUP"] as $grp) {
              if ($grp["groupid"] == $menu_group) {
                echo '<a href="#item-' . $grp["groupid"] . '" class="list-group-item d-flex justify-content-between align-items-center" data-toggle="collapse" aria-expanded="true">' . $grp["groupdsc"] . '<span class="badge"><i class="material-icons">chevron_right</i></span></a>';
                echo '<div class="list-group collapse show" id="item-' . $grp["groupid"] . '">';
              } else {
                echo '<a href="#item-' . $grp["groupid"] . '" class="list-group-item d-flex justify-content-between align-items-center" data-toggle="collapse">' . $grp["groupdsc"] . '<span class="badge"><i class="material-icons">chevron_right</i></span></a>';
                echo '<div class="list-group collapse" id="item-' . $grp["groupid"] . '">';
              }

              foreach ($_SESSION["USERMENU"] as $menu) {
                if ($menu["groupid"] == $grp["groupid"]) {
                  $badge = "";
                  if ($menu["menuid"] == "T_NEW") {
                    $badge = '<span class="badge badge-danger ml-1 align-item-end">' . $badge_new . '</span>';
                  } else if ($menu["menuid"] == "T_PLAN_CLOSE") {
                    $badge = '<span class="badge badge-danger ml-1 align-item-end">' . $badge_list . '</span>';
                  } else if ($menu["menuid"] == "T_PLAN_CLOSE2") {
                    $badge = '<span class="badge badge-danger ml-1 align-item-end">' . $badge_list2 . '</span>';
                  } else if ($menu["menuid"] == "T_PLAN_CLOSE3") {
                    $badge = '<span class="badge badge-danger ml-1 align-item-end">' . $badge_list3 . '</span>';
                  } else if ($menu["menuid"] == "T_DECLINE") {
                    $badge = '<span class="badge badge-danger ml-1 align-item-end">' . $badge_dec . '</span>';
                  } else if ($menu["menuid"] == "T_CLOSE") {
                    $badge = '<span class="badge badge-danger ml-1 align-item-end">' . $badge_list4 . '</span>';
                  }
                  if ($action == strtolower($menu["menuid"])) {
                    echo '<a href="?action=' . $menu["menuid"] . '" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center active"><span class="">' . $menu["name1"] . '</span>'.$badge.'</a>';
                  } else {
                    echo '<a href="?action=' . $menu["menuid"] . '" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"><span class="">' . $menu["name1"] . '</span>'.$badge.'</a>';
                  }
                }
              }
              echo '</div>';
            }
          }
          ?>
        </div>

      </div>


    </div>
    <div class="sb-sidenav-footer">
      <div class="small">Logged in as:</div>
      <?php echo $_SESSION["USERNAME"]; ?>
    </div>
  </nav>
</div>