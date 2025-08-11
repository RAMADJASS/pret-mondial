<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Globalend')</title>
  <link rel="icon" href="{{ asset('images/logodossa.jpg') }}" type="image/jpeg">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <!-- Animate.css & AOS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />

  <style>
    html,body { height:100%; }
    body {
      background-color: #87CEEB; /* bleu ciel global */
      margin:0;
      padding:0;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    /* Hero full width */
    .hero {
      height: 100vh;
      width: 100%;
      background-position: center;
      background-size: cover;
      position: relative;
      display:flex;
      align-items:center;
      justify-content:center;
      text-align:center;
      color:#fff;
    }
    .hero::before{
      content: "";
      position:absolute;
      inset:0;
      background: rgba(0,0,0,0.45);
      z-index:1;
    }
    .hero .hero-inner { position: relative; z-index:2; }

    /* Remove default container paddings when using container-fluid but want edge-to-edge content */
    .no-gutters { padding-left:0; padding-right:0; }

    /* Cards spacing */
    .card-hero { border-radius: 14px; }

    /* Testimonial style */
    .testimonial { font-style: italic; font-size:1.05rem; }

    /* Small screens tweaks */
    @media (max-width:767px) {
      .display-3 { font-size:2rem; }
    }
  </style>

</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-black shadow-sm py-3 sticky-top border-bottom">
  <div class="container">
    <!-- Logo + Nom -->
    <a class="navbar-brand d-flex align-items-center fw-bold text-primary" href="{{ url('/') }}">
      <img src="{{ asset('images/logodossa.jpg') }}" 
           alt="Logo Globalend" 
           width="80" 
           height="65" 
           class="me-2 rounded-circle border-2 border-warning shadow-sm">
      <span style="font-size: 1.4rem; font-family: 'Georgia', serif; letter-spacing: 0.5px;">
        Globalend
      </span>
    </a>

    <!-- Bouton responsive -->
    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Liens -->
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link fw-semibold px-3 text-primary position-relative" href="{{ url('/') }}">
            Accueil
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-semibold px-3 text-primary" href="{{ url('/qui-sommes-nous') }}">
            Qui sommes-nous ?
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-semibold px-3 text-primary" href="#services">
            Nos offres
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-semibold px-3 text-primary" href="{{ route('pret.demander') }}" >
    Obtenir un crédit
  </a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link fw-semibold px-3 text-primary" href="#contact">
            Contact
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>


<!-- Script GTranslate -->
<script type="text/javascript">
    function doGTranslate(lang_pair) {
        var lang = lang_pair.split('|')[1];
        window.location.href = '/' + lang + window.location.pathname;
    }
</script>

<style>
  /* Animation hover liens */
  .navbar .nav-link {
    transition: all 0.3s ease-in-out;
    position: relative;
  }

  .navbar .nav-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 10%;
    width: 0;
    height: 2px;
    background-color: #b88930; /* Doré */
    transition: width 0.3s ease;
  }

  .navbar .nav-link:hover::after {
    width: 80%;
  }

  .navbar .nav-link:hover {
    color: #b88930 !important;
  }
</style>



  <main>
    @yield('content')
  </main>


  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({ duration:900, once:true });
  </script>
   <script>
        function changeLanguage(lang) {
            fetch('/change-language/' + lang)
                .then(() => {
                    location.reload();
                });
        }
    </script>
  @stack('scripts')
  
  <!-- Support widget -->
<style>
#support-button { position: fixed; right: 24px; bottom: 24px; z-index: 2000; }
#support-window { position: fixed; right: 24px; bottom: 90px; width: 360px; max-width: calc(100% - 40px); z-index:2000; display:none; }
.support-card { border-radius: 12px; overflow: hidden; box-shadow: 0 12px 40px rgba(0,0,0,0.2); }
.msg { padding: 8px 12px; margin: 6px 0; border-radius: 10px; max-width:85%; }
.msg.user { background: #e9f5ff; align-self:flex-end; }
.msg.bot { background: #f5f5f7; align-self:flex-start; color:#111; }
.messages { display:flex; flex-direction:column; gap:6px; }
</style>

<!-- Button -->
<div id="support-button">
  <button id="openSupport" class="btn btn-warning rounded-circle shadow-lg p-3"><i class="fa fa-comment-dots"></i></button>
</div>

<!-- Window -->
<div id="support-window" class="support-card bg-white">
  <div class="p-3 bg-primary text-white d-flex justify-content-between align-items-center">
    <div>
      <strong>Centre d'assistance</strong><br>
      <small>FAQ • Chatbot • Assistance</small>
    </div>
    <div>
      <button id="closeSupport" class="btn btn-sm btn-light">✖</button>
    </div>
  </div>

  <div id="support-body" class="p-3" style="height: 320px; overflow:auto;">
    <!-- content: default = FAQ -->
    <div id="support-faq">
      <h6>FAQ rapide</h6>
      <div id="faq-list"></div>
    </div>

    <div id="support-chat" style="display:none;">
      <div id="messages" class="messages"></div>
    </div>

    <div id="support-history" style="display:none;">
      <h6>Historique</h6>
      <div id="history-list"></div>
    </div>
  </div>

  <div class="p-3 border-top d-flex gap-2">
    <input id="support-input" type="text" class="form-control" placeholder="Écrire un message..." />
    <button id="sendSupport" class="btn btn-primary">Envoyer</button>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const btn = document.getElementById('openSupport');
    const win = document.getElementById('support-window');
    const close = document.getElementById('closeSupport');

    btn.addEventListener('click', async () => {
        win.style.display = 'block';
        await loadFaq();
        await loadHistory();
    });
    close.addEventListener('click', () => win.style.display = 'none');

    async function loadFaq(){
        const res = await fetch('/support/faq');
        if(!res.ok) return;
        const faqs = await res.json();
        const container = document.getElementById('faq-list');
        container.innerHTML = '';
        faqs.forEach(f => {
            const el = document.createElement('div');
            el.className = 'mb-2';
            el.innerHTML = `<a href="#" class="fw-semibold faq-question">${escapeHtml(f.question)}</a>
                            <div class="faq-answer small text-muted" style="display:none;">${escapeHtml(f.answer)}</div>`;
            container.appendChild(el);
            el.querySelector('.faq-question').addEventListener('click', (e)=>{
                e.preventDefault();
                const ans = el.querySelector('.faq-answer');
                ans.style.display = ans.style.display === 'none' ? 'block' : 'none';
            });
        });
    }

    async function loadHistory(){
        const res = await fetch('/support/history');
        if(!res.ok) return;
        const convs = await res.json();
        const hist = document.getElementById('history-list');
        const msgs = document.getElementById('messages');
        hist.innerHTML = ''; msgs.innerHTML = '';
        convs.forEach(c => {
            const role = c.source;
            const m = document.createElement('div');
            m.className = 'mb-2';
            m.innerHTML = `<div class="small text-muted">${new Date(c.created_at).toLocaleString()}</div>
                           <div class="msg ${role === 'user' ? 'user' : 'bot'}">${escapeHtml(c.message || '')}${c.response ? '<div class="mt-1 small text-muted">'+escapeHtml(c.response)+'</div>':''}</div>`;
            hist.appendChild(m);

            // also fill messages view
            const m2 = document.createElement('div');
            m2.className = 'msg '+(role === 'user' ? 'user' : 'bot');
            m2.innerHTML = escapeHtml(c.message || '') + (c.response ? '<div class="mt-1 small text-muted">'+escapeHtml(c.response)+'</div>':'' );
            msgs.appendChild(m2);
        });
        // scroll bottom
        const body = document.getElementById('support-body');
        body.scrollTop = body.scrollHeight;
    }

    // send message -> bot by default
    document.getElementById('sendSupport').addEventListener('click', sendMessage);
    document.getElementById('support-input').addEventListener('keypress', function(e){
        if(e.key === 'Enter') sendMessage();
    });

    async function sendMessage(){
        const input = document.getElementById('support-input');
        const text = input.value.trim();
        if(!text) return;
        // append to UI
        const msgs = document.getElementById('messages');
        const userDiv = document.createElement('div');
        userDiv.className = 'msg user';
        userDiv.textContent = text;
        msgs.appendChild(userDiv);
        input.value = '';
        // call chatbot
        const res = await fetch('/support/chatbot', {
            method: 'POST',
            headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
            body: JSON.stringify({message: text})
        });
        if(!res.ok){
            // fallback: show error
            const err = document.createElement('div');
            err.className = 'msg bot';
            err.textContent = 'Erreur de connexion, réessayez plus tard.';
            msgs.appendChild(err);
            return;
        }
        const data = await res.json();
        const botDiv = document.createElement('div');
        botDiv.className = 'msg bot';
        botDiv.innerHTML = data.response;
        msgs.appendChild(botDiv);
        // scroll last
        const body = document.getElementById('support-body');
        body.scrollTop = body.scrollHeight;
    }

    // helper
    function escapeHtml(str = ''){
        return String(str)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#039;');
    }
});
</script>

<!-- inclure sinon <meta name="csrf-token" content="{{ csrf_token() }}"> dans head -->
<script>
document.addEventListener('DOMContentLoaded', function(){
    const input = document.getElementById('support-input'); // ton input
    const sendBtn = document.getElementById('sendSupport'); // ton bouton
    const messagesEl = document.getElementById('messages'); // conteneur messages

    // Charger l'historique au chargement
    async function loadMessages(){
        const res = await fetch('/support/messages');
        if(!res.ok) return;
        const data = await res.json();
        messagesEl.innerHTML = '';
        data.messages.forEach(m => appendMessage(m));
        // mémoriser dernier timestamp
        window.lastMsgTime = data.messages.length ? data.messages[data.messages.length-1].created_at : null;
        scrollBottom();
    }
    loadMessages();

    // Polling toutes les 3s pour nouveaux messages
    setInterval(async () => {
        // fetch full list or new since lastMsgTime (simple: full fetch)
        await loadMessages();
    }, 3000);

    // Envoi message utilisateur
    async function sendMessage(){
        const text = input.value.trim();
        if(!text) return;
        input.value = '';
        appendMessage({sender:'user', body:text, created_at: new Date().toISOString()});
        scrollBottom();

        const res = await fetch('/support/send', {
            method:'POST',
            headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
            body: JSON.stringify({message:text})
        });
        if(!res.ok){
            appendMessage({sender:'system', body:'Erreur serveur, réessayez.'});
            return;
        }
        const ret = await res.json();
        // si auto reply
        if(ret.auto){
            appendMessage({sender:'bot', body: ret.auto, created_at:new Date().toISOString()});
        }
        // reload messages eventually
        await loadMessages();
    }

    sendBtn.addEventListener('click', sendMessage);
    input.addEventListener('keypress', function(e){
        if(e.key === 'Enter') sendMessage();
    });

    function appendMessage(m){
        const d = document.createElement('div');
        d.className = 'mb-2 msg ' + (m.sender === 'user' ? 'user' : (m.sender === 'admin' ? 'bot' : m.sender));
        d.innerHTML = `<div class="small text-muted">${new Date(m.created_at).toLocaleString()}</div>
                       <div>${escapeHtml(m.body)}</div>`;
        messagesEl.appendChild(d);
    }
    function scrollBottom(){ messagesEl.parentElement.scrollTop = messagesEl.parentElement.scrollHeight; }
    function escapeHtml(str=''){ return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
});
</script>
<!-- CSS Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- JS Bootstrap 5 (après le chargement de la page) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

