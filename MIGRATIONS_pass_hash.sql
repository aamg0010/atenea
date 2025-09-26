-- Añade columna de hash y migra contraseñas en claro si existieran
ALTER TABLE menusers ADD COLUMN pass_hash VARCHAR(255) NULL;

-- Si hay columna 'pass' en claro, convertir progresivamente desde PHP al primer login:
-- UPDATE menusers SET pass_hash = SOME_HASH_FUNCTION(pass)  -- NO RECOMENDADO desde SQL puro
-- Recomendado: durante el login, si pass_hash es NULL y la comparación con 'pass' en claro coincide,
-- guardar password_hash($pass, PASSWORD_DEFAULT) en pass_hash y vaciar 'pass'.
