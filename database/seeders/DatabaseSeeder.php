<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Role::create(['name' => 'admin']);
        Role::create(['name' => 'operational']);

        $admin = User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@example.com',
            "password" => bcrypt("123")
        ]);
        $ops1 = User::factory()->create([
            'name' => 'ops1',
            'email' => 'ops1@example.com',
            "password" => bcrypt("123")
        ]);
        $ops2 = User::factory()->create([
            'name' => 'ops2',
            'email' => 'ops2@example.com',
            "password" => bcrypt("123")
        ]);

        $admin->assignRole("admin");
        $ops1->assignRole("operational");
        $ops2->assignRole("operational");
    }
}
