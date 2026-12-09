# Despliegue en InfinityFree (PHP + MySQL gratuito)

## 1. Crear la cuenta y el hosting
1. Registrarse en https://www.infinityfree.com y crear una cuenta de hosting (**Create Account**).
2. Elegir un subdominio gratuito (ej.: `ventasuninorte.infinityfreeapp.com`).
3. Esperar a que la cuenta quede activa y entrar al **Control Panel**.

## 2. Crear la base de datos
1. Control Panel → **MySQL Databases** → crear una base llamada `ventas`.
   El nombre real queda como `if0_XXXXXXXX_ventas`.
2. Anotar los datos que muestra el panel:
   - **MySQL Hostname** (ej.: `sql123.infinityfree.com`)
   - **MySQL Username** (ej.: `if0_XXXXXXXX`)
   - **MySQL Password** (es la contraseña de la cuenta de hosting; se ve en *Account Details → Show*)
3. Abrir **phpMyAdmin** desde el panel, seleccionar la base `if0_XXXXXXXX_ventas`.
4. Abrir `database/ventas.sql`, **borrar las líneas `CREATE DATABASE ...` y `USE ventas;`**, y pegar el resto en la pestaña **SQL** (o importar el archivo ya editado). Ejecutar.
5. Verificar que existan las tablas `tm_producto` y `tm_usuario`.

## 3. Configurar la conexión
Crear el archivo `config/config.php` (a partir de `config/config.example.php`) con los datos del hosting:
```php
<?php
define("DB_HOST", "sql123.infinityfree.com");
define("DB_NAME", "if0_XXXXXXXX_ventas");
define("DB_USER", "if0_XXXXXXXX");
define("DB_PASS", "contraseña_de_la_cuenta");
```
> `config.php` está en `.gitignore`: se sube al hosting pero **no** al repositorio de GitHub.

## 4. Subir los archivos
1. Control Panel → **Online File Manager** (o FileZilla con los datos FTP del panel).
2. Entrar a la carpeta **`htdocs`** y borrar el `index2.html` que trae por defecto.
3. Subir **el contenido** del proyecto respetando la estructura:
   `index.php`, `config/`, `controller/`, `model/`, `view/`, `public/`.
   (No hace falta subir `.git/`, `template/`, `docs/`, `database/` ni `public/scss/`.)
   Tip: con el File Manager se puede subir un `.zip` y usar **Extract**.
4. Asegurarse de que `config/config.php` (con los datos del hosting) esté en el servidor.

## 5. Verificar
1. Abrir `https://SU-SUBDOMINIO.infinityfreeapp.com/view/test_conexion.php` → debe decir *¡Conexión exitosa!*.
2. Abrir la URL principal → redirige al Login.
3. Como no hay usuarios, hacer clic en **Registrar el primer usuario** y crearlo desde el módulo de usuarios.
4. Iniciar sesión y probar: Dashboard, CRUD de productos (el Dashboard cambia), CRUD de usuarios (registro, edición, búsqueda, eliminación), y Cerrar sesión.
5. Probar que `.../view/HOME/index.php` sin sesión redirige al Login.
6. Crear el **usuario de prueba** para el docente desde el módulo de usuarios.

## 6. Repositorio y hoja de entrega
1. Subir el proyecto a GitHub (`git add . && git commit -m "Modulo usuarios, login, dashboard" && git push`).
   Comprobar que `config/config.php` **no** aparezca en GitHub.
2. Abrir `docs/hoja_entrega.html` en el navegador, completar URL del sistema, URL del repositorio, credenciales del usuario de prueba y su nombre, y presionar **Imprimir**.
3. Escanear ambos QR con el celular antes de entregar.

## Problemas comunes
| Problema | Solución |
|---|---|
| "No se pudo conectar con la base de datos" | Revisar `DB_HOST` (no es `localhost` en InfinityFree), nombre de BD y usuario con prefijo `if0_` |
| Página en blanco / error 500 | Verificar que se subió `config/config.php` y que la estructura de carpetas es la misma |
| CSS/JS no cargan | Las carpetas `public/` y `view/` deben estar al mismo nivel dentro de `htdocs` |
| Los cambios no se ven | InfinityFree cachea: esperar unos minutos o abrir en ventana privada |
