<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Company\Auth\CompanyRegisterController;


if (isModuleActive('LmsSaas') || isModuleActive('LmsSaasMD')) {
    Route::group(['middleware' => ['subdomain']], function ($routes) {
        require('tenant.php');
    });
} else {
    require('tenant.php');
}
