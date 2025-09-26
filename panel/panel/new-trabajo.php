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
$txttitulo = $text[136];

$language = array(
  "ESP" => "Espa&ntilde;ol"
);

//Validacion de envios...
$_POST = stripsV2($_POST);

//Recibimos el Identificador
if(isset($_REQUEST['ncod']) && strlen($_REQUEST['ncod'])>0) {
  $id = $_REQUEST['ncod'];
  $modo = "mod";
  $txttitulo = $text[137];
}

//Comprobamos si son altas o modificaciones
if(isset($_POST['modo'])) {
  //Comprobacion de datos
  if(isset($_POST['modelo'])) {

    $modelo = $_POST['modelo'];
    
  }
}


require("inc/doctype.php");
?>
<h1><?php echo $txttitulo; ?></h1>

<fieldset>
 <form method="POST" action="new-trabajo.php<?php if($id!="") echo "?ncod=".$id; ?><?php if(function_exists('csrf_input')){ csrf_input(); } ?>" enctype="multipart/form-data" id='trabajo' name='trabajo' autocomplete="off">
	<div class="box710">
		<span class="icono trabajo"><span><?php echo $text[138]; ?>:</span></span>
		<div class="campos">
			<label><span id='title'>Nombre/tag:</span> 
				<input type="text" value="<?php echo $maquina; ?>" name="maquina" style='width:250px; !important' /></label>
      <label><span id='title'>Tipo:</span> 
        <input type="text" value="" name="tipo" style='width:250px; !important'/><select name='stipo' id='stipo' style='width:250px; !important'>
          <?php
            $qu=query("SELECT DISTINCT tipo FROM maquinas ORDER BY tipo",$lnk);
            while ($ru=fetch_array($qu))
            {
              if ($tipo==$ru['tipo']) $sele=" SELECTED "; else $sele="";
              echo "<option value='".$ru['tipo']."' ".$sele.">".$ru['tipo']."</option>\n";
            }
          ?>
        </select></label>
		</div>
	</div>
  
  
  <div class='<?php echo $classaviso; ?>'><?php echo $alert; ?></div>
  <div class='boton'><input type="submit" name="enviar" class="<?php echo $modo.$_SESSION['lenguaje']; ?>" value="&nbsp;" /></div>
  <input type="hidden" name="modo" value="<?php echo $modo; ?>" />
  <input type="hidden" name="ncod" value="<?php echo $maquina; ?>" />
 </form>
</fieldset>
<script language='javascript'>
setTimeout(function(){
	$(".aviso").fadeOut("slow");
}, 2000);
<?php
if($redir=="Ok") {
  echo "setTimeout(function(){ document.location.href = 'mod-maquina.php';},2100);";
}
?>
</script>
<?php
require("inc/footer.php");
?>