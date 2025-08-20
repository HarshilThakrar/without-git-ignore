<?php

use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'admin/services', 'middleware' => ['auth', 'admin']], function () {
    Route::get('/list', 'ServicesController@index')
        ->name('service.service_list')
        ->middleware('RoutePermissionCheck:service.service_list');
});