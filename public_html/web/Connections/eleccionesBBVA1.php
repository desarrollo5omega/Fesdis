<?php
$v=1.02;
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
$hostname_eleccionesBBVA = "localhost";
$database_eleccionesBBVA = "owstabsc_felevapan";
$username_eleccionesBBVA = "owstabsc_felevap";
$password_eleccionesBBVA = "Omega2013";
$eleccionesBBVA = mysql_pconnect($hostname_eleccionesBBVA, $username_eleccionesBBVA, $password_eleccionesBBVA) or trigger_error(mysql_error(),E_USER_ERROR); 
?>