<?php

namespace App\Http\Controllers;

use App\Enums\VerificationStatus;
use App\Models\Conversation;
use App\Models\Deal;
use App\Models\Listing;
use App\Models\Message;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show where the user stands in the renting workflow.
     */
    public function __invoke(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('dashboard', [
            'user' => $user,
            'verification' => $user->verification,
            'steps' => match (true) {
                $user->isAdmin() => $this->administratorSteps(),
                $user->isLandlord() => $this->landlordSteps($user),
                default => $this->studentSteps($user),
            },
        ]);
    }

    /**
     * @return array<int, array{title: string, count: int, caption: string, action: string, url: string}>
     */
    private function studentSteps(User $user): array
    {
        return [
            $this->step(__('Find a home'), Listing::query()->visible()->count(), __('vacant homes from verified landlords'), __('Browse homes'), route('listings.index')),
            $this->step(__('Vacancy alerts'), $user->savedSearches()->count(), __('saved searches watching for new rooms'), __('Manage alerts'), route('alerts.index')),
            $this->messageStep($user),
            $this->dealStep($user),
        ];
    }

    /**
     * @return array<int, array{title: string, count: int, caption: string, action: string, url: string}>
     */
    private function landlordSteps(User $user): array
    {
        return [
            $this->step(__('Your listings'), $user->listings()->count(), __('homes you have listed'), __('Manage listings'), route('landlord.listings')),
            $this->step(__('Reviews'), $user->receivedReviews()->count(), __('ratings from students'), __('Browse homes'), route('listings.index')),
            $this->messageStep($user),
            $this->dealStep($user),
        ];
    }

    /**
     * @return array<int, array{title: string, count: int, caption: string, action: string, url: string}>
     */
    private function administratorSteps(): array
    {
        $pending = Verification::query()->where('status', VerificationStatus::Pending)->count();

        return [
            $this->step(__('Verification requests'), $pending, __('waiting for your review'), __('Review documents'), route('admin.verifications')),
            $this->step(__('Vacant homes'), Listing::query()->visible()->count(), __('visible to students'), __('Browse homes'), route('listings.index')),
        ];
    }

    /**
     * @return array{title: string, count: int, caption: string, action: string, url: string}
     */
    private function messageStep(User $user): array
    {
        return $this->step(__('Messages'), Message::query()->unreadBy($user)->count(), __('unread messages'), __('Open messages'), route('messages.index'));
    }

    /**
     * @return array{title: string, count: int, caption: string, action: string, url: string}
     */
    private function dealStep(User $user): array
    {
        $agreed = Deal::query()->agreed()
            ->whereIn('conversation_id', Conversation::query()->forUser($user)->select('id'))
            ->count();

        return $this->step(__('Deals'), $agreed, __('agreed deals'), __('View deals'), route('deals.index'));
    }

    /**
     * @return array{title: string, count: int, caption: string, action: string, url: string}
     */
    private function step(string $title, int $count, string $caption, string $action, string $url): array
    {
        return compact('title', 'count', 'caption', 'action', 'url');
    }
}
