<?php
ini_set("error_reporting", E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED & ~E_WARNING);
ini_set("error_log", "log/php-error.log");
ini_set("display_errors", true);

date_default_timezone_set("Asia/Jakarta");  // http://www.php.net/manual/en/timezones.php

include ("../db.php");

define("CLIENT", "001");
define("APP", "AISIN_EMTE");
define("MACHINE", gethostname());
define("LOGIN_SESSION", "aisin-id");
define("PAGE_TITLE", "ORDER REPAIR");
define("FOOTER", "2023 &copy; PT. Aisin Indonesia Automotive");
define("APP_DIR", "mte_el");

define( "DB_DSN", "pgsql:host=$dbhost;port=5432;dbname=$dbname");
define( "DB_USERNAME", "postgres" );
define( "DB_PASSWORD", $dbpass );
define( "DB_SCHEMA", "emte");

define("SATO_DSN", "mysql:host=$sato_host;dbname=$sato_dbnm");
define("SATO_USERNAME", $sato_user );
define("SATO_PASSWORD", $sato_pass );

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
