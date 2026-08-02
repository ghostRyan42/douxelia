<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Les vues Blade restantes (back-office, écran de connexion admin)
        // appellent @vite : sans manifeste compilé, elles lèveraient. Les tests
        // portent sur le comportement serveur, pas sur les assets.
        $this->withoutVite();
    }

    /**
     * Un client authentifié (e-mail vérifié).
     */
    protected function client(array $attributes = []): User
    {
        return User::factory()->create($attributes);
    }

    /**
     * Un administrateur du back-office.
     */
    protected function admin(array $attributes = []): User
    {
        return User::factory()->admin()->create($attributes);
    }
}
