<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereLike('name', "%$search%")
                ->orWhereLike('email', "%$search%")
                ->orWhereLike('phone', "%$search%")
                ->orWhereLike('city', "%$search%");
        }

        $contacts = $query->paginate(5)->withQueryString();

        return Inertia::render('Admin/Contact/Index', [
            'contacts' => $contacts,
            'filters' => $request->only(['search']),
        ]);
    }

    public function delete(Contact $contact)
    {
        $contact->delete();

        return redirect()->back()->with('success', 'Contact Deleted Succefully');
    }
}
