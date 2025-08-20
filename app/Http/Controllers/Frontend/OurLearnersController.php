<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FrontendManage\Entities\FrontPage;

class OurLearnersController extends Controller
{
       public function index(Request $request)
    {
        try {
            return view('frontend.infixlmstheme.pages.Our-Learners');
        } catch (\Exception $e) {
            GettingError($e->getMessage(), url()->current(), request()->ip(), request()->userAgent());
        }
    }
}