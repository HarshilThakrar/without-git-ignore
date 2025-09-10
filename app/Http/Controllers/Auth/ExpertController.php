<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExpertController extends Controller
{
    public function index(){
        return view('frontend.infixlmstheme.auth.expert_register');
    }
}
