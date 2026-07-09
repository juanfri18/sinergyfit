<?php

namespace App\Http\Controllers;

class LegalController extends Controller
{
    public function avisoLegal()
    {
        return view('legal.aviso-legal');
    }

    public function privacidad()
    {
        return view('legal.privacidad');
    }

    public function cookies()
    {
        return view('legal.cookies');
    }

    public function terminos()
    {
        return view('legal.terminos');
    }
}
