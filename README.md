# SISTEMA_VENTAS_UNINORTE
Sistema de punto de venta construido con HTML, CSS, JS, PHP, MySQL (PDO) y arquitectura MVC, utilizando el template administrativo **BRACKET**.

## Módulos
| Módulo | Ruta | Descripción |
|---|---|---|
| Login | `view/login/` | Inicio de sesión con `password_verify()` y `session_start()` |
| Dashboard | `view/HOME/` | Tarjetas con productos activos, inactivos y totales (consultas SQL) |
| Productos | `view/MntProducto/` | CRUD de productos con eliminación lógica |
| Usuarios | `view/MntUsuario/` | CRUD de usuarios, búsqueda, contraseñas con `password_hash()` |
| Cerrar sesión | `controller/usuario.php?op=logout` | Destruye la sesión |

## Estructura MVC
```
config/       conexion.php (PDO), seguridad.php (control de sesión), config.example.php
model/        Producto.php, Usuario.php            -> consultas SQL
controller/   producto.php, usuario.php            -> reciben peticiones AJAX
view/         html/ (layout BRACKET compartido), login/, HOME/, MntProducto/, MntUsuario/
public/       CSS, JS y librerías del template BRACKET
database/     ventas.sql (tablas tm_producto y tm_usuario)
docs/         DESPLIEGUE.md, hoja_entrega.html
```

## Instalación local (XAMPP)
1. Copiar la carpeta en `htdocs/`.
2. Importar `database/ventas.sql` en phpMyAdmin.
3. Copiar `config/config.example.php` como `config/config.php` y ajustar credenciales.
4. Abrir `http://localhost/SISTEMA_VENTAS_UNINORTE/`.
5. La primera vez no hay usuarios: en el Login aparece **"Registrar el primer usuario"**, que abre el módulo de usuarios para crearlo (no se precargan usuarios por SQL). Luego se inicia sesión con ese usuario.

## Despliegue
Ver [`docs/DESPLIEGUE.md`](docs/DESPLIEGUE.md).
