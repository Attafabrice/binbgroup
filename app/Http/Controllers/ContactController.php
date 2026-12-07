<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Notifications\TeamAlert;
use App\Rules\Recaptcha;
use App\Support\TeamNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:30'],
            'service' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'website' => ['prohibited'],
        ] + Recaptcha::rules(), Recaptcha::messages());

        $m = ContactMessage::create(
            Arr::except($data, 'g-recaptcha-response') + ['ip_address' => $request->ip()]
        );

        TeamNotifier::send(new TeamAlert(
            'Nouveau message de '.$m->name,
            ($m->service ? $m->service.' · ' : '').str($m->message)->limit(80),
            route('admin.contact-messages.show', $m)
        ), ['super_admin', 'admin', 'commercial', 'secretaire']);

        $ok = 'Merci, votre message a bien été envoyé. Nous vous répondrons rapidement.';

        return $request->expectsJson()
            ? response()->json(['message' => $ok])
            : redirect(route('home').'#contact')->with('contact_success', $ok);
    }
}