<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class TestEmailCommand extends Command
{
    protected $signature = 'test:email {email}';
    protected $description = 'Test email configuration';

    public function handle()
    {
        $email = $this->argument('email');

        $this->info('Testing email configuration...');

        try {
            // Log current email configuration
            $this->info('Email Configuration:');
            $this->line('MAIL_MAILER: ' . config('mail.default'));
            $this->line('MAIL_HOST: ' . config('mail.mailers.smtp.host', 'Not set'));
            $this->line('MAIL_PORT: ' . config('mail.mailers.smtp.port', 'Not set'));
            $this->line('MAIL_FROM: ' . config('mail.from.address', 'Not set'));

            // Test basic email
            Mail::raw('This is a test email from Laravel KMS system.', function ($message) use ($email) {
                $message->to($email)
                    ->subject('Test Email - Laravel KMS');
            });

            $this->info("✅ Test email sent successfully to: {$email}");
        } catch (\Exception $e) {
            $this->error('❌ Email test failed:');
            $this->error($e->getMessage());
            Log::error('Email test failed:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
