<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        try {
            return view('frontend.infixlmstheme.pages.companies'); // companies.blade.php
        } catch (\Exception $e) {
            GettingError(
                $e->getMessage(),
                url()->current(),
                request()->ip(),
                request()->userAgent()
            );
        }
    }

    public function howitwork(Request $request)
    {
        try {
            return view('frontend.infixlmstheme.pages.Companies.howitwork'); // HowItWork Blade file
        } catch (\Exception $e) {
            GettingError($e->getMessage(), url()->current(), request()->ip(), request()->userAgent());
        }
    }
}
