# Sistema de Registro de Vehículos para Taller Automotriz

**PRIMER EXAMEN PARCIAL - PROGRAMACIÓN WEB II**

Tecnología: Laravel + Blade + MySQL + GitHub

## Descripción del Proyecto
Módulo funcional en Laravel que permite registrar, listar, editar, actualizar y eliminar vehículos utilizando el flujo MVC.

## Requisitos
- PHP >= 8.2
- Composer
- MySQL

## Instrucciones de Instalación
1. Clonar el repositorio.
2. Ejecutar `composer install`.
3. Crear una base de datos MySQL llamada `taller_automotriz`.
4. Copiar `.env.example` a `.env` y configurar las credenciales de la base de datos:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=taller_automotriz
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Ejecutar `php artisan key:generate`.
6. Ejecutar las migraciones: `php artisan migrate`.
7. Iniciar el servidor de desarrollo: `php artisan serve`.
