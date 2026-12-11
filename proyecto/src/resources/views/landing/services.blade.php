@extends('landing.layouts.LayoutTema02')
@section('title', 'Servicios')

@section('header')
    <h1>Servicios</h1>
@endsection

@section('content')
    <x-card title="Elche" image="{{ asset('assets/images/Elche.png')}}" 
    link="https://www.google.es/maps/place/Ayuntamiento+de+Elche/@38.265427,-0.7007696,17z/data=!3m2!4b1!5s0xd63b6f3a3bb261d:0x9bd5edda98423d39!4m6!3m5!1s0xd63b6fd84f111d1:0x666ebed4d1e4b4e7!8m2!3d38.265427!4d-0.6988955!16s%2Fg%2F11y2z2mh3?entry=ttu&g_ep=EgoyMDI2MTIwNy4wIKXMDSoASAFQAw%3D%3D">
        <p>20 días</p>
        <p>3500€</p>
    </x-card>

    <x-card title="Motril" image="{{asset('assets/images/Motril.png')}}"
    link="https://www.google.es/maps/place/Ayuntamiento+de+Motril/@36.745205,-3.5231429,17z/data=!3m1!4b1!4m6!3m5!1s0xd71fcbce77f0e25:0x7e7d59dc15d083b3!8m2!3d36.745205!4d-3.520568!16s%2Fg%2F12qfsj7wf?entry=ttu&g_ep=EgoyMDI2MTIwNy4wIKXMDSoASAFQAw%3D%3D">
           <p>7 días</p>
        <p>400€</p>
    </x-card>

    <x-card title="Zaragoza" image="{{asset('assets/images/Zaragoza.png')}}"
    link="https://www.google.es/maps/search/Ayuntamiento+de+Zaragoza/@41.6516839,-0.9361805,13z/data=!3m1!4b1?entry=ttu&g_ep=EgoyMDI2MTIwNy4wIKXMDSoASAFQAw%3D%3D">
        <p>2 días</p>
        <p>430€</p>
    </x-card>
@endsection