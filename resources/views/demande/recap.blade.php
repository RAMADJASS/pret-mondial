@extends('layouts.app')

@section('title', 'Récapitulatif de votre demande')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary">
            <i class="bi bi-clipboard-check"></i> Récapitulatif de votre demande
        </h2>
        <p class="text-muted">Veuillez vérifier attentivement les informations avant de confirmer votre demande de prêt.</p>
    </div>

    <!-- Carte Simulation -->
    <div class="card shadow-lg border-0 rounded-4 mb-5">
        <div class="card-header bg-primary text-white rounded-top-4">
            <h5 class="mb-0"><i class="bi bi-calculator"></i> Simulation du crédit</h5>
        </div>
        <div class="card-body p-4">
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between">
                    <strong>Montant du crédit :</strong>
                    <span class="text-success fw-bold">{{ number_format($data['montant'], 2, ',', ' ') }} {{ $data['devise'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <strong>Durée de remboursement :</strong>
                    <span>{{ $dureeMois }} mois</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <strong>Taux d'intérêt :</strong>
                    <span>{{ $tauxAnnuel }} % l'an</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <strong>Mensualité :</strong>
                    <span class="fw-bold">{{ number_format($mensualite, 2, ',', ' ') }} {{ $data['devise'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <strong>Total des intérêts :</strong>
                    <span>{{ number_format($totalInterets, 2, ',', ' ') }} {{ $data['devise'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <strong>Total à rembourser :</strong>
                    <span class="fw-bold text-danger">{{ number_format($totalRembourser, 2, ',', ' ') }} {{ $data['devise'] }}</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Carte Infos Perso -->
    <div class="card shadow-lg border-0 rounded-4 mb-5">
        <div class="card-header bg-secondary text-white rounded-top-4">
            <h5 class="mb-0"><i class="bi bi-person-circle"></i> Informations personnelles</h5>
        </div>
        <div class="card-body p-4">
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Civilité :</strong> {{ $data['civilite'] }}</li>
                <li class="list-group-item"><strong>Nom complet :</strong> {{ $data['nomComplet'] }}</li>
                <li class="list-group-item"><strong>Adresse :</strong> {{ $data['adresse'] }}</li>
                <li class="list-group-item"><strong>Ville :</strong> {{ $data['ville'] }}</li>
                <li class="list-group-item"><strong>Code Postal :</strong> {{ $data['codePostal'] }}</li>
                <li class="list-group-item"><strong>Pays :</strong> {{ $data['pays'] }}</li>
                <li class="list-group-item"><strong>Téléphone mobile :</strong> {{ $data['telephoneMobile'] }}</li>
                <li class="list-group-item"><strong>WhatsApp :</strong> {{ $data['whatsapp'] }}</li>
                <li class="list-group-item"><strong>Email :</strong> {{ $data['emailIdentite'] }}</li>
            </ul>
        </div>
    </div>

    <!-- Bouton de Confirmation -->
    <form method="POST" action="{{ route('pret.demande') }}">
        @csrf
        @foreach ($data as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach

        <input type="hidden" name="mensualite" value="{{ $mensualite }}">
        <input type="hidden" name="totalInterets" value="{{ $totalInterets }}">
        <input type="hidden" name="totalRembourser" value="{{ $totalRembourser }}">
        <input type="hidden" name="dureeMois" value="{{ $dureeMois }}">
        <input type="hidden" name="tauxAnnuel" value="{{ $tauxAnnuel }}">

        <div class="text-center">
            <button type="submit" class="btn btn-success btn-lg px-5 shadow-sm rounded-pill">
                <i class="bi bi-check-circle-fill"></i> Confirmer la demande
            </button>
        </div>
    </form>
    <!-- Modal confirmation -->
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 shadow-lg">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="confirmationModalLabel">
          <i class="bi bi-check-circle-fill me-2"></i> Demande envoyée avec succès
        </h5>
        <!-- Bouton fermer optionnel -->
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body fs-5 text-center">
        <p>Votre demande de crédit a bien été soumise.</p>
        <p>Nous vous remercions de votre confiance et reviendrons vers vous très rapidement.</p>
        <p><strong>Restez serein, votre projet est entre de bonnes mains !</strong></p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" id="modalCloseBtn" class="btn btn-success px-4 rounded-pill" data-bs-dismiss="modal">
          Fermer
        </button>
      </div>
    </div>
  </div>
</div>

</div>
@push('scripts')
<script>
document.querySelector('form').addEventListener('submit', function(e) {
    e.preventDefault(); // Empêche l'envoi direct

    // Affiche la modal
    var confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));
    confirmationModal.show();

    // Soumet le formulaire uniquement quand la modal est fermée via le bouton "Fermer"
    document.getElementById('modalCloseBtn').addEventListener('click', () => {
        confirmationModal.hide();
        // Soumettre le formulaire juste après la fermeture de la modal
        this.submit();
    });
});
</script>
@endpush

@endsection
