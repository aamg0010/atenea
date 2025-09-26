<?php
ini_set("memory_limit","512M");
if (isset($_GET['img'])){
  if (file_exists($_GET['img'])){ 
    if (isset($_GET['val'])) $val=$_GET['val']; else $val=150;
    
    if (isset($_GET['dimenx'])) $dimmax=$_GET['dimenx']; else $dimmax=$val;
    if (isset($_GET['dimeny'])) $dimmay=$_GET['dimeny']; else $dimmay=$val;
    
    $tipo=strtoupper(substr(strrchr($_GET['img'],"."),1));
    switch ($tipo){
      case "JPEG":
      case "JPG":
                $fuente = imagecreatefromjpeg($_GET['img']);
                break;
      case "GIF":
                $fuente = imagecreatefromgif($_GET['img']);
                break;
      case "BMP":
                $fuente = imagecreatefromwbmp($_GET['img']);
                break;
      case "PNG":
                $fuente = imagecreatefrompng($_GET['img']);
                break;
    }
        
    $imgAncho = imagesx ($fuente); 
    $imgAlto = imagesy ($fuente);
    
    //************** NO EDITAR **************//
    if ($imgAncho > $imgAlto)
    {
      if($dimmax>$imgAncho)
      {
  		  $ancho = $imgAncho; 
    	}
    	else
      {
    		$ancho = $dimmax; 
    	}
      $alto=$imgAlto*$ancho/$imgAncho;
    }
    else
    {
      if($dimmay>$imgAlto)
      {
  		  $alto = $imgAlto; 
    	}
    	else
      {
    		$alto = $dimmay; 
    	}
      $ancho=$imgAncho*$alto/$imgAlto;
    }
    
    //************** FIN NO EDITAR **************//
    
    $imagen = ImageCreatetruecolor($ancho,$alto); 
    
    imagecopyresampled($imagen,$fuente,0,0,0,0,$ancho,$alto,$imgAncho,$imgAlto); 
    switch ($tipo){
      case "JPEG":
      case "JPG":
                header('Content-type: image/jpeg');
                imagejpeg($imagen);
                break;
      case "GIF":
                header('Content-type: image/gif');
                imagegif($imagen);
                break;
      case "BMP":
                header("Content-type: image/vnd.wap.wbmp");
                imagewbmp($imagen);
                break;
      case "PNG":
                header("Content-type: image/png");
                imagepng($imagen);
                break;
    }    
  }
}
?>