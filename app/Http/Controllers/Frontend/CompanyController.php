<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        return view('frontend.infixlmstheme.pages.companies');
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
