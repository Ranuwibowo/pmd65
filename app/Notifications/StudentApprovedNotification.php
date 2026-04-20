<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;

class StudentApprovedNotification extends Notification
{
    use Queueable;

    public function __construct(private User $user, private string $nim)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pendaftaran Mahasiswa Baru Disetujui')
            ->line('Selamat! Pendaftaran Anda telah disetujui oleh admin.')
            ->line('NIM Anda: ' . $this->nim)
            ->action('Login Mahasiswa Baru', url('/maba/login'))
            ->line('Gunakan NIM, email, dan password Anda untuk login.');
    }
}
