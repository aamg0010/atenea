<?php
include_once(__DIR__ . '/inc/csrf.php');
csrf_validate();

require("inc/header.php");

//Variables
$alert = "";
$permisos = array(
  100 => $text[22],
  50 => $text[23]
);
$stats = array(
  1 => $text[38],
  0 => $text[39]
);
$language = array(
  "ESP" => "Espa&ntilde;ol"
);

//Validacion de envios...
$_POST = stripsV2($_POST);

//Recuperamos las paginas
if(isset($_REQUEST['pag'])) $pag = $_REQUEST['pag']; else $pag = 1; // Por defecto, pagina 1

//Comprobamos si son altas o modificaciones
if(isset($_POST['action'])) {
  //Comprobacion de datos
  if(isset($_POST['values'],$_POST['hexpass'])) {

    $values = $_POST['values'];
    $hexpass = $_POST['hexpass'];
    $action = $_POST['action'];

    switch ($action) {
      case "edit":
        header("Location: new-usuario.php?ncod=".$values."&pag=".$pag);
        $alert.= "Nothing...";
        break;
      case "reset":
        query("UPDATE menusers SET pass = \"".$hexpass."\" WHERE id = \"".$values."\"",$lnk);
        $alert.= $text[40];
        break;
      case "lock-unlock":
        $cods = explode(",",$values);
        foreach($cods as $k => $v) {
          $user = fetch_array(query("SELECT estado FROM menusers WHERE id = \"".$v."\" LIMIT 1",$lnk));
          if($user['estado']==0) $estado = 1; else $estado = 0;
          query("UPDATE menusers SET estado = \"".$estado."\" WHERE id = \"".$v."\" LIMIT 1",$lnk);
          unset($user,$estado);
        }
        unset($cods);
        $alert.= $text[41];
        break;
      case "delete":
        $cods = explode(",",$values);
        foreach($cods as $k => $v) {
          query("DELETE FROM menusers WHERE id = \"".$v."\" LIMIT 1",$lnk);
        }
        $alert.= $text[42];
        unset($cods);
        break;
      default:
        $alert.= $text[43];
        break;
    }

    //Borramos las variables
    unset($values,$hexpass,$action);
  }
}

require("inc/doctype.php");
?>
<h1><?php echo $text[44]; ?></h1>

<fieldset>
	<div class="list710">
    <table class='F'>
      <tr class='nav'>
        <td colspan='5'>
          <input type='checkbox' id='selectAll' />
          <div id='BUTvarios' style='display: none;'>
            <input type='button' value='<?php echo $text[45]; ?>' class='BUTdelete' />
            <input type='button' value='<?php echo $text[46]; ?>' class='BUTlock' />
          </div>
          <div id='BUTuno' style='display: none;'>
            <input type='button' value='<?php echo $text[47]; ?>' class='BUTedit' />
            <input type='button' value='<?php echo $text[48]; ?>' class='BUTreset' />
            <input type='button' value='<?php echo $text[45]; ?>' class='BUTdelete' />
            <input type='button' value='<?php echo $text[46]; ?>' class='BUTlock' />
          </div>
          <div class='limpio'></div>
        </td>
      </tr>
      <tr class='cab'>
        <td width='80px'><?php echo $text[49]; ?></td>
        <td><?php echo $text[29]; ?></td>
        <td width='100px'><?php echo $text[32]; ?></td>
        <td width='100px'><?php echo $text[31]; ?></td>
        <td width='100px'><?php echo $text[30]; ?></td>
        <td width='100px'>Estado</td>
      </tr>
      <?php
      //Calculamos las paginas
      $result = query("SELECT COUNT(*) FROM menusers", $lnk);
      list($total) = fetch_row($result);
      $tampag = 15;
      $reg1 = ($pag-1) * $tampag;
      
      /******************************/
      $Qusers = query("SELECT * FROM menusers ORDER BY nombre ASC, nivel DESC, estado DESC LIMIT ".$reg1.", ".$tampag,$lnk);
      if(num_rows($Qusers)>0) {
        while ($Fusers = fetch_array($Qusers)) {
          $estado = $stats[$Fusers['estado']];
          $nivel = $permisos[$Fusers['nivel']];
          $tag = $Fusers['tag'];
          if ($Fusers['alta']==1)
            $al="Alta";
          else
            $al="Baja";
          echo "
          <tr class='list'>
            <td><input type='checkbox' name='listchecked' id='listchecked' class='lista' value='".$Fusers['id']."' title='".$Fusers['nombre']."' /></td>
            <td>".$Fusers['nombre']."</td>
            <td>".$tag."</td>
            <td>".$estado."</td>
            <td>".$nivel."</td>
            <td>".$al."</td>
          </tr>";
        } 
      } else {
        //No hay usuarios disponibles
        echo "<tr class='list'><td colspan='5'>".$text[53]."</td></tr>";
      }
      ?>
    </table>
    <?php
    //Impresion de numeros
    echo paginar($pag, $total, $tampag, "mod-usuarios.php?pag=");
    ?>
    <div class='aviso'><?php echo $alert; ?></div>
  </div>
  <form method='POST' name='MOusers' id='MOusers' action='mod-usuarios.php?pag=<?php echo $pag; ?><?php if(function_exists('csrf_input')){ csrf_input(); } ?>' enctype='multipart/form-data'>
    <input type='hidden' name='pag' id='pag' value='<?php echo $pag; ?>' />
    <input type='hidden' name='values' id='values' value='' />
    <input type='hidden' name='action' id='action' value='' />
    <input type='hidden' name='hexpass' id='hexpass' value='' />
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