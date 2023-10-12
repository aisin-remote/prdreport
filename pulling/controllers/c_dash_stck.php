<?php 
if($action == "dashboard_stock") {
  $template["group"] = "Home";
  $template["menu"] = "DASHBOARD STOCK DELIVERY";
  require( TEMPLATE_PATH . "/t_dash_stck.php" );
}
?>