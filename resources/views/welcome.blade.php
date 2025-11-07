@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<section class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
        <h2>Bienvenue sur mon Portfolio</h2>
        <p>Je suis <strong>Quentin Guillou</strong>, un développeur web passionné par le code et la création d’expériences modernes.</p>
        <a href="/projets" class="btn">Découvrir mes projets</a>
    </div>
</section>
@endsection
