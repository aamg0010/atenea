# 🚀 DESPLEGAR EN RAILWAY - GUÍA PASO A PASO

## 📋 PASOS PREVIOS (EN TU PC)

### 1. Inicializar Git (si no lo has hecho)
```bash
cd /tu/proyecto
git init
git add .
git commit -m "Initial commit"
```

### 2. Subir a GitHub
1. Crea un repositorio en GitHub (https://github.com/new)
2. Conecta tu proyecto:
```bash
git remote add origin https://github.com/tu-usuario/tu-repo.git
git branch -M main
git push -u origin main
```

## 🎯 DESPLEGAR EN RAILWAY

### 1. Crear cuenta
- Ve a https://railway.app
- Regístrate con GitHub

### 2. Crear nuevo proyecto
1. Click en "New Project"
2. Selecciona "Deploy from GitHub repo"
3. Conecta tu repositorio
4. Railway detectará automáticamente el Dockerfile

### 3. Configurar la aplicación web
1. Railway creará un servicio automáticamente
2. Ve a Settings > General
3. Cambia el nombre a "web" o similar
4. En "Build Command" deja vacío
5. En "Start Command" deja vacío (usará el Dockerfile)

### 4. Añadir base de datos MySQL
1. En tu proyecto, click "+ Add Service"
2. Selecciona "Database" > "MySQL"
3. Railway creará automáticamente las variables:
   - MYSQL_URL
   - MYSQL_HOST
   - MYSQL_PORT
   - MYSQL_USER
   - MYSQL_PASSWORD
   - MYSQL_DATABASE

### 5. Configurar variables de entorno para la web
En tu servicio web, ve a "Variables" y añade:

```
DB_HOST=${{MySQL.MYSQL_HOST}}
DB_USER=${{MySQL.MYSQL_USER}}
DB_PASS=${{MySQL.MYSQL_PASSWORD}}
DB_NAME=${{MySQL.MYSQL_DATABASE}}
PORT=80
```

### 6. Importar base de datos
1. Ve al servicio MySQL > "Data"
2. Click "Query"
3. Copia y pega el contenido de `init-db.sql`
4. Click "Run Query"

### 7. Deploy y obtener URL
1. Railway comenzará el deploy automáticamente
2. Una vez completado, ve a Settings > "Generate Domain"
3. ¡Tu aplicación estará en línea!

## 🔧 CONFIGURACIÓN FINAL

### Credenciales de acceso:
- **Usuario:** admin
- **Contraseña:** admin

### ⚠️ IMPORTANTE - CAMBIAR CONTRASEÑA:
1. Accede a tu app en Railway
2. Ve a `/panel/panel/`
3. Inicia sesión con admin/admin
4. Cambia inmediatamente la contraseña

## 🎉 ¡LISTO!

Tu aplicación estará disponible en una URL como:
`https://tu-proyecto-xxx.railway.app/panel/panel/`

## 🔄 ACTUALIZACIONES

Para actualizar la aplicación:
1. Haz cambios en tu código local
2. Commit y push a GitHub:
```bash
git add .
git commit -m "Actualización"
git push
```
3. Railway desplegará automáticamente

## 📞 SOPORTE

Si tienes problemas:
1. Revisa los logs en Railway > Service > Logs
2. Verifica las variables de entorno
3. Asegúrate de que la base de datos esté corriendo