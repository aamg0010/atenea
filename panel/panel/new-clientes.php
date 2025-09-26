<?php
include_once(__DIR__ . '/inc/csrf.php');
csrf_validate();

require("inc/header.php");

//Variables
$id = "";
$modo = "alta";
$alert = "";
$redir = "";
$classaviso = "aviso";
$txttitulo = $text[103];

$language = array(
  "ESP" => "Espa&ntilde;ol"
);

//Validacion de envios...
$_POST = stripsV2($_POST);

//Recibimos el Identificador
if(isset($_REQUEST['ncod']) && strlen($_REQUEST['ncod'])>0) {
  $id = $_REQUEST['ncod'];
  $modo = "mod";
  $txttitulo = $text[104];
}

//Comprobamos si son altas o modificaciones
if(isset($_POST['modo'])) {
  //Comprobacion de datos
  if(isset($_POST['nombre'])) {

    $nombre = $_POST['nombre'];
    $codificacion = $_POST['codificacion'];
    $cif = $_POST['cif'];
    //Alta de usuarios
    if($_POST['modo']=="alta") {
      query("INSERT INTO clientes (nombre,codificacion,cif) VALUES (\"".$nombre."\",\"".$codificacion."\",\"".$cif."\")",$lnk);
      $alert.= $text[26];
      $redir = "Ok";
    } elseif($_POST['modo']=="mod") 
    {
      query("UPDATE clientes SET nombre = \"".$nombre."\", codificacion=\"".$codificacion."\",cif = \"".$cif."\" WHERE id = \"".$id."\"",$lnk);
      $alert.= $text[26];
      $redir = "Ok";
    }
  }
}

//Carga de datos si el identificador tiene valor
if($id!="") {
  $Tuser = fetch_array(query("SELECT * FROM clientes WHERE id = \"".$id."\" LIMIT 1",$lnk));
  $nombre = $Tuser['nombre'];
  $codificacion = $Tuser['codificacion'];
  $cif = $Tuser['cif'];
} else {
  //Opciones por defecto
  $nombre = "";
  $codificacion = "";
  $cif = "";
}

require("inc/doctype.php");
?>
<h1><?php echo $txttitulo; ?></h1>

<fieldset>
 <form method="POST" action="new-clientes.php<?php if($id!="") echo "?ncod=".$id; ?><?php if(function_exists('csrf_input')){ csrf_input(); } ?>" enctype="multipart/form-data" id='clientes' name='clientes' autocomplete="off">
	<div class="box710">
		<span class="icono address"><span><?php echo $text[105]; ?>:</span></span>
		<div class="campos">
			<label><span id='title'>Nombre:</span> 
				<input type="text" value="<?php echo $nombre; ?>" name="nombre" /></label>
      <label><span id='title'>Codificación</span> 
        <input type="text" value="<?php echo $codificacion; ?>" name="codificacion" /></label>
      <label><span id='title'>Cif</span> 
        <input type="text" value="<?php echo $cif; ?>" name="cif" /></label>
		</div>
	</div>
  
  
  <div class='<?php echo $classaviso; ?>'><?php echo $alert; ?></div>
  <div class='boton'><input type="submit" name="enviar" class="<?php echo $modo.$_SESSION['lenguaje']; ?>" value="&nbsp;" /></div>
  <input type="hidden" name="modo" value="<?php echo $modo; ?>" />
  <input type="hidden" name="ncod" value="<?php echo $id; ?>" />
 </form>
</fieldset>
<script language='javascript'>
setTimeout(function(){
	$(".aviso").fadeOut("slow");
}, 2000);
<?php
if($redir=="Ok") {
  echo "setTimeout(function(){ document.location.href = 'mod-clientes.php';},2100);";
}
?>
</script>
<?php
require("inc/footer.php");
?>