# CRUD PHP + MySQL

Proyecto básico CRUD desarrollado con PHP, MySQL y phpMyAdmin, orientado a demostrar fundamentos de desarrollo backend.

## Funcionalidades
- Crear contactos
- Listar contactos
- Editar contactos
- Eliminar contactos

## Tecnologías utilizadas
- PHP
- MySQL
- phpMyAdmin
- XAMPP
- HTML

## Estructura del proyecto
- `index.php` → listado de contactos
- `create.php` → creación de registros
- `edit.php` → edición de registros
- `delete.php` → eliminación de registros
- `config.php` → conexión a la base de datos
- `.env` → credenciales locales
- `db_export.sql` → script de base de datos

## Base de datos
Nombre de la base de datos:

`crud_sena`

Tabla principal:

`contacts`

## Cómo ejecutar el proyecto en local
1. Instalar XAMPP
2. Iniciar Apache y MySQL
3. Copiar la carpeta del proyecto dentro de `htdocs`
4. Crear la base de datos en phpMyAdmin
5. Importar o ejecutar el archivo `db_export.sql`
6. Configurar el archivo `.env`
7. Abrir en el navegador:

```text
http://localhost/php-mysql-crud/index.php