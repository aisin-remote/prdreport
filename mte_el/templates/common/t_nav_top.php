<nav class="sb-topnav navbar navbar-expand navbar-dark shadow-sm" style="background-color: #003566;">
  <a class="navbar-brand" href="../"><img src="media/images/logo-aisin.png" height="30" alt=""/></a>

  <?php if (isset($_SESSION[LOGIN_SESSION])) { ?>
    <button class="btn btn-link btn-sm order-1 order-lg-0" id="sidebarToggle" href="#"><i class="material-icons text-24px">menu</i></button>
    <!-- Navbar Search-->
    <ul class="navbar-nav ml-auto ml-md-0">
      <li class="nav-item">
        <a class="nav-link" href="?action=home"><?php echo PAGE_TITLE; ?></a>
      </li>
    </ul>

    <div class="d-none d-md-inline-block form-inline mx-auto">
      &nbsp;
    </div>
    <!-- Navbar-->

    <ul class="navbar-nav ml-auto ml-md-0">
      <?php if ($action == "home") { ?>
        <li class="nav-item">
          <button class="btn nav-link btn-link my-sm-0 " id="fs-btn"><i class="material-icons text-24px">fullscreen</i></button>
        </li>
      <?php } ?>
      <li class="nav-item">
        <a class="nav-link" href="?action=profile" data-toggle="tooltip" data-placement="bottom" title="Profile"><i class="material-icons text-24px">account_circle</i></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="?action=logout" data-toggle="tooltip" data-placement="bottom" title="Log Out"><i class="material-icons text-24px">logout</i></a>
      </li>
    </ul>
  <?php } ?>
</nav>