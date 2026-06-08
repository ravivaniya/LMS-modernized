<?php

namespace App\Notifications;

use App\Models\Loan;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookReturnReminder extends Notification
{
    public function __construct(private Loan $loan) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $dueDate = $this->loan->due_at->toFormattedDateString();
        $overdue = $this->loan->isOverdue();

        return (new MailMessage)
            ->subject($overdue ? 'Overdue Book Return Reminder' : 'Book Return Due Soon')
            ->greeting("Hello {$notifiable->name},")
            ->line("This is a reminder about the book: \"{$this->loan->book->title}\"")
            ->when($overdue,
                fn($m) => $m->line("This book was due on {$dueDate} and is now overdue."),
                fn($m) => $m->line("This book is due for return on {$dueDate}.")
            )
            ->line('Please return the book to avoid fines.')
            ->action('View My Loans', env('APP_FRONTEND_URL', 'http://localhost:5173') . '/loans');
    }
}
