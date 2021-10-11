<?php

namespace App\Listeners;

use \Laravel\Passport\Events\AccessTokenCreated;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class RevokeExistingTokens
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\ExampleEvent  $event
     * @return void
     */
    public function handle(AccessTokenCreated $event)
    {
        // $user = User::find($event->userId);
        // $user->tokens()->limit(PHP_INT_MAX)->offset(1)->get()->map(function ($token) {
        //     $token->delete();
        // });
    }
}
