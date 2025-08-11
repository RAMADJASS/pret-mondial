<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pret;
use Illuminate\Support\Facades\Mail;
use App\Mail\DemandePretMail;

class PretController extends Controller
{
    public function showForm()
    {
        return view('demande');
    }

    // Quand l'utilisateur envoie la 1ère fois le formulaire complet (step1 + step2)
    public function postForm(Request $request)
    {
        // Valide les données
        $validated = $request->validate([
            'montant' => 'required|numeric|min:1',
            'devise' => 'required|string',
            'duree' => 'required|string',
            'type' => 'required|string',
            'civilite' => 'required|string',
            'nomComplet' => 'required|string',
            'adresse' => 'required|string',
            'ville' => 'required|string',
            'codePostal' => 'required|string',
            'pays' => 'required|string',
            'telephoneMobile' => 'required|string',
            'whatsapp' => 'required|string',
            'emailIdentite' => 'required|email',
            'confirmEmail' => 'required|email|same:emailIdentite',
        ]);

        // Calcul du taux d’intérêt (exemple 3% annuel fixe)
        $tauxAnnuel = 0.03;

        // Extrait la durée en mois (ex : "32 mois" -> 32)
        preg_match('/(\d+)/', $validated['duree'], $matches);
        $dureeMois = (int) ($matches[1] ?? 12);

        $montant = $validated['montant'];

        // Calcul mensualité (formule annuité)
        // M = P * (i / (1 - (1 + i)^-n)) avec i = taux mensuel = taux annuel / 12
        $tauxMensuel = $tauxAnnuel / 12;
        $mensualite = $montant * ($tauxMensuel / (1 - pow(1 + $tauxMensuel, -$dureeMois)));
        $mensualite = round($mensualite, 2);

        $totalRembourser = $mensualite * $dureeMois;
        $totalInterets = $totalRembourser - $montant;

        // Passer toutes les données à la vue recap
        return view('demande.recap', [
            'data' => $validated,
            'tauxAnnuel' => $tauxAnnuel * 100, // en %
            'mensualite' => $mensualite,
            'totalInterets' => round($totalInterets, 2),
            'totalRembourser' => round($totalRembourser, 2),
            'dureeMois' => $dureeMois,
        ]);
    }

public function confirmDemande(Request $request)
{
    $validated = $request->validate([
        'montant' => 'required|numeric|min:1',
        'devise' => 'required|string|max:10',
        'dureeMois' => 'required|integer',
        'type' => 'required|string|max:255',
        'civilite' => 'required|string|max:255',
        'nomComplet' => 'required|string|max:255',
        'adresse' => 'required|string|max:255',
        'ville' => 'required|string|max:255',
        'codePostal' => 'required|string|max:20',
        'pays' => 'required|string|max:255',
        'telephoneMobile' => 'required|string|max:30',
        'whatsapp' => 'required|string|max:30',
        'emailIdentite' => 'required|email|max:255',
    ]);

    // Enregistre en base (optionnel)
    $pret = Pret::create($validated);

    // Envoi du mail à TON adresse
    Mail::to('ramadanadjassa@gmail.com')->send(new DemandePretMail($validated));

    return redirect()->route('pret.demande.form')->with('success', 'Demande envoyée. Tu recevras un mail avec les infos.');
}
    // PretController.php
public function recap(Request $request)
{
    $data = $request->all();

    // Ici tu calcules tes variables (mensualité, taux, etc.)
    $dureeMois = $data['duree'] ?? 0;
    $tauxAnnuel = 5; // exemple
    $mensualite = 100; // exemple
    $totalInterets = 200; // exemple
    $totalRembourser = 1200; // exemple

    return view('demande.recap', compact(
        'data',
        'dureeMois',
        'tauxAnnuel',
        'mensualite',
        'totalInterets',
        'totalRembourser'
    ));
}


public function submit(Request $request)
{
    // Ici, enregistrement en base de données
    // Pret::create([...]);

    return redirect()->route('pret.success')->with('success', 'Votre demande a été envoyée avec succès.');
}
public function store(Request $request)
    {
       
        // Validation des données
        $validated = $request->validate([
            'montant' => 'required|numeric|min:0',
            'devise' => 'required|string|max:10',
            'duree' => 'required|string',
            'type' => 'required|string',
            'civilite' => 'required|string',
            'nomComplet' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'ville' => 'required|string|max:100',
            'codePostal' => 'required|string|max:20',
            'pays' => 'required|string|max:100',
            'telephoneMobile' => 'required|string|max:30',
            'whatsapp' => 'required|string|max:30',
            'emailIdentite' => 'required|email|max:255',
        ]);

        // On convertit la durée "6 mois" => 6
        $dureeMois = (int) filter_var($validated['duree'], FILTER_SANITIZE_NUMBER_INT);

        // Enregistrer en base
        Pret::create([
            'montant' => $validated['montant'],
            'devise' => $validated['devise'],
            'dureeMois' => $dureeMois,
            'type' => $validated['type'],
            'civilite' => $validated['civilite'],
            'nomComplet' => $validated['nomComplet'],
            'adresse' => $validated['adresse'],
            'ville' => $validated['ville'],
            'codePostal' => $validated['codePostal'],
            'pays' => $validated['pays'],
            'telephoneMobile' => $validated['telephoneMobile'],
            'whatsapp' => $validated['whatsapp'],
            'emailIdentite' => $validated['emailIdentite'],
        ]);

        return redirect()->route('pret.demande.form')->with('success', 'Votre demande de prêt a été enregistrée avec succès.');
    }
}
