<?php

namespace App\Jobs;

use App\Mail\DailyReportEmail;
use Illuminate\Support\Facades\Mail;

class DailyReportEmailJob extends Job
{

    protected $users, $data;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($users, $data)
    {
        $this->users = $users;
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Mail::to($this->users)->queue(new DailyReportEmail($this->data));
    }
}
