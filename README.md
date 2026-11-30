# BookManager

Sistema de gestión de librería hecho con PHP 8, PDO, MySQL y Bootstrap 5.

## Requisitos
- PHP 8+ con `pdo_mysql`.
- MySQL/MariaDB.
- Servidor web Apache (XAMPP, InfinityFree u otro).

## Inicio local
1. Crea una base `dblibreria` en MySQL e importa `database/dblibreria.sql`.
2. Edita `config/database.php` con las credenciales locales, o establece las variables de entorno `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS`.
3. Desde la carpeta inicia `php -S localhost:8000` y abre `http://localhost:8000`.

## InfinityFree
1. En phpMyAdmin, selecciona `if0_43575701_dbproyecto` e importa `database/dblibreria.sql`.
2. Haz una copia de `config/database.example.php` con el nombre `config/database.local.php`. En esa copia completa la contraseña MySQL que configuraste en el panel. Este archivo está excluido de Git.
3. Sube el contenido de esta carpeta a `htdocs`. No publiques ni compartas `database.local.php`.
4. Abre `https://elmanuel.kesug.com/` y prueba Tiendas y Títulos.

## Funcionalidades
- Panel con conteos y títulos recientes.
- CRUD de tiendas y títulos con consultas PDO preparadas.
- Selector de editoriales desde `publicadores`.
- Validación, escape de salida HTML, protección CSRF y mensajes de estado.
