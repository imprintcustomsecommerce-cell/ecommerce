<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Frees up stock reserved by customers who got redirected to PayMongo and
// never completed (or abandoned) the payment.
Schedule::command('orders:release-abandoned-stock')->everyFifteenMinutes();
