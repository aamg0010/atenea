<?php
include_once(__DIR__ . '/inc/csrf.php');
csrf_validate();

require("inc/header.php");

//Variables
$alert = "";
$busby = "";
$busval = "";
$filtro = "";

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
    $busby = $_POST['field1'];
    $busval = $_POST['field2'];

    switch ($action) {
      case "edit":
        header("Location: new-modelos.php?ncod=".$values);
        $alert = "Nothing...";
        break;
      case "delete":
        $cods = explode(",",$values);
        foreach($cods as $k => $v) {
          query("DELETE FROM modelos_ttrabajos WHERE id = \"".$v."\"",$lnk);
          query("DELETE FROM modelos_moldes WHERE id = \"".$v."\"",$lnk);
          query("DELETE FROM modelos WHERE id = \"".$v."\"",$lnk);
        }
        $alert = $text[42];
        unset($cods);
        break;
      case "find":
        if($busby!="") {
          $filtro.= " AND ";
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
<h1><?php echo $text[128]; ?></h1>

<fieldset>
	<div class="list710">
    <table class='F'>
      <tr class='cab'>
        <td><?php echo $text[66]; ?></td>
        <td>Nombre</td>
        <td colspan='2'><input type='text' name='busval' id='busval' value='<?php echo $busval; ?>' /></td>
        <td align='center'><input type='button' value='<?php echo $text[68]; ?>' class='BUTfind' /></td>
      </tr>
      <tr class='nav'>
        <td colspan='5'>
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
        <td colspan=4><?php echo $text[91]; ?></td>
      </tr>
      <?php
      //Calculamos las paginas
      $result = query("SELECT COUNT(*) FROM modelos".$filtro, $lnk);
      list($total) = fetch_row($result);
      $tampag = 15;
      $reg1 = ($pag-1) * $tampag;
      
      /******************************/
      $Qusers = query("SELECT m.id AS id, m.nombre AS nombremodelo, c.nombre AS nombrecliente FROM modelos AS m, clientes AS c WHERE c.id=m.cliente ".$filtro." ORDER BY c.nombre ASC, m.id DESC LIMIT ".$reg1.", ".$tampag,$lnk);
      if(num_rows($Qusers)>0) {
        while ($Fusers = fetch_array($Qusers)) {
          echo "
          <tr class='list'>
            <td><input type='checkbox' name='listchecked' id='listchecked' class='lista' value='".$Fusers['id']."' title='".$Fusers['nombremodelo']."' /></td>
            <td>".$Fusers['nombrecliente']."</td><td colspan=3>".$Fusers['nombremodelo']."</td>
          </tr>";
        } 
      } else {
        //No hay noticias disponibles
        echo "<tr class='list'><td colspan='4'>".$text[53]."</td></tr>";
      }
      ?>
    </table>
    <?php
    //Impresion de numeros
    echo paginar($pag, $total, $tampag, "mod-modelos.php?pag=");
    ?>
    <div class='aviso'><?php echo $alert; ?></div>
  </div>
  <form method='POST' name='MOusers' id='MOusers' action='mod-modelos.php?pag=<?php echo $pag; ?><?php if(function_exists('csrf_input')){ csrf_input(); } ?>' enctype='multipart/form-data'>
    <input type='hidden' name='pag' id='pag' value='<?php echo $pag; ?>' />
    <input type='hidden' name='values' id='values' value='' />
    <input type='hidden' name='action' id='action' value='' />
    <input type='hidden' name='field1' id='field1' value='' />
    <input type='hidden' name='field2' id='field2' value='' />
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