<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schema;
use App\Models\SiteSetting;

class HomeController extends Controller
{
    public function index()
    {
        $featuredSchemas = Schema::where('featured', true)
            ->where('status', 'active')
            ->limit(3)
            ->get();

        $siteSettings = SiteSetting::pluck('value', 'key')->toArray();

        return view('frontend.home', compact('featuredSchemas', 'siteSettings'));
    }
}
