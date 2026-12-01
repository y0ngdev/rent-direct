<?php

namespace App\Http\Controllers;

use App\Models\Verification;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VerificationDocumentController extends Controller
{
    /**
     * Stream a private identity document to its owner or an administrator.
     */
    public function __invoke(Verification $verification, string $document): StreamedResponse
    {
        Gate::authorize('view', $verification);

        $path = $verification->getAttribute(Verification::DOCUMENTS[$document]);

        abort_unless($path !== null && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, headers: [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
