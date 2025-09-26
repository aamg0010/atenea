<?php
include_once(__DIR__ . '/inc/csrf.php');
csrf_validate();

require("inc/header.php");

//Variables
$id = "";
$redir = "";
$modo = "alta";
$alert = "";
$txttitulo = $text[98];
$classaviso = "aviso";
$tipoel="album";

//Validacion de envios...
$_POST = stripsV2($_POST);

//Recibimos el Identificador
if(isset($_REQUEST['ncod']) && strlen($_REQUEST['ncod'])>0) {
  $id = $_REQUEST['ncod'];
  $_SESSION['id_elemento']=$id;
  $_SESSION['tipo_elemento']="album";
  $modo = "mod";
  
  $txttitulo = $text[99];
}

if(isset($_REQUEST['pag']) && strlen($_REQUEST['pag'])>0) $pag = $_REQUEST['pag']; else $pag = 1;

//Tratamiento del articulo
if(isset($_POST['modo'],$_POST['action']) && strlen($_POST['modo'])>0 && strlen($_POST['action'])>0) {

  $modo = $_POST['modo'];
  $action = $_POST['action'];

  switch($action) {
    case "savealbum":
      //Recogemos datos
      $nombre = $_POST['nombre'];
      
      //Modificamos
      if($modo=="mod") {
        
        //Actualizamos
        query("UPDATE albumes SET nombre=\"".$nombre."\" WHERE id = \"".$id."\" LIMIT 1",$lnk);
        $redir = "Ok";
      }
      //Damos de alta
      if($modo=="alta") {
        query("INSERT INTO albumes (nombre) VALUES 
        (\"".$nombre."\")",$lnk);
        
        //Articulo en modo pedido        
        $id = mysql_insert_id();
        $_SESSION['id_elemento']=$id;
        $_SESSION['tipo_elemento']="album";
        
        $modo = "mod";
        $txttitulo = $text[99];
        $redir = "No";        
      }
      //Mensaje informativo
      $alert.= $text[26];
      break;
    case "delalbum":
      //Borramos el archivo si existia
      $Qfileexists = query("SELECT foto FROM galeria WHERE id_elemento = \"".$id."\" and tipo_elemento=\"".$tipoel."\"",$lnk);
      if(num_rows($Qfileexists)>0) {
        while ($Ffileexists = fetch_array($Qfileexists))
        {
          if(file_exists($Ffileexists['foto'])) 
            unlink($Ffileexists['foto']);
        }
      }
      
      //Borramos las asignaciones pertinentes
      //Borramos todas las lineas pertenecientes a este artículo
      query("DELETE FROM galeria WHERE id_elemento = \"".$id."\" and tipo_elemento=\"".$tipoel."\"",$lnk);

      //Borramos el registro
      query("DELETE FROM albumes WHERE id = \"".$id."\" LIMIT 1",$lnk);
      
      //Mensaje informativo
      $alert.= $text[42];
      $redir = "Ok";
      break;
    default:
      break;
  }

}


if($id!="") {
  //Carga de datos de la base de datos con el identificador
  $TP = fetch_array(query("SELECT * FROM albumes WHERE id = \"".$id."\" LIMIT 1",$lnk));
  $nombre = $TP['nombre'];
} else {
  //Datos por defecto
  $nombre = "";
}

require("inc/doctype.php");
?>
<script language="javascript">
$(document).ready(function(){
    var button = $('#upload_button'), interval;
    new AjaxUpload('#upload_button', {
        action: 'upload.php',
        onSubmit : function(file , ext){
          if (! (ext && /^(jpg|png|jpeg|gif|tga|tif)$/.test(ext))){
              // extensiones permitidas
              alert('Error: Solo se permiten imagenes.');
              // cancela upload
              return false;
          } else {
              //Cambio el texto del boton y lo deshabilito
              button.text('Subiendo...');
              this.disable();
          }
        },
        onComplete: function(file, response){
          button.text('Subir');
          // console.log(file+" - "+response);
          // habilito upload button                      
          this.enable();
          
          if(response!="0") {   
            // Agrega archivo a la lista
            var punt = strrpos(response,"|");
            var foto = substr(response,0,punt);
            var idfoto = substr(response,punt+1,response.length);
          
            try {
            
              $('#lista').append("<tr id='F"+idfoto+"'><td><img src='inc/genimg.php?img=../"+foto+"&dimenx=80&dimeny=60' alt='foto' title='Foto' /></td><td width='80px'><input type='button' class='button delfoto' id='"+idfoto+"' value='Eliminar' /></td></tr>");
            }
            catch(e) {
              // console.log("remove method failed");
              //$("#F"+idfoto).parentNode.removeChild($("#F"+idfoto));
              $("#lista").parentNode.appendChild("<tr id='F"+idfoto+"'><td><img src='inc/genimg.php?img=../"+foto+"&dimenx=80&dimeny=60' alt='foto' title='Foto' /></td><td width='80px'><input type='button' class='button delfoto' id='"+idfoto+"' value='Eliminar' /></td></tr>");
            }
          } else {
            $(".aviso").addClass("redback");
            $(".aviso").fadeIn(500);
            $(".aviso").html("No ha seleccionado ningun álbum");
          }
        }  
    });
    
    //Borramos fotos
    $("#albumes").on('click','#lista .delfoto',function() {

      var idfoto = $(this).attr("id");
      $.ajax({
        type: "POST",
        url: "inc/ajax.php",
        data: "action=1&idfoto="+idfoto
      }).done(function( msg ) {
        try {
          $("#F"+idfoto).remove();
        }
        catch(e) {
          /* console.log("remove method failed"); */
          $("#F"+idfoto).parentNode.removeChild($("#F"+idfoto));
        }
      });
    });
});
</script>
<h1><?php echo $txttitulo; ?></h1>

<fieldset>

  <form method="POST" action="new-galerias.php?pag=<?php echo $pag; if($id!="") echo "&ncod=".$id; ?><?php if(function_exists('csrf_input')){ csrf_input(); } ?>" enctype="multipart/form-data" id='albumes' name='albumes'>
  <!-- Caja de articulos -->
  <div class="mibox710">
    <table class='tablas'>
      <tr>
        <td><span id='title'><?php echo $text[91]; ?>:</span></td>
        <td colspan='3'><input type="text" value="<?php echo $nombre; ?>" name="nombre" class="inputlargo" /></td>
      </tr>
  	</table>
    <?php
    if(isset($id) && strlen($id)>0) {
    ?>
    <table class='tablas' id='lista'>
      <?php
          $QFoto = query("SELECT * FROM galeria WHERE id_elemento = \"".$_REQUEST['ncod']."\" AND tipo_elemento = \"".$tipoel."\" ORDER BY id ASC",$lnk);
          if(num_rows($QFoto)>0) {
            while($XFoto = fetch_array($QFoto)) {
              echo "
              <tr id='F".$XFoto['Id']."'>
                <td><img src='inc/genimg.php?img=../.".$XFoto['foto']."&dimenx=80&dimeny=60' alt='foto' title='Foto' /></td>
                <td width='80px'><input type='button' class='button delfoto' id='".$XFoto['Id']."' value='Eliminar' /></td>
              </tr>";
            }
          }
        ?>
      </table>
      <div id="upload_button">Subir</div>
      <?php
         }
      ?>
    <div class='<?php echo $classaviso; ?>'><?php echo $alert; ?></div>
    <div align='center'>
      <input type='button' value='<?php echo $text[74]." ".$text[100]; ?>' id='genalbum' class='button generar' />
      <input type='button' value='<?php echo $text[75]." ".$text[100]; ?>' id='delalbum' class='button anular' />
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
  echo "setTimeout(function(){ document.location.href = 'mod-galerias.php?pag=".$pag."';},2100);";
}
?>
</script>
<?php
require("inc/footer.php");
?>