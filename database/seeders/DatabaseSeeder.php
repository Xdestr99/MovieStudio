<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Crea l'utente del pannello e le impostazioni di base.
     * Email e password arrivano da ADMIN_EMAIL e ADMIN_PASSWORD nel file .env.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@moviestudio.test')],
            ['name' => 'Gestore cinema', 'password' => env('ADMIN_PASSWORD', 'cambiami')],
        );

        Setting::current();
    }
}
