<?php
include_once(__DIR__ . '/security.php');

@session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: text/html; charset=utf-8');

require("inc/connect.php");
if(isset($_SESSION['lenguaje']) && $_SESSION['lenguaje']!="ESP") require("inc/translate".$_SESSION['lenguaje'].".php");
  else require("inc/translate.php");
require("inc/functions.php");
/*********************************************
 * Comprobamos que este identificado         *
 ********************************************/
if(isset($_SESSION['idusr'],$_SESSION['nivel'],$_SESSION['estado'],$_SESSION['lenguaje'])) {
  $testUSER = fetch_array(query("SELECT nivel, estado, lenguaje FROM menusers WHERE id = \"".$_SESSION['idusr']."\" LIMIT 1",$lnk));
  
  //Comprobamos si tienen todavia los mismos privilegios o han cambiado
  if($_SESSION['nivel']!=$testUSER['nivel']) {$_SESSION['nivel'] = $testUSER['nivel'];}
  if($_SESSION['estado']!=$testUSER['estado']) {$_SESSION['estado'] = $testUSER['estado'];}
  if($_SESSION['lenguaje']!=$testUSER['lenguaje']) {$_SESSION['lenguaje'] = $testUSER['lenguaje'];}
  
  //Comprobamos si siguen activos
  if($_SESSION['nivel']<50 || $_SESSION['estado']!=1) {
    header("Location: inc/exit.php");
  }
} else {
  header("Location: inc/exit.php");
}
/*********************************************
 * Carga de datos de empresa                 *
 ********************************************/
$DE = fetch_array(query("SELECT * FROM datempresa LIMIT 1",$lnk));
?>