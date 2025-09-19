<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()
            ->where('role', 'user');

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereLike('name', "%$search%")
                ->orWhereLike('email', "%$search%")
                ->orWhereLike('phone', "%$search%")
                ->orWhereLike('city', "%$search%")
                ->orWhereLike('status', $search == 'active' ? 1 : ($search === 'inactive' ? 0 : null));
        }

        $users = $query->paginate(5)->withQueryString();

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'filters' => $request->only(['search']),
        ]);
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'is_active' => 'required', 'boolean',
        ]);

        $user = User::findOrFail($id);
        $user->is_active = $request->is_active;
        $user->save();

        return back()->with('success', 'User status updated successfully.');
    }
}
