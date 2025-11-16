<?php

namespace App\Listeners;

use App\Events\UserLoggedin;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Notifications\LoggedinNotification;

#[AsEventListener]
class SendLoginWelcomeNotification implements ShouldQueue
{
    // use InteractsWithQueue;
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UserLoggedin $event): void
    {
        $event->user->notify(new LoggedinNotification());
    }
}
