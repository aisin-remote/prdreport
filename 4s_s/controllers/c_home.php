<?php
if ($action == "home") {
  $template["group"] = "Home";
  $template["menu"] = "Dashboard";
  $plant = new Plants();

  // --- Logika Penentuan List Tahun ---
  $currentYear = (int)date("Y"); // Sesuai instruksi Anda
  $startYear = $currentYear - 1; // Mulai dari 2025
  $endYear = $currentYear + 2;   // Sampai 2028
  
  $data["year_list"] = range($startYear, $endYear);

  if (isset($_GET["id"])) {
    $id = $_GET["id"];

    // if ($id == "mach") {
      $data["plantid"] = $plant->getById($id);
      $data["plant"] = $plant->getListA();
      require(TEMPLATE_PATH . "/t_home.php");
    // }
  } else {
    $data["plant"] = $plant->getListA();
    require(TEMPLATE_PATH . "/t_home.php");
  }
}
