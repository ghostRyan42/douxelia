<?php

namespace Tests\Unit;

use App\Models\Cart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAndCartModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_nom_complet_concatene_prenom_et_nom(): void
    {
        $user = User::factory()->create(['name' => 'Awa', 'last_name' => 'Koné']);

        $this->assertSame('Awa Koné', $user->fullname);
    }

    public function test_le_nom_complet_se_limite_au_nom_si_le_second_manque(): void
    {
        $user = User::factory()->create(['name' => 'Awa', 'last_name' => null]);

        $this->assertSame('Awa', $user->fullname);
    }

    public function test_is_admin_reflete_le_role(): void
    {
        $this->assertTrue(User::factory()->admin()->create()->isAdmin());
        $this->assertFalse((bool) User::factory()->create(['is_admin' => false])->isAdmin());
    }

    public function test_le_panier_d_un_utilisateur_peut_etre_vide(): void
    {
        $user = User::factory()->create();
        Cart::factory()->count(3)->create(['user_id' => $user->id]);
        Cart::factory()->create();

        Cart::clearCartForUser($user->id);

        $this->assertSame(0, Cart::where('user_id', $user->id)->count());
        $this->assertSame(1, Cart::count());
    }
}
