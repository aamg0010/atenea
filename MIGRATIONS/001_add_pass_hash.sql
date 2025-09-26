-- Crea columna de hash si no existe y mantiene la antigua por compatibilidad
ALTER TABLE menusers ADD COLUMN IF NOT EXISTS pass_hash VARCHAR(255) NULL;

-- (Opcional) Si la columna antigua es `pass`, puedes renombrarla para evitar confusiones:
-- ALTER TABLE menusers CHANGE `pass` `pass_legacy` VARCHAR(255);
-- No se recomienda hashear desde SQL: hazlo con PHP para usar password_hash().
