<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class KshetraController extends Controller
{
    public function readSomePartOfBooks()
    {
        $categories = Category::all();
        return view('frontend.infixlmstheme.pages.kshetra', compact('categories'));
    }
}