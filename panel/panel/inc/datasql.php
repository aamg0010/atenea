<?php
$SQLservidor = getenv('DB_HOST') ?: 'localhost';
$SQLusuario  = getenv('DB_USER') ?: 'root';
$SQLpassword = getenv('DB_PASS') ?: 'root';
$SQLbasedatos= getenv('DB_NAME') ?: 'magma';
?>