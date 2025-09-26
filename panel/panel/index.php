<?php
include_once(__DIR__ . '/inc/csrf.php');
csrf_validate();

require("inc/header.php");
require("inc/doctype.php");
?>
<h1><?php echo $text[16]." ".$_SESSION['nombre'].", ".$text[17]; ?></h1>
<h2><?php echo $text[18]." ".date("H:i")." ".$text[19]." ".date("d")." ".$text[20]." ".mesTexto(date("m"))." ".$text[21]." ".date("Y")."."; ?>
<?php
require("inc/footer.php");
?>