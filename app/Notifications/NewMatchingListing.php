<?php

namespace App\Notifications;

use App\Models\Listing;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewMatchingListing extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Listing $listing)
    {
        $this->afterCommit();
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Show the in-app alert immediately; only email waits for the queue.
     *
     * @return array<string, string>
     */
    public function viaConnections(): array
    {
        return ['database' => 'sync'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('A new room matches your alert'))
            ->line($this->summary())
            ->action(__('View the home'), route('listings.show', $this->listing))
            ->line(__('You can change your alerts at any time.'));
    }

    /**
     * @return array{title: string, body: string, url: string}
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => __('A new room matches your alert'),
            'body' => $this->summary(),
            'url' => route('listings.show', $this->listing, absolute: false),
        ];
    }

    private function summary(): string
    {
        return __(':home, :area, :rent a year', [
            'home' => $this->listing->title,
            'area' => $this->listing->area->label(),
            'rent' => $this->listing->formattedRent(),
        ]);
    }
}
