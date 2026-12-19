<?php

use Illuminate\Support\Facades\Route;

Route::middleware('throttle:60,1')->group(function () {
    foreach (['api_auth.php', 'api_katalog.php', 'api_transaksi.php', 'api_admin.php'] as $apiFile) {
        $path = __DIR__.'/'.$apiFile;
        if (file_exists($path)) {
            require $path;
        }
    }
});
