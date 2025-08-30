<?php

namespace App\Console\Commands;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\EmailController;
use Illuminate\Console\Command;

class RunDailyTask extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:run-daily-task';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Daily at 2am  this will send email regarding event';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Your logic here
        Log::info('Daily task executed at ' . now());
        $emailController = app(EmailController::class);
        $emailController->sendEventEmail('debarchandash10@gmail.com', 'Event Reminder', 'Your event will start tommorrow');
        $emailController->sendEventEmail('sawanachary80184@gmail.com', 'Event Reminder', 'Your event will start tommorrow');
        
        // Example: Call a method from a service
        // app(\App\Services\YourService::class)->yourMethod();
    }
}