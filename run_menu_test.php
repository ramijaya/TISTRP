<?php
session_start();
$_SESSION['user'] = array(
    'nid' => 10,
    'cid_mcoy' => 1,
    'cname' => 'Afrizal',
    'cusername' => 'afrizal',
    'ccompany' => 'Test Company',
    'cmenugranter' => 'DIREKSI',
    'dlogged' => date('H:i:s - d F Y'),
    'cip' => '127.0.0.1',
    'nstatus' => 3,
    'nid_base_currency' => 1,
    'ccoa4_location' => '',
    'ccoa4_departement' => '',
    'ccoa4_warehouse' => '',
    'ubudget' => 0,
    'uhrd' => 0,
    'uplanner' => 0,
    'handover' => 0,
    'lockhr' => 0,
    'access' => 'db,',
    'boss' => '',
);
$_SESSION['logkode']='tisbbp';
$_SESSION['gmenu']=99;
$_SESSION['submenu']='';
$_GET['gmenu']=99;
$_GET['page']='';
ob_start();
include 'c:/AppServ/www/tisbbp/index.php';
echo ob_get_clean();
