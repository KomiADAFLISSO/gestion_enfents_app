<?php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WebRTCSignal implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $toUserId;
    public $fromUserId;
    public $signalData;

    public function __construct($toUserId, $fromUserId, $signalData)
    {
        $this->toUserId = $toUserId;
        $this->fromUserId = $fromUserId;
        $this->signalData = $signalData;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('appel.' . $this->toUserId);
    }

    public function broadcastWith()
    {
        return [
            'fromUserId' => $this->fromUserId,
            'signalData' => $this->signalData,
        ];
    }
}
