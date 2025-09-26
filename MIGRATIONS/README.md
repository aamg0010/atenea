# Migraciones de contraseñas

1) Ejecuta `001_add_pass_hash.sql` para añadir la columna `pass_hash` si no existe.
2) Ejecuta desde línea de comandos (CLI) el script `migrate_passwords.php` para convertir contraseñas antiguas
   almacenadas en texto plano (o MD5/SHA1) a `password_hash()` (bcrypt).
3) El login ya usa `password_verify()`. Si un usuario aún no migrado inicia sesión correctamente,
   puedes rehashear en el acto y borrar el valor antiguo.

> Nota: Ajusta la consulta de selección en `migrate_passwords.php` según tu esquema real (nombre de columnas).
