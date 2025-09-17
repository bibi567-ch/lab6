Laboratorio 6 - Backend con Bases de Datos
Este proyecto es parte del Taller de Programación, diseñado para aprender a usar Laravel con MySQL en un contenedor Docker, implementando un CRUD (Create, Read, Update, Delete) con la API REST y el ORM Eloquent.
Descripción
El proyecto lab-laravel-mysql implementa una API RESTful en Laravel para gestionar dos entidades: gatos y perros. Se utiliza:

Laravel para el backend.
MySQL en un contenedor Docker para la base de datos.
Eloquent para interactuar con la tabla dogs.
Consultas directas para la tabla gatos.
Endpoints para operaciones CRUD con soporte para parámetros como limit.

Prerrequisitos

Cuenta en GitHub (https://github.com/).
PHP 8 o superior (https://www.php.net/downloads.php).
Visual Studio Code (https://code.visualstudio.com/).
Docker y Docker Desktop instalados.

Instalación

Clona el repositorio:git clone <URL-de-tu-repositorio>
cd lab-laravel-mysql


Instala dependencias de Composer:composer install


Configura el archivo .env con las credenciales de la base de datos:DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mydb
DB_USERNAME=root
DB_PASSWORD=rootpass


Levanta el contenedor MySQL con Docker:docker-compose up -d


Ejecuta las migraciones:php artisan migrate


Inicia el servidor Laravel:php artisan serve



Estructura del Proyecto

/routes/api.php: Define las rutas de la API para cats y dogs.
/app/Http/Controllers: Contiene CatController (consultas directas) y DogController (Eloquent).
/database/migrations: Migraciones para la tabla dogs.
docker-compose.yml: Configuración del contenedor MySQL.

Endpoints
Gatos

POST /api/cats: Crea un gato (ejemplo: curl -X POST http://localhost:8000/api/cats -d "nombre=naranjo").
GET /api/cats: Lista todos los gatos, soporta ?limit=N (ejemplo: curl http://localhost:8000/api/cats?limit=5).
GET /api/cats/{id}: Obtiene un gato por ID.
PUT /api/cats/{id}: Actualiza un gato por ID.
DELETE /api/cats/{id}: Elimina un gato por ID.

Perros

POST /api/dogs: Crea un perro (ejemplo: curl -X POST http://localhost:8000/api/dogs -H "Content-Type: application/json" -d '{"nombre":"Rex"}').
GET /api/dogs: Lista todos los perros, soporta ?limit=N.
GET /api/dogs/{id}: Obtiene un perro por ID.
PUT /api/dogs/{id}: Actualiza un perro por ID.
DELETE /api/dogs/{id}: Elimina un perro por ID.
