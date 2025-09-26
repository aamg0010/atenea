# Despliegue en Producción

## Opción 1: Servidor VPS/Dedicado con Docker

### Requisitos:
- Ubuntu/Debian/CentOS
- Docker y Docker Compose instalados
- Dominio configurado (opcional)

### Pasos:
1. **Subir archivos al servidor:**
   ```bash
   scp -r . usuario@tu-servidor:/var/www/tu-app/
   ```

2. **En el servidor, configurar producción:**
   ```bash
   cd /var/www/tu-app/
   cp .env.prod .env
   # Editar .env con contraseñas seguras
   nano .env
   ```

3. **Desplegar:**
   ```bash
   docker-compose -f docker-compose.prod.yml --env-file .env up -d
   ```

4. **Configurar dominio (opcional):**
   - Apuntar DNS a la IP del servidor
   - Usar puerto 80 (ya configurado en prod)

## Opción 2: DigitalOcean App Platform

### Pasos:
1. Crear cuenta en DigitalOcean
2. Conectar repositorio GitHub
3. Configurar variables de entorno:
   - `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`
4. Añadir base de datos MySQL managed
5. Deploy automático

## Opción 3: Railway.app (Gratuito para empezar)

### Pasos:
1. Conectar GitHub a Railway
2. Deploy automático desde repositorio
3. Añadir MySQL database
4. Configurar variables de entorno

## Opción 4: Docker Hub + Servidor

### 1. Preparar imagen:
```bash
# Construir imagen
docker build -t tu-usuario/mi-app .

# Subir a Docker Hub
docker push tu-usuario/mi-app
```

### 2. En servidor de producción:
```bash
# Crear docker-compose simplificado
version: '3.8'
services:
  web:
    image: tu-usuario/mi-app
    ports:
      - "80:80"
    environment:
      - DB_HOST=db
      - DB_USER=magma_user
      - DB_PASS=password_segura
      - DB_NAME=magma
  db:
    image: mysql:8.0
    environment:
      - MYSQL_ROOT_PASSWORD=root_password_segura
      - MYSQL_DATABASE=magma
      - MYSQL_USER=magma_user
      - MYSQL_PASSWORD=password_segura
```

## Opción 5: Shared Hosting Tradicional

### Si no puedes usar Docker:
1. Subir archivos PHP via FTP
2. Crear base de datos MySQL en el panel de hosting
3. Actualizar `panel/panel/inc/datasql.php` con credenciales del hosting
4. Importar SQL desde `MIGRATIONS/000_initial_schema.sql`

## Seguridad en Producción

### Cambiar contraseñas:
- Base de datos: Usar contraseñas fuertes
- Usuario admin: Cambiar desde la aplicación

### Configurar HTTPS:
```bash
# Con Certbot (Let's Encrypt)
sudo apt install certbot python3-certbot-apache
sudo certbot --apache -d tu-dominio.com
```

### Firewall:
```bash
# Ubuntu/Debian
sudo ufw allow 80
sudo ufw allow 443
sudo ufw allow 22
sudo ufw enable
```

## Comandos Útiles

### Ver logs:
```bash
docker-compose -f docker-compose.prod.yml logs -f
```

### Backup base de datos:
```bash
docker-compose -f docker-compose.prod.yml exec db mysqldump -u root -p magma > backup.sql
```

### Actualizar aplicación:
```bash
git pull
docker-compose -f docker-compose.prod.yml up -d --build
```