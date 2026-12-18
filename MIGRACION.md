# Armería Águila Comandos

La aplicación sirve el sitio público en / y Filament en /admin. La ruta de ingreso es /admin/login. Conserva las rutas públicas de productos, detalle, contacto e información institucional. Los antiguos POST de /API se sustituyeron por acciones de Livewire. Si existen consumidores externos, hay que adaptarlos antes del cambio.

## Preparación

1. En una copia de pruebas ejecuta `composer install`. Crea .env desde .env.example solo para instalaciones nuevas. Para una instalación existente conserva APP_KEY y los valores privados del administrador. Usa `php artisan key:generate` únicamente en una instalación nueva.
2. Define APP_URL con el esquema y el dominio completo, por ejemplo https://armeriaaguilacomandos.com. Revisa SESSION_DOMAIN y ASSET_URL para retirar cualquier referencia al subdominio. En producción usa APP_ENV=production, APP_DEBUG=false y SESSION_SECURE_COOKIE=true.
3. Conecta primero una copia de la base de datos del administrador. Con las tablas del administrador ya instaladas, ejecuta `php artisan migrate --path=database/migrations/2026_12_18_000001_add_product_slugs.php`. Esto añade una columna slug con índice único en cada catálogo y completa las filas existentes. Evita altas de productos durante la migración. Conserva storage/app/public y su contenido de weapons, ammos y accessories. Ejecuta `php artisan storage:link` si falta el enlace público.
4. Configura MAIL_*, EMAIL_TO_ADDRESS y las claves RECAPTCHA_SITE_KEY y RECAPTCHA_SECRET_KEY de reCAPTCHA v2 con casilla para el dominio público. Sin las tres últimas variables se muestra el enlace de correo. Comprueba una entrega real en pruebas.
5. Ejecuta `php artisan config:clear`, `php artisan view:clear` y `php artisan route:clear`. Para desarrollo usa `php artisan serve`. Bootstrap 5.3.3 y los recursos públicos se sirven localmente. Livewire proporciona Alpine para el menú, las diapositivas y el diálogo.
6. Ejecuta `php vendor/bin/phpunit`. Las pruebas del sitio usan SQLite en memoria. Verifica también con datos de prueba los precios, movimientos, imágenes, filtros combinados, acceso de un administrador y los enlaces de contacto en móvil.

## Publicación

Respalda la versión anterior, la configuración, la base y las imágenes. Apunta la raíz web del dominio principal a public/ de esta aplicación con reescritura hacia index.php. Verifica que /livewire/update y los recursos de Filament sean accesibles. Conserva el subdominio anterior hasta confirmar el acceso por /admin. Para revertir, restaura las raíces web y la configuración previas. No hace falta revertir tablas.

Las fotos de portada, las categorías y el logotipo proceden del repositorio aguila. Los enlaces de contacto y redes se tomaron de la portada publicada. Los textos institucionales se resumieron. El correo y reCAPTCHA se simulan en las pruebas automatizadas.

## Enlaces y vistas previas

El catálogo genera /detalle/{tipo}/{slug}. Los enlaces numéricos antiguos redirigen con HTTP 301 si el producto sigue publicado. El slug se conserva al editar el nombre. Las altas deben pasar por Eloquent para generar el slug automáticamente, incluido el administrador de Filament. Si usas importaciones SQL directas, debes proporcionar un slug único por tabla.

La respuesta HTML incluye Open Graph con el nombre, el precio y la primera foto. Sin foto se utiliza el logotipo. Comprueba que la ficha y la URL de og:image sean accesibles públicamente sin sesión y por HTTPS. Las pruebas desde localhost no permiten comprobar cómo muestran la tarjeta las redes sociales.

## Seguimiento de productos en Filament

En una base con las tablas originales ya instaladas, respalda los datos y ejecuta `php artisan migrate --path=database/migrations/2026_12_18_000002_track_product_users.php` antes de habilitar las ediciones. Esta migración agrega referencias a usuarios en 13 tablas. Ventas y accesorios ya cuentan con ellas. Las 15 tablas conservan sus fechas originales.

En los listados de armas, municiones y accesorios aparecen Creado por y Modificado por. Activa las fechas desde el selector de columnas. En los demás listados de inventario y ventas puedes activar allí también los usuarios. Las horas se muestran en la zona de Guatemala.

Los eventos de Eloquent registran al usuario autenticado al crear y al modificar. El creador permanece igual. Los registros previos sin autor conocido muestran Sin registro. Las operaciones sin sesión no se asignan a otro usuario. Los cambios mediante SQL directo, actualizaciones masivas sin eventos o guardado silencioso omiten esta auditoría.

El seguimiento conserva la última modificación y la creación, sin historial de ediciones intermedias ni eliminaciones. Si necesitas preservar la identidad de los responsables, conserva sus registros en users. Al eliminar un usuario, sus referencias pasan a nulo.

## Acceso al administrador en producción

Antes de actualizar, añade en .env FILAMENT_ADMIN_EMAILS="administrador@example.com" con el correo real del usuario de Filament. Para varias cuentas, separa los correos con comas dentro de las comillas. Cada cuenta debe existir y usar su propia contraseña. Todos los correos autorizados tienen el mismo acceso al panel. Fuera del entorno local, la lista vacía impide el acceso. Tras cada cambio ejecuta `php artisan config:clear` y `php artisan config:cache`.

En cPanel, public_html/site debe apuntar a admin-aguila/public/site. La portada utiliza site/bootstrap.min.css y el panel utiliza site/logo.png. No se necesitan enlaces individuales para esos archivos.
