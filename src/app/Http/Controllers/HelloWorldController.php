<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HelloWorldController extends Controller
{
    public function index(): View
    {
        return view('hello', [
            'title' => 'Cabinet Médical & Téléconsultation',
            'message' => 'Bienvenue sur la plateforme du Cabinet Médical — Sprint 0 opérationnel.',
        ]);
    }
}
