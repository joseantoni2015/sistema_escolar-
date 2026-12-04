# MiSistema

Aplicación web PHP con una estructura MVC sencilla, rutas explícitas y conexión PDO a MySQL.

## Requisitos

- PHP 8.1 o superior con la extensión PDO MySQL
- Composer
- MySQL 8 o compatible

## Instalación

1. Copia `.env.example` a `.env` y ajusta la configuración de base de datos.
2. Instala dependencias y genera el autoloader:

   ```sh
   composer install
   ```

3. Crea la base de datos y la tabla de usuarios importando `database/sistema.sql`.
4. Inicia el servidor local:

   ```sh
   php -S localhost:8000 -t public
   ```

Visita `http://localhost:8000`.

## Estructura

- `app/Controllers`: lógica de entrada y respuestas.
- `app/Core`: router, vistas y acceso a base de datos.
- `app/Models`: acceso a datos.
- `app/Views`: plantillas HTML.
- `config`: configuración de servicios.
- `database`: esquema de base de datos.
- `public`: único directorio que debe exponerse desde el servidor web.
- `routes`: definición de rutas.

El inicio de sesión consulta usuarios almacenados en la tabla `users` y valida contraseñas con `password_verify`. Para crear usuarios, guarda contraseñas generadas con `password_hash`; no almacenes contraseñas en texto plano.

## Comprobaciones

```sh
composer lint
composer test
```
