# APP MAGMA — Parches de mantenimiento (sept 2025)

## Qué cambia
- PDO + consultas preparadas (helpers compatibles).
- CSRF global en peticiones POST.
- UTF-8, funciones deprecadas corregidas (`split` → `explode`).
- Endurecimiento de sesión y cabeceras básicas.
- Uploads con whitelist de extensión/MIME y límite de tamaño.
- `.htaccess` para impedir ejecución en carpetas de subida.
- `.env.example` para variables de entorno.
- `MIGRATIONS_pass_hash.sql` para añadir `pass_hash`.

## Pasos recomendados
1. Copia `.env.example` como `.env` y rellena credenciales reales en el servidor (no subas `.env` al repo).
2. Aplica la migración SQL para añadir `pass_hash` (estructura) si no existe.
3. Despliega el código y prueba login, formularios y subidas.
4. En producción, activa una **CSP** en `inc/security.php` cuando se actualice el JS legacy.
5. Planifica actualización de jQuery (1.7.1 → 3.7.1+) y plugins asociados.
