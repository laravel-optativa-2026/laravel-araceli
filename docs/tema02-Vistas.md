# Tema 02: [Creación de Vistas en Laravel y uso de Blade]

| | |
|---|---|
| **Fecha de inicio** | 23/11/2026 |
| **Fecha de fin** | dd/mm/aaaa |
| **Tiempo dedicado** |4  horas |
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

### 2.3 [Añadir imagenes y CSS]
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

---

## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|---------|----------------|
| `php artisan ...` | ... |
| `composer ...` | ... |
| `git ...` | ... |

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

![Resultado final del tema](img/temaXX/99-resultado-final.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** ...
- **Qué me ha costado más:** ...
- **Qué haría diferente / dudas pendientes:** ...
