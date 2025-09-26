<?php
function csrf_token() {
  if (session_status() !== PHP_SESSION_ACTIVE) session_start();
  if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
  return $_SESSION['csrf'];
}
function csrf_input() { echo '<input type="hidden" name="csrf" value="'.csrf_token().'">'; }
function csrf_validate() {
  if ($_SERVER['REQUEST_METHOD']==='POST') {
    $sent = $_POST['csrf'] ?? '';
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) { http_response_code(400); die('CSRF inválido'); }
  }
}?>