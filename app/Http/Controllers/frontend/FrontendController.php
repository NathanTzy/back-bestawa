<?php

namespace App\Http\Controllers\Frontend; 

use App\Http\Controllers\Controller;
use App\Models\Testimoni;
use App\Models\Faq;
use App\Models\LinkEcom;

class FrontendController extends Controller
{
    public function index()
    {
        $testimonis = Testimoni::latest()->get();
        $faqs       = Faq::all();
        $linkEcoms  = LinkEcom::all();

        return view('frontend.main', compact('testimonis', 'faqs', 'linkEcoms'));
    }
}