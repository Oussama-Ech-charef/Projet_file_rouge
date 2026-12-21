<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HelloWorldController extends Controller
{
    public function index(): View
    {
        return view('hello', [
            'title' => 'SyndicPro — Gestion de Syndic & Copropriété',
            'message' => 'Bienvenue sur la plateforme SyndicPro — Sprint 0 opérationnel.',
        ]);
    }
}
