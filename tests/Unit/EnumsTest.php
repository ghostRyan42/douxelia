<?php

namespace Tests\Unit;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\Product_status;
use PHPUnit\Framework\TestCase;

class EnumsTest extends TestCase
{
    public function test_chaque_statut_de_commande_a_un_libelle_et_une_couleur(): void
    {
        foreach (OrderStatus::cases() as $status) {
            $this->assertNotEmpty($status->label());
            $this->assertNotEmpty($status->getColor());
        }
    }

    public function test_chaque_moyen_de_paiement_a_un_libelle(): void
    {
        foreach (PaymentMethod::cases() as $method) {
            $this->assertNotEmpty($method->label());
        }
    }

    public function test_chaque_statut_de_paiement_a_un_libelle(): void
    {
        foreach (PaymentStatus::cases() as $status) {
            $this->assertNotEmpty($status->label());
        }
    }

    public function test_chaque_statut_produit_a_un_libelle(): void
    {
        foreach (Product_status::cases() as $status) {
            $this->assertNotEmpty($status->label());
        }
    }

    public function test_les_valeurs_de_statut_de_paiement_sont_exposees(): void
    {
        $this->assertSame(
            ['pending', 'completed', 'failed', 'refunded'],
            PaymentStatus::getValues()
        );
    }
}
