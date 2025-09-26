<?php
include_once(__DIR__ . '/inc/csrf.php');
csrf_validate();

require("inc/header.php");

//Variables
$alert = "";
$tipoel="album";

//Validacion de envios...
$_POST = stripsV2($_POST);

//Recuperamos las paginas
if(isset($_REQUEST['pag'])) $pag = $_REQUEST['pag']; else $pag = 1; // Por defecto, pagina 1

//Comprobamos si son altas o modificaciones
if(isset($_POST['action'])) {
  //Comprobacion de datos
  if(isset($_POST['values'])) {

    $values = $_POST['values'];
    $action = $_POST['action'];

    switch ($action) {
      case "edit":
        header("Location: new-galerias.php?ncod=".$values."&pag=".$pag);
        $alert = "Nothing...";
        break;
      case "delete":
        $cods = explode(",",$values);
        foreach($cods as $k => $v) {
          //Borramos el archivo si existia
          $Qfileexists = query("SELECT foto FROM galeria WHERE id_elemento = \"".$v."\" and tipo_elemento=\"".$tipoel."\"",$lnk);
          if(num_rows($Qfileexists)>0) {
            while ($Ffileexists = fetch_array($Qfileexists))
            {
              if(file_exists(".".$Ffileexists['foto'])) 
                unlink(".".$Ffileexists['foto']);
            }
          }
          
          //Borramos las asignaciones pertinentes
          //Borramos todas las lineas pertenecientes a este artculo
          query("DELETE FROM galeria WHERE id_elemento = \"".$v."\" and tipo_elemento=\"".$tipoel."\"",$lnk);
    
          //Borramos el registro
          query("DELETE FROM albumes WHERE id = \"".$v."\" LIMIT 1",$lnk);
          
        }
        $alert = $text[42];
        unset($cods);
        break;
      case "find":
        if($busby!="") {
          if($filtro=="") $filtro.= " WHERE "; else $filtro.= " AND ";
          $filtro.= $busby." LIKE \"%".$busval."%\"";
        }       
        $alert = $text[69];
        break;
      default:
        $alert = $text[43];
        break;
    }

    //Borramos las variables
    unset($values,$action);
  }
}

require("inc/doctype.php");
?>
<h1><?php echo $text[101]; ?></h1>

<fieldset>
	<div class="list710">
    <table class='F'>
      <tr class='nav'>
        <td colspan='3'>
          <input type='checkbox' id='selectAll' />
          <div id='BUTvarios' style='display: none;'>
            <input type='button' value='<?php echo $text[45]; ?>' class='BUTdelete' />
          </div>
          <div id='BUTuno' style='display: none;'>
            <input type='button' value='<?php echo $text[47]; ?>' class='BUTedit' />
            <input type='button' value='<?php echo $text[45]; ?>' class='BUTdelete' />
          </div>
          <div class='limpio'></div>
        </td>
      </tr>
      <tr class='cab'>
        <td width='80px'><?php echo $text[49]; ?></td>
        <td><?php echo $text[55]; ?></td>
      </tr>
      <?php
      //Calculamos las paginas
      $result = query("SELECT COUNT(*) FROM albumes", $lnk);
      list($total) = mysql_fetch_row($result);
      $tampag = 15;
      $reg1 = ($pag-1) * $tampag;
      
      /******************************/
      $Qfam = query("SELECT * FROM albumes ORDER BY nombre ASC LIMIT ".$reg1.", ".$tampag,$lnk);
      if(num_rows($Qfam)>0) {
        while ($Ffam = fetch_array($Qfam)) {
          echo "
          <tr class='list'>
            <td><input type='checkbox' name='listchecked' id='listchecked' class='lista' value='".$Ffam['id']."' title='".$Ffam['nombre']."' /></td>
            <td>".$Ffam['nombre']."</td>
            </td>
          </tr>";
        } 
      } else {
        //No hay familias disponibles
        echo "<tr class='list'><td colspan='3'>".$text[53]."</td></tr>";
      }
      ?>
    </table>
    <?php
    //Impresion de numeros
    echo paginar($pag, $total, $tampag, "mod-galerias.php?pag=");
    ?>
    <div class='aviso'><?php echo $alert; ?></div>
  </div>
  <form method='POST' name='MOusers' id='MOusers' action='mod-galerias.php?pag=<?php echo $pag; ?><?php if(function_exists('csrf_input')){ csrf_input(); } ?>' enctype='multipart/form-data'>
    <input type='hidden' name='pag' id='pag' value='<?php echo $pag; ?>' />
    <input type='hidden' name='values' id='values' value='' />
    <input type='hidden' name='familia' id='familia' value='' />
    <input type='hidden' name='action' id='action' value='' />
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