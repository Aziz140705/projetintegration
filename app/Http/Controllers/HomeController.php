<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BienMobil;  

class HomeController extends Controller
{
    public function index()
    {
        $derniers_biens = BienMobil::limit(8)->get();

        return view('welcome_new', compact('derniers_biens'));
    }
    public function about()
    {
        return view('pages.about');
    }
}