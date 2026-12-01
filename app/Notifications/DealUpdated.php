<?php

namespace App\Notifications;

use App\Models\Deal;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DealUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Deal $deal, public string $headline)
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
            ->subject($this->headline)
            ->line($this->summary())
            ->action(__('View the conversation'), route('messages.show', $this->deal->conversation_id));
    }

    /**
     * @return array{title: string, body: string, url: string}
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->headline,
            'body' => $this->summary(),
            'url' => route('messages.show', $this->deal->conversation_id, absolute: false),
        ];
    }

    private function summary(): string
    {
        return __(':home at :rent a year', [
            'home' => $this->deal->conversation->listing->title,
            'rent' => $this->deal->formattedRent(),
        ]);
    }
}
