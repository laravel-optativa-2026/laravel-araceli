# Tema 02: [Creación de Vistas en Laravel y uso de Blade]

| | |
|---|---|
| **Fecha de inicio** | 23/11/2026 |
| **Fecha de fin** | dd/mm/aaaa |
| **Tiempo dedicado** |5 horas |
| **Rama de Git** | `tema02` |

---

## 1. 🎯 Objetivo del tema

<!-- Explica con TUS palabras qué había que conseguir en este tema (2-4 líneas).
     No copies el enunciado. -->

---

## 2. 🛠️ Desarrollo paso a paso

<!-- Un apartado por cada paso importante. Para cada uno:
     - Qué haces y POR QUÉ.
     - El comando o el código, en un bloque de código (nunca como captura).
     - Una captura solo si aporta algo visual (navegador, resultado, estructura...). -->


### 2.1 [Inicio, páginas con blade]

Creación de varias páginas HTML básicas.

Primero se crean los archivos nombre.blade.php en la carpeta resource/view/landing y después se le añade el siguiente código HTML 

```php
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio</title>    
</head>
<body>
    <header>
        <h1>Bienvenido a nuestra web</h1>
    </header>

    <main>
        <p>Esta es la página de inicio.</p>
    </main>

    <footer>
        <p>Pie de página &copy; 2025</p>
    </footer>
</body>
</html>
```

Después será necesario definir rutas. Vamos a routes/web.php y definimos las rutas para cada página usando Route::view()

```php
// routes/web.php
<?php
Route::view('/nombre', 'landing.nombre')->name('nombre');

```

### 2.2 [incluir un layout]
Incluimos el layout dentro de resources/views/layouts. Con el nombre landing.blade.php 

```php
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>
        @yield('title')
    </title>
</head>
<body>
    <header>
        @yield('header')
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>Pie de página &copy; 2025</p>
    </footer>
</body>
</html>
```

además cambiamos las páginas para conecten con este nuevo layout.

```php
@extends('landing.layouts.landing')
@section('title', 'Inicio')
@section('header')
    <h1>Bienvenido a nuestra web</h1>
@endsection
@section('content')
    <p>Esta es la página de inicio.</p>
@endsection
```
### 2.3 [Añadir menu con partials]
Primero creamos una carpeta en la dirección resource/views. Esta carpeta se llamará "_partials" para que siempre aparezca la primera.  Dentro de ella creamos "nav.blade.php" que es nuestra barra de navegación.

En nuestra barra de navegación pegamos el siguiente código: 
```php
<nav>
    <ul>
        <li><a href="{{ route('home') }}">Inicio</a></li>
        <li><a href="{{ route('about') }}">Sobre nosotros</a></li>
        <li><a href="{{ route('services') }}">Servicios</a></li>
        <li><a href="{{ route('contact') }}">Contacto</a></li>
    </ul>
</nav>
```

y acutalizamos el landing.blade.php para que aprezca de la siguiente forma 

```php
 <header>
        @include('_partials.nav')
        @yield('header')
    </header>
```
De esta forma de tener que cambiar la navegación se haría desde un mismo archivo para todos los layouts posibles.

### 2.3 [components]

Un component sirve para reutilizar partes de la interfaz. En este caso añadimos "cards" a algunas págins. 

Lo primero que hacemos es crer una carpeta llamada "components" en resources/views.  Dentro de esta carpeta añadimos un archivo llamado "cards.blade.php"

```php
@props(['title'])
<div class="card">
    @isset($title)
        <h2>{{ $title }}</h2>
    @endisset
    <div>
        <p>{{ $slot }}</p>
    </div>
</div>
```

Esta es la base que otras páginas pueden llenar a traves de los components con <x-...>.  Por ejemplo, tomamos services y añadimos lo siguiente:

```php
@section('content')
    <x-card title="Servicio 1">
        <p>Descripción breve del servicio 1.</p>
    </x-card>

    <x-card title="Servicio 2">
        <p>Descripción breve del servicio 2.</p>
    </x-card>

    <x-card title="Servicio 3">
        <p>Descripción breve del servicio 3.</p>
    </x-card>
@endsection
```

### 2.4 [Añadir imagenes y CSS]
A continuación añadimos imagenes y aplicamos css, lo primero que hacemos es crear una carpeta dentro de src/public, esta carpeta se llamará "assets" y dentro de ella añadimos dos nuevas "images" y "css".

Empecemos por añadir una imagen, lo primero que hacemos es añadir una dentro de esta carpeta, en mi caso "servicios.png". Lo siguiente será movernos hasta proyecto/resources/components/card.blade.php y añadimos lo siguiente: 


```php
 <img src="{{ asset('assets/images/servicios.png') }}" alt="Servicio" width="128px">
``` 

Esto añade la imagen a las cards. 

Después, para continuar con el css lo que tenemos que hacer es crear una file dentro de css, esta se llamará "style.css" dentro de ella tiene que aparecer el siguiente código:

```php
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
}
h1 {
    color: rgb(16, 134, 110);
}
h2 {
    color: #333;
}
p {
    color: #666;
}
.card {
    border: 1px solid #ccc;
    padding: 15px;
    margin: 10px;
    display: inline-block;
    width: 200px;
}

nav ul {
    display: flex;
    gap: 20px;
    list-style: none;
}

nav a {
    text-decoration: none;
    font-weight: bold;
}
```
Y después será necesario añadirlo al layout para que este sepa que tiene que representarse siguiendo unas guías. Para hacerlo añadimos esto dentro del archivo landing.blade.php:

```php
 <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
```
### 2.3 [Inicio del ejercicio]
Mi primer paso es crear un nuevo layout para enlazar con las páginas. 
Para ello voy a proyecto/resources/views/layouts y en ese apartado creo"LayoutTema02.blade.php" 
Antes de nada es importante que este nuevo layout quede enlazado a las páginas, para ello vamos a modificar un apartado dentro de ellas.
 
Pasaremos de esto:
```php
@extends('landing.layouts.landing')
```
a 

```php
@extends('landing.layouts.LayoutTema02')
```
### 2.5 [Implementar navegación]
Vamos a aprovechar el recurso creado durante la guía. Este recurso se encuentra en proyecto/resources/_partials y se llama "nav.blade.php. Para implementarlo será necesario añadir lo siguiente en nuestro nuevo Layout:

```php
@include('_partials.nav')
```
Lo mismo haremos con el footer, pero esta vez lo tendremos que crear en proyecto/resources/_partials creamos un nuevo archivo llamado "footer.blade.php" y añadimos lo siguiente:

```php
<p>footer &copy; 2026 ᓚᘏᗢ</p>
```
y en nuestro layout ponemos:

```php
@include('_partials.footer')
```

### 2.6 [adaptar las cards en service]

Como ya teníamos las cards implementadas en service este proceso es sencillo. Lo primero será canviar la forma en la que las imágenes se añaden a cards, así podemos añadir las diferentes ciudades. 

1. Nos dirimos a cards.blade.php y añadimos em props las imágenes, para que así reciba la información de cada llamada específica. 
```php
@props(['title','image'])
```
Dentro de este archivo aplicamos otro cambio, ahora la imagen aparece puesta de esta forma
```php
<img src="{{ asset('assets/images/servicios.png') }}" alt="Servicio" width="128px"
```
hay que cambiarlo para que quede de la siguiente forma: 
```php
 @isset($image)
        <img src="{{ $image }}" alt="{{ $title }}" class="card-image">
    @endisset
```
Ahora card está preparado para recibir una imágen, así que debemos asegurarnos de que nuestro service.blade.php la mande. Por cada card pondremos la siguiente información:
```php
<x-card title="Elche" image="{{ asset('assets/images/Elche.png')}}">
```
También añadiremos con usando ```<p></p> ```lo que se nos manda: días en la ciudad, precio y un botón que nos mande a una zona de interés.

Para añadir el botón tenemos que dirigirnos a card.blade.php y añadir un botón desde esa zona: 
lo añadimos también como prop:

```php
@props(['title','image','link'])
```
y añades también su recepción:

```php
@if($link)
        <a href="{{ $link }}" class="card-button">
            Ver ciudad
        </a>
 @endif
```
igual que antes con las imágenes ahora debemos asegurarnos de que service.blade.php mande un link que haga funcionar el botón, así que modificamos el ```<x-card>``` de la siguiente forma: 

```php
@section('content')
    <x-card title="Elche" image="{{ asset('assets/images/Elche.png')}}" 
    link="https://www.google.es/maps/place/Ayuntamiento+de+Elche/@38.265427,-0.7007696,17z/data=!3m2!4b1!5s0xd63b6f3a3bb261d:0x9bd5edda98423d39!4m6!3m5!1s0xd63b6fd84f111d1:0x666ebed4d1e4b4e7!8m2!3d38.265427!4d-0.6988955!16s%2Fg%2F11y2z2mh3?entry=ttu&g_ep=EgoyMDI2MTIwNy4wIKXMDSoASAFQAw%3D%3D">
        <p>20 días</p>
        <p>3500€</p>
    </x-card>
```

### 2.7 [Home]
Para home la tarea es muy sencilla, lo primero que tenemos que hacer es cambiar el ```<h1>```por el nombre de la supuesta empresa. También debemos pensar en esa portada que debemos colocar.

la añadimos con asset como antes hemos hecho en las cards:

```php
<x-portadaHome
    image="{{ asset('assets/images/Portada.png') }}"
    alt="portada"
/>
```

Además podemos crear la imagen como component para que otras partes del código puedan tener la imágen centrada también. Creo el component "portadaHome.blade.php":

```php

@props(['image', 'alt' => 'Imagen principal'])

<div class="portadaHome">
    <img src="{{ $image }}" alt="{{ $alt }}">
</div>

```
para que quede centrado tenemos que usar css, vamos a crear un nuevo estilo dentro de public/assets/css. En mi caso se llama "styleEjercicio.css".

Como antes el layout tenia otro css debemos cambiarlo antes de empezar: 

```php
<link rel="stylesheet" href="{{ asset('assets/css/styleEjercicio.css') }}">
```
por mi parte el css no es mio sino que está generado por una IA porque no tengo mucho control sobre la materia.
pero la parte crucial para que quede centrada se encuentra en esta zona: 

```php
.portadaHome {
     display: flex;
    justify-content: center;
    margin: 30px auto;
}

.portadaHome img {
    width: 300px !important;
    height: 200px !important;
    max-width: 90% !important;
    object-fit: contain;
    display: block;
}
```
### 2.7 [Contact]

Contact incluye un telefono, un mail y una dirección aparte de una imágen estática de un mapa. Para esta parte precisamente decido que se puede reutilizar el posicionameiento de la imagen de home y realizo el mismo proceso del códgio.


---

## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|---------|----------------|
| ``php artisan view:clear` | Limpiar el caché|
|

---

## 4. 🐞 Problemas encontrados y soluciones

<!-- Documenta TODOS los problemas, aunque te parezcan tontos.
     Copia el error como texto, no como captura.
     Si no has tenido ningún problema, documenta al menos algo que hayas tenido que investigar. -->

### Problema 1: [Services vista en blanco]

**Qué estaba haciendo:** Estaba añadiendo el component card a service, cuando lo comprobé se veía la página en blanco. 

**Causa:** Habían dos cosas que estaban rompiendo la vista de service, la primera se solucionó en components/ card.blade.php al cambiar esto:

```php
<p>{{$slot}}</p>
```
por esto:

```php
{{$slot}}
```
sin embargo, después de haber arreglado esto la vista de services seguía sin ser lo esperado, el contenido de cada card no se llegaba a llenar.

![problema service](img/tema02/ErrorVistaCard-02-2.png)

**Solución:**

Para solucionarlo definitivamente añadí este comando en la terminal: 
```bash
php artisan view:clear
```

Después tuve que volver a guardar el archivo services.blade.php y el card.blade.php 

**Fuente:** [chatgpt :c]

### Problema 2: [Descripción corta]

...

---

## 5. ✅ Resultado final

<!-- Captura(s) de la aplicación funcionando al terminar el tema. -->

Vista de localhost:8080/service después de seguir la guía.
 
![Resultado final del tema](img/tema02/VistaGuiafin.png)

Vistas finales del ejercicio 
Home
![Resultado final del tema](img/tema02/HomeFin.png)
Contact
![Resultado final del tema](img/tema02/ContactFin.png)
Service
![Resultado final del tema](img/tema02/ServiciosFin.png)
---

## 6. 💭 Conclusiones

- **Qué he aprendido:** Hemos aprendido a manejarnos con blade para resolver partes de la página, esto incluye el concepto de los components y partials. También a sido muy importatnes los asserts, layouts y el uso de css. 
- **Qué me ha costado más:** Aparte de mi poco conocimiento en css lo que más problemas me ha dado ha sido no haber limpiado el caché en aquél error anotado. 
- **Qué haría diferente / dudas pendientes:** Tendría que haberle dedicado mas tiempo desde el principio :c
