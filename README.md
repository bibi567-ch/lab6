# 🐱🐶 Laboratorio 6 - Backend con Bases de Datos

# 📋 Descripción

Este proyecto es parte del Taller de Programación, diseñado para aprender a usar Laravel con MySQL en un contenedor Docker, implementando un CRUD (Create, Read, Update, Delete) completo con API REST y el ORM Eloquent.

El proyecto implementa una API RESTful en Laravel para gestionar dos entidades: gatos y perros. Se utiliza:

🐘 Laravel para el backend

🗄️ MySQL en contenedor Docker para la base de datos

🔥 Eloquent para interactuar con la tabla dogs

⚡ Consultas directas para la tabla gatos

🌟 Endpoints CRUD con soporte para parámetros como limit

# 🚀 Prerrequisitos

📝 Cuenta en GitHub: https://github.com/

🐘 PHP 8 o superior: https://www.php.net/downloads.php

💻 Visual Studio Code: https://code.visualstudio.com/

🐳 Docker y Docker Desktop instalados

# ⚙️ Instalación

1. 📥 Clonar el repositorio
bash
git clone <URL-de-tu-repositorio>
cd lab-laravel-mysql
2. 📦 Instalar dependencias de Composer
bash
composer install
3. ⚙️ Configurar variables de entorno
Editar el archivo .env con las credenciales de la base de datos:

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mydb
DB_USERNAME=root
DB_PASSWORD=rootpass
4. 🐳 Levantar contenedor MySQL con Docker
bash
docker-compose up -d
5. 🗃️ Ejecutar migraciones de la base de datos
bash
php artisan migrate
6. 🚀 Iniciar el servidor Laravel
bash
php artisan serve
📁 Estructura del Proyecto
text
lab-laravel-mysql/
├── 📂 routes/api.php           # Define rutas de la API para cats y dogs
├── 📂 app/Http/Controllers/    # Controladores (CatController y DogController)
├── 📂 database/migrations/     # Migraciones para las tablas
├── 🐳 docker-compose.yml       # Configuración del contenedor MySQL
└── 📄 README.md               # Documentación del proyecto
🌐 Endpoints de la API
🐱 Gatos (Usando consultas directas SQL)
Método	Endpoint	Descripción	Ejemplo
POST	/api/cats	Crear un nuevo gato	curl -X POST http://localhost:8000/api/cats -d "nombre=Garfield"
GET	/api/cats	Listar todos los gatos	curl http://localhost:8000/api/cats
GET	/api/cats?limit=N	Listar gatos con límite	curl "http://localhost:8000/api/cats?limit=5"
GET	/api/cats/{id}	Obtener gato por ID	curl http://localhost:8000/api/cats/1
PUT	/api/cats/{id}	Actualizar gato por ID	curl -X PUT http://localhost:8000/api/cats/1 -d "nombre=Garfield2"
DELETE	/api/cats/{id}	Eliminar gato por ID	curl -X DELETE http://localhost:8000/api/cats/1
🐶 Perros (Usando Eloquent ORM)
Método	Endpoint	Descripción	Ejemplo
POST	/api/dogs	Crear un nuevo perro	curl -X POST http://localhost:8000/api/dogs -H "Content-Type: application/json" -d '{"nombre":"Rex"}'
GET	/api/dogs	Listar todos los perros	curl http://localhost:8000/api/dogs
GET	/api/dogs?limit=N	Listar perros con límite	curl "http://localhost:8000/api/dogs?limit=5"
GET	/api/dogs/{id}	Obtener perro por ID	curl http://localhost:8000/api/dogs/1
PUT	/api/dogs/{id}	Actualizar perro por ID	curl -X PUT http://localhost:8000/api/dogs/1 -H "Content-Type: application/json" -d '{"nombre":"Rex2"}'
DELETE	/api/dogs/{id}	Eliminar perro por ID	curl -X DELETE http://localhost:8000/api/dogs/1
🧪 Testing con Postman
🔧 Configuración recomendada:
URL Base: http://localhost:8000/api

Headers: Content-Type: application/json (para POST/PUT de dogs)

Headers: Content-Type: application/x-www-form-urlencoded (para POST/PUT de cats)

📸 Capturas de pantalla requeridas:
✅ Creación de 5 gatos y 5 perros

✅ Listados con parámetro limit

✅ Operaciones GET, PUT, DELETE por ID

✅ Manejo de errores 404

✅ Colección completa de Postman

🐳 Configuración Docker
El archivo docker-compose.yml contiene:

Imagen: MySQL 8.0

Base de datos: mydb

Usuario: root

Contraseña: rootpass

Puerto: 3306

🔧 Comandos Útiles
bash
# 🗃️ Ejecutar migraciones
php artisan migrate

# 🗑️ Ejecutar migraciones fresh (elimina y recrea tablas)
php artisan migrate:fresh

# 🧹 Limpiar cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# 🔍 Ver estado de migraciones
php artisan migrate:status

# 🐳 Ver contenedores Docker
docker ps
📞 Soporte
Si encuentras algún problema:

✅ Verifica que Docker esté ejecutándose

✅ Confirma que las migraciones se hayan ejecutado correctamente

✅ Revisa los logs en storage/logs/laravel.log

✅ Ejecuta los comandos de limpieza de cache

🎯 Objetivos de Aprendizaje Cumplidos
✅ Implementación de CRUD completo

✅ Uso de Eloquent ORM y consultas directas

✅ Configuración de Docker con MySQL

✅ Creación de API RESTful con Laravel

✅ Manejo de migraciones de base de datos

✅ Implementación de parámetros de consulta (limit)
