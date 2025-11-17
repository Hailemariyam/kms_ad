<?php

namespace App\Notifications;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserAccountCreated extends Notification
{
    use Queueable;

    protected User $user;
    protected string $password;
    protected Employee $employee;

    public function __construct(User $user, string $password, Employee $employee)
    {
        $this->user = $user;
        $this->password = $password;
        $this->employee = $employee;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('የተጠቃሚ መለያ ተፈጥሯል - User Account Created')
            ->view('emails.credential', [
                'email' => $this->user->email,
                'password' => $this->password,
                'employee' => $this->employee
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'user_id' => $this->user->id,
            'employee_code' => $this->employee->employee_code,
            'employee_name' => $this->employee->first_name . ' ' . $this->employee->last_name,
        ];
    }
}
