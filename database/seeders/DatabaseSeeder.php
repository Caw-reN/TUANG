<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $me = User::factory()->create([
            'first_name' => 'Hibrizi',
            'last_name' => 'Tsaqif',
            'email' => 'hibrizi@gmail.com',
            'password' => bcrypt('ijjuuiue')
        ]);

        Wallet::factory(3)->create([
            'user_id' => $me->id
        ]);

        Category::factory(5)->create([
            'user_id' => $me->id
        ]);

        Transaction::factory(20)->create([
            'user_id' => $me->id
        ]);

        User::factory(10)->create();

    }
}
