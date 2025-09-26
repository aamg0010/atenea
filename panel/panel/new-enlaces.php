<?php
include_once(__DIR__ . '/inc/csrf.php');
csrf_validate();

require("inc/header.php");

//Variables
$id = "";
$redir = "";
$modo = "alta";
$alert = "";
$txttitulo = $text[95];
$classaviso = "aviso";

//Validacion de envios...
$_POST = stripsV2($_POST);

//Recibimos el Identificador
if(isset($_REQUEST['ncod']) && strlen($_REQUEST['ncod'])>0) {
  $id = $_REQUEST['ncod'];
  $modo = "mod";
  $txttitulo = $text[96];
}

if(isset($_REQUEST['pag']) && strlen($_REQUEST['pag'])>0) $pag = $_REQUEST['pag']; else $pag = 1;

//Tratamiento del enlace
if(isset($_POST['modo'],$_POST['action']) && strlen($_POST['modo'])>0 && strlen($_POST['action'])>0) {

  $modo = $_POST['modo'];
  $action = $_POST['action'];

  switch($action) {
    case "saveenlace":
      //Recogemos datos
      $nombre = $_POST['nombre'];
      $url = $_POST['url'];
      if(isset($_POST['grupo']) && strlen($_POST['grupo'])>0) $grupo = $_POST['grupo']; 
      elseif ($_POST['sgrupo']!="-1") $grupo=$_POST['sgrupo']; 
      else $grupo = "";
      
      $fto = "";
      if (isset($_FILES['icono']['name']) && strlen($_FILES['icono']['name'])>0) {
        //Variables
        $file = $_FILES['icono']['name'];
        $tiempo = mktime();
        $ext = strtolower(substr($file, strrpos($file,'.'), strlen($file)-1));
        $icono = "F".$tiempo.$ext;
        $ruta = "./fotos/enlaces/";
        
        //Intentamos crear el directorio de thumbnails, si no existiera previamente.
        if (!file_exists(".".$ruta)) {
          @mkdir(".".$ruta, 0777);
          @chmod(".".$ruta, 0777);
        }
            
        if(!is_writable(".".$ruta)) {
          $alert.= 'Error al subir la foto.<br />Faltan permisos de carpeta.<br />Path: .'.$ruta.'<br />';
          $classaviso.= " redback";
          break;
        }
  
        //Subimos el archivo
        if (move_uploaded_file($_FILES['icono']['tmp_name'], ".".$ruta.$icono)) {
          if($modo=="alta") {$fto = $ruta.$icono;}
            else {$fto = ", icono = \"".$ruta.$icono."\"";}
          
          //Mensaje informativo
          $alert.= $text[72]."<br />";
        } else {
          $alert.= "Ha ocurrido un error al subir la foto.<br />";
          $alert.= "Ruta completa: ".$ruta.$icono."<br />";
          $alert.= "Fichero temporal: ".$_FILES['icono']['tmp_name']."<br />";
          
          $classaviso.= " redback"; 
        }
      }
      //Modificamos
      if($modo=="mod") {
        //Borramos el archivo anterior si existia
        if($fto!="") {
          $Qfileexists = query("SELECT icono FROM enlaces WHERE id = \"".$id."\" LIMIT 1",$lnk);
          if(num_rows($Qfileexists)>0) {
            $Ffileexists = fetch_array($Qfileexists);
            if(file_exists(".".$Ffileexists['icono'])) {
              @unlink(".".$Ffileexists['icono']);
            }
          }
        }
      
        //Actualizamos
        query("UPDATE enlaces SET nombre = \"".$nombre."\",grupo = \"".$grupo."\",url = \"".$url."\" ".$fto." WHERE id = ".$id,$lnk);
        
        $redir = "Ok";
      }
      //Damos de alta
      if($modo=="alta") {
        query("INSERT INTO enlaces (nombre,grupo,icono,url) VALUES (\"".$nombre."\",\"".$grupo."\",\"".$fto."\",\"".$url."\")",$lnk);
        

        $id = mysql_insert_id();
        $modo = "mod";
        $txttitulo = $text[96];
        $redir = "Ok";        
      }
      
      
     
      //Mensaje informativo
      $alert.= $text[26];
      break;
    case "delenlace":
      //Borramos el archivo si existia
      $Qfileexists = query("SELECT icono FROM enlaces WHERE id = \"".$id."\" LIMIT 1",$lnk);
      if(num_rows($Qfileexists)>0) {
        $Ffileexists = fetch_array($Qfileexists);
        if(file_exists($Ffileexists['icono'])) {
          unlink($Ffileexists['icono']);
        }
      }
      
      //Borramos el registro
      query("DELETE FROM enlaces WHERE id = \"".$id."\" LIMIT 1",$lnk);
      
      //Mensaje informativo
      $alert.= $text[42];
      $redir = "Ok";
      break;
    case "delfileenlace":
      //Borramos el archivo anterior si existia
      $Qfileexists = query("SELECT icono FROM enlaces WHERE id = \"".$id."\" LIMIT 1",$lnk);
      if(num_rows($Qfileexists)>0) {
        $Ffileexists = fetch_array($Qfileexists);
        if(file_exists(".".$Ffileexists['icono'])) {
          unlink(".".$Ffileexists['icono']);
        }
      }
      //Modificamos el registro
      query("UPDATE enlaces SET icono = \"\" WHERE id = \"".$id."\" LIMIT 1",$lnk);
      
      //Mensaje Informativo
      $alert.= $text[83];
      break;
    default:
      break;
  }

}


if($id!="") {
  //Carga de datos de la base de datos con el identificador
  $TP = fetch_array(query("SELECT * FROM enlaces WHERE id = \"".$id."\" LIMIT 1",$lnk));
  $nombre = $TP['nombre'];
  $grupo = $TP['grupo'];
  $url = $TP['url'];
  $fotofile = "";
  if($TP['icono']!="") {
    $fotofile = "
    <input type='button' value='".$text[84]."' id='delfileenlace' class='button anular' />
    <a href='.".$TP['icono']."' target='_blank'>
      <input type='button' value='".$text[85]."' class='button download' />
    </a>";
  } else { $fotofile = ""; }
  
} else {
  //Datos por defecto
  $nombre = "";
  $grupo = "";
  $fotofile = "";
  $url = "";
}

require("inc/doctype.php");
?>
<h1><?php echo $txttitulo; ?></h1>

<fieldset>

  <form method="POST" action="new-enlaces.php?pag=<?php echo $pag; if($id!="") echo "&ncod=".$id; ?><?php if(function_exists('csrf_input')){ csrf_input(); } ?>" enctype="multipart/form-data" id='enlaces' name='enlaces'>
  <!-- Caja de enlaces -->
  <div class="mibox710">
    
    <table class='tablas'>
      <tr>
        <td><span id='title'>Nombre:</span></td>
        <td colspan='3'><input type='text' name='nombre' id='nombre' class="inputlargo" value='<?php echo $nombre; ?>' /></td>
      </tr>
      <tr>
        <td><span id='title'>Grupo:</span></td>
        <td colspan='3'><input type="text" value="" name="grupo" />&nbsp;
        <select name='sgrupo'><option value="-1">Seleccionar existente</option>
        <?php
        $qgr=query("SELECT DISTINCT grupo FROM enlaces ORDER BY grupo",$lnk);
        while ($rgr=fetch_array($qgr))
        {
          if ($rgr['grupo']==$grupo)  $se= " selected "; else $se=""; 
          echo "<option value='".$rgr['grupo']."' ".$se.">".$rgr['grupo']."</option>\n";
        }
        ?>
        </select>
        </td>
      </tr>
      <tr>
        <td><span id='title'>URL:</span></td>
        <td colspan='3'><input type='text' name='url' id='url' class="inputlargo" value='<?php echo $url; ?>' /></td>
      </tr>
      <tr>
        <td><span id='title'>Icono:</span></td>
        <td colspan='3'><input type="file" name="icono" size="42" /><?php echo $fotofile; ?></td>
      </tr>
		</table>
    <div class='<?php echo $classaviso; ?>'><?php echo $alert; ?></div>
    <div align='center'>
      <input type='button' value='<?php echo $text[74]." enlace"; ?>' id='genenlace' class='button generar' />
      <input type='button' value='<?php echo $text[75]." enlace"; ?>' id='delenlace' class='button anular' />
    </div>
	</div>
  <input type="hidden" name="modo" value="<?php echo $modo; ?>" />
  <input type="hidden" name="ncod" value="<?php echo $id; ?>" />
  <input type="hidden" name="pag" value="<?php echo $pag; ?>" />
  <input type="hidden" name="action" value="" />
  </form>
</fieldset>
<script language='javascript'>
setTimeout(function(){
	$(".aviso").fadeOut("slow");
}, 2000);
<?php
if($redir=="Ok") {
  echo "setTimeout(function(){ document.location.href = 'mod-enlaces.php?pag=".$pag."';},2100);";
}
?>
</script>
<?php
require("inc/footer.php");
?>