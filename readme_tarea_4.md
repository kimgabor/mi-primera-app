# Tarea 4 — Mini blog: CRUD completo en todas las secciones
Se implementó el crud completo de todos los apartados, hasta ahora si me funcionó a mi, este readme fué realizado con la ayuda de AI (Gem), en cuanto al proyecto en general de equipo todavía voy a trabajar el proyecto, ya que me tocó el apartado final del sistema gestor de hotel, :>  .   

## 1. Descripción de la tarea

Se extendió el patrón completo de **CRUD (Crear, Leer, Actualizar y Eliminar)** y validación reforzada a todas las secciones del mini blog (**Posts**, **Categorías**, **Etiquetas** y **Mensajes de Contacto**), manteniendo estilos uniformes con Bootstrap 5 y conservación de datos escritos (`old()`) junto con mensajes de error visibles cuando falla la validación.

## 2. Sección Posts

### Rutas (`php artisan route:list --path=posts`)

```
PS C:\laragon\www\mi-primera-app> php artisan route:list --path=posts

  GET|HEAD  posts ................................................................................ posts.index › PostsController@index
  POST      posts ................................................................................ posts.store › PostsController@store
  GET|HEAD  posts/create ....................................................................... posts.create › PostsController@create
  PUT       posts/{id} ......................................................................... posts.update › PostsController@update
  DELETE    posts/{id} ....................................................................... posts.destroy › PostsController@destroy
  GET|HEAD  posts/{id}/edit ........................................................................ posts.edit › PostsController@edit

                                                                                                                    Showing [6] routes

```

### Evidencia de edición, borrado y conteo en BD

* **Edición (`PUT /posts/4`):**

```
  2026-11-23 22:13:08 /posts ............................................................................................... ~ 0.18ms
  2026-11-23 22:13:13 /posts/4/edit ........................................................................................ ~ 0.28ms
  2026-11-23 22:13:17 /posts/4 ........................................................................................... ~ 499.98ms
  2026-11-23 22:13:17 /posts ............................................................................................. ~ 513.81ms

```

* **Borrado (`DELETE /posts/4`) y conteo en Tinker (`4 → 3`):**

```
PS C:\laragon\www\mi-primera-app> php artisan tinker --execute="echo 'Posts: ' . App\Models\Posts::count();"
Posts: 4

  2026-11-23 22:18:24 /posts ............................................................................................. ~ 513.05ms
  2026-11-23 22:18:30 /posts/4 ........................................................................................... ~ 518.17ms
  2026-11-23 22:18:30 /posts ............................................................................................... ~ 0.48ms

PS C:\laragon\www\mi-primera-app> php artisan tinker --execute="echo 'Posts: ' . App\Models\Posts::count();"
Posts: 3

```

### Recorrido de la sección

Al entrar a `/posts` se listan las publicaciones existentes con opciones para editar o eliminar cada una, además del botón para crear un nuevo post. Al hacer clic en **Editar**, se abre `/posts/{id}/edit` con el título y contenido precargados, validando longitud mínima y máxima antes de actualizar mediante `PUT` y redirigir con alerta de éxito. Finalmente, al pulsar **Borrar** se envía una petición `DELETE` protegida con `@csrf` que elimina el registro de SQLite y regresa al listado actualizado.

## 3. Sección Etiquetas

### Rutas (`php artisan route:list --path=etiquetas`)

```
PS C:\laragon\www\mi-primera-app> php artisan route:list --path=etiquetas

  GET|HEAD  etiquetas ..................................................................... etiquetas.index › EtiquetaController@index
  POST      etiquetas ..................................................................... etiquetas.store › EtiquetaController@store
  GET|HEAD  etiquetas/create ............................................................ etiquetas.create › EtiquetaController@create
  PUT       etiquetas/{id} .............................................................. etiquetas.update › EtiquetaController@update
  DELETE    etiquetas/{id} ............................................................ etiquetas.destroy › EtiquetaController@destroy
  GET|HEAD  etiquetas/{id}/edit ............................................................. etiquetas.edit › EtiquetaController@edit

                                                                                                                    Showing [6] routes

```

### Evidencia de edición, borrado y conteo en BD

* **Borrado (`DELETE /etiquetas/3`) y conteo en Tinker (`5 → 4`):**

```
PS C:\laragon\www\mi-primera-app> php artisan tinker --execute="echo 'Etiquetas: ' . App\Models\Etiqueta::count();"
Etiquetas: 5

  2026-11-23 22:18:40 /etiquetas ........................................................................................... ~ 0.31ms
  2026-11-23 22:18:44 /etiquetas/3 ....................................................................................... ~ 500.45ms
  2026-11-23 22:18:44 /etiquetas ......................................................................................... ~ 501.96ms

PS C:\laragon\www\mi-primera-app> php artisan tinker --execute="echo 'Etiquetas: ' . App\Models\Etiqueta::count();"
Etiquetas: 4

```

* **Edición:** Se verificó la carga de `/etiquetas/{id}/edit` con los campos `nombre` y `color` precargados, validando longitud mínima/máxima y actualizando el registro mediante `PUT /etiquetas/{id}`.

### Recorrido de la sección

Desde `/etiquetas` se visualizan todas las etiquetas registradas en tarjetas de Bootstrap 5 con sus botones de **Editar** y **Borrar**. Al seleccionar **Editar**, el formulario `/etiquetas/{id}/edit` precarga el nombre y color actuales, conserva lo escrito mediante `old()` si ocurre un error de validación y guarda los cambios con `PUT`. Al presionar **Borrar**, se ejecuta `DELETE /etiquetas/{id}`, se elimina la etiqueta de la base de datos y se redirige a `/etiquetas`.

## 4. Sección Mensajes (Contacto)

### Rutas (`php artisan route:list --path=contacto`)

```
PS C:\laragon\www\mi-primera-app> php artisan route:list --path=contacto

  GET|HEAD  contacto ....................................................................... contacto.index › ContactoController@index
  POST      contacto ....................................................................... contacto.store › ContactoController@store
  GET|HEAD  contacto/create .............................................................. contacto.create › ContactoController@create
  PUT       contacto/{id} ................................................................ contacto.update › ContactoController@update
  DELETE    contacto/{id} .............................................................. contacto.destroy › ContactoController@destroy
  GET|HEAD  contacto/{id}/edit ............................................................... contacto.edit › ContactoController@edit

                                                                                                                    Showing [6] routes

```

### Evidencia de creación, edición, borrado y conteo en BD

* **Log del servidor (`POST /contacto` y `DELETE /contacto/1`):**

```
  2026-11-23 22:24:08 /contacto .......................................................................................... ~ 501.18ms
  2026-11-23 22:24:10 /contacto/create ................................................................................... ~ 505.92ms
  2026-11-23 22:24:54 /contacto .......................................................................................... ~ 502.77ms
  2026-11-23 22:24:54 /contacto .......................................................................................... ~ 502.08ms
  2026-11-23 22:25:03 /contacto .......................................................................................... ~ 502.86ms
  2026-11-23 22:28:53 /contacto/1 .............................................................................................. ~ 1s
  2026-11-23 22:28:54 /contacto ............................................................................................ ~ 0.21ms

```

* **Conteo en Tinker (`2 → 1` tras eliminar el registro `/contacto/1`):**

```
PS C:\laragon\www\mi-primera-app> php artisan tinker --execute="echo 'Posts: ' . App\Models\Posts::count() . ' | Etiquetas: ' . App\Models\Etiqueta::count() . ' | Contacto: ' . App\Models\Contacto::count();"
Posts: 3 | Etiquetas: 4 | Contacto: 1

```

* **Edición:** Se verificó la ruta `/contacto/{id}/edit` precargando `nombre`, `email` y `mensaje`, validando el formato de correo y longitudes mínimas/máximas antes de enviar `PUT /contacto/{id}` y redirigir a `/contacto`.

### Recorrido de la sección

Al ingresar a `/contacto` se muestra la bandeja de mensajes recibidos con fecha, remitente y botones individuales para editar o eliminar cada registro. Al abrir `/contacto/{id}/edit`, los datos actuales se precargan en el formulario y se validan en el controlador antes de aplicar `PUT /contacto/{id}` y volver al listado con confirmación. De igual forma, el botón **Borrar** envía una petición `DELETE` que remueve el mensaje de SQLite y redirige a `/contacto`.

## 5. Archivos implementados / actualizados

* `routes/web.php` (rutas con nombre `edit`, `update` y `destroy` para Posts, Categorías, Etiquetas y Contacto)

* `app/Http/Controllers/PostsController.php` (validación con longitud mínima y máxima en `title` y `body`)

* `app/Http/Controllers/EtiquetaController.php` (métodos `edit`, `update`, `destroy` y validación)

* `app/Http/Controllers/ContactoController.php` (métodos `edit`, `update`, `destroy` y validación)

* `resources/views/posts/create.blade.php` y `resources/views/posts/edit.blade.php` (estilos Bootstrap 5, alertas de error y `old()`)

* `resources/views/etiquetas/index.blade.php`, `create.blade.php` y `edit.blade.php`

* `resources/views/contacto/index.blade.php`, `create.blade.php` y `edit.blade.php`