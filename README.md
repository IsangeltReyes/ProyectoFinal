# BookManager

Proyecto final de Programación III (UASD). Sistema para gestionar los títulos y las tiendas de una librería, hecho con PHP orientado a objetos, PDO y MySQL, usando la plantilla SB Admin (Bootstrap 5).

Sitio publicado: http://bookmaker-isangelt.infinityfreeapp.com

## Estructura

```
bookmanager/
├── assets/      css y js de la plantilla
├── config/      database.php (clase de conexión)
├── models/      Tienda.php y Titulo.php
├── views/
│   ├── tiendas/ index, crear, editar, eliminar
│   └── titulos/ index, crear, editar, eliminar
├── includes/    header.php y footer.php
├── sql/         dblibreria.sql
└── index.php
```

## Cómo correrlo en local

1. Copiar la carpeta en `htdocs` de XAMPP.
2. En phpMyAdmin crear la base `dblibreria` e importar `sql/dblibreria.sql`.
3. Abrir `http://localhost/bookmanager/`.

Los datos de conexión están en `config/database.php` (por defecto `localhost`, usuario `root` sin contraseña).
