@extends('layouts.app')

@section('title', 'Gestion des demandes - Admin')

@section('content')
<h1 class="mb-4">Liste des demandes de prêt</h1>

{{-- SECTION DEMANDES DE PRÊT --}}
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Pays</th>
            <th>Montant</th>
            <th>Message</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @forelse($demandes as $demande)
        <tr>
            <td>{{ $demande->id }}</td>
            <td>{{ $demande->nom }}</td>
            <td>{{ $demande->email }}</td>
            <td>{{ $demande->pays }}</td>
            <td>{{ number_format($demande->montant, 2) }} USD</td>
            <td>{{ $demande->message }}</td>
            <td>{{ $demande->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">Aucune demande trouvée</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $demandes->links() }}
</div>

<hr>

{{-- SECTION MESSAGERIE --}}
<h2 class="mt-5">Messagerie Utilisateurs</h2>

<div class="row">
    {{-- Liste des conversations --}}
    <div class="col-md-4">
        <h5>Conversations</h5>
        <ul class="list-group">
           @foreach($convs as $conv)
    <li class="list-group-item">
        <a href="{{ route('admin.support.view', $conv->id) }}">
            {{ $conv->user ? $conv->user->nom : 'Utilisateur supprimé' }} <br>
            <small>{{ $conv->last_message }}</small>
        </a>
    </li>
@endforeach

        </ul>
    </div>

    {{-- Messages d'une conversation --}}
    <div class="col-md-8">
        @if(isset($messages))
            <div class="border p-3 mb-3" style="height: 300px; overflow-y: scroll;">
                @foreach($messages as $message)
                    <div class="{{ $message->from_admin ? 'text-end' : 'text-start' }}">
                        <strong>{{ $message->from_admin ? 'Admin' : $message->user->nom }}</strong> :
                        {{ $message->content }}
                        <br><small>{{ $message->created_at->format('H:i') }}</small>
                    </div>
                    <hr>
                @endforeach
            </div>

            {{-- Formulaire réponse --}}
            <form action="{{ route('admin.chat.reply', $currentConversation->id) }}" method="POST">
                @csrf
                <div class="input-group">
                    <input type="text" name="message" class="form-control" placeholder="Votre réponse..." required>
                    <button class="btn btn-primary" type="submit">Envoyer</button>
                </div>
            </form>
        @else
            <p>Sélectionnez une conversation pour voir les messages.</p>
        @endif
    </div>
</div>
@endsection
