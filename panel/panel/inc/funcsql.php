<?php
function connect($server, $susr, $spas, $bd) {
  $dsn = "mysql:host={$server};dbname={$bd};charset=utf8mb4";
  $opt = [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC];
  return new PDO($dsn, $susr, $spas, $opt);
}
function close($lnk){}
function query($Q,$lnk,$args=[]) { if (empty($args)) return $lnk->query($Q); $stmt=$lnk->prepare($Q); $stmt->execute($args); return $stmt; }
function fetch_array($R){ return $R->fetch(); }
function fetch_row($R){ return $R->fetch(PDO::FETCH_NUM); }
function num_rows($R){ return $R->rowCount(); }
?>