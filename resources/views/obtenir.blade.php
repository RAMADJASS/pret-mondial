@extends('layouts.app')
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@section('title', 'Obtenir un crédit - Prêt Mondial')

@section('content')
<h1 class="mb-4">Demander un prêt</h1>
<p class="mb-4">Remplissez le formulaire ci-dessous pour soumettre votre demande. Un conseiller vous contactera rapidement.</p>

<form action="{{ url('/obtenir') }}" method="POST" class="row g-3">
    @csrf

    <div class="col-md-6">
        <label for="nom" class="form-label">Nom complet</label>
        <input type="text" name="nom" id="nom" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Adresse e-mail</label>
        <input type="email" name="email" id="email" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label for="pays" class="form-label">Pays</label>
        <input type="text" name="pays" id="pays" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label for="montant" class="form-label">Montant du prêt (USD)</label>
        <input type="number" name="montant" id="montant" class="form-control" required>
    </div>

    <div class="col-md-12">
        <label for="message" class="form-label">Message / Détails</label>
        <textarea name="message" id="message" class="form-control" rows="4"></textarea>
    </div>

    <div class="col-12 text-center">
        <button type="submit" class="btn btn-primary btn-lg">Soumettre la demande</button>
    </div>
</form>
@endsection
