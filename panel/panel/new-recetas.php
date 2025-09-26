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
$txttitulo = $text[121];

$language = array(
  "ESP" => "Espa&ntilde;ol"
);

//Validacion de envios...
$_POST = stripsV2($_POST);

//Recibimos el Identificador
if(isset($_REQUEST['ncod']) && strlen($_REQUEST['ncod'])>0) {
  $id = $_REQUEST['ncod'];
  $modo = "mod";
  $txttitulo = $text[122];
}
if ($id!="")
  $iden=$id;
else
  $iden=1;
$qu=query("SELECT lin,param FROM recetas_param WHERE id_receta=".$iden." ORDER BY lin",$lnk);
while ($ru=fetch_array($qu))
{
  $params[$ru['lin']]=$ru['param'];
}

//Comprobamos si son altas o modificaciones
if(isset($_POST['modo'])) {
  //Comprobacion de datos
  if(isset($_POST['nombre'])) {

    $nombre = $_POST['nombre'];
    //Alta de usuarios
    if($_POST['modo']=="alta") {
      query("INSERT INTO recetas (nombre) VALUES (\"".$nombre."\")",$lnk);
      $id=last_id($lnk);
      foreach($params AS $key => $value)
        query ("INSERT INTO recetas_param (id_receta, lin, param, valores) VALUES (".$id.", ".$key.", '".$value."', ".$_POST['VAL'.$key].")",$lnk);
      $alert.= $text[26];
      $redir = "Ok";
    } elseif($_POST['modo']=="mod") 
    {
      query("UPDATE recetas SET nombre='".$nombre."' WHERE id=".$id,$lnk);
      foreach($params AS $key => $value)
        query("UPDATE recetas_param SET valores=".$_POST['VAL'.$key]." WHERE id_receta=".$id." AND lin=".$key,$lnk);
      $alert.= $text[26];
      $redir = "Ok";
    }
  }
}

//Carga de datos si el identificador tiene valor
if($id!="") {
  $Tuser = fetch_array(query("SELECT * FROM recetas WHERE id = \"".$id."\" LIMIT 1",$lnk));
  $nombre = $Tuser['nombre'];
  $qu=query("SELECT lin, valores FROM recetas_param WHERE id_receta=".$id." ORDER BY lin",$lnk);
  while ($ru=fetch_array($qu))
  {
    $vals[$ru['lin']]="".$ru['valores']."";
  }
} else {
  //Opciones por defecto
  $nombre = "";
  foreach ($params as $key => $value) {
    $vals[$key]="0";
  }
}

require("inc/doctype.php");
?>
<h1><?php echo $txttitulo; ?></h1>

<fieldset>
 <form method="POST" action="new-recetas.php<?php if($id!="") echo "?ncod=".$id; ?><?php if(function_exists('csrf_input')){ csrf_input(); } ?>" enctype="multipart/form-data" id='recetas' name='recetas' autocomplete="off">
	<div class="box710">
		<span class="icono rollo"><span><?php echo $text[124]; ?>:</span></span>
		<div class="campos">
			<label><span id='title'>Nombre:</span> 
				<input type="text" value="<?php echo $nombre; ?>" name="nombre" /></label>
		</div>
	</div>
  <div class="box710">
    <span class="icono"><span><?php echo $text[125]; ?>:</span></span>
    <div class="campos">
      <?php
      foreach ($params as $key => $value) {
        echo "<label><span id='title'>".$value.":</span>";
        echo "<input type='text' value='".$vals[$key]."' name='VAL".$key."' /></label>";
      }
      ?>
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
  echo "setTimeout(function(){ document.location.href = 'mod-recetas.php';},2100);";
}
?>
</script>
<?php
require("inc/footer.php");
?>