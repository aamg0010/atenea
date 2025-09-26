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
$txttitulo = $text[126];

$language = array(
  "ESP" => "Espa&ntilde;ol"
);

//Validacion de envios...
$_POST = stripsV2($_POST);

//Recibimos el Identificador
if(isset($_REQUEST['ncod']) && strlen($_REQUEST['ncod'])>0) {
  $id = $_REQUEST['ncod'];
  $modo = "mod";
  $txttitulo = $text[127];
}

//Comprobamos si son altas o modificaciones
if(isset($_POST['modo'])) {
  //Comprobacion de datos
  if(isset($_POST['nombre'])) {

    $nombre = $_POST['nombre'];
    $cliente = $_POST['cliente'];
    $referencia = $_POST['referencia'];
    $dto = "";
    $contpaquetes=$_POST['contpaquetes'];
    $contpiezas=$_POST['contpiezas'];
    if (isset($_FILES['dto']['name']) && strlen($_FILES['dto']['name'])>0) {
      //Variables
      $file = $_FILES['dto']['name'];
      $tiempo = time();
      $ext = strtolower(substr($file, strrpos($file,'.'), strlen($file)-1));
      $documento = "D".$tiempo.$ext;
      $ruta = "./docs/";
      
      //Intentamos crear el directorio de documentos, si no existiera previamente.
      if (!file_exists($ruta)) {
        @mkdir($ruta, 0777);
        @chmod($ruta, 0777);
      }
          
      if(!is_writable($ruta)) {
        $alert.= 'Error al subir el documento.<br />Faltan permisos de carpeta.<br />Path: '.$ruta.'<br />';
        $classaviso.= " redback";
      }
      else
      {

        //Subimos el archivo
        if (move_uploaded_file($_FILES['dto']['tmp_name'], $ruta.$documento)) {
          if($modo=="alta") {$dto = $ruta.$documento;}
            else {$dto = ", doc = \"".$ruta.$documento."\" ";}
          
          //Mensaje informativo
          $alert.= $text[72]."<br />";
        } else {
          $alert.= "Ha ocurrido un error al subir el documento.<br />";
          $alert.= "Ruta completa: ".$ruta.$documento."<br />";
          $alert.= "Fichero temporal: ".$_FILES['dto']['tmp_name']."<br />";
          
          $classaviso.= " redback"; 
        }
      }
    }
    //Alta de usuarios
    if($_POST['modo']=="alta") {
      query("INSERT INTO modelos (nombre,cliente, referencia,doc, contpaquetes, contpiezas) VALUES (\"".$nombre."\",".$cliente.",\"".$referencia."\",\"".$dto."\",".$contpaquetes.",".$contpiezas.")",$lnk);
      $id=last_id($lnk);
      $modo="mod";
      $alert.= $text[26];
      $redir = "Ok";
    } elseif($_POST['modo']=="mod") 
    {
      query("UPDATE modelos SET nombre = \"".$nombre."\", cliente=".$cliente.",referencia=\"".$referencia."\",contpaquetes=".$contpaquetes.",contpiezas=".$contpiezas." ".$dto." WHERE id = \"".$id."\"",$lnk);
      $alert.= $text[26];
      $redir = "Ok";
    }
  }
}

//Carga de datos si el identificador tiene valor
if($id!="") {
  $Tuser = fetch_array(query("SELECT * FROM modelos WHERE id = \"".$id."\" LIMIT 1",$lnk));
  $nombre = $Tuser['nombre'];
  $cliente = $Tuser['cliente'];
  $referencia = $Tuser['referencia'];
  $dto = $Tuser['doc'];
  $contpaquetes = $Tuser['contpaquetes'];
  $contpiezas = $Tuser['contpiezas'];
} else {
  //Opciones por defecto
  $nombre = "";
  $cliente = "";
  $referencia = "";
  $dto = "";
  $contpaquetes=1;
  $contpiezas=1;
}

require("inc/doctype.php");
?>
<h1><?php echo $txttitulo; ?></h1>

<fieldset>
 <form method="POST" action="new-modelos.php<?php if($id!="") echo "?ncod=".$id; ?><?php if(function_exists('csrf_input')){ csrf_input(); } ?>" enctype="multipart/form-data" id='modelos' name='modelos' autocomplete="off">
	<div class="box710">
		<span class="icono "><span><?php echo $text[129]; ?>:</span></span>
		<div class="campos">
			<label><span id='title'>Nombre:</span> 
				<input type="text" value="<?php echo $nombre; ?>" name="nombre" /></label>
      <label><span id='title'>Cliente:</span> 
        <select name='cliente' id='cliente' >
          <?php
            $qu=query("SELECT id, nombre FROM clientes ORDER BY nombre",$lnk);
            while ($ru=fetch_array($qu))
            {
              if ($tipo==$ru['cliente']) $sele=" SELECTED "; else $sele="";
              echo "<option value='".$ru['id']."' ".$sele.">".$ru['nombre']."</option>\n";
            }
          ?>
        </select></label>
      <label><span id='title'>Documento</span> 
        <input type="file" name="dto" /><?php if (strlen($dto)>0) echo "<a href='".$dto."' target='_blank'>Documento</a>";  ?></label>
      <label><span id='title'>Referencia</span> 
        <input type="text" value="<?php echo $referencia; ?>" name="referencia" /></label>
      <label><span id='title'>Contador de packs</span> 
        <input type="text" value="<?php echo $contpaquetes; ?>" name="contpaquetes" /></label>
        <label><span id='title'>Contador de piezas</span> 
        <input type="text" value="<?php echo $contpiezas; ?>" name="contpiezas" /></label>
		</div>
	</div>
  
  
  <div class='<?php echo $classaviso; ?>'><?php echo $alert; ?></div>
  <div class='boton'><input type="submit" name="enviar" class="<?php echo $modo.$_SESSION['lenguaje']; ?>" value="&nbsp;" /></div>
  <input type="hidden" name="modo" value="<?php echo $modo; ?>" />
  <input type="hidden" name="ncod" value="<?php echo $id; ?>" />
 </form><br />
 <?php
 if ($id!="")
 {
 ?>
  <div class="box710">
    <span class="icono "><span>Trabajos:</span></span>
    <form enctype="multipart/form-data" id="formuploadajax" method="post"><?php if(function_exists('csrf_input')){ csrf_input(); } ?>
      <input type='hidden' name='id' id='id' value='<?php echo $id; ?>'>
      <input type='hidden' name='modo' value='alta'>
      <div class="campos" style='border: 1px solid; width:680px;padding-top:20px;'>
        <label><span id='title'>Trabajo:</span> 
          <select name='trabajo' id='trabajo'>
            <?php
              $qtr=query("SELECT id, nombre FROM trabajos_tipo ORDER BY id",$lnk);
              while ($rtr=fetch_array($qtr))
                echo "<option value='".$rtr['id']."'>".$rtr['nombre']."</option>\n";
            ?>
          </select>
          </label>
        <label><span id='title'>Manual:</span> 
          <input type="file" name="manual" id='manual' /><input type='submit' id="submit-icon"></label>

      </div>
    </form>
    <div class="campos" style='border: 1px solid; width:680px;padding-top:20px;padding-bottom:20px;' name='mensaje' id='mensaje'>
      <?php
      if ($id!="")
      {
        $conte="<table width=600 style='margin-left:40px;border: 1px solid;'><tr><td><u>Trabajo</u></td><td><u>Manual</u></td><td><u>Eliminar</u></td></tr>\n";
        $qu=query("SELECT tt.nombre AS nombre, mt.ttrabajo AS id_trabajo, mt.id AS id_modelo, mt.manual AS manual FROM modelos_ttrabajos AS mt, trabajos_tipo AS tt WHERE tt.id=mt.ttrabajo AND mt.id=".$id." ORDER BY tt.id",$lnk);
        while ($ru=fetch_array($qu))
        {
          if (strlen($ru['manual'])>0) $aux="<a href='".$ru['manual']."' target='_blank'><img src='images/documento.png' border=0></a>";
          $conte.="<tr><td>".$ru['nombre']."</td><td style='width:30px;'>".$aux."</td><td style='width:30px;'><img src='images/anular.png' id='".$ru['id_modelo']."-".$ru['id_trabajo']."' class='eliminartr' style='cursor:pointer;' /></td></tr>\n";
        }
        $conte.="</table>";
        echo $conte;
      }
      ?>
    </div>
  </div>
  <div class="box710">
    <span class="icono "><span>Moldes/Utillaje:</span></span>
    <div class="campos" style='border: 1px solid; width:680px;padding-top:20px;'>
      <label><span id='title'>Molde/Utillaje:</span> 
        <select name='molde' id='molde' style='width:400px;margin-right:10px'>
          <?php
            $qtr=query("SELECT id, codigo FROM moldes ORDER BY id",$lnk);
            while ($rtr=fetch_array($qtr))
              echo "<option value='".$rtr['id']."'>".$rtr['codigo']."</option>\n";
          ?>
        </select><input type='button' id="anyademolde" value='+'>
      </label>
      
    </div>
    <div class="campos" style='border: 1px solid; width:680px;padding-top:20px;padding-bottom:20px;' name='moldes' id='moldes'>
      <?php
      if ($id!="")
      {
        echo "<table width=600 style='margin-left:40px;border: 1px solid;'><tr><td><u>Molde</u></td></td><td style='width:130px;'><u>Eliminar</u></td></tr>\n";
        $qu=query("SELECT m.codigo AS codigo, m.id AS id FROM modelos_moldes AS mm, moldes AS m WHERE m.id=mm.molde ORDER BY m.id",$lnk);
        while ($ru=fetch_array($qu))
        {
          echo "<tr><td>".$ru['codigo']."</td><td style='width:30px;'><img src='images/anular.png' id='".$id."-".$ru['id']."' class='eliminarmo' style='cursor:pointer;' /></td></tr>\n";
        }
        echo "</table>";
      }
      ?>
    </div>
  </div>
  <?php
  }
  ?>
</fieldset>
<script>
  $(function(){
      $("#formuploadajax").on("submit", function(e){
        e.preventDefault();
        var formData = new FormData(document.getElementById("formuploadajax"));
        $.ajax({
            url: "recibe.php",
            type: "post",
            dataType: "html",
            data: formData,
            cache: false,
            contentType: false,
            processData: false
        })
        .done(function(res){
            $("#mensaje").html(res);
        });
        $("#formuploadajax")[0].reset();
      });
      $(document).on("click",".eliminartr",function() {
        $.ajax({
            url: "recibe.php",
            type: "post",
            dataType: "html",
            data: "modo=borralin&id=<?php echo $id; ?>&elem="+$(this).attr("id")
        })
        .done(function(res){
            $("#mensaje").html(res);
        });
      });
      //Añade fecha de cierre en eventos
      $("#anyademolde").click(function() {
          $.ajax({
              url: 'ajaxmoldes.php',
              type: 'POST',
              dataType: 'html',
              data: 'modo=alta&id='+$("#id").val()+"&molde="+$("#molde").val(),
              success:function(resultado){
                $("#moldes").html(resultado);
              }
          }); 
      });
      $(document).on("click", ".eliminarmo", function() {
        var idlin = $(this).attr("id");
        var eli = idlin.explode("-");
        $.ajax({
          type: "POST",
          url: "ajaxmoldes.php",
          dataType: 'html',
          data: "modo=borralin&id="+eli[0]+"&molde="+eli[1],
          success:function(resultado){
            $("#moldes").html(resultado);
          }
        });
      });
  });
</script>
<script language='javascript'>
setTimeout(function(){
	$(".aviso").fadeOut("slow");
}, 2000);
</script>
<?php
require("inc/footer.php");
?>