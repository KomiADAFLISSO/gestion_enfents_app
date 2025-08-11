<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class AppelSignalEvent implements ShouldBroadcast
{
    use SerializesModels;

    public $fromUserId;
    public $toUserId;
    public $signalData;

    public function __construct($fromUserId, $toUserId, $signalData)
    {
        $this->fromUserId = $fromUserId;
        $this->toUserId = $toUserId;
        $this->signalData = $signalData;
    }

    public function broadcastOn(): Channel
    {
        return new PrivateChannel('appel.' . $this->toUserId);
    }

    public function broadcastAs()
    {
        return 'AppelSignalEvent';
    }
}
