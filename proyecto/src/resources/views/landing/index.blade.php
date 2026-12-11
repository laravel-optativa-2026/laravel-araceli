@extends('landing.layouts.LayoutTema02')

@section('title', 'Inicio')

@section('header')
    <h1>Hedax</h1>
@endsection

@section('content')
<x-portadaHome
    image="{{ asset('assets/images/Portada.png') }}"
    alt="portada"
/>
    <p>Esta es la página de inicio.</p>
@endsection