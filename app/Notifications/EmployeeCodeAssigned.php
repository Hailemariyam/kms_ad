<?php

namespace App\Notifications;

use App\Models\Employee;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmployeeCodeAssigned extends Notification
{
    use Queueable;

    protected Employee $employee;

    public function __construct(Employee $employee)
    {
        $this->employee = $employee;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('የሰራተኛ መለያ ቁጥር - Employee Code Assigned')
            ->view('emails.employee-code', [
                'employee' => $this->employee
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'employee_code' => $this->employee->employee_code,
            'employee_name' => $this->employee->first_name . ' ' . $this->employee->last_name,
            'position' => $this->employee->position,
        ];
    }
}
