<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    public function index()
    {
        return view('support');
    }

    public function sendMessage(Request $request)
    {
        $question = strtolower($request->message);

        $faq = DB::table('faq')->get();

        foreach ($faq as $item) {
            if (strpos(strtolower($item->question), $question) !== false) {
                return response()->json(['reply' => $item->answer]);
            }
        }

        return response()->json(['reply' => "Je n'ai pas trouvé de réponse à votre question. Un agent vous répondra bientôt."]);
    }
}
