<?php
include_once(__DIR__ . '/inc/csrf.php');
csrf_validate();

require("inc/header.php");

//Variables
$id = "";
$redir = "";
$modo = "alta";
$alert = "";
$txttitulo = $text[70];
$classaviso = "aviso";

//Validacion de envios...
$_POST = stripsV2($_POST);

//Recibimos el Identificador
if(isset($_REQUEST['ncod']) && strlen($_REQUEST['ncod'])>0) {
  $id = $_REQUEST['ncod'];
  $modo = "mod";
  $txttitulo = $text[71];
}

if(isset($_REQUEST['pag']) && strlen($_REQUEST['pag'])>0) $pag = $_REQUEST['pag']; else $pag = 1;

//Tratamiento de la noticia
if(isset($_POST['modo'],$_POST['action']) && strlen($_POST['modo'])>0 && strlen($_POST['action'])>0) {

  $modo = $_POST['modo'];
  $action = $_POST['action'];

  switch($action) {
    case "savenoticia":
      //Recogemos datos
      if(isset($_POST['titular']) && strlen($_POST['titular'])>0) $titular = $_POST['titular']; else $titular = "";
      if(isset($_POST['desarrollo']) && strlen($_POST['desarrollo'])>0) $desarrollo = $_POST['desarrollo']; else $desarrollo = "";
      if(isset($_POST['url']) && strlen($_POST['url'])>0) $url = $_POST['url']; else $url = "";
      if(isset($_POST['fecha']) && strlen($_POST['fecha'])>0) $fecha = $_POST['fecha']; else $fecha = "";
      
      $fto = "";
      if (isset($_FILES['foto']['name']) && strlen($_FILES['foto']['name'])>0) {
        //Variables
        $file = $_FILES['foto']['name'];
        $tiempo = mktime();
        $ext = strtolower(substr($file, strrpos($file,'.'), strlen($file)-1));
        $foto = "F".$tiempo.$ext;
        $ruta = "./upload/fotos/";
        
        //Comenzamos a filtrar       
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
        if (move_uploaded_file($_FILES['foto']['tmp_name'], ".".$ruta.$foto)) {
          if($modo=="alta") {$fto = $ruta.$foto;}
            else {$fto = ", foto = \"".$ruta.$foto."\"";}
          
          //Mensaje informativo
          $alert.= $text[72]."<br />";
        } else {
          $alert.= "Ha ocurrido un error al subir la foto.<br />";
          $alert.= "Ruta completa: ".$ruta.$foto."<br />";
          $alert.= "Fichero temporal: ".$_FILES['foto']['tmp_name']."<br />";
          
          $classaviso.= " redback"; 
        }
      }
      
      //Damos de alta
      if($modo=="alta") {
        query("INSERT INTO noticias (titular,desarrollo,foto,url,fecha) VALUES 
        (\"".$titular."\",\"".$desarrollo."\",\"".$fto."\",\"".$url."\",\"".fechabd($fecha)."\")",$lnk);
        

        $id = mysql_insert_id();
        $modo = "mod";
        $txttitulo = $text[89];
        $redir = "Ok";        
      }
      //Modificamos
      if($modo=="mod") {
        //Borramos el archivo anterior si existia
        if($fto!="") {
          $Qfileexists = query("SELECT foto FROM noticias WHERE Id = \"".$id."\" LIMIT 1",$lnk);
          if(num_rows($Qfileexists)>0) {
            $Ffileexists = fetch_array($Qfileexists);
            if(file_exists(".".$Ffileexists['foto'])) {
              @unlink(".".$Ffileexists['foto']);
            }
          }
        }
      
        //Actualizamos
        query("UPDATE noticias SET titular = \"".$titular."\",desarrollo = \"".$desarrollo."\",url = \"".$url."\",fecha = \"".fechabd($fecha)."\" ".$fto." WHERE Id = ".$id,$lnk);
        
        $redir = "Ok";
      }
      
     
      //Mensaje informativo
      $alert.= $text[26];
      break;
    case "delnoticia":
      //Borramos el archivo si existia
      $Qfileexists = query("SELECT foto FROM noticias WHERE Id = \"".$id."\" LIMIT 1",$lnk);
      if(num_rows($Qfileexists)>0) {
        $Ffileexists = fetch_array($Qfileexists);
        if(file_exists($Ffileexists['foto'])) {
          unlink($Ffileexists['foto']);
        }
      }
      
      //Borramos el registro
      query("DELETE FROM noticias WHERE Id = \"".$id."\" LIMIT 1",$lnk);
      
      //Mensaje informativo
      $alert.= $text[42];
      $redir = "Ok";
      break;
    case "delfilenoticia":
      //Borramos el archivo anterior si existia
      $Qfileexists = query("SELECT foto FROM noticias WHERE Id = \"".$id."\" LIMIT 1",$lnk);
      if(num_rows($Qfileexists)>0) {
        $Ffileexists = fetch_array($Qfileexists);
        if(file_exists(".".$Ffileexists['foto'])) {
          unlink(".".$Ffileexists['foto']);
        }
      }
      //Modificamos el registro
      query("UPDATE noticias SET foto = \"\" WHERE Id = \"".$id."\" LIMIT 1",$lnk);
      
      //Mensaje Informativo
      $alert.= $text[83];
      break;
    default:
      break;
  }

}


if($id!="") {
  //Carga de datos de la base de datos con el identificador
  $TP = fetch_array(query("SELECT * FROM noticias WHERE Id = \"".$id."\" LIMIT 1",$lnk));
  if($TP['titular']!="") $titular = $TP['titular']; else $titular = "";
  if($TP['desarrollo']!="") $desarrollo = $TP['desarrollo']; else $desarrollo = "";
  $fotofile = "";
  if($TP['url']!="") $url = $TP['url']; else $url = "";
  if($TP['fecha']!="") $fecha = formfecha($TP['fecha']); else $fecha = "";

  if($TP['foto']!="") {
    $fotofile = "
    <input type='button' value='".$text[84]."' id='delfilenoticia' class='button anular' />
    <a href='.".$TP['foto']."' target='_blank'>
      <input type='button' value='".$text[85]."' class='button download' />
    </a>";
  } else { $fotofile = ""; }
  
} else {
  //Datos por defecto
  $titular = "";
  $desarrollo = "";
  $fotofile = "";
  $url = "";
  $fecha = "";
}

require("inc/doctype.php");
?>
<h1><?php echo $txttitulo; ?></h1>

<fieldset>

  <form method="POST" action="new-noticias.php?pag=<?php echo $pag; if($id!="") echo "&ncod=".$id; ?><?php if(function_exists('csrf_input')){ csrf_input(); } ?>" enctype="multipart/form-data" id='noticias' name='noticias'>
  <!-- Caja de noticias -->
  <div class="mibox710">
    
    <table class='tablas'>
      <tr>
        <td><span id='title'><?php echo $text[62]; ?>:</span></td>
        <td colspan='3'><input type='text' name='fecha' id='fecha' value='<?php echo $fecha; ?>' name='fecha' readonly='readonly' /></td>
      </tr>
      <tr>
        <td><span id='title'><?php echo $text[63]; ?>:</span></td>
        <td colspan='3'><input type="text" value="<?php echo $titular; ?>" name="titular" class="inputlargo" /></td>
      </tr>
      <tr>
        <td><span id='title'><?php echo $text[86]; ?>:</span></td>
        <td colspan='3'><textarea name="desarrollo"><?php echo $desarrollo; ?></textarea></td>
      </tr>
      <tr>
        <td><span id='title'><?php echo $text[87]; ?>:</span></td>
        <td colspan='3'><input type="text" value="<?php echo $url; ?>" name="url" class="inputlargo" /></td>
      </tr>
      <tr>
        <td><span id='title'><?php echo $text[77]." ".$text[78]; ?>:</span></td>
        <td colspan='3'><input type="file" name="foto" size="42" /><?php echo $fotofile; ?></td>
      </tr>
		</table>
    <script type="text/javascript">
            Calendar.setup({
                inputField      :    "fecha",   // id of the input field
                ifFormat        :    "%d/%m/%Y",       // format of the input field
                showsTime       :    false
            });
    </script>
    <div class='<?php echo $classaviso; ?>'><?php echo $alert; ?></div>
    <div align='center'>
      <input type='button' value='<?php echo $text[74]." ".$text[88]; ?>' id='gennoticia' class='button generar' />
      <input type='button' value='<?php echo $text[75]." ".$text[88]; ?>' id='delnoticia' class='button anular' />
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
  echo "setTimeout(function(){ document.location.href = 'mod-noticias.php?pag=".$pag."';},2100);";
}
?>
</script>
<?php
require("inc/footer.php");
?>