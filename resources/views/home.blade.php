@extends('layouts.app')

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif


@section('content')

<!-- HERO -->
<section class="hero d-flex align-items-center justify-content-center text-center text-white position-relative"
         style="height: 100vh; background: url('{{ asset('images/hero-bg.jpg') }}') center/cover no-repeat;">
    <div class="overlay position-absolute top-0 start-0 w-100 h-100" 
         style="background: rgba(0,0,0,0.65); z-index:1;"></div>

    <div class="container position-relative z-2" data-aos="fade-up">
        <h1 class="display-2 fw-bold animate__animated animate__fadeInDown mb-3">
            Réalisez vos projets <span class="text-warning">avec confiance</span>
        </h1>
        <p class="lead fs-4 mb-4 animate__animated animate__fadeInUp">
            Prêt rapide, simple et sécurisé – Peu importe votre nationalité ou votre situation.
        </p>
        <div class="text-center my-5">
  <a href="{{ route('pret.demander') }}" class="btn btn-warning btn-lg rounded-pill shadow">
    Demander un prêt
  </a>
</div>

            <a href="#services" class="btn btn-outline-light btn-lg shadow animate__animated animate__zoomIn">
                En savoir plus
            </a>
        </div>
    </div>
</section>

<!-- NOS AVANTAGES -->
<section class="py-5 bg-light text-center">
    <div class="container" data-aos="fade-up">
        <h2 class="fw-bold mb-5 text-primary">Nos Avantages</h2>
        <div class="row g-5 justify-content-center">
            @php
            $avantages = [
                ['icon' => 'fa-globe', 'title' => 'Pratique', 'desc' => 'Nous traitons votre demande peu importe votre nationalité.'],
                ['icon' => 'fa-bolt', 'title' => 'Facile', 'desc' => 'Accès rapide avec quelques justificatifs seulement.'],
                ['icon' => 'fa-lock', 'title' => 'Sécurisé', 'desc' => 'Vos données sont confidentielles et protégées.'],
                ['icon' => 'fa-star', 'title' => 'Satisfaction garantie', 'desc' => 'Nos clients sont satisfaits au quotidien.'],
            ];
            @endphp
            @foreach($avantages as $item)
            <div class="col-6 col-md-3">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <i class="fa-solid {{ $item['icon'] }} fa-4x text-warning mb-3"></i>
                    <h5 class="fw-semibold">{{ $item['title'] }}</h5>
                    <p class="text-muted">{{ $item['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

      <!-- POURQUOI NOUS -->
<section class="py-5 bg-light">
  <div class="container text-center" data-aos="fade-up">
    <h2 class="fw-bold mb-4 text-primary">Pourquoi nous ?</h2>
    <p class="mb-5 fs-5 text-secondary">Nous finançons vos projets à 100% avec des taux compétitifs.</p>
    <div class="row g-4 justify-content-center">

      <div class="col-6 col-md-4">
        <div class="p-4 bg-white rounded-4 shadow-sm h-100 d-flex flex-column align-items-center justify-content-center">
          <i class="fa-solid fa-calendar-check fa-3x text-warning mb-3"></i>
          <h3 class="fw-bold text-warning display-4 mb-2">11</h3>
          <p class="fs-5 fw-semibold text-secondary">Ans d'expérience</p>
        </div>
      </div>

      <div class="col-6 col-md-4">
        <div class="p-4 bg-white rounded-4 shadow-sm h-100 d-flex flex-column align-items-center justify-content-center">
          <i class="fa-solid fa-folder-open fa-3x text-warning mb-3"></i>
          <h3 id="dossiersCounter" class="fw-bold text-warning display-4 mb-2">235,000</h3>
          <p class="fs-5 fw-semibold text-secondary">Dossiers financés</p>
        </div>
      </div>

      <div class="col-6 col-md-4 mx-auto">
        <div class="p-4 bg-white rounded-4 shadow-sm h-100 d-flex flex-column align-items-center justify-content-center">
          <i class="fa-solid fa-users fa-3x text-warning mb-3"></i>
          <h3 id="clientsCounter" class="fw-bold text-warning display-4 mb-2">278,000</h3>
          <p class="fs-5 fw-semibold text-secondary">Clients satisfaits</p>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- SERVICES -->
<section id="services" class="py-5 bg-light">
    <div class="container" data-aos="fade-up">
        <h2 class="fw-bold text-center mb-5 text-primary">Nos Services principaux</h2>
        <div class="row g-4 justify-content-center">
            @php
            $services = [
                ['icon' => 'fa-hand-holding-dollar', 'title' => 'Prêt personnel', 'desc' => 'Réalisez vos rêves avec des taux compétitifs.'],
                ['icon' => 'fa-car', 'title' => "Prêt automobile", 'desc' => "Financez l'achat de votre véhicule neuf ou d'occasion."],
                ['icon' => 'fa-house', 'title' => "Prêt immobilier", 'desc' => "Devenez propriétaire avec notre solution flexible."],
                ['icon' => 'fa-chart-line', 'title' => "Prêt investissement", 'desc' => "Utilisez l'effet levier financier pour investir intelligemment."],
                ['icon' => 'fa-puzzle-piece', 'title' => "Regroupement de crédit", 'desc' => "Un seul prêt pour simplifier vos dettes et réduire vos mensualités."],
                ['icon' => 'fa-briefcase', 'title' => "Services financiers", 'desc' => "Crédit, investissement, gestion de capital adaptés à vos besoins."],
            ];
            @endphp
            @foreach($services as $service)
            <div class="col-12 col-md-4 col-lg-4">
                <div class="card shadow-sm border-0 h-100 rounded-4 hover-scale">
                    <div class="card-body text-center p-5">
                        <i class="fa-solid {{ $service['icon'] }} fa-4x text-warning mb-4"></i>
                        <h5 class="card-title fw-bold">{{ $service['title'] }}</h5>
                        <p class="card-text text-muted">{{ $service['desc'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Section Informations légales et garanties -->
<section class="bg-light text-dark py-5">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">
      <i class="fas fa-scale-balanced text-warning me-2"></i>
      Informations légales et conditions
    </h2>

    <div class="row g-4">
      
      <!-- Bloc réponse immédiate -->
      <div class="col-md-6 d-flex">
        <div class="bg-white p-4 shadow-sm rounded flex-fill">
          <h5 class="fw-bold">
            <i class="fas fa-bolt text-warning me-2"></i>
            Réponse immédiate
          </h5>
          <p class="mb-0 small">
            Pour les demandes de crédit entre <strong>6 000€ et 50 000€</strong> (hors rachat de crédit) avec notre connecteur bancaire et un formulaire complet, obtenez une <strong>réponse définitive immédiate</strong>.  
            Les autres demandes reçoivent une réponse de principe sous réserve de vérifications complémentaires.
          </p>
        </div>
      </div>

      <!-- Bloc virement bancaire -->
      <div class="col-md-6 d-flex">
        <div class="bg-white p-4 shadow-sm rounded flex-fill">
          <h5 class="fw-bold">
            <i class="fas fa-university text-warning me-2"></i>
            Virement sécurisé
          </h5>
          <p class="mb-0 small">
            Les fonds sont versés par virement bancaire à partir du <strong>8ème jour</strong> suivant l’acceptation de l’offre, conformément aux dispositions légales en vigueur.
          </p>
        </div>
      </div>

      <!-- Bloc agrément et assurance -->
      <div class="col-md-6 d-flex">
        <div class="bg-white p-4 shadow-sm rounded flex-fill">
          <h5 class="fw-bold">
            <i class="fas fa-certificate text-warning me-2"></i>
            Agrément & Assurance
          </h5>
          <p class="mb-0 small">
            Younited Credit est agréé par l’<strong>ACPR (n°16488)</strong>.  
            L’assurance emprunteur facultative est assurée par MetLife Europe et distribuée par Younited (ORIAS n°11061269).
          </p>
        </div>
      </div>

      <!-- Bloc droits des clients -->
      <div class="col-md-6 d-flex">
        <div class="bg-white p-4 shadow-sm rounded flex-fill">
          <h5 class="fw-bold">
            <i class="fas fa-user-shield text-warning me-2"></i>
            Vos droits
          </h5>
          <p class="mb-0 small">
            Vous disposez d’un <strong>droit de rétractation de 14 jours</strong>.  
            Vous pouvez également exercer vos droits d'accès, de rectification, d’effacement ou d’opposition à l’utilisation de vos données.
          </p>
        </div>
      </div>

      <!-- Bloc taux & durée -->
      <div class="col-12 d-flex">
        <div class="bg-white p-4 shadow-sm rounded flex-fill">
          <h5 class="fw-bold">
            <i class="fas fa-percentage text-warning me-2"></i>
            Taux & Durée
          </h5>
          <p class="mb-0 small">
            Les taux emprunteurs (<strong>TAEG</strong>) sont fixes et varient de <strong>1,90% à 23%</strong>.  
            La durée du prêt est comprise entre <strong>6 et 84 mois</strong>.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- AVIS CLIENTS -->
<section class="py-5 bg-white">
    <div class="container" data-aos="fade-up">
        <h2 class="fw-bold text-center mb-5 text-primary">Ce que disent nos clients</h2>
        <div id="carouselAvis" class="carousel slide shadow rounded-4" data-bs-ride="carousel" data-bs-interval="6000">
            <div class="carousel-inner text-center p-4">
                @php
                $avisClients = [
                    ['texte' => "J’ai pu financer ma maison en moins de deux semaines grâce à GlobaLend. Service professionnel et suivi impeccable du début à la fin.", 'nom' => 'Sophie Durand'],
                    ['texte' => "Un accompagnement personnalisé qui m’a permis de comprendre toutes les étapes. Je recommande les yeux fermés !", 'nom' => 'Karim Benali'],
                    ['texte' => "Mon prêt auto a été approuvé en 48h. Je conduis déjà mon nouveau véhicule, merci pour cette rapidité incroyable.", 'nom' => 'Laura Martin'],
                    ['texte' => "Des taux d’intérêt compétitifs et un processus transparent. Enfin une entreprise qui tient ses promesses.", 'nom' => 'Jean-Paul Lefèvre'],
                    ['texte' => "J’avais besoin d’un regroupement de crédits, tout s’est fait sans stress et en toute clarté. Merci à l’équipe.", 'nom' => 'Isabelle Morel'],
                    ['texte' => "Je suis impressionné par la réactivité et la disponibilité du service client. On se sent vraiment accompagné.", 'nom' => 'Thomas Giraud'],
                    ['texte' => "GlobaLend m’a aidé à lancer mon projet d’entreprise avec un prêt investissement sur mesure. Résultat : succès garanti.", 'nom' => 'Fatima El Amrani'],
                    ['texte' => "Aucun déplacement nécessaire, tout a été géré en ligne. Un gain de temps précieux pour moi.", 'nom' => 'Nicolas Bernard'],
                    ['texte' => "Service clair, rapide et sécurisé. C’est exactement ce que je cherchais pour financer mes travaux.", 'nom' => 'Claire Dupuis'],
                    ['texte' => "De l’écoute, du professionnalisme et de la rapidité. Mon prêt a été validé sans aucune complication.", 'nom' => 'Olivier Petit']
                ];
                @endphp
                @foreach($avisClients as $index => $avis)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                    <p class="fs-5 fst-italic">"{{ $avis['texte'] }}"</p>
                    <small class="text-muted">- {{ $avis['nom'] }}</small>
                </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselAvis" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-warning rounded-circle p-2"></span>
                <span class="visually-hidden">Précédent</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselAvis" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-warning rounded-circle p-2"></span>
                <span class="visually-hidden">Suivant</span>
            </button>
        </div>
    </div>
</section>

<!-- Scripts -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script>
    AOS.init({
        once: true,
        duration: 1000,
        easing: 'ease-in-out',
    });

    const counters = document.querySelectorAll('.counter');
    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-target');
            let count = +counter.innerText.replace(/\D/g, '');
            const speed = 200;
            const increment = target / speed;
            if(count < target){
                count = Math.min(count + increment, target);
                counter.innerText = Math.floor(count).toLocaleString();
                setTimeout(updateCount, 15);
            } else {
                counter.innerText = target.toLocaleString();
            }
        };
        updateCount();
    });

    document.addEventListener('DOMContentLoaded', function() {
        const selectPret = document.getElementById('typePret');
        const descriptionBox = document.getElementById('pretDescription');

        function updateDescription() {
            const selectedOption = selectPret.options[selectPret.selectedIndex];
            const description = selectedOption.getAttribute('data-description') || '';
            descriptionBox.textContent = description;
        }
        selectPret.addEventListener('change', updateDescription);
        updateDescription();
    });
</script>
<script>
  // Animation initiale + incrémentation continue pour dossiers financés et clients satisfaits
  document.addEventListener('DOMContentLoaded', () => {
    const dossiers = document.getElementById('dossiersCounter');
    const clients = document.getElementById('clientsCounter');

    let dossiersValue = 235000;
    let clientsValue = 278000;

    // Animation initiale (compteur simple)
    function animateCount(element, start, end, duration = 1500) {
      let startTime = null;
      function step(timestamp) {
        if (!startTime) startTime = timestamp;
        const progress = Math.min((timestamp - startTime) / duration, 1);
        element.textContent = Math.floor(progress * (end - start) + start).toLocaleString();
        if (progress < 1) {
          window.requestAnimationFrame(step);
        }
      }
      window.requestAnimationFrame(step);
    }

    animateCount(dossiers, 0, dossiersValue);
    animateCount(clients, 0, clientsValue);

    // Puis incrémentation continue lente (+50 par seconde)
    setInterval(() => {
      dossiersValue += 1;  // ajuste ici la vitesse
      clientsValue += 1;

      dossiers.textContent = dossiersValue.toLocaleString();
      clients.textContent = clientsValue.toLocaleString();
    }, 20); // 20 ms -> environ +50 par seconde
  });
</script>

<style>
  /* Hover effet léger sur les cards */
  section.py-5.bg-light .p-4:hover {
    box-shadow: 0 0 20px rgba(255, 193, 7, 0.6);
    transform: scale(1.05);
    transition: all 0.3s ease-in-out;
  }
</style>
<style>
    .hero h1 span.text-warning {
        text-shadow: 0 0 10px #ffc107cc;
    }
    .hover-scale:hover {
        transform: scale(1.05);
        transition: transform 0.3s ease-in-out;
        box-shadow: 0 0 20px rgba(255, 193, 7, 0.5) !important;
    }
    .input-group-text.bg-warning {
        border-radius: 0.375rem 0 0 0.375rem !important;
    }
</style>

<footer class="bg-dark text-light pt-5 pb-4">
  <div class="container">
    <div class="row">

      <!-- Nos Liens -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">Nos Liens</h5>
        <ul class="list-unstyled">
          <li><a href="{{ url('/qui-sommes-nous') }}" class="text-light text-decoration-none">Qui sommes-nous ?</a></li>
          <li><a href="#services" class="text-light text-decoration-none">Nos offres de crédit</a></li>
          <li><a href="#formulaire" class="text-light text-decoration-none">Obtenir un crédit</a></li>
          <li><a href="#contact" class="text-light text-decoration-none">Nous Contacter</a></li>
        </ul>
      </div>

      <!-- Newsletter -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">Newsletter</h5>
        <p>Vous souhaitez recevoir nos dernières mises à jour ?</p>
        <form class="d-flex" onsubmit="event.preventDefault(); alert('Merci pour votre inscription !');">
          <input type="email" class="form-control me-2" placeholder="Votre adresse E-mail" required>
          <button type="submit" class="btn btn-warning">S’inscrire</button>
        </form>
      </div>

      <!-- Contact -->
      <div class="col-md-4 mb-4" id="contact">
        <h5 class="fw-bold mb-3">Nous Contacter</h5>
        <p class="mb-1">Diemerhof 20, 1112 XN Diemen, Nederland</p>
        <p class="mb-3"><a href="mailto:contact@globalend.com" class="text-light text-decoration-none">contact@globalend.com</a></p>
        <div>
          <a href="#" class="text-light me-3 fs-4"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="text-light me-3 fs-4"><i class="fab fa-twitter"></i></a>
          <a href="#" class="text-light me-3 fs-4"><i class="fab fa-instagram"></i></a>
          <a href="#" class="text-light me-3 fs-4"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>

    </div>

    <hr class="border-light">

    <!-- Mentions légales -->
    <div class="small text-justify" style="max-height: 200px; overflow-y: auto;">
      <p>
        * Pour les demandes de crédit comprises entre 6 000€ et 50 000€ (hors rachat de crédit) et sous réserve d’utiliser le connecteur bancaire qui nous permet d’accéder à vos comptes, ainsi que de nous fournir un formulaire complet, vous obtenez une réponse définitive immédiate. Pour les autres demandes de crédit, vous recevez une réponse de principe immédiate en complétant notre parcours déclaratif. Une réponse de principe signifie qu’au vu des informations saisies, vous êtes éligible, sous réserve de vérifications complémentaires, pour souscrire au prêt à la consommation Younited. La réponse devient définitive après l’étude de votre dossier et la réception des justificatifs demandés. Younited effectue dans tous les cas des contrôles réglementaires jusqu’au jour de la mise à disposition effective des fonds. Seule cette mise à disposition, confirmée par un email, constitue l’agrément final au sens de l’article L.312-24 du Code de la Consommation.
      </p>
      <p>
        ** Le montant du crédit est versé par virement bancaire sur le compte de l’Emprunteur, à condition que le Prêteur ait agréé l’Emprunteur. Les fonds ne pourront pas être versés avant l’expiration du délai de rétractation. Ils seront donc versés à compter du 8ème jour calendaire suivant l’acceptation de l’offre de contrat de crédit, en application des dispositions légales en vigueur.
      </p>
      <p>
        Younited Credit est agréé en tant qu’établissement de crédit – Prestataire de Services d’Investissement par l’Autorité de Contrôle Prudentiel et de Résolution (ACPR, n° d’agrément : 16488). L’assurance emprunteur facultative assurée par MetLife Europe d.a.c. et MetLife Europe Insurance d.a.c. est distribuée par Younited en qualité d’intermédiaire en assurance inscrit à l’ORIAS sous le n° 11061269.
      </p>
      <p>
        Le financement est accordé sous réserve d’acceptation définitive par Younited après l’étude de votre dossier. Vous disposez d’un droit de rétractation de 14 jours calendaires révolus à compter de la signature de l’offre de contrat de prêt. Si votre dossier est définitivement accepté, Younited conserve un certain nombre de vos pièces justificatives pendant toute la durée de votre contrat.
      </p>
      <p>
        Vous pouvez exercer sans frais votre droit d'accès, de rectification, d’effacement, de portabilité aux données personnelles vous concernant, ou vous opposer à leur utilisation à des fins de prospection ou en limiter le traitement en contactant le service client en cliquant ici.
      </p>
      <p>
        Les taux emprunteurs (TAEG) sont fixes et varient de 1,90% à 23% et la durée de l’emprunt est comprise entre 6 à 84 mois.
      </p>
    </div>

    <div class="text-center small mt-3">
      &copy; {{ date('Y') }} - Globalend | All Rights Reserved
    </div>
  </div>
</footer>



<!-- FontAwesome CDN pour les icônes sociales -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</section>

@endsection
