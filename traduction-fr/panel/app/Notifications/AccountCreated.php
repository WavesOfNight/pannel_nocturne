<?php

namespace Pterodactyl\Notifications;

use Pterodactyl\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class AccountCreated extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public User $user, public ?string $token = null)
    {
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(): MailMessage
    {
        $message = (new MailMessage())
            ->subject('Ton compte a été créé')
            ->greeting('Bonjour ' . $this->user->name . ' !')
            ->line('Tu reçois cet e-mail car un compte vient d’être créé pour toi sur ' . config('app.name') . '.')
            ->line('Nom d’utilisateur : ' . $this->user->username)
            ->line('E-mail : ' . $this->user->email);

        if (!is_null($this->token)) {
            return $message->action('Configurer mon compte', url('/auth/password/reset/' . $this->token . '?email=' . urlencode($this->user->email)));
        }

        return $message;
    }
}
