<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class OurServicesController extends Controller
{
    public function index()
    {
        $services = Service::all(); // sabhi services fetch
        return view('frontend.infixlmstheme.pages.our-services', compact('services'));
    }
}
