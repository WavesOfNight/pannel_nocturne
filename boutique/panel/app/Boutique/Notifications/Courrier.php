<?php

namespace Pterodactyl\Boutique\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * E-mail de la boutique, envoyé avec la configuration e-mail (SMTP) du panel, par la file
 * d'attente de Pterodactyl (service pteroq), comme les e-mails du panel lui-même.
 */
class Courrier extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param list<string> $lignes paragraphes avant le bouton
     * @param array{0: string, 1: string}|null $bouton [libellé, adresse]
     * @param list<string> $apres paragraphes après le bouton
     */
    public function __construct(
        public string $sujet,
        public array $lignes,
        public ?array $bouton = null,
        public array $apres = [],
        public string $niveau = 'info',
    ) {
    }

    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(mixed $notifiable): MailMessage
    {
        $message = (new MailMessage())
            ->subject($this->sujet)
            ->level($this->niveau)
            ->greeting('Bonjour' . (is_string($notifiable->name_first ?? null) && $notifiable->name_first !== '' ? ' ' . $notifiable->name_first : '') . ',');

        foreach ($this->lignes as $ligne) {
            $message->line($ligne);
        }
        if ($this->bouton !== null) {
            $message->action($this->bouton[0], $this->bouton[1]);
        }
        foreach ($this->apres as $ligne) {
            $message->line($ligne);
        }

        return $message;
    }
}
