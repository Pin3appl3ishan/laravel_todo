<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class ItemController extends Controller
{
    public function index(): JsonResponse
    {
        $items = [
            ['id' => 1, 'name' => 'Laravel', 'description' => 'The PHP Framework for Web Artisans'],
            ['id' => 2, 'name' => 'Vue.js', 'description' => 'The Progressive JavaScript Framework'],
            ['id' => 3, 'name' => 'Inertia.js', 'description' => 'The Modern Monolith'],
            ['id' => 4, 'name' => 'Vite', 'description' => 'Next Generation Frontend Tooling'],
        ];

        return response()->json(['data' => $items]);
    }
}
