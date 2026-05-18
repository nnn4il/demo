<?php

namespace Database\Seeders;

use App\Models\EnrollmentRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'login' => 'demo',
            'password' => 'Demo1234',
            'full_name' => 'Иванов Иван Иванович',
            'phone' => '+79001234567',
            'email' => 'demo@example.com',
        ]);

        EnrollmentRequest::create([
            'user_id' => $user->id,
            'course_name' => 'Веб-разработка',
            'desired_date' => now()->addMonth(),
            'payment_method' => 'card',
            'status' => 'completed',
        ]);
    }
}
