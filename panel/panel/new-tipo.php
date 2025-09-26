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
$txttitulo = $text[115];

$language = array(
  "ESP" => "Espa&ntilde;ol"
);

//Validacion de envios...
$_POST = stripsV2($_POST);

//Recibimos el Identificador
if(isset($_REQUEST['ncod']) && strlen($_REQUEST['ncod'])>0) {
  $id = $_REQUEST['ncod'];
  $modo = "mod";
  $txttitulo = $text[116];
}

//Comprobamos si son altas o modificaciones
if(isset($_POST['modo'])) {
  //Comprobacion de datos
  if(isset($_POST['nombre'])) {

    $nombre = $_POST['nombre'];
    $molde = $_POST['molde'];
    $elemento=$_POST['elemento'];
    $maquina=$_POST['maquina'];
    //Alta de usuarios
    if($_POST['modo']=="alta") {
      query("INSERT INTO trabajos_tipo (nombre,molde,elemento, maquina) VALUES (\"".$nombre."\",".$molde.",\"".$elemento."\",\"".$maquina."\")",$lnk);
      $alert.= $text[26];
      $redir = "Ok";
    } elseif($_POST['modo']=="mod") 
    {
      query("UPDATE trabajos_tipo SET nombre = \"".$nombre."\", molde=".$molde.",elemento = \"".$elemento."\", maquina=\"".$maquina."\" WHERE id = \"".$id."\"",$lnk);
      $alert.= $text[26];
      $redir = "Ok";
    }
  }
}

//Carga de datos si el identificador tiene valor
if($id!="") {
  $Tuser = fetch_array(query("SELECT * FROM trabajos_tipo WHERE id = \"".$id."\" LIMIT 1",$lnk));
  $nombre = $Tuser['nombre'];
  $molde = $Tuser['molde'];
  $elemento = $Tuser['elemento'];
  $maquina = $Tuser['maquina'];
} else {
  //Opciones por defecto
  $nombre = "";
  $molde = 0;
  $elemento = "Pieza";
  $maquina = "No";
}

require("inc/doctype.php");
?>
<h1><?php echo $txttitulo; ?></h1>

<fieldset>
 <form method="POST" action="new-tipo.php<?php if($id!="") echo "?ncod=".$id; ?><?php if(function_exists('csrf_input')){ csrf_input(); } ?>" enctype="multipart/form-data" id='tipo' name='tipo' autocomplete="off">
	<div class="box710">
		<span class="icono tipotrabajo"><span><?php echo $text[117]; ?>:</span></span>
		<div class="campos">
			<label><span id='title'>Nombre:</span> 
				<input type="text" value="<?php echo $nombre; ?>" name="nombre" /></label>
      <label><span id='title'>Capturar molde/utillaje:</span> 
        <select name="molde">
          <option value='0' <?php if ($molde==0) echo "SELECTED"; ?>>No capturar</option>
          <option value='1' <?php if ($molde==1) echo "SELECTED"; ?>>Capturar, no obligatorio</option>
          <option value='2' <?php if ($molde==2) echo "SELECTED"; ?>>Capturar, obligatorio</option>
        </select></label>
      <label><span id='title'>Tipo de elemento:</span> 
        <select name="elemento">
          <option value='Pieza' <?php if ($elemento=="Pieza") echo "SELECTED"; ?>>Pieza</option>
          <option value='Varias piezas' <?php if ($elemento=="Varias piezas") echo "SELECTED"; ?>>Varias piezas</option>
          <option value='Paquete' <?php if ($elemento=="Paquete") echo "SELECTED"; ?>>Paquete</option>
          <option value='Mat primas' <?php if ($elemento=="Mat primas") echo "SELECTED"; ?>>Mat primas</option>
        </select></label>
      <label><span id='title'>Capturar máquina</span>
        <select name='maquina' id='maquina'>
          <option value="No">No</option>
          <?php
          $qq=query("SELECT DISTINCT tipo FROM maquinas ORDER BY tipo",$lnk);
          while ($rr=fetch_array($qq))
          {
            if ($rr['tipo']==$maquina) $anya=" SELECTED "; else $anya="";
            echo "<option value='".$rr['tipo']."' ".$anya.">".$rr['tipo']."</option>\n";
          }
          ?>
        </select>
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