<?php
ini_set( "error_reporting" , E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED & ~E_WARNING);
ini_set( "error_log" , "log/php-error.log" );
ini_set( "display_errors", true );

date_default_timezone_set( "Asia/Jakarta" );  // http://www.php.net/manual/en/timezones.php

define( "CLIENT", "001" );
define( "APP", "AISIN_IO");
define( "MACHINE", gethostname() );
define( "LOGIN_SESSION", "aisin-id" );
define( "PAGE_TITLE", "PULLING SYSTEM");
define( "FOOTER", "2022 &copy; PT. Aisin Indonesia Automotive");
define( "APP_DIR", "pulling");

$dbhost = "localhost";
$dbpass = "AisinBisaBanget@2023";
$dbname = "prd_report";
define("DB_DSN", "pgsql:host=$dbhost;port=5432;dbname=$dbname");
define( "DB_USERNAME", "postgres" );
define( "DB_PASSWORD", $dbpass );

//setting SQL Server AGDOCS
$sqlsrv_host = "10.80.27.196\\in_GIE,21433";
$sqlsrv_dbnm = "J922";
$sqlsrv_user = "guest_in";
$sqlsrv_pass = "in_1402!asn";
define("SQLSRV_DSN", "sqlsrv:Server=$sqlsrv_host;Database=$sqlsrv_dbnm");
define("SQLSRV_USERNAME", $sqlsrv_user);
define("SQLSRV_PASSWORD", $sqlsrv_pass);

define( "CLASS_PATH", "classes" );
define( "CONTROLLER_PATH", "controllers" );
define( "TEMPLATE_PATH", "templates" );

foreach (glob(CLASS_PATH."/*.php") as $filename){
  require( $filename );
}

function handleException( $exception ) {
  $data["error"] = $exception->getMessage();
  require( TEMPLATE_PATH . "/t_error.php" );
  error_log( $exception->getMessage() );
}
 
set_exception_handler( 'handleException' );
