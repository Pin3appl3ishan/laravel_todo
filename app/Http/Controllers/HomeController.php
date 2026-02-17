<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        return Inertia::render('Home', [
            'title' => 'Laravel + Vue + Inertia',
            'description' => 'This data was passed from the Laravel controller as Inertia props.',
        ]);
    }
}
