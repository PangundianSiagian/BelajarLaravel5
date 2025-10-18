@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Galeri Motor Honda</h1>
    <p class="lead">Berikut adalah beberapa model andalan kami yang populer.</p>

    <div class="gallery">
        <div class="gallery-item">
            <img src="{{ asset('asset/hondaCBR150.jpeg') }}" alt="Motor Sport">
            <h5>Motor Sport</h5>
        </div>

        <div class="gallery-item">
            <img src="{{ asset('asset/hondaBeat.jpeg') }}" alt="Motor Matic">
            <h5>Motor Matic</h5>
        </div>

        <div class="gallery-item">
            <img src="{{ asset('asset/hondaSupra.png') }}" alt="Motor Bebek">
            <h5>Motor Bebek</h5>
        </div>

        <div class="gallery-item">
            <img src="{{ asset('asset/hondaVario.jpg') }}" alt="Motor Matic">
            <h5>Motor Matic</h5>
        </div>

        <div class="gallery-item">
            <img src="{{ asset('asset/hondaPCX160.jpg') }}" alt="Motor Matic">
            <h5>Motor Matic</h5>
        </div>
    </div>
</div>
@endsection