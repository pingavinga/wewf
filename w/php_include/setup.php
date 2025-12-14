<?php

if( IsSet($sp['no_loc']) )
{
  $sp['imgfiles'] = $_SERVER['DOCUMENT_ROOT'].'/img/news/';
  $sp['imgwww'] = 'img/news/';
} else {
	// локально
}

function DB_conn()
{
	global $sp;

	if( IsSet($sp['no_loc']) )
	{
		$db_host = 'localhost';
		$db_name = '***';
		$db_user = '***';
		$db_pw = '***';
		$db_port = 3306;
		$db_charset = 'utf8mb4';
	} else {
		// локально
	}

	error_reporting(0);
	mysqli_report(MYSQLI_REPORT_OFF);	
	$sp['db'] = new mysqli( $db_host, $db_user, $db_pw, $db_name, $db_port );
	
	if ( $sp['db']->connect_error ) return false;

	$sp['db']->set_charset( $db_charset );
	$sp['db']->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);

	return true;
}

$sp['usv'] = array(
    "us1" => "63f6ecc622b78ccad8328570f3***",
    "us2" => "0bfa19afbdd6dbf351a1007***",    
    "us3" => "5a207b4b01a4c170bd90b19***",
    "us4" => "8105e0c40ca3f3d2b04bc15***",
);

?>