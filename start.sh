#!/bin/bash

# Esperar a que la base de datos esté lista
echo "Esperando conexión a la base de datos..."
while ! nc -z $DB_HOST ${DB_PORT:-3306}; do
  sleep 1
done
echo "Base de datos conectada!"

# Iniciar Apache
apache2-foreground