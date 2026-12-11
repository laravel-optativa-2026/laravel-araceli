@props(['title','image','link'])
<div class="card">
    @isset($title)
        <h2>{{ $title }}</h2>
    @endisset
     @isset($image)
        <img src="{{ $image }}" alt="{{ $title }}" class="card-image">
    @endisset
    
    <!--<img src="{{ asset('assets/images/servicios.png') }}" alt="Servicio" width="128px"> 
                                                            // Todas las imágenes iguales-->
     
    <div>
        {{ $slot }}
    </div>

       @if($link)
        <a href="{{ $link }}" class="card-button">
            Ver ciudad
        </a>
    @endif
    
</div>