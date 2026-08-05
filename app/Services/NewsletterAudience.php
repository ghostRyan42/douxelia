<?php

namespace App\Services;

use App\Models\Newsletter;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Qui reçoit les campagnes.
 *
 * Cette résolution existait en quatre exemplaires identiques (ProductController
 * et PromotionController) : la moindre correction sur l'un laissait les autres
 * derrière. Elle vit désormais ici, et tout le monde s'y adresse.
 */
class NewsletterAudience
{
    /**
     * Destinataires uniques : clients actifs abonnés, plus abonnés vérifiés.
     *
     * @return Collection<int, array{email: string, name: string, token: string}>
     */
    public function recipients(): Collection
    {
        $users = User::where('is_active', true)
            ->where('is_admin', false)
            ->whereNot('isNewsLetter', false)
            ->get();

        $subscribers = Newsletter::where('isVerified', true)->get();

        return $users
            ->map(fn (User $user): array => [
                'email' => $user->email,
                'name' => $user->name ?: 'Cher(e) Client(e)',
                'token' => $this->tokenFor($user),
            ])
            ->concat($subscribers->map(fn (Newsletter $subscriber): array => [
                'email' => $subscriber->email,
                'name' => 'Cher(e) Client(e)',
                'token' => $subscriber->verification_token,
            ]))
            // Un client inscrit des deux côtés ne doit recevoir qu'un envoi ;
            // la version « utilisateur » gagne, elle porte son prénom.
            ->unique('email')
            ->values();
    }

    public function count(): int
    {
        return $this->recipients()->count();
    }

    /**
     * Un destinataire doit toujours pouvoir se désinscrire.
     *
     * L'ancien code laissait le jeton à null quand l'utilisateur n'en avait
     * pas : le lien de désinscription pointait alors dans le vide.
     */
    private function tokenFor(User $user): string
    {
        if (! empty($user->newsletter_token)) {
            return $user->newsletter_token;
        }

        $token = (string) Str::uuid();
        $user->forceFill(['newsletter_token' => $token])->save();

        return $token;
    }

    public function unsubscribeUrl(string $token): string
    {
        return url('/newsletter/unsubscribe', ['token' => $token]);
    }
}
