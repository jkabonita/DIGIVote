<?php

namespace Database\Seeders;

use App\Models\College;
use App\Models\User;
use Illuminate\Database\Seeder;

class DefaultDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultCollege = College::query()->firstOrCreate(
            ['name' => 'Administration'],
            ['name' => 'Administration'],
        );

        User::query()->firstOrCreate(
            ['is_default_admin' => true],
            [
                'username' => 'admin',
                'email' => 'admin@uvote.com',
                'student_id' => 'ADMIN001',
                'role' => 'admin',
                'college_id' => $defaultCollege->id,
                'password' => 'admin123',
                'is_default_admin' => true,
            ],
        );
    }
}
