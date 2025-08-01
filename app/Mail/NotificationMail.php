<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class NotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Crée une nouvelle instance de message.
     */
    public function __construct(
        string $subject, // On garde le paramètre typé ici
        public string $viewName, // On garde la promoted property pour les autres
        public array $data = []
    ) {
        // CORRECTION : On assigne manuellement la valeur à la propriété héritée
        $this->subject = $subject;
    }

    /**
     * Définit l'enveloppe du message.
     * Ici, on n'a plus besoin de passer le sujet, car il est déjà défini sur l'objet.
     */
    public function envelope(): Envelope
    {
        // La méthode subject() ici est optionnelle, car on a déjà défini $this->subject.
        // Mais c'est une bonne pratique de l'utiliser pour la clarté.
        return new Envelope(
            subject: $this->subject,
        );
    }

    /**
     * Définit le contenu du message.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.' . $this->viewName,
            with: $this->data,
        );
    }

    /**
     * Gère les pièces jointes.
     */
    public function attachments(): array
    {
        $attachments = [];

        if (isset($this->data['facture_path']) && file_exists(storage_path('app/' . $this->data['facture_path']))) {
            $attachments[] = Attachment::fromPath(storage_path('app/' . $this->data['facture_path']));
        }

        return $attachments;
    }
}
