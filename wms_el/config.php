<?php
ini_set("error_reporting", E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED & ~E_WARNING);
ini_set("error_log", "log/php-error.log");
ini_set("display_errors", true);

date_default_timezone_set("Asia/Jakarta");  // http://www.php.net/manual/en/timezones.php

include ("../db.php");

define("CLIENT", "001");
define("APP", "AISIN_WMS");
define("MACHINE", gethostname());
define("LOGIN_SESSION", "aisin-id");
define("PAGE_TITLE", "INVENTORY MANAGEMENT SYSTEM");
define("FOOTER", "2022 &copy; PT. Aisin Indonesia Automotive");
define("APP_DIR", "wms_el");

define("DB_DSN", "pgsql:host=$dbhost;port=5432;dbname=$dbname");
define( "DB_USERNAME", "postgres" );
define( "DB_PASSWORD", $dbpass );

// define("DB_DSN1", "oci:dbname=172.18.21.50/profiler");
// define( "DB_USERNAME1", "fujiadmin" );
// define( "DB_PASSWORD1", "fujiadmin");

define("CLASS_PATH", "classes");
define("CONTROLLER_PATH", "controllers");
define("TEMPLATE_PATH", "templates");

foreach (glob(CLASS_PATH . "/*.php") as $filename) {
  require($filename);
}

function handleException($exception)
{
  $data["error"] = $exception->getMessage();
  require(TEMPLATE_PATH . "/t_error.php");
  error_log($exception->getMessage());
}

set_exception_handler('handleException');
