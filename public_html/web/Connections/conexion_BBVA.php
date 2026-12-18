<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"

$hostname_conexion_BBVA = "localhost";
$database_conexion_BBVA = "owstabsc_foe";
$username_conexion_BBVA = "owstabsc_userfoe";
$password_conexion_BBVA = "admin.2008";
$conexion_BBVA = mysql_pconnect($hostname_conexion_BBVA, $username_conexion_BBVA, $password_conexion_BBVA) or trigger_error(mysql_error(),E_USER_ERROR); 
?>