<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Exception;

class TestEmail extends Command
{
    protected $signature = 'email:test';
    protected $description = 'Test email configuration';

    public function handle()
    {
        $this->info('Testing email configuration...');

        try {
            $this->info('Current mail configuration:');
            $this->info('MAIL_MAILER: ' . config('mail.default'));
            $this->info('MAIL_HOST: ' . config('mail.mailers.smtp.host'));
            $this->info('MAIL_PORT: ' . config('mail.mailers.smtp.port'));
            $this->info('MAIL_USERNAME: ' . config('mail.mailers.smtp.username'));
            $this->info('MAIL_ENCRYPTION: ' . config('mail.mailers.smtp.encryption'));
            $this->info('MAIL_FROM_ADDRESS: ' . config('mail.from.address'));

            Mail::raw('Test email from Laravel application', function($message) {
                $message->to(config('mail.from.address'))
                        ->subject('Test Email');
            });

            $this->info('Email sent successfully!');
        } catch (Exception $e) {
            $this->error('Error sending email:');
            $this->error($e->getMessage());
        }
    }
} 