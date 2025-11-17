<?php

namespace App\Mail;

use App\Models\Appeal;
use App\Models\Employee;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewAppealNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $appeal;
    public $employee;

    public function __construct(Appeal $appeal, Employee $employee)
    {
        $this->appeal = $appeal;
        $this->employee = $employee;
    }

    public function build()
    {
        return $this->subject('አዲስ የሰራተኛ አቤቱታ - New Employee Appeal - ' . $this->appeal->tracking_code)
            ->view('emails.new-appeal-notification')
            ->with([
                'appeal' => $this->appeal,
                'employee' => $this->employee,
                'appName' => config('app.name', 'Knowledge Management System')
            ]);
    }
}
