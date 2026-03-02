<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $locale = session('locale', config('app.locale', 'id'));
    return redirect('/' . $locale);
});
