<?php

namespace App\Http\Controllers;

use App\Enums\ListingArea;
use App\Enums\ListingType;
use App\Models\Listing;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Show the landing page with the newest vacancies.
     */
    public function __invoke(): View
    {
        return view('rent-direct', [
            'listings' => Listing::query()->visible()->withCardDetails()->latest()->latest('id')->limit(4)->get(),
            'areas' => ListingArea::cases(),
            'types' => ListingType::cases(),
        ]);
    }
}
