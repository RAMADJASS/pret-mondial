<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use App\Models\Demande;

class SupportController extends Controller
{
    // Page du widget (si tu veux une route dédiée)
    public function index()
{
    // Récupérer les conversations pour la messagerie admin
    $convs = Conversation::with('user')->latest()->paginate(20);

    // Aussi les demandes de prêt, si utilisées dans ta vue
    $demandes = Demande::latest()->paginate(20);

    // Passer toutes les données nécessaires à la vue
    return view('admin.index', compact('convs', 'demandes'));
}


    // Récupère (ou crée) conversation pour l'utilisateur / session
    protected function getOrCreateConversation()
    {
        $userId = Auth::id();
        $sessionId = session()->getId();

        $conversation = null;
        if($userId) {
            $conversation = Conversation::where('user_id', $userId)->latest()->first();
        }
        if(!$conversation) {
            $conversation = Conversation::firstOrCreate(
                ['session_id' => $sessionId],
                ['user_id' => $userId, 'subject' => 'Support']
            );
        }
        return $conversation;
    }

    // Envoi message par l'utilisateur (widget)
    public function sendMessage(Request $request)
    {
        $request->validate(['message'=>'required|string']);
        $conversation = $this->getOrCreateConversation();

        $msg = Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => Auth::id(),
            'sender' => 'user',
            'body' => $request->message,
        ]);

        // Option: réponse automatique basée sur FAQ simple (améliorer si besoin)
        $auto = $this->autoReply($request->message);
        if($auto) {
            $bot = Message::create([
                'conversation_id'=>$conversation->id,
                'sender'=>'bot',
                'body'=>$auto
            ]);
        }

        return response()->json([
            'status'=>'ok',
            'message' => $msg,
            'auto' => $auto
        ]);
    }

    // Simple auto-reply (patterns) - adapte ici
    protected function autoReply($text)
    {
        $t = mb_strtolower($text);
        if(str_contains($t, 'bonjour') || str_contains($t, 'salut')) {
            return "Bonjour 👋, comment puis-je vous aider ?";
        }
        if(str_contains($t, 'taux') || str_contains($t, 'taeg')) {
            return "Nos TAEG varient selon le dossier (ex : 1.90% à 23%). Souhaitez un simulateur ?";
        }
        // si rien → retourne null (donc pas d'auto reply)
        return null;
    }

    // Récupérer les messages de la conversation courante
    public function fetchMessages()
    {
        $conversation = $this->getOrCreateConversation();
        $messages = $conversation->messages()->get()->map(function($m){
            return [
                'id'=>$m->id,
                'sender'=>$m->sender,
                'body'=>$m->body,
                'created_at'=>$m->created_at->toDateTimeString()
            ];
        });
        return response()->json(['conversation_id'=>$conversation->id, 'messages'=>$messages]);
    }

    /* ----------------
       ADMIN (back-office)
       ---------------- */

    // Liste des conversations (admin)
    public function adminList()
{
    $convs = Conversation::withCount('messages')->latest()->paginate(20);
    return view('support.admin.list', compact('convs'));
}


    // Voir une conversation (admin)
    public function adminView($id)
    {
        $conv = Conversation::with('messages')->findOrFail($id);
        return view('support.admin.view', compact('conv'));
    }

    // L'admin envoie une réponse
    public function adminReply(Request $request, $id)
    {
        $request->validate(['message'=>'required|string']);
        $conv = Conversation::findOrFail($id);

        $msg = Message::create([
            'conversation_id'=>$conv->id,
            'user_id'=>auth()->id(),
            'sender'=>'admin',
            'body'=>$request->message
        ]);

        // Option : changer status
        $conv->update(['status'=>'open']);

        return back()->with('success','Réponse envoyée.');
    }

    // API pour polling admin -> récupère nouveaux messages (optionnel)
    public function adminFetchNew($id, Request $request)
    {
        $since = $request->query('since'); // timestamp facultatif
        $query = Message::where('conversation_id',$id);
        if($since) $query->where('created_at','>',$since);
        $msgs = $query->orderBy('created_at')->get();
        return response()->json($msgs);
    }
    
}
