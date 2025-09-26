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
$txttitulo = $text[27];
$permisos = array(
  100 => $text[22],
  50 => $text[23]
);
$stats = array(
  1 => $text[24],
  0 => $text[25]
);
$language = array(
  "ESP" => "Espa&ntilde;ol"
);

//Validacion de envios...
$_POST = stripsV2($_POST);

//Recibimos el Identificador
if(isset($_REQUEST['ncod']) && strlen($_REQUEST['ncod'])>0) {
  $id = $_REQUEST['ncod'];
  $modo = "mod";
  $txttitulo = $text[54];
}

if(isset($_REQUEST['pag']) && strlen($_REQUEST['pag'])>0) $pag = $_REQUEST['pag']; else $pag = 1;

//Comprobamos si son altas o modificaciones
if(isset($_POST['modo'])) {
  //Comprobacion de datos
  if(isset($_POST['nombre'])) {

    $DataN = $_POST['nombre'];
    $tag = $_POST['tag'];
    if (isset($_POST['alta']))
      $alta = "1";
    else
      $alta="0";
    if (isset($_POST['user']))
    {
      $DataU = $_POST['user'];
      $DataP = $_POST['passhidden'];
      $DataN2 = $_POST['nivel'];
      $DataE = $_POST['estado'];
    }
    else
    {
      $DataU = "";
      $DataP = "";
      $DataN2 = "50";
      $DataE = "";
    }
    $DataL = "ESP";    

    //Alta de usuarios
    if($_POST['modo']=="alta") {
      //Comprobamos que el usuario no esté dado ya de alta entre todos los usuarios
      if ($DataU!="")
        $QTest1 = query("SELECT * FROM menusers WHERE user = \"".$DataU."\"",$lnk);
      else
        $QTest1 = query("SELECT * FROM menusers WHERE nombre = \"".$DataN."\"",$lnk);
      if(num_rows($QTest1)==0) {
        query("INSERT INTO menusers (nombre,tag,user,pass,nivel,estado,lenguaje, alta) VALUES (\"".$DataN."\",\"".$tag."\",\"".$DataU."\",\"".$DataP."\",\"".$DataN2."\",\"".$DataE."\",\"".$DataL."\", ".$alta.")",$lnk);
        $alert.= $text[26];
        $redir = "Ok";
      } else {
        $alert.= $text[50];
        $classaviso.= " redback";
      }
    } elseif($_POST['modo']=="mod") 
    {
      //Comprobamos que el usuario no sea él mismo.
      $FTest1 = fetch_array(query("SELECT user FROM menusers WHERE id = \"".$id."\" LIMIT 1",$lnk));
      if($FTest1['user']!=$DataU) {
        //Comprobamos que el usuario no exista
        $QTest2 = query("SELECT * FROM menusers WHERE user = \"".$DataU."\"",$lnk);
        if(num_rows($QTest2)>0) {
          $alert.= $text[50];
          $classaviso.= " redback";
        }
      }
      
      //Si no existe alert, esta todo correcto
      if(strlen($alert)==0) {
        if(strlen($DataP)>0) {
          //Actualizamos contraseña
          $chpass="pass = \"".$DataP."\",";
        } else {
          //No actualizamos contraseña
          $chpass="";
        }
        query("UPDATE menusers SET nombre = \"".$DataN."\", tag=\"".$tag."\",user = \"".$DataU."\",".$chpass." nivel = \"".$DataN2."\", estado = \"".$DataE."\", lenguaje = \"".$DataL."\", alta = ".$alta." WHERE id = \"".$id."\"",$lnk);
        $alert.= $text[26];
        $redir = "Ok";
      }
    }

    //Borramos las variables
    unset($DataN,$DataU,$DataP,$DataN2,$DataE,$DataL);
  }
}

//Carga de datos si el identificador tiene valor
if($id!="") {
  $Tuser = fetch_array(query("SELECT * FROM menusers WHERE id = \"".$id."\" LIMIT 1",$lnk));
  $nombre = $Tuser['nombre'];
  $tag = $Tuser['tag'];
  $user = $Tuser['user'];
  $nivel = $Tuser['nivel'];
  $estado = $Tuser['estado'];
  $alta = $Tuser['alta'];
  $lenguaje = "ESP";
} else {
  //Opciones por defecto
  $nombre = "";
  $tag = "";
  $user = "";
  $nivel = 50;
  $estado = 0;
  $alta=0;
  $lenguaje = "ESP";
}

require("inc/doctype.php");
?>
<h1><?php echo $txttitulo; ?></h1>

<fieldset>
 <form method="POST" action="new-usuario.php?pag=<?php echo $pag; if($id!="") echo "&ncod=".$id; ?><?php if(function_exists('csrf_input')){ csrf_input(); } ?>" enctype="multipart/form-data" id='usuarios' name='usuarios' autocomplete="off">
	<div class="box710">
		<span class="icono account"><span><?php echo $text[28]; ?>:</span></span>
		<div class="campos">
			<label><span id='title'><?php echo $text[29]; ?>:</span> 
				<input type="text" value="<?php echo $nombre; ?>" name="nombre" /></label>
      <label><span id='title'>Tag:</span> 
        <input type="text" value="<?php echo $tag; ?>" name="tag" /></label>
      <label><span id='title'>Alta:</span> 
        <input type="checkbox" name="alta" <?php if ($alta==1) echo "CHECKED"; ?> /></label>
		</div>
	</div>
  
  <div class="box710">
		<span class="icono info"><span><?php echo $text[33]; ?>:</span></span>
		<div class="campos">
			<label><span id='title'><?php echo $text[14]; ?>:</span> 
				<input type="text" value="<?php echo $user; ?>" name="user" /></label>
      <label><span id='title'><?php echo $text[15]; ?>:</span> 
				<input type="password" value="" name="pass" /></label>
      <label><span id='title'><?php echo $text[34]; ?>:</span> 
				<input type="password" value="" name="rpass" /></label>
      <label><span id='title'><?php echo $text[30]; ?>:</span>
        <?php
        echo "<select name='nivel'>";
        foreach($permisos as $k => $v) {
          if($nivel == $k) $VAux = " selected='selected'"; else $VAux = "";
          echo "<option value='".$k."'".$VAux.">".$v."</option>\n";
        }
        echo "</select>";
        ?> 
      </label>
      <label><span id='title'><?php echo $text[31]; ?>:</span>
        <?php
        echo "<select name='estado'>";
        foreach($stats as $k => $v) {
          if($estado == $k) $VAux = " selected='selected'"; else $VAux = "";
          echo "<option value='".$k."'".$VAux.">".$v."</option>\n";
        }
        echo "</select>";
        ?> 
      </label>
		</div>
	</div>
  <div class='<?php echo $classaviso; ?>'><?php echo $alert; ?></div>
  <div class='boton'><input type="submit" name="enviar" class="<?php echo $modo.$_SESSION['lenguaje']; ?>" value="&nbsp;" /></div>
  <input type="hidden" name="passhidden" value="" />
  <input type="hidden" name="modo" value="<?php echo $modo; ?>" />
  <input type="hidden" name="ncod" value="<?php echo $id; ?>" />
  <input type="hidden" name="pag" value="<?php echo $pag; ?>" />
 </form>
</fieldset>
<script language='javascript'>
setTimeout(function(){
	$(".aviso").fadeOut("slow");
}, 2000);
<?php
if($redir=="Ok") {
  echo "setTimeout(function(){ document.location.href = 'mod-usuarios.php?pag=".$pag."';},2100);";
}
?>
</script>
<?php
require("inc/footer.php");
?>