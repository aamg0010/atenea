<?php
include_once(__DIR__ . '/inc/csrf.php');
csrf_validate();

include("inc/header.php");
if (isset($_POST['modo']))
{
	if ($_POST['modo']=='alta')
	{
		query("INSERT INTO modelos_moldes (id,molde) VALUES (:id,:molde)", $lnk, [":id"=>(int)($_POST["id"]??0), ":molde"=>(int)($_POST["molde"]??0)]);
	}
	elseif ($_POST['modo']=='borralin')
	{
		query("DELETE FROM modelos_moldes WHERE id=:id AND molde=:molde", $lnk, [":id"=>(int)($_POST["id"]??0), ":molde"=>(int)($_POST["molde"]??0)]);
	}
}
$conte= "<table width=600 style='margin-left:40px;border: 1px solid;'><tr><td><u>Molde</u></td></td><td style='width:130px;'><u>Eliminar</u></td></tr>\n";
$qu=query("SELECT m.codigo AS codigo, m.id AS id FROM modelos AS m, modelos_moldes AS mm WHERE m.id=mm.molde AND mm.id=:id ORDER BY m.id", $lnk, [":id"=>(int)($_POST["id"]??0)]);
while ($ru=fetch_array($qu))
{
  $conte.= "<tr><td>".$ru['codigo']."</td><td style='width:30px;'><img src='images/anular.png' id='".$_POST['id']."-".$ru['id']."' class='eliminarmo' style='cursor:pointer;' /></td></tr>\n";
}
$conte.= "</table>";
echo $conte;
?>