@extends('layouts.app')

@section('content')
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>
    body, .container {
        font-family: 'Poppins', sans-serif;
        background-color: #ffffff;
        color: #333333;
    }
    h1, h3 {
        font-family: 'Playfair Display', serif;
        color: #002B5B;
    }
    h1 {
        font-weight: 700;
        letter-spacing: 1px;
    }
    p.lead {
        font-size: 1.2rem;
        color: #555;
    }
    .text-primary {
        color: #002B5B !important;
    }
    .text-warning {
        color: #C9A227 !important;
    }
    .card {
        border: none;
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.12);
    }
    .card i {
        color: #C9A227;
    }
    iframe {
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .section-title {
        position: relative;
        display: inline-block;
        padding-bottom: 8px;
    }
    .section-title::after {
        content: '';
        position: absolute;
        width: 50px;
        height: 3px;
        background: #C9A227;
        left: 50%;
        transform: translateX(-50%);
        bottom: 0;
        border-radius: 2px;
    }
</style>

<div class="container py-5">
    <!-- Titre principal -->
    <h1 class="mb-5 text-center text-primary fw-bold section-title" data-aos="fade-down">
        Qui sommes-nous ?
    </h1>

    <!-- Intro -->
    <p class="lead text-center mb-5" data-aos="fade-up">
        Chez <strong class="text-warning">Globalend</strong>, nous finançons vos rêves depuis plus de <span class="fw-bold text-warning">11 ans</span>, en accompagnant des milliers de clients à travers le monde avec des solutions rapides, simples et sécurisées.
    </p>

    <!-- Mission + Vidéo -->
    <div class="row align-items-center mb-5">
        <div class="col-md-6" data-aos="fade-right">
            <h3 class="fw-semibold">Notre mission</h3>
            <p class="fs-5">
                Faciliter l’accès au crédit pour tous, quelle que soit votre situation ou nationalité. Nous croyons en la <span class="text-warning fw-bold">confiance</span>, la <span class="text-warning fw-bold">transparence</span> et un <span class="text-warning fw-bold">accompagnement personnalisé</span>.
            </p>
            <p class="fs-5">
                Nos experts financiers vous offrent des conseils sur mesure et des solutions innovantes adaptées à vos besoins.
            </p>
        </div>
        <div class="col-md-6" data-aos="fade-left">
            <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/P_wKDMcr1Tg?si=dLuEom6Um8WSKmS9" title="Présentation Globalend" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <!-- Valeurs -->
    <h3 class="text-center fw-semibold section-title" data-aos="fade-up">Nos valeurs</h3>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5" data-aos="fade-up" data-aos-delay="200">
        <div class="col">
            <div class="card text-center">
                <i class="bi bi-check-circle-fill fs-1 mb-3"></i>
                <h5>Transparence</h5>
                <p>Une communication claire et honnête dans toutes nos offres.</p>
            </div>
        </div>
        <div class="col">
            <div class="card text-center">
                <i class="bi bi-people-fill fs-1 mb-3"></i>
                <h5>Respect & Écoute</h5>
                <p>Chaque client est unique, nous écoutons et respectons vos besoins.</p>
            </div>
        </div>
        <div class="col">
            <div class="card text-center">
                <i class="bi bi-lightning-charge-fill fs-1 mb-3"></i>
                <h5>Rapidité & Simplicité</h5>
                <p>Des solutions efficaces, sans délais inutiles.</p>
            </div>
        </div>
        <div class="col">
            <div class="card text-center">
                <i class="bi bi-shield-lock-fill fs-1 mb-3"></i>
                <h5>Sécurité</h5>
                <p>Protection maximale de vos données personnelles.</p>
            </div>
        </div>
    </div>

    
<!-- AOS Animation -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
<script>
    AOS.init({
        once: true,
        duration: 800,
        easing: 'ease-in-out',
    });
</script>

@endsection
