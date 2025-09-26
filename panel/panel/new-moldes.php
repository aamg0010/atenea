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
$txttitulo = $text[111];

$language = array(
  "ESP" => "Espa&ntilde;ol"
);

//Validacion de envios...
$_POST = stripsV2($_POST);

//Recibimos el Identificador
if(isset($_REQUEST['ncod']) && strlen($_REQUEST['ncod'])>0) {
  $id = $_REQUEST['ncod'];
  $modo = "mod";
  $txttitulo = $text[112];
}

//Comprobamos si son altas o modificaciones
if(isset($_POST['modo'])) {
  //Comprobacion de datos
  if(isset($_POST['codigo'])) {

    $codigo = $_POST['codigo'];
    if (isset($_POST['tipo']) && $_POST['tipo']!="")
      $tipo = $_POST['tipo'];
    else
      $tipo=$_POST['stipo'];
    $descrip = $_POST['descripcion'];
    $tag = $_POST['tag'];
    $piezas = $_POST['piezas'];
    //Alta de usuarios
    if($_POST['modo']=="alta") {
      query("INSERT INTO moldes (codigo,tipo,descripcion,tag, piezas) VALUES (\"".$codigo."\",\"".$tipo."\",\"".$descrip."\",\"".$tag."\",".$piezas.")",$lnk);
      $alert.= $text[26];
      $redir = "Ok";
    } elseif($_POST['modo']=="mod") 
    {
      query("UPDATE moldes SET codigo = \"".$codigo."\", tipo=\"".$tipo."\",descripcion=\"".$descrip."\",tag = \"".$tag."\", piezas = ".$piezas." WHERE id = \"".$id."\"",$lnk);
      $alert.= $text[26];
      $redir = "Ok";
    }
  }
}

//Carga de datos si el identificador tiene valor
if($id!="") {
  $Tuser = fetch_array(query("SELECT * FROM moldes WHERE id = \"".$id."\" LIMIT 1",$lnk));
  $codigo = $Tuser['codigo'];
  $tipo = $Tuser['tipo'];
  $descrip = $Tuser['descripcion'];
  $tag = $Tuser['tag'];
  $piezas = $Tuser['piezas'];
} else {
  //Opciones por defecto
  $codigo = "";
  $tipo = "";
  $descrip = "";
  $tag = "";
  $piezas=1;
}

require("inc/doctype.php");
?>
<h1><?php echo $txttitulo; ?></h1>

<fieldset>
 <form method="POST" action="new-moldes.php<?php if($id!="") echo "?ncod=".$id; ?><?php if(function_exists('csrf_input')){ csrf_input(); } ?>" enctype="multipart/form-data" id='moldes' name='moldes' autocomplete="off">
	<div class="box710">
		<span class="icono molde"><span><?php echo $text[113]; ?>:</span></span>
		<div class="campos">
			<label><span id='title'>C&oacute;digo:</span> 
				<input type="text" value="<?php echo $codigo; ?>" name="codigo" style='width:250px; !important' /></label>
      <label><span id='title'>Tipo:</span> 
        <input type="text" value="" name="tipo" style='width:250px; !important'/><select name='stipo' id='stipo' style='width:250px; !important'>
          <?php
            $qu=query("SELECT DISTINCT tipo FROM moldes ORDER BY tipo",$lnk);
            while ($ru=fetch_array($qu))
            {
              if ($tipo==$ru['tipo']) $sele=" SELECTED "; else $sele="";
              echo "<option value='".$ru['tipo']."' ".$sele.">".$ru['tipo']."</option>\n";
            }
          ?>
        </select></label>
      <label><span id='title'>Descripci&oacute;n</span> 
        <textarea name="descripcion" rows=10 cols=80><?php echo $descrip; ?></textarea></label>
      <label><span id='title'>Nº de piezas</span> 
        <input type="text" value="<?php echo $piezas; ?>" name="piezas" /></label>
      <label><span id='title'>Tag</span> 
        <input type="text" value="<?php echo $tag; ?>" name="tag" /></label>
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
  echo "setTimeout(function(){ document.location.href = 'mod-moldes.php';},2100);";
}
?>
</script>
<?php
require("inc/footer.php");
?>