<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_administrateur_peut_se_deconnecter(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login.form'));

        $this->assertGuest();
    }

    public function test_le_back_office_est_inaccessible_apres_deconnexion(): void
    {
        $this->actingAs($this->admin())->post(route('admin.logout'));

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login.form'));
    }

    public function test_la_liste_des_notifications_admin_est_consultable(): void
    {
        $this->actingAs($this->admin())
            ->get(route('notifications.getall'))
            ->assertOk();
    }
}
