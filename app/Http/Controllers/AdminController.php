<?php

namespace App\Http\Controllers;

use App\Models\Pret;

class AdminController extends Controller
{
    public function demandes()
{
    $demandes = Pret::orderBy('created_at', 'desc')->paginate(10); // 10 éléments par page, par exemple

    return view('admin.demandes', compact('demandes'));
}

}
