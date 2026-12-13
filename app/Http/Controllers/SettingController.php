<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SettingController extends Controller
{
    public function settings(): View
    {
        return view('pages.config');
    }
}
