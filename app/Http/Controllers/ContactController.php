<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Notifications\ContactReceived;
use App\Notifications\TeamAlert;
use App\Rules\Recaptcha;
use App\Support\TeamNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Notification;

class ContactController extends Controller
{
    public function store(Request $request){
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

        // Alerte in-app (cloche back-office) pour l'équipe, sans mail pour éviter les doublons
        TeamNotifier::send(new TeamAlert(
            'Nouveau message de '.$m->name,
            ($m->service ? $m->service.' · ' : '').str($m->message)->limit(80),
            route('admin.contact-messages.show', $m),
            ['database'],
        ), ['super_admin', 'admin', 'commercial', 'secretaire']);

        // Mail détaillé vers direction@ (le message est déjà en base : une panne SMTP ne doit pas casser le formulaire)
        if ($to = config('mail.contact_recipient')) {
            try {
                Notification::route('mail', $to)->notify(new ContactReceived($m));
            } catch (\Throwable $e) {
                report($e);
            }
        }
        $ok = 'Merci, votre message a bien été envoyé. Nous vous répondrons rapidement.';

        return $request->expectsJson()
            ? response()->json(['message' => $ok])
            : redirect(route('home').'#contact')->with('contact_success', $ok);
    }
}