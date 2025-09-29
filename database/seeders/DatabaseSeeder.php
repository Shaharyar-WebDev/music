<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\UnitSeeder;
use Database\Seeders\BrandSeeder;
use Spatie\Permission\Models\Role;
use Database\Seeders\CategorySeeder;
use Database\Seeders\SupplierSeeder;
use Database\Seeders\RawMaterialSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([
            //
        ]);

        $role = Role::create([
            'name' => 'super_admin'
        ]);

        $user = User::create([
            'name' => 'Shaharyar',
            'email' => 'ahmedshaharyar00@gmail.com',
            'password' => 'ahmedshaharyar00@gmail.com'
        ]);

        $user->assignRole($role);
    }
}
