# Docker para prestame-erp

Este repo es una exportacion PHP de Scriptcase. La app corre con nginx + PHP-FPM desde `/var/www/prestame-erp`, que coincide con las rutas de produccion configuradas en `_lib/conf/prod.config.php`.

## Levantar

```bash
docker compose up --build
```

Abrir:

```text
http://localhost:28080
```

El `index.php` raiz redirige a `app_Login/`.

## Base de datos

Este compose levanta MySQL 8.0 y crea las tablas usando el archivo:

```text
../sorteo-lubriya/estructura_completa.sql
```

Ese SQL se monta como script de inicializacion en `/docker-entrypoint-initdb.d/`, por lo que MySQL lo ejecuta solo cuando crea el volumen `mysql_data` por primera vez.

El contenedor PHP-FPM no crea bases de datos ni tablas. Solo reescribe `_lib/conf/prod.config.php` si defines variables `SC_DB_*` en el entorno; si no las defines, conserva la configuracion existente de Scriptcase.

Variables requeridas para reconfigurar la conexion automaticamente:

```text
SC_DB_HOST
SC_DB_NAME
SC_DB_USER
SC_DB_PASSWORD
```

Si defines algunas pero falta una requerida, el contenedor PHP-FPM falla al arrancar con un mensaje `Missing required environment variable`.

Variables opcionales:

```text
SC_DB_PROFILE=conn_mysql
SC_DB_TYPE=pdo_mysql
SC_DB_ENCODING=utf8mb4
```

Para ejecutar localmente con compose:

```bash
docker compose up --build
```

Valores por defecto:

```text
host interno: mysql
host port: 3307
database: erp_lubriya
user: prestame_erp
password: prestame_erp
root password: root
```

En Cloud Run configura esas mismas variables de entorno con los datos reales de la base de datos. Si usas Cloud SQL por Unix socket, `SC_DB_HOST` debe coincidir con el formato que soporte el driver/runtime desplegado.

Tambien puedes revisar o ajustar la conexion `conn_mysql` desde el administrador de produccion de Scriptcase:

```text
http://localhost:28080/_lib/prod
```

## Notas

- La imagen usa PHP 7.4 porque el runtime generado incluye librerias antiguas como PHPExcel y patrones heredados de Scriptcase.
- Las carpetas `_lib/tmp` y `_lib/file` deben ser escribibles por PHP-FPM; el Dockerfile ajusta permisos al construir.
- Si cambias los archivos montados desde el host y tienes problemas de permisos en runtime, ejecuta dentro del contenedor:

```bash
docker compose exec app chown -R www-data:www-data _lib/tmp _lib/file
```
