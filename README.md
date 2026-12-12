# Senvor with Laravel

Export SENVOR_API_KEY in the server environment. Use a fresh test key (sv_test_…) from your project. Never commit a real key.

Copy app/Services/Senvor.php into your existing Laravel project. Use a local development environment.

Laravel's `Http` client is all you need. Add the key to `.env` and read it through `config/services.php`.

```php config/services.php
'senvor' => [
    'key' => env('SENVOR_API_KEY'),
],
```

Call Senvor::send from your controller using the example at the end of the service file.

Check Deliveries for the test message. No email should arrive in the recipient inbox. For HTTP samples, reuse an idempotency key only for identical retries.

Before production, authenticate callers, validate input, choose a verified sender, and derive the recipient from trusted account data.

https://www.usesenvor.com/docs/send-with-laravel/
