@component('mail::message')
# Nouvelle demande de prêt reçue

Vous avez reçu une nouvelle demande de prêt avec les informations suivantes :

- **Montant :** {{ $details['montant'] }} {{ $details['devise'] }}
- **Durée (mois) :** {{ $details['dureeMois'] }}
- **Type :** {{ $details['type'] }}

## Informations personnelles

- **Civilité :** {{ $details['civilite'] }}
- **Nom complet :** {{ $details['nomComplet'] }}
- **Adresse :** {{ $details['adresse'] }}
- **Ville :** {{ $details['ville'] }}
- **Code postal :** {{ $details['codePostal'] }}
- **Pays :** {{ $details['pays'] }}
- **Téléphone mobile :** {{ $details['telephoneMobile'] }}
- **WhatsApp :** {{ $details['whatsapp'] }}
- **Email :** {{ $details['emailIdentite'] }}

Merci de traiter cette demande rapidement.

@endcomponent
