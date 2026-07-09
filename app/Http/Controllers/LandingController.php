<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    // Raiz del dominio: dashboard para quien tiene sesion, landing publica para quien no.
    public function index(EntrenamientoController $dashboard)
    {
        if (Auth::check()) {
            return $dashboard->index();
        }

        return view('landing');
    }
}
