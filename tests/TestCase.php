<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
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
