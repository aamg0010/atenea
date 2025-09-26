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

include("inc/header.php");
if (isset($_POST['modo']))
{
	if ($_POST['modo']=='alta')
	{
		$manu="";
		if (isset($_FILES['manual']['name']) && strlen($_FILES['manual']['name'])>0) {
		    //Variables
		    $file = $_FILES['manual']['name'];
		    $tiempo = time();
		    $ext = strtolower(substr($file, strrpos($file,'.'), strlen($file)-1));
		    $documento = "M".$tiempo.$ext;
		    $ruta = "./docs/";
		  
		    //Intentamos crear el directorio de documentos, si no existiera previamente.
		    if (!file_exists($ruta)) {
		      @mkdir($ruta, 0777);
		      @chmod($ruta, 0777);
		    }  
		      
		    if(!is_writable($ruta)) {
		    	echo 'Error al subir el documento.<br />Faltan permisos de carpeta.<br />Path: '.$ruta.'<br />';
		    } 
		    else 
		    {
				//Subimos el archivo
				if (move_uploaded_file($_FILES['manual']['tmp_name'], $ruta.$documento)) {
					$manu=$ruta.$documento;
				} 
				else 
				{
					echo "Ha ocurrido un error al subir el documento.<br />Ruta completa: ".$ruta.$documento."<br />Fichero temporal: ".$_FILES['manual']['tmp_name']."<br />";
				}
			}
		}
		query("INSERT INTO modelos_ttrabajos (id,ttrabajo,manual) VALUES (".$_POST['id'].",".$_POST['trabajo'].",'".$manu."')",$lnk);
	}
	elseif ($_POST['modo']=='borralin')
	{
		list($modelo,$traba)=explode("-",$_POST['elem']);
		$re=fetch_array(query("SELECT * FROM modelos_ttrabajos WHERE id=".$modelo." AND ttrabajo=".$traba,$lnk));
		if (file_exists($re['manual']))
			@unlink($re['manual']);
		query("DELETE FROM modelos_ttrabajos WHERE id=".$modelo." AND ttrabajo=".$traba,$lnk);
	}
}
$conte="<table width=600 style='margin-left:40px;border: 1px solid;'><tr><td>Trabajo</td><td>Manual</td><td>Eliminar</td></tr>\n";
$qu=query("SELECT tt.nombre AS nombre, mt.ttrabajo AS id_trabajo, mt.id AS id_modelo, mt.manual AS manual FROM modelos_ttrabajos AS mt, trabajos_tipo AS tt WHERE tt.id=mt.ttrabajo AND mt.id=".$_POST['id']." ORDER BY tt.id",$lnk);
while ($ru=fetch_array($qu))
{
	if (strlen($ru['manual'])>0) $aux="<a href='".$ru['manual']."' target='_blank'><img src='images/documento.png' border=0></a>";
	$conte.="<tr><td>".$ru['nombre']."</td><td style='width:30px;'>".$aux."</td><td style='width:30px;'><img src='images/anular.png' id='".$ru['id_modelo']."-".$ru['id_trabajo']."' class='eliminartr' style='cursor:pointer;' /></td></tr>\n";
}
$conte.="</table>";
echo $conte;
?>