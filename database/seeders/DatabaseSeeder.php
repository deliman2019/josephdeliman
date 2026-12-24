<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * The catalog, plus the shop admin from ADMIN_EMAIL / ADMIN_PASSWORD in .env (config/shop.php).
     */
    public function run(): void
    {
        $this->call(CatalogSeeder::class);

        if (filled(config('shop.admin_email')) && filled(config('shop.admin_password'))) {
            User::updateOrCreate(
                ['email' => config('shop.admin_email')],
                ['name' => 'JPeps Admin', 'password' => config('shop.admin_password'), 'is_admin' => true],
            );
        }
    }
}
