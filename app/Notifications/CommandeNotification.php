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
            case 'commande_validee':
                return (new MailMessage)
                    ->subject("Validation commande")
                    ->line("Votre commande a été validée #{$this->commande->id} vient d'être passée.")
                    ->action('Voir la commande', url("/order/list/{$this->commande->id}"));
            default:
                return (new MailMessage)
                ->subject("Mise à jour commande")
                ->line("Mise à jour de votre commande #{$this->commande->id}.");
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
            case 'commande_validee':
                return [
                    'commande_id' => $this->commande->id,
                    'message' => "votre commande #{$this->commande->id} a été validée.",
                    'url' => url("/order/list/{$this->commande->id}"),
                    'type' => $this->type,
                    'titre' => "validation commande"
                ];
            default:
                return [
                    'commande_id' => $this->commande->id,
                    'message' => "Mise à jour de votre commande #{$this->commande->id}.",
                    'url' => url("/order/list/{$this->commande->id}"),
                    'type' => 'mis_a_jour_commande',
                    'titre' => "mis à jour commande"

                ];
        }
    }
}
