<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('lingua:about', function () {
    $this->info('LINGUA English Club is ready.');
})->purpose('Show LINGUA application status');
