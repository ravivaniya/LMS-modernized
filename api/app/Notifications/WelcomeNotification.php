<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification
{
    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to ' . config('library.app_name'))
            ->greeting("Hello {$notifiable->name},")
            ->line('Your library account has been created.')
            ->line("Username: {$notifiable->email}")
            ->line('Please log in and change your password on first use.')
            ->action('Log In', env('APP_FRONTEND_URL', 'http://localhost:5173') . '/login');
    }
}
