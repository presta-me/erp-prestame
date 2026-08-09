<?php

include 'conexion.php';

//conexion a la base de datos
$conect = new conexion();
$conect->set_host('db-terapps.cdl5vrlm2c73.us-east-1.rds.amazonaws.com');
$conect->set_engine('mysql');
$conect->set_bd('sms_masivos');
$conect->set_bduser('terappsc4');
$conect->set_bdpass('8WYF8hzj3z9SXLc4');
$conect->conectar();


$nit = $_POST["nit"];
$pesos = $_POST["peso"];
$seriaal = $_POST["serial"];

$conect->exec_sql("INSERT INTO erp_principal.bascula (nit,peso,ser) VALUES ('".$nit."','".$pesos."','".$seriaal."')");

?>
