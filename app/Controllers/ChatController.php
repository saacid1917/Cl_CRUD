<?php

namespace App\Controllers;

use App\Models\MessageModel;
use CodeIgniter\Controller;

class ChatController extends BaseController
{
    public function chat($receiver_id)
    {
        // Get current user data
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find(session()->get('user_id'));

        // Get receiver data
        $receiver = $userModel->find($receiver_id);

        // Get all messages between users
        $messageModel = new MessageModel();
        $messages = $messageModel->getMessages(session()->get('user_id'), $receiver_id);

        return view('auth/chat', [
            'user' => $user,
            'receiver' => $receiver,
            'messages' => $messages,
            'receiver_id' => $receiver_id
        ]);
    }

    public function send()
    {
        $message = $this->request->getPost('message');
        $receiver_id = $this->request->getPost('receiver_id');

        // Save message to the database
        $messageModel = new MessageModel();
        $messageModel->save([
            'sender_id' => session()->get('user_id'),
            'receiver_id' => $receiver_id,
            'text' => $message,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return $this->response->setJSON(['status' => 'success']);
    }

    public function loadMessages()
    {
        $userId = session()->get('user_id');
        $receiverId = $this->request->getGet('receiver_id');

        $messageModel = new MessageModel();
        $messages = $messageModel->getMessages($userId, $receiverId);

        return $this->response->setJSON(['messages' => $messages]);
    }
}
