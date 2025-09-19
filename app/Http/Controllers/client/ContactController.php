<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\ContactRequest;
use App\Models\Contact;
use App\Notifications\ContactNotification;
use Illuminate\Support\Facades\Notification;

class ContactController extends Controller
{
    public function index()
    {
        return view('client.contact');
    }

    public function save(ContactRequest $request)
    {
        $data = $request->validated();
        unset($data['recaptcha']);
        $contact = Contact::query()->create($data);

        Notification::route('mail', [
            config('mail.to.address') => config('mail.to.name'),
        ])->notify(new ContactNotification($contact));

        return redirect()->route('client.contact')->with('message', 'Thank you, We have received your request!');
    }
}
