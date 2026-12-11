<?php

// app/Notifications/ContactReceived.php
namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public ContactMessage $m) {}

    public function via(object $notifiable): array { return ['mail']; }

    public function toMail(object $notifiable): MailMessage{
        return (new MailMessage)
            ->subject("Nouveau message de {$this->m->name}")
            ->replyTo($this->m->email, $this->m->name) // "Répondre" écrit au visiteur
            ->line("**Nom :** {$this->m->name}")
            ->line("**Email :** {$this->m->email}")
            ->line('**Téléphone :** '.($this->m->phone ?: '—'))
            ->line('**Service :** '.($this->m->service ?: '—'))
            ->line($this->m->message)
            ->action('Voir dans le back-office', route('admin.contact-messages.show', $this->m));
    }
}