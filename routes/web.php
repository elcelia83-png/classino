<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'app' => 'Cahier de Texte API',
        'version' => '1.0',
        'status' => 'running',
        'documentation' => '/api',
    ]);
});
