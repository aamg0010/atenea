<?php
// login.php (inc) - Parche 2025-09: prepared statements + password_hash + fallback legacy
header("Content-type: text/html; charset=utf-8");

require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/csrf.php';

// Valida CSRF solo si viene por POST (por compatibilidad con AJAX GET?action=login)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (function_exists('csrf_validate')) { csrf_validate(); }
}

/**
 * Autenticación con prioridad a pass_hash (bcrypt) y fallback a 'pass' legacy en claro.
 * Si entra con legacy, rehash al vuelo y se borra 'pass' para endurecer.
 */
function authUser($user, $pass ,$lnk) {
  $user = trim((string)$user);
  $pass = (string)$pass;

  // Traer hash y (opcional) contraseña legacy
  $stmt = query("SELECT id, pass_hash, pass, estado FROM menusers WHERE user = :u LIMIT 1", $lnk, [":u"=>$user]);
  $row = $stmt->fetch();
  if (!$row) return "0";
  if (isset($row['estado']) && (int)$row['estado'] !== 1) return "0"; // usuario desactivado

  $ok = false;

  // 1) Si hay hash bcrypt, verificar
  if (!empty($row['pass_hash']) && password_verify($pass, $row['pass_hash'])) {
    $ok = true;
    // Rehash por si el algoritmo/param cambió
    if (password_needs_rehash($row['pass_hash'], PASSWORD_DEFAULT)) {
      $new = password_hash($pass, PASSWORD_DEFAULT);
      query("UPDATE menusers SET pass_hash=:h WHERE id=:id", $lnk, [":h"=>$new, ":id"=>$row['id']]);
    }
  } else {
    // 2) Fallback: si hay contraseña legacy en claro y coincide, migrar a hash
    if (!empty($row['pass']) && hash_equals((string)$row['pass'], $pass)) {
      $new = password_hash($pass, PASSWORD_DEFAULT);
      query("UPDATE menusers SET pass_hash=:h, pass=NULL WHERE id=:id", $lnk, [":h"=>$new, ":id"=>$row['id']]);
      $ok = true;
    }
  }

  if (!$ok) return "0";

  // Sesión segura
  if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
  session_regenerate_id(true);
  $_SESSION['uid'] = (int)$row['id'];
  return "1";
}

// Controlador sencillo
$action = $_REQUEST['action'] ?? '';
if ($action === 'login') {
  $u = $_POST['user'] ?? $_GET['user'] ?? '';
  $p = $_POST['pass'] ?? $_GET['pass'] ?? '';
  echo authUser($u, $p, $lnk);
  exit;
}

// Si se accede sin acción, no hacemos nada para evitar exponer nada.
echo "0";
