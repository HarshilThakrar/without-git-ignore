<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FrontendManage\Entities\FrontPage;
use App\Models\Category; 

class OurLearnersController extends Controller
{
       public function index(Request $request)
    {
        try {
            $categories = Category::all();            
            return view('frontend.infixlmstheme.pages.Our-Learners', compact('categories'));
        } catch (\Exception $e) {
            GettingError($e->getMessage(), url()->current(), request()->ip(), request()->userAgent());
        }
    }
}