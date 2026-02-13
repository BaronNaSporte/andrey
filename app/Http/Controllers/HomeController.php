<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $crops = Crop::query()
            ->where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        return view('pages.home', compact('crops'));
    }
}
