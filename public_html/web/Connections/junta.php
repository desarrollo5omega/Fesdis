<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
error_reporting(0);
$hostname_junta = "localhost";
$database_junta = "junta";
$username_junta = "root";
$password_junta = "";
$junta = mysql_pconnect($hostname_junta, $username_junta, $password_junta) or trigger_error(mysql_error(),E_USER_ERROR); 
?>