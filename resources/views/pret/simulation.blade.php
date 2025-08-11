@extends('layouts.app')

@section('content')
<section id="formulaire" class="py-5 bg-light">
  <div class="container">
    <h2 class="fw-bold text-center mb-4 text-primary">Demandez votre prêt dès maintenant</h2>
    <p class="text-center mb-5 text-muted fs-5">Remplissez le formulaire ci-dessous et obtenez une réponse rapide.</p>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card shadow-lg border-0 rounded-4">
          <div class="card-body p-4 p-md-5">
            <form method="POST" action="{{ route('pret.demande') }}" enctype="multipart/form-data" novalidate>
              @csrf

              <!-- ici ton formulaire complet -->
              <!-- exemple pour montant -->
              <div class="mb-4">
                <label for="montant" class="form-label fw-bold">Montant souhaité</label>
                <input type="number" name="montant" id="montant" class="form-control" value="{{ old('montant') }}" required>
              </div>

              <!-- Reste de tes champs ... -->

              <div class="d-grid mt-4">
                <button type="submit" class="btn btn-warning btn-lg rounded-pill shadow">
                  <i class="bi bi-send-fill me-2"></i> Envoyer ma demande
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- Modal simulation --}}
@if(isset($montant))
  <div class="modal fade" id="simulationModal" tabindex="-1" aria-labelledby="simulationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-warning text-white">
          <h5 class="modal-title" id="simulationModalLabel">Résultat de votre simulation</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <p><strong>Montant du crédit :</strong> {{ number_format($montant, 2, ',', ' ') }} {{ $devise }}</p>
          <p><strong>Durée de remboursement :</strong> {{ $duree }} mois</p>
          <p><strong>Taux d'intérêt :</strong> {{ $taux }} % l'an</p>
          <p><strong>Mensualité :</strong> {{ number_format($mensualite, 2, ',', ' ') }} {{ $devise }}</p>
          <p><strong>Total des intérêts :</strong> {{ number_format($interets_totaux, 2, ',', ' ') }} {{ $devise }}</p>
          <p><strong>Total à rembourser :</strong> {{ number_format($total_remboursement, 2, ',', ' ') }} {{ $devise }}</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
        </div>
      </div>
    </div>
  </div>

  {{-- Script pour ouvrir automatiquement le modal --}}
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var simulationModal = new bootstrap.Modal(document.getElementById('simulationModal'));
      simulationModal.show();
    });
  </script>
@endif

@endsection
