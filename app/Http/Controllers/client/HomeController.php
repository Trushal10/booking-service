<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::query()->where('status', 1)->with('services')->get();
        $cities = City::query()->where('status', 1)->get();

        return view('client.index', [
            'categories' => $categories,
            'cities' => $cities,
        ]);
    }
}
