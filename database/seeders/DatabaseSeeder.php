<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Admin Lab',
                'email'    => 'admin@lab.local',
                'password' => Hash::make('admin123'),
            ]
        );

        $this->call(PeralatanLabSeeder::class);
    }
}