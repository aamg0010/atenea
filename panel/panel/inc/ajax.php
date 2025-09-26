<?php
@session_start();
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Content-type: text/html; charset=utf-8");
ini_set("error_reporting", E_ALL);
ini_set("display_errors", 0); 
/************************ 
    CONSTANTES 
/************************/  
include("connect.php");
include("functions.php");
/************************
	FUNCIONES
/************************/

//Cargas
function delFoto($id,$lnk) {
  $result = "";

  //Borramos el archivo si existia
  $Qfileexists = query("SELECT foto FROM galeria WHERE Id = \"".$id."\" LIMIT 1",$lnk);
  if(num_rows($Qfileexists)>0) {
    $Ffileexists = fetch_array($Qfileexists);
    if(file_exists("../.".$Ffileexists['foto'])) {
      unlink("../.".$Ffileexists['foto']);
    }
  }

  //Borramos el registro
  query("DELETE FROM galeria WHERE Id = \"".$id."\" LIMIT 1",$lnk);
  
  return $result;
}
/***********************************
	ADMINISTRAR VARIABLES RECIBIDAS
/***********************************/
if(!isset($_REQUEST['action'])){
  header("Location: ../index.php");
} else {
  if ($_REQUEST['action']!="") $action = $_REQUEST['action']; else $action = "0";
  
  /**********************
   * Case 0: Nada
   * Case 1: Borra una imagen del directorio y del registro
   **********************/              
  
  /*################ SWITCH DE CONTROL #################*/
  switch ($action) {
    case "1":
      echo delFoto($_REQUEST['idfoto'], $lnk);
      break;
    default:
      break;
  }
}
?>