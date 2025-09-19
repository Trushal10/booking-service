<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\Category;

class AboutController extends Controller
{
    public function index()
    {
        $categories = Category::query()->where('status', 1)->limit(4)->get();

        return view('client.about', [
            'categories' => $categories,
        ]);
    }
}
