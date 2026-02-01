<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$user = \App\Models\User::where('email', 'teguh@gmail.com')->first();
$user->assignRole('user');
echo 'Role assigned successfully to ' . $user->name . PHP_EOL;