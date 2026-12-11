@extends('landing.layouts.LayoutTema02')
@section('title', 'Contacto')
@section('header')
    <h1>Contacto</h1>
@endsection
@section('content')
    
    <x-portadaHome
    image="{{ asset('assets/images/mapa.png') }}"
    alt="Mapa elx"
/>
<p>¡Contacta con nosotros!</p>
<P>Telf: 123456789</P>
<p>Email: Hedax@gmail.com</p>
<p>Direccion: C/abc..</p>
@endsection