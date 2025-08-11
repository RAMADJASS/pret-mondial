@extends('layouts.app')

@section('title', 'Demandes de prêt - Admin')

@section('content')
<h1>Demandes de prêt reçues</h1>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom complet</th>
            <th>Email</th>
            <th>Montant</th>
            <th>Devise</th>
            <th>Durée (mois)</th>
            <th>Type de prêt</th>
            <th>Téléphone</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @forelse($demandes as $demande)
            <tr>
                <td>{{ $demande->id }}</td>
                <td>{{ $demande->nomComplet }}</td>
                <td>{{ $demande->emailIdentite }}</td>
                <td>{{ number_format($demande->montant, 2) }}</td>
                <td>{{ $demande->devise }}</td>
                <td>{{ $demande->dureeMois }}</td>
                <td>{{ $demande->type }}</td>
                <td>{{ $demande->telephoneMobile }}</td>
                <td>{{ $demande->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center">Aucune demande enregistrée</td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $demandes->links() }}

@endsection
