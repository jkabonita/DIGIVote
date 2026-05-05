<?php

namespace Database\Seeders;

use App\Models\College;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminCollegeName = env('ADMIN_COLLEGE_NAME', 'Administration');
        $adminUsername = env('ADMIN_USERNAME', 'admin');
        $adminEmail = env('ADMIN_EMAIL', 'admin@digivo.com');
        $adminStudentId = env('ADMIN_STUDENT_ID', 'ADMIN001');
        $adminPassword = env('ADMIN_PASSWORD', 'admin123');

        $college = College::query()->firstOrCreate(['name' => $adminCollegeName]);

        User::query()->updateOrCreate(
            ['is_default_admin' => true],
            [
                'name' => 'System Admin',
                'username' => $adminUsername,
                'email' => $adminEmail,
                'student_id' => $adminStudentId,
                'role' => 'admin',
                'college_id' => $college->id,
                'is_default_admin' => true,
                'password' => Hash::make($adminPassword),
            ],
        );
    }
}
