<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Demande;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PretController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\ChatController;


Route::get('/demande', [PretController::class, 'showForm'])->name('pret.demande.form');
Route::post('/demande', [PretController::class, 'postForm'])->name('pret.demande'); 
Route::post('/demande/confirm', [PretController::class, 'confirmDemande'])->name('pret.demande.confirm');

Route::get('/demander-pret', function () {
    return view('pret.demande'); // Vue avec ton formulaire complet
})->name('pret.demander');

/*
|--------------------------------------------------------------------------
| Routes ADMIN
|--------------------------------------------------------------------------
*/

// Liste des demandes de prêt
Route::get('/admin/demandes', [AdminController::class, 'demandes'])->name('admin.demandes');

// Support / Chat côté admin
Route::get('/admin/support', [SupportController::class, 'adminList'])->name('admin.support.list');
Route::get('/admin/support/{id}', [SupportController::class, 'adminView'])->name('admin.support.view');
Route::post('/admin/support/{id}/reply', [SupportController::class, 'adminReply'])->name('admin.support.reply');
Route::get('/admin/support/{id}/new', [SupportController::class, 'adminFetchNew'])->name('admin.support.new');

Route::get('/admin', [SupportController::class, 'index'])->name('admin.index');


/*
|--------------------------------------------------------------------------
| Routes UTILISATEURS - PRET
|--------------------------------------------------------------------------
*/

// Affichage formulaire demande
Route::get('/pret/demande', [PretController::class, 'showForm'])->name('pret.demande.form');

// Traitement du formulaire + envoi email
Route::post('/pret/demande', [PretController::class, 'confirmDemande'])->name('pret.demande.submit');

// Page récapitulatif
Route::post('/pret/demande/recap', [PretController::class, 'recap'])->name('pret.demande.recap');

// Simulation prêt
Route::get('/pret/simulation', [PretController::class, 'simulation'])->name('pret.simulation');

// Identité (si tu l'utilises)
Route::get('/pret/identite', [PretController::class, 'identite'])->name('pret.identite');


/*
|--------------------------------------------------------------------------
| Support / Chatbot
|--------------------------------------------------------------------------
*/

// Widget utilisateur
Route::post('/support/send', [SupportController::class, 'sendMessage']);
Route::get('/support/messages', [SupportController::class, 'fetchMessages']);

// Chat utilisateur
Route::get('/support', [ChatController::class, 'index']);
Route::post('/send-message', [ChatController::class, 'sendMessage']);

// FAQ
Route::get('/support/faq', [SupportController::class, 'faq']);

// Chatbot
Route::post('/support/chatbot', [SupportController::class, 'chatbot']);

// Demande agent
Route::post('/support/support', [SupportController::class, 'support']); 

// Historique messages
Route::get('/support/history', [SupportController::class, 'history']);


/*
|--------------------------------------------------------------------------
| Pages de contenu
|--------------------------------------------------------------------------
*/

Route::get('/demander-pret', function () {
    return view('pret.demande');
})->name('pret.demander');

Route::get('/qui-sommes-nous', function () {
    return view('qui-sommes-nous');
});

Route::get('/', function () {
    return view('home');
});

Route::get('/obtenir', function () {
    return view('obtenir');
});

Route::post('/obtenir', function (Request $request) {
    $request->validate([
        'nom' => 'required|string|max:255',
        'email' => 'required|email',
        'pays' => 'required|string|max:255',
        'montant' => 'required|numeric',
        'message' => 'nullable|string'
    ]);

    Demande::create([
        'nom' => $request->nom,
        'email' => $request->email,
        'pays' => $request->pays,
        'montant' => $request->montant,
        'message' => $request->message
    ]);

    return back()->with('success', 'Votre demande a été enregistrée avec succès.');
});


/*
|--------------------------------------------------------------------------
| Gestion langues
|--------------------------------------------------------------------------
*/

Route::get('/change-language/{lang}', function($lang) {
    if (in_array($lang, ['fr', 'en'])) {
        session(['locale' => $lang]);
    }
    return response()->json(['status' => 'success']);
});

Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['fr', 'en', 'es', 'ar'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

