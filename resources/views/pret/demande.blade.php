@extends('layouts.app')

@section('title', 'Demande de prêt')

@section('content')
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="fw-bold text-center mb-4 text-primary">Demandez votre prêt dès maintenant</h2>
        <p class="text-center mb-5 text-muted fs-5">Remplissez le formulaire ci-dessous et obtenez une réponse rapide.</p>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">

                        <form action="{{ route('pret.demande.recap') }}" method="POST">
                            @csrf

                            <!-- STEP 1 -->
                            <div id="step1">
                                <h6>Simulation</h6>
                                <p>Vous verrez ci-dessous la simulation du crédit sollicité.</p>

                                <!-- MONTANT -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold" for="montant">Montant souhaité</label>
                                    <div class="input-group shadow-sm rounded">
                                        <span class="input-group-text bg-warning text-white border-0">
                                            <i class="bi bi-cash-stack fs-5"></i>
                                        </span>
                                        <input type="number" id="montant" name="montant" class="form-control border-0" placeholder="Ex : 5000" required>
                                       
        <select class="form-select border-0" id="devise" name="devise" required>
            <option value="" disabled selected>Choisissez la devise</option>
            <option value="USD">$ USD - Dollar américain</option>
            <option value="EUR">€ EUR - Euro</option>
            <option value="GBP">£ GBP - Livre sterling</option>
            <option value="JPY">¥ JPY - Yen japonais</option>
            <option value="AUD">$ AUD - Dollar australien</option>
            <option value="CAD">$ CAD - Dollar canadien</option>
            <option value="CHF">CHF - Franc suisse</option>
            <option value="CNY">¥ CNY - Yuan chinois</option>
            <option value="INR">₹ INR - Roupie indienne</option>
            <option value="BRL">R$ BRL - Réal brésilien</option>
            <option value="RUB">₽ RUB - Rouble russe</option>
            <option value="ZAR">R ZAR - Rand sud-africain</option>
            <option value="XOF">₣ XOF - Franc CFA</option>
            <option value="XAF">₣ XAF - Franc CFA (Afrique centrale)</option>
            <option value="KES">KES - Shilling kényan</option>
            <option value="NGN">₦ NGN - Naira nigérian</option>
            <option value="MAD">MAD - Dirham marocain</option>
            <option value="EGP">EGP - Livre égyptienne</option>
            <option value="TND">TND - Dinar tunisien</option>
            <option value="SAR">SAR - Riyal saoudien</option>
            <option value="AED">AED - Dirham des Émirats</option>
            <option value="TRY">₺ TRY - Livre turque</option>
            <option value="SEK">SEK - Couronne suédoise</option>
            <option value="NOK">NOK - Couronne norvégienne</option>
            <option value="DKK">DKK - Couronne danoise</option>
            <option value="PLN">PLN - Zloty polonais</option>
            <option value="CZK">CZK - Couronne tchèque</option>
            <option value="HUF">HUF - Forint hongrois</option>
            <option value="KRW">₩ KRW - Won sud-coréen</option>
            <option value="THB">฿ THB - Baht thaïlandais</option>
            <option value="IDR">IDR - Roupie indonésienne</option>
            <option value="VND">VND - Dong vietnamien</option>
            <option value="MYR">MYR - Ringgit malaisien</option>
            <option value="PHP">PHP - Peso philippin</option>
            <option value="ARS">$ ARS - Peso argentin</option>
            <option value="CLP">$ CLP - Peso chilien</option>
            <option value="MXN">$ MXN - Peso mexicain</option>
            <option value="COP">$ COP - Peso colombien</option>
            <option value="PEN">PEN - Sol péruvien</option>
            <option value="NZD">$ NZD - Dollar néo-zélandais</option>
        </select>
    </div>
</div>

                                <!-- DUREE -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold" for="duree">Durée du prêt</label>
                                    <div class="input-group shadow-sm rounded">
                                        <span class="input-group-text bg-warning text-white border-0">
                                            <i class="bi bi-calendar-event fs-5"></i>
                                        </span>
                                        <select id="duree" name="duree" class="form-select border-0" required>
                                            <option value="">Sélectionnez...</option>
                                            <option>6 mois</option>
                                            <option>12 mois</option>
                                            <option>24 mois</option>
                                            <option>36 mois</option>
                                            <option>48 mois</option>
                                            <option>60 mois</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- TYPE DE PRÊT -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold" for="type">Type de prêt</label>
                                    <div class="input-group shadow-sm rounded">
                                        <span class="input-group-text bg-warning text-white border-0">
                                            <i class="bi bi-briefcase fs-5"></i>
                                        </span>
                                        <select id="type" name="type" class="form-select border-0" required>
                                            <option value="">Sélectionnez...</option>
                                            <option value="personnel">Prêt personnel</option>
                                            <option value="automobile">Prêt automobile</option>
                                            <option value="immobilier">Prêt immobilier</option>
                                            <option value="investissement">Prêt investissement</option>
                                            <option value="regroupement">Regroupement de crédit</option>
                                            <option value="services">Services financiers</option>
                                        </select>
                                    </div>
                                </div>

                                <button type="button" class="btn btn-primary" id="btnToStep2">Étape 2 : Identité</button>
                            </div>

                            <!-- STEP 2 -->
                            <div id="step2" style="display:none;">
                                <h6>Etape 2 : Identité</h6>
                                <p>Veuillez remplir le formulaire ci-dessous pour finaliser votre demande.</p>

                                <div class="mb-3">
                                    <label for="civilite" class="form-label">Civilité</label>
                                    <select id="civilite" name="civilite" class="form-select" required>
                                        <option value="" selected disabled>Choisissez...</option>
                                        <option value="M.">M.</option>
                                        <option value="Mme">Mme</option>
                                        <option value="Mlle">Mlle</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="nomComplet" class="form-label">Nom complet</label>
                                    <input type="text" class="form-control" id="nomComplet" name="nomComplet" placeholder="Nom complet" required>
                                </div>
                                <div class="mb-3">
                                    <label for="adresse" class="form-label">Adresse (Rue, Bâtiment...)</label>
                                    <input type="text" class="form-control" id="adresse" name="adresse" placeholder="Adresse" required>
                                </div>
                                <div class="mb-3">
                                    <label for="ville" class="form-label">Ville</label>
                                    <input type="text" class="form-control" id="ville" name="ville" placeholder="Ville" required>
                                </div>
                                <div class="mb-3">
                                    <label for="codePostal" class="form-label">Code Postal</label>
                                    <input type="text" class="form-control" id="codePostal" name="codePostal" placeholder="Code Postal" required>
                                </div>
                                <div class="mb-3">
                                    <label for="pays" class="form-label">Pays</label>
                                    <input type="text" class="form-control" id="pays" name="pays" placeholder="Pays" required>
                                </div>
                                <div class="mb-3">
                                    <label for="telephoneMobile" class="form-label">Téléphone mobile</label>
                                    <input type="tel" class="form-control" id="telephoneMobile" name="telephoneMobile" placeholder="Téléphone mobile" required>
                                </div>
                                <div class="mb-3">
                                    <label for="whatsapp" class="form-label">WhatsApp</label>
                                    <input type="tel" class="form-control" id="whatsapp" name="whatsapp" placeholder="WhatsApp" required>
                                </div>
                                <div class="mb-3">
                                    <label for="emailIdentite" class="form-label">Adresse E-mail</label>
                                    <input type="email" class="form-control" id="emailIdentite" name="emailIdentite" placeholder="Adresse E-mail" required>
                                </div>
                                <div class="mb-3">
                                    <label for="confirmEmail" class="form-label">Confirmer E-mail</label>
                                    <input type="email" class="form-control" id="confirmEmail" name="confirmEmail" placeholder="Confirmer E-mail" required>
                                </div>

                                <button type="button" class="btn btn-secondary" id="btnBackStep1">Retour</button>
                                <button type="submit" class="btn btn-success" id="btnEnvoyerDemande">Envoyer la demande</button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('btnToStep2').addEventListener('click', function() {
    // Simple validation minimal à la volée, tu peux l'améliorer
    let montant = document.getElementById('montant').value.trim();
    let devise = document.getElementById('devise').value;
    let duree = document.getElementById('duree').value;
    let type = document.getElementById('type').value;

    if(!montant || !devise || !duree || !type) {
        alert('Veuillez remplir tous les champs de la simulation avant de continuer.');
        return;
    }
    // Cache step1, affiche step2
    document.getElementById('step1').style.display = 'none';
    document.getElementById('step2').style.display = 'block';
});

document.getElementById('btnBackStep1').addEventListener('click', function() {
    document.getElementById('step2').style.display = 'none';
    document.getElementById('step1').style.display = 'block';
});
</script>

@endsection
