<?php

$__allowedExt = ['jpg','jpeg','png','pdf'];
$__allowedMime = ['image/jpeg','image/png','application/pdf'];
$__maxSize = 5*1024*1024;
if (isset($_FILES['userfile']) && is_array($_FILES['userfile'])) {
  $f = $_FILES['userfile'];
  if ($f['error'] !== UPLOAD_ERR_OK) { die('Subida inválida'); }
  $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
  if (!in_array($ext, $__allowedExt)) { die('Extensión no permitida'); }
  $fi = new finfo(FILEINFO_MIME_TYPE);
  $mime = $fi->file($f['tmp_name']);
  if (!in_array($mime, $__allowedMime)) { die('MIME no permitido'); }
  if ($f['size'] > $__maxSize) { die('Archivo demasiado grande'); }
}

include_once(__DIR__ . '/inc/csrf.php');
csrf_validate();

@session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: text/html; charset=utf-8');

require("inc/connect.php");

if (isset($_FILES['userfile']['name']) && strlen($_FILES['userfile']['name'])>0 && isset($_SESSION['id_elemento']) && strlen($_SESSION['id_elemento'])>0 && $_SESSION['id_elemento']!=0) {
  //Variables
  $file = $_FILES['userfile']['name'];
  $tiempo = mktime();
  $ext = strtolower(substr($file, strrpos($file,'.'), strlen($file)-1));
  $foto = "F".$tiempo.$ext;
  $ruta = "./fotos/".$_SESSION['tipo_elemento']."/";
  
  //Comenzamos a filtrar       
  //Intentamos crear el directorio de thumbnails, si no existiera previamente.
  if (!file_exists(".".$ruta)) {
    @mkdir(".".$ruta, 0777);
    @chmod(".".$ruta, 0777);
  }
      
  if(!is_writable(".".$ruta)) {
    echo 'You can not upload the file to the specified directory.<br />Permission denied.<br />Path: .'.$ruta.'<br />';
    break;
  }

  //Subimos el archivo
  if (move_uploaded_file($_FILES['userfile']['tmp_name'], ".".$ruta.$foto)) {
    $fto = $ruta.$foto;
    
    query("INSERT INTO galeria (id_elemento,tipo_elemento, foto) VALUES (\"".$_SESSION['id_elemento']."\",\"".$_SESSION['tipo_elemento']."\", \"".$fto."\")",$lnk);
    $id_foto = mysql_insert_id();

    //Mensaje informativo
    echo ".".$fto."|".$id_foto;
    //echo ".".$fto;
  } else {
    echo "Error ocurrido subiendo la foto.<br />";
    echo "Full Directory: .".$ruta.$foto."<br />";
    echo "Temp File: ".$_FILES['userfile']['tmp_name']."<br />"; 
  }
} else {
  echo "0";
}
?>