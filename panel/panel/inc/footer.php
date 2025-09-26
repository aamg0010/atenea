        </div>
      </div>
      <div class='limpio'></div>
      <div class='pie'>
        <?php
        if(strlen($DE['direccion'])>0) echo $DE['direccion'];
        if(strlen($DE['telefono'])>0) echo "&nbsp;|&nbsp;".$text[35].": ".$DE['telefono'];
        if(strlen($DE['fax'])>0) echo "&nbsp;|&nbsp;".$text[36].": ".$DE['fax'];
        if(strlen($DE['email'])>0) echo "&nbsp;|&nbsp;".$text[37].": <a href='mailto:".$DE['email']."'>".$DE['email']."</a>";
        ?>
      </div>
    </div>
  </body>
</html>
<?php
close($lnk);
?>