<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table      = 'messages';
    protected $primaryKey = 'id';

    protected $allowedFields = ['sender_id', 'receiver_id', 'text', 'created_at'];

    // Fetch messages between two users
    public function getMessages($user1_id, $user2_id)
    {
        return $this->whereIn('sender_id', [$user1_id, $user2_id])
                    ->whereIn('receiver_id', [$user1_id, $user2_id])
                    ->orderBy('created_at', 'ASC')
                    ->findAll();
    }
}
