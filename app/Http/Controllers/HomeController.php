<?php

namespace App\Http\Controllers;

use App\Enums\ListingArea;
use App\Models\Listing;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Show the landing page with the newest vacancies.
     */
    public function __invoke(): View
    {
        $lowestRent = Listing::query()->visible()->min('annual_rent');

        return view('rent-direct', [
            'listings' => Listing::query()->visible()->with('photos')->latest()->latest('id')->limit(3)->get(),
            'lowestRent' => $lowestRent === null ? null : '₦'.number_format((int) $lowestRent),
            'areas' => ListingArea::cases(),
        ]);
    }
}
