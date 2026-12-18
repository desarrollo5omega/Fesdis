<?php
define('DEFAULT_TITLE', 'FESDIS');// titulo general para toda la pagina
$config = array(); //


$config ['production']= array();
$config ['production']['db'] = array();
$config ['production']['db']['host'] ='localhost';
$config ['production']['db']['name'] ='fesdisco_bd';
$config ['production']['db']['user'] ='root';
$config ['production']['db']['password'] ='54gLadqqncRrbL9p';
$config ['production']['db']['port'] ='3306';
$config ['production']['db']['engine'] ='mysql';

$config ['staging']= array();
$config ['staging']['db'] = array();
$config ['staging']['db']['host'] ='localhost';
$config ['staging']['db']['name'] ='omegasol_omega_pruebas';
$config ['staging']['db']['user'] ='omegasol_omega_pruebas';
$config ['staging']['db']['password'] ='Admin.2008';
$config ['staging']['db']['port'] ='3306';
$config ['staging']['db']['engine'] ='mysql';

$config ['development']= array();
$config ['development']['db'] = array();
$config ['development']['db']['host'] ='localhost';
$config ['development']['db']['name'] ='fesdisco_bd';
$config ['development']['db']['user'] ='root';
$config ['development']['db']['password'] = '';
$config ['development']['db']['port'] ='3306';
$config ['development']['db']['engine'] ='mysql';

