<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$user = \App\Models\User::where('email', 'teguh@gmail.com')->first();
if ($user) {
    echo 'User found: ' . $user->name . ' (' . $user->email . ')' . PHP_EOL;
    echo 'Has role: ' . ($user->hasRole('user') ? 'user' : 'no user role') . PHP_EOL;
} else {
    echo 'User not found, creating test user...' . PHP_EOL;

    $user = \App\Models\User::create([
        'name' => 'Test User',
        'email' => 'teguh@gmail.com',
        'password' => bcrypt('password'),
        'email_verified_at' => now(),
    ]);

    $user->assignRole('user');
    echo 'Test user created!' . PHP_EOL;
}