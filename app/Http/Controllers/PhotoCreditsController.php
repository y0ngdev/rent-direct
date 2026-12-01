<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;

class PhotoCreditsController extends Controller
{
    /**
     * List the authors and licences of the photographs the site borrows.
     */
    public function __invoke(): View
    {
        return view('credits', [
            'photoCredits' => collect(File::json(base_path('assets/credits.json')))->where('shownOn', 'home'),
        ]);
    }
}
