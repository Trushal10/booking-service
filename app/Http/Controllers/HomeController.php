<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $userCount = User::where('role', 'user')->count();
        $bookingCount = Booking::count();
        $categoryCount = Category::count();

        return Inertia::render('Index', [
            'userCount' => $userCount,
            'bookingCount' => $bookingCount,
            'categoryCount' => $categoryCount,
        ]);
    }
}
