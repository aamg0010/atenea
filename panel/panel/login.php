<?php
include_once(__DIR__ . '/inc/csrf.php');
csrf_validate();

session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: text/html; charset=utf-8');
if(isset($_SESSION['idusr'],$_SESSION['estado'],$_SESSION['nivel'])) {
  header("Location: index.php");
}
require("inc/connect.php");
if(isset($_SESSION['lenguaje']) && $_SESSION['lenguaje']!="ESP") require("inc/translate".$_SESSION['lenguaje'].".php");
  else require("inc/translate.php");
require("inc/functions.php");
/*********************************************
 * Carga de datos de empresa                 *
 ********************************************/
$DE = fetch_array(query("SELECT * FROM datempresa LIMIT 1",$lnk));
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title><?php echo ucfirst($text[0]); ?></title>
    <link href="css/style-login.css" rel="stylesheet" type="text/css" />
    <script type="text/javascript" src="js/jquery.min.js"></script>
    <script type="text/javascript" src="js/sha1.js"></script>
    <script type="text/javascript" src="js/jquery.login.js"></script>
  </head>
  <body>
    <div class='sheet'>
      <h1><?php echo $text[13]; ?></h1>
      <h2>&gt;&gt; <?php echo $DE['razonsocial']; ?> &lt;&lt;</h2>
      <div class='login'>
        <div id='sub'>
          <ul>
            <li><?php echo $text[14]; ?>: </li>
            <li><input type='text' name='user' id='user' value='' tabindex='1' />
          </ul>
          <div class='limpio'></div>
          <ul>
            <li><?php echo $text[15]; ?>: </li>
            <li><input type='password' name='pass' id='pass' value='' tabindex='2' />
          </ul>
          <div class='limpio'></div>
        </div>
        <div id='loginval'><a href='#' tabindex='3'><img src='images/login.png' alt='Login' title='Login' /></a></div>
        <div class='limpio'></div>
        <div class='errors'></div>
      </div>
      <h6>Designed & Developed by Tecnolog&iacute;a Bajo Arag&oacute;n - &copy;&reg;&trade; 2011 - <?php echo date("Y");?></h6>
    </div>
  </body>
</html>