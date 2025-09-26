<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>
      <?php
      echo $DE['razonsocial'];
      if(strlen($DE['comercial'])>0) echo "&nbsp;::&nbsp;".$DE['comercial'];
      if(strlen($DE['auxtitulo'])>0) echo "&nbsp;::&nbsp;".$DE['auxtitulo'];
      echo "&nbsp;::&nbsp;".$text[0];
      ?>
    </title>
    <link href="css/style.css" rel="stylesheet" type="text/css" />
    <link href="css/style-resto.css" rel="stylesheet" type="text/css" />
    <link href="css/jquery.treeview.css" rel="stylesheet" type="text/css" />
    <script type="text/javascript" src="js/jquery.min.js"></script>
    <script type="text/javascript" src="js/jquery.cookie.js"></script>
    <script type="text/javascript" src="js/jquery.treeview.js"></script>
    <script type="text/javascript" src="js/sha1.js"></script>
    <script type="text/javascript" src="js/default.js"></script>
    <script>
    $(document).ready(function(){
      $("#example").treeview({
        animated: "fast"
      });
    });
    </script>
    <link href="css/calendar-win2k-1.css" rel="stylesheet" type="text/css" />
    <script type="text/javascript" src="js/calendar.js"></script>
    <script type="text/javascript" src="js/lang/calendar-es.js"></script>
    <script type="text/javascript" src="js/calendar-setup.js"></script>
  </head>
  <body>
    <div class='sheet'>
      <div class='botonera'>
        <?php
        $Qmenu = query("SELECT * FROM menuadmin ORDER BY id ASC",$lnk);
        if(num_rows($Qmenu)>0) {
          if($_SESSION['lenguaje']!="ESP") $lang = $_SESSION['lenguaje']; else $lang = "";
          while ($menu = fetch_array($Qmenu)) {
            $menuCompleto[$menu['id']] = array('name' => $menu['titulo'.$lang],'parent' => $menu['padre'],'url' => $menu['url'],'lvl' => $menu['nivel']);
          }
          //Generamos el menu empezando por la categoria 0 (Las que tienen padre 0)
          echo "<div id='example' class='filetree treeview-black'>\n";
          echo "<a href='index.php'><div class='home'></div></a>\n";
          generarMenu(0,$lnk);
          echo "</div>\n";
        } 
        ?>
      </div>
      <div class='cuerpo'>
        <div class='body'>