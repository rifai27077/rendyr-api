<?php

namespace App\Console;

use App\Console\Commands\SendWaH10Command;
use App\Console\Commands\SendWaH15Command;
use App\Console\Commands\SendWaH1Command;
use App\Console\Commands\SendWaH5Command;
use App\Console\Commands\SendWaNotificationCommand;
use Illuminate\Console\Scheduling\Schedule;
use Laravel\Lumen\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        SendWaNotificationCommand::class,
        SendWaH1Command::class,
        SendWaH5Command::class,
        SendWaH10Command::class,
        SendWaH15Command::class
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('passport:purge')->cron('* * * * *');
        $schedule->command('notify:wa-outlets')->dailyAt('08:00');
        // $schedule->command('notify:wa-h1')->dailyAt('16:00');
        // $schedule->command('notify:wa-h5')->dailyAt('16:05');
        // $schedule->command('notify:wa-h10')->dailyAt('16:10');
        // $schedule->command('notify:wa-h15')->dailyAt('16:15');
        $schedule->command('notify:wa-h1')->everyMinute();
        $schedule->command('notify:wa-h5')->everyMinute();
        $schedule->command('notify:wa-h10')->everyMinute();
        $schedule->command('notify:wa-h15')->everyMinute();
    }
}
