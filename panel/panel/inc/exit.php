<?php
//Cierre de sesiones
session_start();
session_unset();
session_destroy();
//Redirección a la página de identificación
header("Location: ../login.php");
?>