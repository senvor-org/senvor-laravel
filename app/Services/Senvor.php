<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class Senvor
{
    public static function send(array $email, ?string $idempotencyKey = null): array
    {
        return Http::withToken(config('services.senvor.key'))
            ->withHeaders(array_filter(['Idempotency-Key' => $idempotencyKey]))
            ->post('https://app.usesenvor.com/api/transactional', $email)
            ->throw()
            ->json();
    }
}

/* Call from your signup handler after saving the user
Senvor::send([
    'to' => $user->email,
    'from_name' => 'Acme',
    'from_address' => 'hi@acme.com',
    'subject' => 'Welcome to Acme',
    'text' => "Hi {$user->name}, thanks for signing up!",
], "welcome/{$user->id}");
*/
