<?php
session_start();

require __DIR__.'/db.php';
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Set user as online
$user_id = $_SESSION['user_id'];
$username = $_SESSION['name'];
$update_online = "INSERT INTO online_users (user_id, username) VALUES (?, ?) 
                  ON DUPLICATE KEY UPDATE last_activity = CURRENT_TIMESTAMP";
$stmt = $conn->prepare($update_online);
$stmt->bind_param("is", $user_id, $username);
$stmt->execute();
$stmt->close();

// Handle message submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message'])) {
    $message = trim($_POST['message']);
    
    if (!empty($message)) {
        $insert_msg = "INSERT INTO messages (user_id, username, message) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insert_msg);
        $stmt->bind_param("iss", $user_id, $username, $message);
        $stmt->execute();
        $stmt->close();
    }
}

// Remove inactive users (more than 5 minutes)
$remove_inactive = "DELETE FROM online_users WHERE last_activity < (NOW() - INTERVAL 5 MINUTE)";
$conn->query($remove_inactive);

// Get online users
$online_users = [];
$get_online = "SELECT username FROM online_users ORDER BY username";
$result = $conn->query($get_online);
if ($result->num_rows > 0) {
    if ($row = $result->fetch_assoc()) {
        $online_users[] = $row['username'];
    }
}

// Get last 50 messages
$messages = [];
$get_messages = "SELECT m.id, m.user_id, m.username, m.message, m.created_at 
                 FROM messages m 
                 ORDER BY m.created_at DESC 
                 LIMIT 50";
$result = $conn->query($get_messages);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
}
$messages = array_reverse($messages); // Show oldest first
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Forum - Disaster Network</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2a4365;
            --primary-dark: #1e365b;
            --secondary: #e53e3e;
            --accent: #f6ad55;
            --light: #f7fafc;
            --dark: #1a202c;
            --gray: #718096;
            --gray-light: #e2e8f0;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --radius: 0.25rem;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f0f2f5;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 20px;
            height: calc(100vh - 80px);
        }

        /* Navbar */
        .navbar {
            background-color: white;
            box-shadow: var(--shadow);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand i {
            color: var(--secondary);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Sidebar */
        .sidebar {
            background-color: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            border-bottom: 1px solid var(--gray-light);
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .sidebar-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary);
        }

        .online-users {
            flex-grow: 1;
            overflow-y: auto;
        }

        .user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .user-avatar.small {
            width: 30px;
            height: 30px;
            font-size: 0.8rem;
        }

        .user-status {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: #48bb78;
        }

        /* Chat area */
        .chat-container {
            display: flex;
            flex-direction: column;
            background-color: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .chat-header {
            padding: 15px 20px;
            background-color: var(--primary);
            color: white;
            font-weight: 600;
        }

        .messages {
            flex-grow: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .message {
            max-width: 70%;
            padding: 12px 15px;
            border-radius: 18px;
            position: relative;
            word-wrap: break-word;
        }

        .message.sent {
            align-self: flex-end;
            background-color: var(--primary);
            color: white;
            border-top-right-radius: 5px;
        }

        .message.received {
            align-self: flex-start;
            background-color: var(--gray-light);
            border-top-left-radius: 5px;
        }

        .message-info {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            margin-top: 5px;
            opacity: 0.8;
        }

        .message.sent .message-info {
            color: rgba(255, 255, 255, 0.8);
        }

        .message.received .message-info {
            color: var(--gray);
        }

        .message-form {
            display: flex;
            padding: 15px;
            border-top: 1px solid var(--gray-light);
            background-color: #f9f9f9;
        }

        .message-input {
            flex-grow: 1;
            padding: 12px 15px;
            border: 1px solid var(--gray-light);
            border-radius: 25px;
            outline: none;
            transition: var(--transition);
        }

        .message-input:focus {
            border-color: var(--primary);
        }

        .send-btn {
            margin-left: 10px;
            padding: 0 20px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: var(--transition);
        }

        .send-btn:hover {
            background-color: var(--primary-dark);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
                height: auto;
            }
            
            .sidebar {
                display: none;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="brand">
            <i class="fas fa-people-carry"></i>
            Disaster Network
        </a>
        <div class="user-info">
            <span><?php echo htmlspecialchars($_SESSION['name']); ?></span>
            <div class="user-avatar">
                <?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3 class="sidebar-title">Online Members</h3>
            </div>
            <div class="online-users" id="onlineUsers">
                <?php foreach ($online_users as $user): ?>
                    <div class="user">
                        <div class="user-avatar small">
                            <?php echo strtoupper(substr($user, 0, 1)); ?>
                        </div>
                        <span><?php echo htmlspecialchars($user); ?></span>
                        <div class="user-status"></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </aside>

        <main class="chat-container">
            <div class="chat-header">
                Community Forum
            </div>
            <div class="messages" id="messages">
                <?php foreach ($messages as $msg): ?>
                    <div class="message <?php echo $msg['user_id'] == $_SESSION['user_id'] ? 'sent' : 'received'; ?>">
                        <?php if ($msg['user_id'] != $_SESSION['user_id']): ?>
                            <div class="message-sender"><?php echo htmlspecialchars($msg['username']); ?></div>
                        <?php endif; ?>
                        <div class="message-text"><?php echo htmlspecialchars($msg['message']); ?></div>
                        <div class="message-info">
                            <span><?php echo date('h:i A', strtotime($msg['created_at'])); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <form class="message-form" id="messageForm">
                <input type="text" class="message-input" id="messageInput" placeholder="Type your message..." autocomplete="off" required>
                <button type="submit" class="send-btn">Send</button>
            </form>
        </main>
    </div>

    <script>
    // Auto-scroll to bottom of messages
    function scrollToBottom() {
        const messages = document.getElementById('messages');
        messages.scrollTop = messages.scrollHeight;
    }

    // Send message via AJAX
    document.getElementById('messageForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const messageInput = document.getElementById('messageInput');
        const message = messageInput.value.trim();
        
        if (message) {
            fetch('chat.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'message=' + encodeURIComponent(message)
            })
            .then(response => {
                if (response.ok) {
                    messageInput.value = '';
                    loadMessages();
                }
            });
        }
    });

    // Load messages via AJAX
    function loadMessages() {
        fetch('get_messages.php')
            .then(response => response.json())
            .then(data => {
                const messagesContainer = document.getElementById('messages');
                const shouldScroll = messagesContainer.scrollTop + messagesContainer.clientHeight >= 
                                    messagesContainer.scrollHeight - 50;
                
                messagesContainer.innerHTML = '';
                
                data.forEach(msg => {
                    const isSent = msg.user_id == <?php echo $_SESSION['user_id']; ?>;
                    const messageElement = document.createElement('div');
                    messageElement.className = `message ${isSent ? 'sent' : 'received'}`;
                    
                    if (!isSent) {
                        messageElement.innerHTML += `<div class="message-sender">${msg.username}</div>`;
                    }
                    
                    messageElement.innerHTML += `
                        <div class="message-text">${msg.message}</div>
                        <div class="message-info">
                            <span>${new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</span>
                        </div>
                    `;
                    
                    messagesContainer.appendChild(messageElement);
                });
                
                if (shouldScroll) {
                    scrollToBottom();
                }
            });
    }

    // Load online users via AJAX
    function loadOnlineUsers() {
        fetch('get_online_users.php')
            .then(response => response.json())
            .then(data => {
                const onlineUsersContainer = document.getElementById('onlineUsers');
                onlineUsersContainer.innerHTML = '';
                
                data.forEach(user => {
                    const userElement = document.createElement('div');
                    userElement.className = 'user';
                    userElement.innerHTML = `
                        <div class="user-avatar small">${user.username.charAt(0).toUpperCase()}</div>
                        <span>${user.username}</span>
                        <div class="user-status"></div>
                    `;
                    onlineUsersContainer.appendChild(userElement);
                });
            });
    }

    // Update user activity
    function updateActivity() {
        fetch('update_activity.php', { method: 'POST' });
    }

    // Initial load
    scrollToBottom();
    
    // Set up periodic updates
    setInterval(loadMessages, 2000);
    setInterval(loadOnlineUsers, 2000);  // Changed from 5000 to 2000 for more frequent updates
    setInterval(updateActivity, 10000);

    // Update activity on user interaction
    document.addEventListener('mousemove', updateActivity);
    document.addEventListener('keypress', updateActivity);

    // Auto-scroll when new message arrives
    let lastMessageCount = 0;
    setInterval(() => {
        fetch('get_messages.php')
            .then(response => response.json())
            .then(data => {
                if (data.length !== lastMessageCount) {
                    loadMessages();
                    lastMessageCount = data.length;
                }
            });
    }, 1000);
</script>
</body>
</html>