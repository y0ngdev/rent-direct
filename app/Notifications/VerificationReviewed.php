<?php

namespace App\Notifications;

use App\Enums\VerificationStatus;
use App\Models\Verification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VerificationReviewed extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Verification $verification)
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
            ->subject($this->title())
            ->line($this->body())
            ->action(__('View your verification'), route('verification.edit'));
    }

    /**
     * @return array{title: string, body: string, url: string}
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title(),
            'body' => $this->body(),
            'url' => route('verification.edit', absolute: false),
        ];
    }

    private function title(): string
    {
        return $this->verification->status === VerificationStatus::Approved
            ? __('You are verified')
            : __('Your documents were not approved');
    }

    private function body(): string
    {
        return $this->verification->status === VerificationStatus::Approved
            ? __('Your RentDirect account is now verified.')
            : __('Reason: :reason', ['reason' => (string) $this->verification->rejection_reason]);
    }
}
