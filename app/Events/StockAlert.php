<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;

class StockAlert implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $book;
    public $admin;

    public function __construct($book, $admin)
    {
        $this->book = $book;
        $this->admin = $admin;
    }

    public function broadcastOn()
    {
        // Public channel for all sellers
        return new Channel('seller-stock-alerts');
    }

    public function broadcastAs()
    {
        return 'stock-restocked';
    }

    public function broadcastWith()
    {
        return [
            'title' => $this->book->title,
            'author' => $this->book->author->name ?? 'Unknown Author',
            'admin' => $this->admin->name ?? 'Admin',
            'price' => $this->book->price ?? 0,
        ];
    }
}
