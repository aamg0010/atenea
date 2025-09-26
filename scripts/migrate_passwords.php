<?php
// Uso: php scripts/migrate_passwords.php
require __DIR__ . '/../panel/panel/inc/connect.php';

// Configuración: actualiza estos nombres si tu esquema difiere
$table = 'menusers';
$userCol = 'user';
$legacyPassCol = 'pass';       // Contraseña antigua (texto plano o hash débil)
$newPassHashCol = 'pass_hash'; // Nuevo hash

// Selecciona usuarios que tengan pass_hash NULL pero sí contraseña antigua
$sql = "SELECT id, {$userCol}, {$legacyPassCol} FROM {$table} WHERE {$newPassHashCol} IS NULL AND {$legacyPassCol} IS NOT NULL AND {$legacyPassCol} <> ''";
$stmt = query($sql, $lnk);
$count = 0;

while ($row = $stmt->fetch()) {
    $id   = (int)$row['id'];
    $orig = (string)$row[$legacyPassCol];

    // Si detectas prefijos/formatos de MD5/SHA1, podrías pedir a usuarios cambiar contraseña.
    // Aquí asumimos texto plano legacy. Si fuera MD5, necesitarías que el usuario introduzca de nuevo su contraseña para migrarla con seguridad.
    $hash = password_hash($orig, PASSWORD_DEFAULT);
    $upd = query("UPDATE {$table} SET {$newPassHashCol} = :h WHERE id = :id", $lnk, [":h"=>$hash, ":id"=>$id]);
    $count++;
}
echo "Usuarios migrados: {$count}\n";
