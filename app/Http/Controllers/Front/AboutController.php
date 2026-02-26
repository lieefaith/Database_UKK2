<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;

class AboutController extends Controller
{
    public function profil()
    {
        return view('front.about.profil');
    }
}
