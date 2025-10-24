<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Chat | Chat App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-color: #6c5ce7; /* Soft Purple */
      --secondary-color: #b39ddb; /* Light Purple */
      --sender-bubble: #DCF8C6; /* Sender message bubble */
      --receiver-bubble: #FFFFFF; /* Receiver message bubble */
      --header-bg: #4a148c; /* Dark purple header */
      --input-bg: #f5f5f5; /* Light input background */
      --time-color: #888888;
    }

    body {
      background: #f3f4f6; /* Clean light gray background */
      font-family: 'Segoe UI', Helvetica, sans-serif;
      color: #333;
    }

    .chat-container {
      display: flex;
      flex-direction: column;
      max-width: 900px;
      width: 100%;
      height: 90vh;
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      position: relative;
    }

    .header {
      display: flex;
      align-items: center;
      background-color: var(--header-bg);
      padding: 12px 16px;
      color: white;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .header img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      margin-right: 12px;
      border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .header-info {
      flex: 1;
    }

    .header h4 {
      font-weight: 500;
      margin: 0;
      font-size: 16px;
    }

    .header p {
      margin: 0;
      font-size: 12px;
      opacity: 0.8;
    }

    .messages-container {
      flex-grow: 1;
      overflow-y: auto;
      padding: 10px 16px;
      background-color: #fafafa;
      display: flex;
      flex-direction: column;
    }

    .message {
      display: flex;
      margin-bottom: 8px;
      max-width: 80%;
      position: relative;
    }

    .sender {
      align-self: flex-end;
    }

    .receiver {
      align-self: flex-start;
    }

    .message-bubble {
      padding: 8px 12px;
      border-radius: 7.5px;
      font-size: 14px;
      line-height: 1.4;
      position: relative;
      word-wrap: break-word;
      box-shadow: 0 1px 0.5px rgba(0, 0, 0, 0.1);
    }

    .sender .message-bubble {
      background-color: var(--sender-bubble);
      border-top-right-radius: 0;
      margin-left: 24px;
    }

    .receiver .message-bubble {
      background-color: var(--receiver-bubble);
      border-top-left-radius: 0;
      margin-right: 24px;
    }

    .message-time {
      font-size: 11px;
      color: var(--time-color);
      margin-top: 4px;
      text-align: right;
      display: flex;
      align-items: center;
      justify-content: flex-end;
    }

    .sender .message-time {
      justify-content: flex-end;
    }

    .receiver .message-time {
      justify-content: flex-start;
    }

    .input-container {
      display: flex;
      align-items: center;
      padding: 8px 12px;
      background-color: var(--input-bg);
      position: sticky;
      bottom: 0;
    }

    .input-container input {
      border-radius: 20px;
      border: none;
      padding: 10px 16px;
      flex-grow: 1;
      font-size: 14px;
      outline: none;
      box-shadow: none;
    }

    .input-container button {
      background-color: var(--primary-color);
      color: white;
      border: none;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-left: 8px;
      cursor: pointer;
      transition: all 0.2s;
    }

    .input-container button:hover {
      background-color: #9c4dff;
      transform: scale(1.05);
    }

    .input-container button i {
      font-size: 18px;
    }

    /* Image upload input */
    .input-container input[type="file"] {
      display: none;
    }

    .input-container label {
      background-color: #4c8bf5;
      color: white;
      padding: 12px;
      border-radius: 50%;
      cursor: pointer;
      transition: 0.3s;
    }

    .input-container label:hover {
      background-color: #1d4ed8;
    }

    /* Date separator */
    .date-separator {
      text-align: center;
      margin: 16px 0;
      position: relative;
    }

    .date-separator span {
      background-color: rgba(225, 245, 254, 0.7);
      padding: 4px 12px;
      border-radius: 14px;
      font-size: 12px;
      color: #555;
      display: inline-block;
    }

    /* Empty state */
    .empty-state {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      flex-grow: 1;
      text-align: center;
      padding: 40px 20px;
    }

    .empty-state img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      margin-bottom: 20px;
      border: 3px solid rgba(0, 0, 0, 0.1);
    }

    .empty-state h4 {
      margin-bottom: 8px;
      color: var(--primary-color);
    }

    .empty-state p {
      color: #666;
      font-size: 14px;
    }
  </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="chat-container">
    <div class="header">
      <img src="<?= base_url('uploads/users/' . $receiver['photo']) ?>" alt="Profile">
      <div class="header-info">
        <h4><?= esc($receiver['first_name'] . ' ' . $receiver['last_name']) ?></h4>
        <p id="typing-indicator" style="display: none;">typing...</p>
      </div>
    </div>

    <!-- Message List -->
    <div id="messages" class="messages-container">
      <?php if (empty($messages)): ?>
        <!-- Empty state for new chat -->
        <div class="empty-state">
          <img src="<?= base_url('uploads/users/' . $receiver['photo']) ?>" alt="Profile">
          <h4><?= esc($receiver['first_name'] . ' ' . $receiver['last_name']) ?></h4>
          <p>Send your first message to start chatting</p>
        </div>
      <?php else: ?>
        <!-- Date separator example -->
        <div class="date-separator">
          <span>Today</span>
        </div>
        
        <?php foreach ($messages as $index => $message): ?>
          <div class="message <?= $message['sender_id'] == session()->get('user_id') ? 'sender' : 'receiver' ?> <?= $index === 0 ? 'first-message' : '' ?>">
            <div class="message-bubble">
              <?= esc($message['text']) ?>
              <div class="message-time">
                <?= date('h:i A', strtotime($message['created_at'])) ?>
                <?php if ($message['sender_id'] == session()->get('user_id')): ?>
                  <i class="fas fa-check-double ms-1" style="font-size: 12px; color: #4FC3F7;"></i>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- Input field, image upload button, and send button -->
    <div class="input-container">
      <label for="file-input"><i class="fas fa-image"></i></label>
      <input type="file" id="file-input" accept="image/*">
      <input type="text" id="message-input" placeholder="Type a message" />
      <button id="send-message"><i class="fas fa-paper-plane"></i></button>
    </div>
  </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js"></script>
<script>
  // Handle message sending
  document.getElementById('send-message').addEventListener('click', sendMessage);
  document.getElementById('message-input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
      sendMessage();
    }
  });

  function sendMessage() {
    const message = document.getElementById('message-input').value;
    if (message.trim()) {
      // Send message via AJAX
      const formData = new FormData();
      formData.append('message', message);
      formData.append('receiver_id', <?= $receiver_id ?>);
      formData.append('csrf_token', '<?= csrf_hash() ?>');

      fetch('<?= site_url('chat/send') ?>', {
        method: 'POST',
        body: formData
      }).then(response => response.json())
        .then(data => {
          if (data.status === 'success') {
            document.getElementById('message-input').value = '';
            loadMessages();
          }
        });
    }
  }

  // Load messages via AJAX
  function loadMessages() {
    fetch('<?= site_url('chat/loadMessages') ?>?receiver_id=<?= $receiver_id ?>')
      .then(response => response.json())
      .then(data => {
        const messagesContainer = document.getElementById('messages');
        
        if (data.messages.length === 0) {
          // Show empty state if no messages
          messagesContainer.innerHTML = ` 
            <div class="empty-state">
              <img src="<?= base_url('uploads/users/' . $receiver['photo']) ?>" alt="Profile">
              <h4><?= esc($receiver['first_name'] . ' ' . $receiver['last_name']) ?></h4>
              <p>Send your first message to start chatting</p>
            </div>
          `;
          return;
        }
        
        // Build messages HTML
        let messagesHTML = '';
        let currentDate = '';
        
        data.messages.forEach((message, index) => {
          const messageDate = new Date(message.created_at).toLocaleDateString();
          
          // Add date separator if date changed
          if (messageDate !== currentDate) {
            currentDate = messageDate;
            const today = new Date().toLocaleDateString();
            const yesterday = new Date();
            yesterday.setDate(yesterday.getDate() - 1);
            
            let dateText = messageDate;
            if (messageDate === today) dateText = 'Today';
            else if (messageDate === yesterday.toLocaleDateString()) dateText = 'Yesterday';
            
            messagesHTML += `
              <div class="date-separator">
                <span>${dateText}</span>
              </div>
            `;
          }
          
          const isSender = message.sender_id == <?= session()->get('user_id') ?>;
          messagesHTML += `
            <div class="message ${isSender ? 'sender' : 'receiver'} ${index === 0 ? 'first-message' : ''}">
              <div class="message-bubble">
                ${message.text}
                <div class="message-time">
                  ${new Date(message.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}
                  ${isSender ? '<i class="fas fa-check-double ms-1" style="font-size: 12px; color: #4FC3F7;"></i>' : ''}
                </div>
              </div>
            </div>
          `;
        });
        
        messagesContainer.innerHTML = messagesHTML;
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
      });
  }

  // Initial message load
  loadMessages();

  // Auto-refresh the messages every 3 seconds
  setInterval(loadMessages, 3000);
  
  // Simulate typing indicator (you would implement this with websockets in a real app)
  document.getElementById('message-input').addEventListener('input', function() {
    const typingIndicator = document.getElementById('typing-indicator');
    if (this.value.length > 0) {
      typingIndicator.style.display = 'block';
      
      // Clear typing indicator after 2 seconds of no typing
      clearTimeout(window.typingTimeout);
      window.typingTimeout = setTimeout(() => {
        typingIndicator.style.display = 'none';
      }, 2000);
    } else {
      typingIndicator.style.display = 'none';
    }
  });
</script>

</body>
</html>
