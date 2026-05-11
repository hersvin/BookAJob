<?php

namespace App\Events;

use Illuminate\Support\Facades\Log;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class ChangePrice implements ShouldBroadcast
{
    public $bookingId;
    public $newPrice;

    public function __construct($bookingId, $newPrice)
    {
        $this->bookingId = $bookingId;
        $this->newPrice = $newPrice;
    }

    public function broadcastOn()
    {
        $channel = new Channel("book-a-job.{$this->bookingId}");
        return $channel;
    }
}
