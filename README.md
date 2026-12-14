# Hielos del Maipo - API RESTful 

Este proyecto corresponde a la asignatura de Backend. Consiste en una API RESTful desarrollada en Laravel 12 con base de datos relacional SQLite, aplicando el patrón de arquitectura Modelo-Vista-Controlador.

##  Tecnologías utilizadas
*   **Framework:** Laravel 12 (PHP 8.4)
*   **Base de datos:** SQLite (Persistencia en archivo local)
*   **ORM:** Eloquent
*   **Pruebas:** PHPUnit 

##  Requisitos previos
*   PHP 8.2 o superior
*   Composer instalado
*   Extensión de SQLite habilitada en PHP

##  Instrucciones de instalación y ejecución

Sigue estos pasos para levantar el proyecto localmente:

1. **Clonar el repositorio o descomprimir el ZIP:**
   ```bash
   cd backend

2. **Instalar las dependencias de PHP:**
   ```bash
   composer update
   ```

3. **Configurar el entorno. Copiar el archivo de ejemplo y generar la clave de la aplicación:** 
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Crear la base de datos SQLite:**
   ```bash
   touch database/database.sqlite
   ```

5. **Ejecutar las migraciones y cargar datos de prueba:**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Levantar el servidor local:**
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```
## Ejecutar pruebas automatizadas

Para verificar que los 6 endpoints funcionan correctamente, ejecutar:
   ```bash
   php artisan test
   ```

## Estructura del proyecto

backend/app/Models/: Modelo SolicitudPedido (ORM).

backend/app/Http/Controllers/Api/: Controlador principal de la API.

backend/app/Http/Requests/: Clases de validación (StoreSolicitudPedidoRequest, UpdateSolicitudPedidoRequest).

backend/routes/api.php: Definición de las 6 rutas del sistema.

backend/docs/: Documentación de endpoints, diagramas Mermaid y scripts de prueba (curl).

backend/database/migrations/: Esquema de la base de datos.


