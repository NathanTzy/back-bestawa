<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Testimoni;
use App\Models\Faq;
use App\Models\LinkEcom;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil statistik total data untuk ditampilkan di card statistik
        $totalTestimoni = Testimoni::count();
        $totalFaq       = Faq::count();
        $totalLinkEcom  = LinkEcom::count();

        return view('backend.dashboard.index', compact(
            'totalTestimoni',
            'totalFaq',
            'totalLinkEcom'
        ));
    }
}
