<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\CompanyController;
use App\Http\Controllers\Company\Auth\CompanyRegisterController;
use App\Http\Controllers\Frontend\OurServicesController;


if (isModuleActive('LmsSaas') || isModuleActive('LmsSaasMD')) {
    Route::group(['middleware' => ['subdomain']], function ($routes) {
        require('tenant.php');
    });
} else {
    require('tenant.php');
}


Route::get('companies', [CompanyController::class, 'index']);
Route::get('our-services', [OurServicesController::class, 'index'])->name('our-services');
Route::get('our-services/why-choose-sarvakshetra', [OurServicesController::class, 'whyChoose'])->name('our-services.why-choose');