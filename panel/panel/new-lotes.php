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
$txttitulo = $text[107];

$language = array(
  "ESP" => "Espa&ntilde;ol"
);

//Validacion de envios...
$_POST = stripsV2($_POST);

//Recibimos el Identificador
if(isset($_REQUEST['ncod']) && strlen($_REQUEST['ncod'])>0) {
  $id = $_REQUEST['ncod'];
  $modo = "mod";
  $txttitulo = $text[108];
}

//Comprobamos si son altas o modificaciones
if(isset($_POST['modo'])) {
  //Comprobacion de datos
  if(isset($_POST['lote'])) {

    $lote = $_POST['lote'];
    if (strlen($_POST['producto'])>0)
      $producto = $_POST['producto'];
    else
      $producto = $_POST['sproducto'];
    if (isset($_POST['activo']))
      $activo = 1;
    else
      $activo=0;
    //Alta de usuarios
    if($_POST['modo']=="alta") {
      query("INSERT INTO lotes (lote,producto,activo) VALUES (\"".$lote."\",\"".$producto."\",".$activo.")",$lnk);
      $alert.= $text[26];
      $redir = "Ok";
    } elseif($_POST['modo']=="mod") 
    {
      query("UPDATE lotes SET lote = \"".$lote."\", producto=\"".$producto."\",activo = ".$activo." WHERE id = \"".$id."\"",$lnk);
      $alert.= $text[26];
      $redir = "Ok";
    }
  }
}

//Carga de datos si el identificador tiene valor
if($id!="") {
  $Tuser = fetch_array(query("SELECT * FROM lotes WHERE id = \"".$id."\" LIMIT 1",$lnk));
  $lote = $Tuser['lote'];
  $producto = $Tuser['producto'];
  $activo = $Tuser['activo'];
} else {
  //Opciones por defecto
  $lote = "";
  $producto = "";
  $activo = 1;
}

require("inc/doctype.php");
?>
<h1><?php echo $txttitulo; ?></h1>

<fieldset>
 <form method="POST" action="new-lotes.php<?php if($id!="") echo "?ncod=".$id; ?><?php if(function_exists('csrf_input')){ csrf_input(); } ?>" enctype="multipart/form-data" id='lotes' name='lotes' autocomplete="off">
	<div class="box710">
		<span class="icono rollo"><span><?php echo $text[109]; ?>:</span></span>
		<div class="campos">
			<label><span id='title'>Lote:</span> 
				<input type="text" value="<?php echo $lote; ?>" name="lote" /></label>
      <label><span id='title'>Producto</span> 
        <input type='text' name="producto" style='width:250px; !important' /><select name='sproducto' id='sproducto' style='width:250px; !important'>
          <?php
            $qu=query("SELECT DISTINCT producto FROM lotes ORDER BY producto",$lnk);
            while ($ru=fetch_array($qu))
            {
              if ($producto==$ru['producto']) $sele=" SELECTED "; else $sele="";
              echo "<option value='".$ru['producto']."' ".$sele.">".$ru['producto']."</option>\n";
            }
          ?>
        </select></label>
      <label><span id='title'>Activo</span> 
        <input type="checkbox" name="activo" <?php if ($activo==1) echo "CHECKED"; ?> /></label>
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

</script>
<?php
require("inc/footer.php");
?>