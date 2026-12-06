# Tarea 5: Mini Blog — Relaciones 1-a-muchos (1:N) y muchos-a-muchos (N:M)
Nota: Hola maestro, sinceramente quise seguir los pasos pero le pedi ayuda a gem, le entendi con respecto alflujo, tambein le pedi a gem este readme :c  .
## Descripción del Proyecto
Implementación de relaciones de bases de datos con Eloquent ORM sobre el proyecto **Mini Blog**:
1. **Relación 1:N (`Categoria` — `Posts`):** Asignación de una categoría al crear o editar publicaciones, validación mediante `exists:categorias,id`, manejo seguro de posts sin categoría y vista de filtrado por categoría (`/categorias/{id}`).
2. **Relación 1:N (`Categoria` — `Contacto`):** Asociación de mensajes de contacto con una categoría específica, visualización en el listado general y filtrado integrado por categoría.
3. **Relación N:M (`Posts` — `Etiqueta`):** Creación de la tabla pivote `etiqueta_post`, declaración de relaciones `belongsToMany` en ambos modelos, selección múltiple mediante casillas (`etiquetas[]`) y sincronización con `sync()`.

---

## Evidencias de Funcionamiento

### 1. Post con Categoría (1:N) y Etiquetas (N:M)
*Se muestra el listado principal de publicaciones (`/posts`) desplegando la categoría asignada, múltiples etiquetas asociadas con sus colores personalizados y el manejo controlado de publicaciones sin categoría.*

![Evidencia Post con Categoría y Etiquetas](evidencias/post_categoria_etiquetas.png)

---

### 2. Filtro de Publicaciones y Mensajes por Categoría (`/categorias/{id}`)
*Vista filtrada que muestra tanto los artículos como los mensajes de contacto pertenecientes a la categoría seleccionada.*

![Evidencia Filtro por Categoría](evidencias/filtro_categoria.png)

---

### 3. Salida de `php artisan route:list`

```text
  GET|HEAD   / ............................................................................ 
  GET|HEAD   categorias .................................... categorias.index › CategoriaController@index
  POST       categorias .................................... categorias.store › CategoriaController@store
  GET|HEAD   categorias/create ........................... categorias.create › CategoriaController@create
  GET|HEAD   categorias/{id} ................................. categorias.show › CategoriaController@show
  PUT        categorias/{id} ............................. categorias.update › CategoriaController@update
  DELETE     categorias/{id} ........................... categorias.destroy › CategoriaController@destroy
  GET|HEAD   categorias/{id}/edit ............................ categorias.edit › CategoriaController@edit
  GET|HEAD   contacto ........................................ contacto.index › ContactoController@index
  POST       contacto ........................................ contacto.store › ContactoController@store
  GET|HEAD   contacto/create ............................... contacto.create › ContactoController@create
  PUT        contacto/{id} ................................. contacto.update › ContactoController@update
  DELETE     contacto/{id} ............................... contacto.destroy › ContactoController@destroy
  GET|HEAD   contacto/{id}/edit ................................ contacto.edit › ContactoController@edit
  GET|HEAD   etiquetas ..................................... etiquetas.index › EtiquetaController@index
  POST       etiquetas ..................................... etiquetas.store › EtiquetaController@store
  GET|HEAD   etiquetas/create ............................ etiquetas.create › EtiquetaController@create
  PUT        etiquetas/{id} .............................. etiquetas.update › EtiquetaController@update
  DELETE     etiquetas/{id} ............................ etiquetas.destroy › EtiquetaController@destroy
  GET|HEAD   etiquetas/{id}/edit ............................. etiquetas.edit › EtiquetaController@edit
  GET|HEAD   hola ....................................................... HolaController@saludoSimple
  GET|HEAD   hola/{nombre} ........................................... HolaController@saludoConNombre
  GET|HEAD   posts ................................................. posts.index › PostsController@index
  POST       posts ................................................. posts.store › PostsController@store
  GET|HEAD   posts/create ........................................ posts.create › PostsController@create
  PUT        posts/{id} .......................................... posts.update › PostsController@update
  DELETE     posts/{id} ........................................ posts.destroy › PostsController@destroy
  GET|HEAD   posts/{id}/edit ......................................... posts.edit › PostsController@edit
```


![Salida de php artisan route:list](evidencias/route_list.png)

---

## Instalación y Ejecución Local

1. Instalar dependencias de Composer:
   ```bash
   composer install
   ```
2. Copiar el archivo de entorno y generar la clave de aplicación:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Verificar que `DB_CONNECTION=sqlite` esté activo en `.env` (la base de datos con registros de prueba se encuentra en `database/database.sqlite`).
4. Iniciar el servidor de desarrollo:
   ```bash
   php artisan serve
   ```