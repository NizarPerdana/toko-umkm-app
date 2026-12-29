<?php

// Tujuan file: dasar semua test; basis data tokokita_test diisi seeder sekali lalu tiap test di-rollback.

namespace Tests;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication, RefreshDatabase;

    protected bool $seed = true;

    /** Ambil akun demo berdasarkan nama sebelum @tokokita.test. */
    protected function account(string $handle): User
    {
        return User::firstWhere('email', "{$handle}@tokokita.test");
    }

    /** Berganti akun berarti sesi baru, seperti di browser; tanpa ini AuthenticateSession mengeluarkan pengguna. */
    public function actingAs(Authenticatable $user, $guard = null)
    {
        $this->flushSession();

        return parent::actingAs($user, $guard);
    }
}
