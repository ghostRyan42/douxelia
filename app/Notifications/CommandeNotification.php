<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class CommandeNotification extends Notification
{
    protected $commande;
    protected $type;

    public function __construct($commande, $type)
    {
        $this->commande = $commande;
        $this->type = $type; // 'validation_commande' ou 'commande_effectuee'
    }

    public function via($notifiable)
    {
        return ['database'/*, 'mail'*/];
    }

    public function toMail($notifiable)
    {
        switch ($this->type) {
            case 'validation_commande':
                return (new MailMessage)
                    ->subject("Votre commande a été validée")
                    ->line("Votre commande #{$this->commande->id} a été validée avec succès.")
                    ->action('Voir la commande', url("/commandes/{$this->commande->id}"));
            case 'commande_effectuee':
                return (new MailMessage)
                    ->subject("Nouvelle commande effectuée")
                    ->line("Une nouvelle commande #{$this->commande->id} vient d'être passée.")
                    ->action('Voir la commande', url("/admin/order/{$this->commande->id}"));
            default:
                return (new MailMessage)->line("Notification commande.");
        }
    }

    public function toDatabase($notifiable)
    {
        switch ($this->type) {
            case 'validation_commande':
                return [
                    'commande_id' => $this->commande->id,
                    'message' => "Votre commande #{$this->commande->id} a été validée.",
                    'url' => url("/commandes/{$this->commande->id}"),
                    'type' => $this->type
                ];
            case 'commande_effectuee':
                return [
                    'commande_id' => $this->commande->id,
                    'message' => "Nouvelle commande #{$this->commande->id} effectuée.",
                    'url' => url("/admin/orders/{$this->commande->id}"),
                    'type' => $this->type,
                    'titre' => "Commande"
                ];
            default:
                return [
                    'commande_id' => $this->commande->id,
                    'message' => "Mise à jour de la commande #{$this->commande->id}.",
                    'url' => url("/commandes/{$this->commande->id}"),
                    'type' => 'autre'
                ];
        }
    }
}
