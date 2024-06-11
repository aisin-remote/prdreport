<?php

ini_set("error_reporting", E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED & ~E_WARNING);
ini_set("error_log", "log/php-error.log");
ini_set("display_errors", true);

date_default_timezone_set("Asia/Jakarta");  // http://www.php.net/manual/en/timezones.php

include ("../db.php");

define("CLIENT", "001");
define("APP", "AISIN_IO");
define("MACHINE", gethostname());
define("LOGIN_SESSION", "aisin-id");
define("PAGE_TITLE", "PULLING SYSTEM");
define("FOOTER", "2022 &copy; PT. Aisin Indonesia Automotive");
define("APP_DIR", "pulling");

define("DB_DSN", "pgsql:host=$dbhost;port=5432;dbname=$dbname");
define("DB_USERNAME", "postgres");
define("DB_PASSWORD", $dbpass);

define("SQLSRV_DSN", "sqlsrv:Server=$sqlsrv_host;Database=$sqlsrv_dbnm");
define("SQLSRV_USERNAME", $sqlsrv_user);
define("SQLSRV_PASSWORD", $sqlsrv_pass);

define("CLASS_PATH", "classes");
define("CONTROLLER_PATH", "controllers");
define("TEMPLATE_PATH", "templates");

foreach (glob(CLASS_PATH . "/*.php") as $filename) {
  require( $filename );
}

function handleException($exception) {
  $data["error"] = $exception->getMessage();
  $cLog = new ErrorLog();
  $cLog->insertErrorQueryLog("Syntax Error", $exception->getMessage());
  if ($_SESSION["mode"] == "API") {
    $err_data["status"] = false;
    $err_data["message"] = $exception->getMessage();
    echo json_encode($err_data);
  } else {
    require( TEMPLATE_PATH . "/t_error.php" );
  }

  error_log($exception->getMessage());
}

set_exception_handler('handleException');
