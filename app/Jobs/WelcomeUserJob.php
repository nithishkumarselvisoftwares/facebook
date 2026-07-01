<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;
class WelcomeUserJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    private $email;
    private $name;
    public function __construct($email,$name)
    {
        $this->email=$email;
        $this->name=$name;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        \Log::info($this->email);
        \Log::info($this->name);
        Mail::to($this->email)->send(new WelcomeMail($this->name));

    }
}
