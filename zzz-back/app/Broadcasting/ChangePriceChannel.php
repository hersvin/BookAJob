<?php

namespace App\Broadcasting;

use App\Models\User;

class ChangePriceChannel
{
    /**
     * Create a new channel instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Authenticate the user's access to the channel.
     *
     * @param  \App\Models\User  $user
     * @return array|bool
     */
    public function join(User $user): array|bool
    {
        // Example: Check if the user is authenticated
        if ($user->id) {
            return ['user_id' => $user->id, 'name' => $user->name];
        }

        return false;
    }
}
