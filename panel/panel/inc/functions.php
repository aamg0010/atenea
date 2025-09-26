<?php
/*******************************************************************************
 * 08 de Febrero de 2012                                                       *
 * Este obra de Tecnología Bajo Aragón SL está bajo una licencia               *
 * Creative Commons Reconocimiento-NoComercial-CompartirIgual 3.0 Unported.    *
 ******************************************************************************/

/*******************************************************************************
 * Funciones de desarrollo                                                     *
 ******************************************************************************/
function ordenLibre ($tabla, $lnk, $where = "") {
  $orden = 1;
  $res = query ("SELECT orden FROM ".$tabla.$where." ORDER BY orden ASC",$lnk);
  if (num_rows($res)>0) {
    while ($xes = fetch_array($res)) {
      if ($xes['orden']>$orden) {
        $orden = $xes['orden'];
        return $orden;
      } else {
        $orden++;
      }
    }
  }
  return $orden;
}

/*******************************************************************************
 * Funciones de desarrollo del menu                                            *
 ******************************************************************************/
//Funcion que comprueba si una categoría tiene más nodos colgando de ella
function haveMoreChilds($key,$lnk) {
  $test = query("SELECT * FROM menuadmin WHERE padre = \"".$key."\" ORDER BY id ASC",$lnk);
  if(num_rows($test)>0) {
    return 1;
  } else {
    return 0;
  }
}
//Funcion recursiva que imprime las categorias como listas desordenadas en html
function generarMenu($parent,$lnk) {

  $has_childs = false;
  //this prevents printing 'ul' if we don't have subcategories for this category
  
  global $menuCompleto;
  //use global array variable instead of a local variable to lower stack memory requierment
  
  foreach($menuCompleto as $key => $value) {

    if ($value['parent'] == $parent) {
      
      if($_SESSION['nivel']>=$value['lvl']) {

        //if this is the first child print '<ul>'                       
        if ($has_childs === false) {
          //don't print '<ul>' multiple times                             
          $has_childs = true;
          echo "\n<ul>\n";
        }

        if($value['url']=="#") {
          if(haveMoreChilds($key,$lnk)==0) {
            echo "<li class='closed'><span class='folder'>".$value['name']."</span>";
          } else {
            echo "<li><span class='folder'>".$value['name']."</span>";
          }
        } else {
          echo "<li><a href='".$value['url']."' class='file'>".$value['name']."</a>";
        }
  
        generarMenu($key,$lnk);
        //call function again to generate nested list for subcategories belonging to this category
        echo "</li>\n";

      }
    }
  }
  if ($has_childs === true) echo "</ul>\n";
}

/*******************************************************************************
 * Funciones de formatos de fechas                                             *
 ******************************************************************************/
function formfecha($fecha) { //Formatea la fecha al formato dd/mm/aaaa
  if (strlen($fecha)>0) {
	 $anyo = substr($fecha,0,4);
	 $mes = substr($fecha,5,2);
	 $dia = substr($fecha,8,2);
	 $resfecha = $dia."/".$mes."/".$anyo;
	 return $resfecha;
	} else {
    return ("01/01/1990");
  }
}
function formfechahora($fecha) { //Formatea la fecha al formato dd/mm/aaaa hh:mm:ss
  if (strlen($fecha)>0) {
   $anyo = substr($fecha,0,4);
	 $mes = substr($fecha,5,2);
	 $dia = substr($fecha,8,2);
	 $hora = substr($fecha,11,2);
	 $minutos = substr($fecha,14,2);
	 $segundos = substr($fecha,17,2);
	 $resfecha = $dia."/".$mes."/".$anyo." ".$hora.":".$minutos.":".$segundos;
	 return $resfecha;
	} else {
    return ("01/01/1990 00:00:00");
  }
}
function formhora($fecha) {
  if (strlen($fecha)>0) {
	 $hora = substr($fecha,11,2);
	 $minutos = substr($fecha,14,2);
	 $resfecha = $hora.":".$minutos;
	 return $resfecha;
	} else {
    return ("00:00");
  }
}
function fechabd($fecha) {
	if (strlen($fecha)>0) {
		$dia = substr($fecha,0,2);
		$mes = substr($fecha,3,2);
		$anyo = substr($fecha,6,4);
		return ($anyo."-".$mes."-".$dia);
	} else {
		return "1900-01-01";
	}
}

function fechahorabd($fecha) {
	if (strlen($fecha)>0) {
		$dia = substr($fecha,0,2);
		$mes = substr($fecha,3,2);
		$anyo = substr($fecha,6,4);
		$hora = substr($fecha,11,2);
	  $minutos = substr($fecha,14,2);
	  $segundos = substr($fecha,17,2);
		return ($anyo."-".$mes."-".$dia." ".$hora.":".$minutos.":".$segundos);
	} else {
		return "1900-01-01 01:01:01";
	}
}

function mesTexto($mes) {
  global $text;
	switch ($mes) {
		case 1:
				$cmes=$text[1];
				break;
		case 2:
				$cmes=$text[2];
				break;
		case 3:
				$cmes=$text[3];
				break;
		case 4:
				$cmes=$text[4];
				break;
		case 5:
				$cmes=$text[5];
				break;
		case 6:
				$cmes=$text[6];
				break;
		case 7:
				$cmes=$text[7];
				break;
		case 8:
				$cmes=$text[8];
				break;
		case 9:
				$cmes=$text[9];
				break;
		case 10:
				$cmes=$text[10];
				break;
		case 11:
				$cmes=$text[11];
				break;
		case 12:
				$cmes=$text[12];
        break;
	}
	return $cmes;
}
function fechaATexto($fecha) {
  global $text;
	$dia = substr($fecha,0,2);
	$mes = substr($fecha,3,2);
	$anyo = substr($fecha,6,4);
  $cmes = "";
  
	switch ($mes) {
		case 1:
				$cmes=$text[1];
				break;
		case 2:
				$cmes=$text[2];
				break;
		case 3:
				$cmes=$text[3];
				break;
		case 4:
				$cmes=$text[4];
				break;
		case 5:
				$cmes=$text[5];
				break;
		case 6:
				$cmes=$text[6];
				break;
		case 7:
				$cmes=$text[7];
				break;
		case 8:
				$cmes=$text[8];
				break;
		case 9:
				$cmes=$text[9];
				break;
		case 10:
				$cmes=$text[10];
				break;
		case 11:
				$cmes=$text[11];
				break;
		case 12:
				$cmes=$text[12];
        break;
	}
  
  return ($dia." ".$cmes." ".$anyo);
}
/*******************************************************************************
 * Funciones de calculos de fechas                                             *
 ******************************************************************************/
function DecimalAHora($dec) {
  $valor = explode(".",$dec);

  if(isset($valor[0])) $horas = $valor[0];
    else $horas = 0;
  
  if(isset($valor[1])) $decimales = $valor[1];
    else $decimales = 0;
  
  $minutos = ($decimales * 60)/100;
  if (strlen($minutos)==1) $minutos="0".$minutos;  
  
  return($horas.":".$minutos);
}
function HoraADecimal($hora) {
  $valor = explode(":",$hora);

  if(isset($valor[0])) $horas = $valor[0];
    else $horas = 0;
  
  if(isset($valor[1])) $minutos = $valor[1];
    else $minutos = 0;
  
  $decimales = ($minutos * 100)/60;  
  
  return($horas.".".$decimales);
}
function sumahoras($hora1, $hora2) {
  $hora1 = explode(":",$hora1);
  $hora2 = explode(":",$hora2);
  $horas = (int)$hora1[0] + (int)$hora2[0];
  $minutos = (int)$hora1[1] + (int)$hora2[1];
  $horas += (int)($minutos/60);
  $minutos = $minutos%60;
  if($minutos<10) $minutos = "0".$minutos;
  return ($horas.":".$minutos);
}
function restahoras($h1,$h2) {
  $h = ((strtotime($h1)-strtotime($h2)))/3600;
  $m = intval((($h)-intval($h))*60);
  $s = intval((((($h)-intval($h))*60)-$m)*60);
  return (intval($h)<10?'0'.intval($h):intval($h)).':'.($m<10?'0'.$m:$m).':'.($s<10?'0'.$s:$s);
}
//Función que suma dias a una fecha y devuelve otra fecha
function sumadias($fecha,$ndias) {
  list($dia,$mes,$anyo) = explode("/", $fecha);
  $nueva = mktime(0,0,0, $mes,$dia,$anyo) + ($ndias * 24 * 60 * 60);
  $nuevafecha = date("d/m/Y",$nueva);
  return $nuevafecha;
}
//Función que resta dias a una fecha y devuelve otra fecha
function restadias($fecha,$ndias) {
  list($anyo,$mes,$dia) = explode("-", $fecha);
  $nueva = mktime(0,0,0, $mes,$dia,$anyo) - ($ndias * 24 * 60 * 60);
  $nuevafecha = date("Y-m-d",$nueva);
  return $nuevafecha;
}
function comparafechas($fini,$ffin) {
  list($dia1,$mes1,$anyo1) = explode("/", $fini);
  list($dia2,$mes2,$anyo2) = explode("/", $ffin);
  $tf1 = mktime(0,0,0,$mes1,$dia1,$anyo1);
  $tf2 = mktime(0,0,0,$mes2,$dia2,$anyo2);
  if ($tf1 > $tf2) // Si la primera fecha es mayor que la segunda, devolver 1
    return 1;
  if ($tf1 < $tf2) // Si la primera fecha es menor que la segunda, devolver -1
    return -1;
  if ($tf1 == $tf2) // Si la primera fecha es igual a la segunda, devolver 0
    return 0;
}

/*******************************************************************************
 * Funciones de formatos de cadenas                                            *
 ******************************************************************************/
function stripsV2($valor) {
    if (is_array($valor)) {
      $valor=array_map('stripsV2', $valor);
    }
    else {  
      $valor=stripslashes($valor);
      $valor=str_replace('"',"'",$valor);
      $valor=str_replace(chr(0),"'",$valor);
    }
    return $valor;
}

function toHTML($texto) {
  $textoHTML = "";
  $car_buscados = array("€","@","ñ","Ñ","á","à","ä","Á","À","Ä","é","è","ë","É","È","Ë","í","ì","ï","Í","Ì","Ï","ó","ò","ö","Ó","Ò","Ö","ú","ù","ü","Ú","Ù","Ü","\n");
  $car_reemplazo = array("&euro;","&#64;","&ntilde;","&Ntilde;","&aacute;","&agrave;","&auml;","&Aacute;","&Agrave;","&Auml;","&eacute;","&egrave;","&euml;","&Eacute;","&Egrave;","&Euml;","&iacute;","&igrave;","&iuml;","&Iacute;","&Igrave;","&Iuml;","&oacute;","&ograve;","&ouml;","&Oacute;","&Ograve;","&Ouml;","&uacute;","&ugrave;","&uuml;","&Uacute;","&Ugrave;","&Uuml;","<br />");
  $textoHTML = str_replace($car_buscados,$car_reemplazo,$texto);
  return $textoHTML;
}

function fromHTML($textoHTML) {
  $texto = "";
  $car_buscados = array("&euro;","&#64;","&ntilde;","&Ntilde;","&aacute;","&agrave;","&auml;","&Aacute;","&Agrave;","&Auml;","&eacute;","&egrave;","&euml;","&Eacute;","&Egrave;","&Euml;","&iacute;","&igrave;","&iuml;","&Iacute;","&Igrave;","&Iuml;","&oacute;","&ograve;","&ouml;","&Oacute;","&Ograve;","&Ouml;","&uacute;","&ugrave;","&uuml;","&Uacute;","&Ugrave;","&Uuml;","<br />");
  $car_reemplazo = array("€","@","ñ","Ñ","á","à","ä","Á","À","Ä","é","è","ë","É","È","Ë","í","ì","ï","Í","Ì","Ï","ó","ò","ö","Ó","Ò","Ö","ú","ù","ü","Ú","Ù","Ü","\n");
  $texto = str_replace($car_buscados,$car_reemplazo,$textoHTML);
  return $texto;
}

/*******************************************************************************
 * Funciones de paginar                                                        *
 * actual: Pagina actual                                                       *
 * total: Total de registros                                                   *
 * por_pagina: Registros por pagina                                            *
 * enlace: Texto del enlace                                                    *
 * Devuelve un texto que representa la paginacion                              *
 ******************************************************************************/
function paginar($actual, $total, $por_pagina, $enlace) {

  $total_paginas = ceil($total/$por_pagina);
  $anterior = $actual - 1;
  $posterior = $actual + 1;
  
  $texto = "<div id='pag'>";
  
  if ($actual>1) $texto.= "<a href=".$enlace.$anterior.">&laquo;</a>&nbsp;";
    else $texto.= "<b>&laquo;</b>&nbsp;";
  
  for ($i=1; $i<$actual; $i++) {
    $texto .= "<a href=".$enlace.$i.">".$i."</a>&nbsp;";
  }
  
  $texto .= "<b>".$actual."</b>";
  
  for ($i=$actual+1; $i<=$total_paginas; $i++) {
    $texto .= "&nbsp;<a href=".$enlace.$i.">".$i."</a>";
  }
  
  if ($actual<$total_paginas) {
    $texto .= "&nbsp;<a href=".$enlace.$posterior.">&raquo;</a>";
  } else {
    $texto .= "&nbsp;<b>&raquo;</b>";
  }
  
  $texto.= "<span class='emr'>&nbsp;</span></div>";
  
  return $texto;
}
function fixText($texto) {
  $texto = strtolower($texto);
  $texto = trim($texto);
  $especiales = array("_"," ","á","é","í","ó","ú","ñ","ü",",");
  $reemplazos = array("-","-","a","e","i","o","u","n","u","");
  
  $texto = str_replace($especiales, $reemplazos, $texto);
  
  return $texto;
}
?>