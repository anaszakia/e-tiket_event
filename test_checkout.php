<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Simulate login
$user = \App\Models\User::where('email', 'teguh@gmail.com')->first();
\Auth::login($user);

echo 'Logged in as: ' . \Auth::user()->name . PHP_EOL;

// Test checkout show
$eventId = 1;
$ticketTypeId = 1;

try {
    $checkoutController = new \App\Http\Controllers\Frontend\CheckoutController();
    $response = $checkoutController->show($eventId, $ticketTypeId);
    echo 'Checkout show: SUCCESS' . PHP_EOL;
} catch (Exception $e) {
    echo 'Checkout show: ERROR - ' . $e->getMessage() . PHP_EOL;
}

// Test checkout store (simulate POST data)
$request = new \Illuminate\Http\Request();
$request->merge([
    'event_id' => $eventId,
    'ticket_type_id' => $ticketTypeId,
    'quantity' => 1,
    'customer_name' => 'Test Customer',
    'customer_email' => 'test@example.com',
    'customer_phone' => '08123456789',
    'payment_method' => 'bank_transfer',
]);

try {
    $checkoutController = new \App\Http\Controllers\Frontend\CheckoutController();
    $response = $checkoutController->store($request);
    echo 'Checkout store: SUCCESS' . PHP_EOL;
} catch (Exception $e) {
    echo 'Checkout store: ERROR - ' . $e->getMessage() . PHP_EOL;
}