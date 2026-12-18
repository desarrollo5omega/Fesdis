<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
#ini_set("display_errors",1);
#error_reporting(E_ALL);

$hostname_eleccionesBBVA = "localhost";
$database_eleccionesBBVA = "fesdisco_elecciones";
$username_eleccionesBBVA = "fesdisco_elecciones";
$password_eleccionesBBVA = "4zpTqZsjq4m93GY";
$eleccionesBBVA = mysql_pconnect($hostname_eleccionesBBVA, $username_eleccionesBBVA, $password_eleccionesBBVA) or trigger_error(mysql_error(),E_USER_ERROR); 
?>