<?php

namespace App\Listeners;

use App\Events\FriendAdded;

class AddMutualFriend
{
    public function handle(FriendAdded $event): void
    {
        $event->friend->friends()->syncWithoutDetaching([$event->user->id]);
    }
}
