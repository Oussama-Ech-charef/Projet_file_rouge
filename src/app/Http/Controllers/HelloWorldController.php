<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HelloWorldController extends Controller
{
    public function index(): View
    {
        return view('hello', [
            'title' => 'Syndic — Gestion de Syndic & Copropriété',
            'message' => 'Bienvenue sur la plateforme Syndic — Sprint 0 opérationnel.',
        ]);
    }
}
