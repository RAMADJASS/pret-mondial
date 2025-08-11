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
        return view('pret.demande');
    }

    public function postForm(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'montant' => 'required|numeric|min:1',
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
            'confirmEmail' => 'required|email|same:emailIdentite',
        ]);

        // Extraire durée en mois
        preg_match('/(\d+)/', $validated['duree'], $matches);
        $dureeMois = (int) ($matches[1] ?? 12);

        // Taux d’intérêt annuel (exemple 5%)
        $tauxAnnuel = 0.05;

        // Calcul du taux mensuel
        $tauxMensuel = $tauxAnnuel / 12;

        // Formule annuité
        if ($tauxMensuel > 0) {
            $mensualite = $validated['montant'] * ($tauxMensuel / (1 - pow(1 + $tauxMensuel, -$dureeMois)));
        } else {
            $mensualite = $validated['montant'] / $dureeMois;
        }

        $mensualite = round($mensualite, 2);
        $totalRembourser = round($mensualite * $dureeMois, 2);
        $totalInterets = round($totalRembourser - $validated['montant'], 2);

        // Passer les infos à la vue récap
        return view('demande.recap', [
            'data' => $validated,
            'tauxAnnuel' => $tauxAnnuel * 100,
            'mensualite' => $mensualite,
            'totalInterets' => $totalInterets,
            'totalRembourser' => $totalRembourser,
            'dureeMois' => $dureeMois,
        ]);
    }

    public function confirmDemande(Request $request)
    {
        // Validation rapide (on pourrait reprendre la même que postForm si besoin)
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

        // Enregistrement en base
        Pret::create($validated);

        // Envoi mail
        Mail::to('ramadanadjassa@gmail.com')->send(new DemandePretMail($validated));

        return redirect()->route('pret.demande.form')->with('success', 'Demande envoyée. Tu recevras un mail avec les infos.');
    }
   public function recap(Request $request)
{
    $data = $request->all();

    $montant = floatval($request->input('montant')); // ex: 3000
    $dureeMois = intval($request->input('duree'));  // ex: 6
    $tauxAnnuel = floatval($request->input('taux', 5)); // défaut: 5%

    $tauxMensuel = ($tauxAnnuel / 100) / 12;

    if ($tauxMensuel > 0) {
        $mensualite = $montant * ($tauxMensuel * pow(1 + $tauxMensuel, $dureeMois)) / (pow(1 + $tauxMensuel, $dureeMois) - 1);
    } else {
        $mensualite = $montant / $dureeMois;
    }

    $totalRembourser = $mensualite * $dureeMois;
    $totalInterets = $totalRembourser - $montant;

    return view('pret.recap', [
        'data' => $data,  // <== Passe $data ici pour la vue
        'montant' => $montant,
        'dureeMois' => $dureeMois,
        'tauxAnnuel' => $tauxAnnuel,
        'mensualite' => round($mensualite, 2),
        'totalInterets' => round($totalInterets, 2),
        'totalRembourser' => round($totalRembourser, 2),
    ]);
}

}
