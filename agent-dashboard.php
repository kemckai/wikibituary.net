<?php
// agent-dashboard.php
session_start();
require_once "config/database.php";
require_once "models/LiveChat.php";
require_once "models/User.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$database = new Database();
$db = $database->getConnection();
$chat = new LiveChat($db);
$user = new User($db);

// Get user data
$user->getById($_SESSION['user_id']);

// Check if user is a chat agent (simplified check - in production, you'd have proper role management)
$is_agent = ($user->account_type === 'funeral_home' || $user->username === 'admin');

if (!$is_agent) {
    header('Location: dashboard.php');
    exit;
}

// Get agent's sessions
$agent_sessions = $chat->getAgentSessions($_SESSION['user_id']);
$waiting_sessions = $chat->getWaitingSessions();
$chat_stats = $chat->getChatStats();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Dashboard - Wikibituary</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #7f8c8d;
            --accent: #3498db;
            --light: #ecf0f1;
            --success: #27ae60;
            --error: #e74c3c;
            --warning: #f39c12;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f9f9f9;
            color: #333;
            line-height: 1.6;
        }
        
        header {
            background-color: var(--primary);
            color: white;
            padding: 1rem 0;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
        }
        
        .logo i {
            margin-right: 10px;
            color: var(--accent);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-info span {
            font-weight: bold;
        }
        
        .logout-btn {
            background: var(--accent);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .logout-btn:hover {
            background: #2980b9;
        }
        
        .dashboard {
            padding: 2rem 0;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: var(--shadow);
            text-align: center;
        }
        
        .stat-card h3 {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--accent);
            margin-bottom: 0.5rem;
        }
        
        .sessions-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .sessions-panel {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }
        
        .sessions-panel h3 {
            color: var(--primary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .session-item {
            background: var(--light);
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            border-left: 4px solid var(--accent);
        }
        
        .session-item.waiting {
            border-left-color: var(--warning);
        }
        
        .session-item.active {
            border-left-color: var(--success);
        }
        
        .session-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .session-name {
            font-weight: bold;
            color: var(--primary);
        }
        
        .session-time {
            font-size: 0.9rem;
            color: var(--secondary);
        }
        
        .session-email {
            font-size: 0.9rem;
            color: var(--secondary);
            margin-bottom: 0.5rem;
        }
        
        .session-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn {
            background: var(--accent);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
            font-size: 0.9rem;
        }
        
        .btn:hover {
            background: #2980b9;
        }
        
        .btn-success {
            background: var(--success);
        }
        
        .btn-success:hover {
            background: #229954;
        }
        
        .btn-warning {
            background: var(--warning);
        }
        
        .btn-warning:hover {
            background: #e67e22;
        }
        
        .btn-danger {
            background: var(--error);
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .no-sessions {
            text-align: center;
            color: var(--secondary);
            padding: 2rem;
        }
        
        .chat-window {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 400px;
            height: 500px;
            background: white;
            border-radius: 8px;
            box-shadow: var(--shadow);
            display: none;
            flex-direction: column;
            z-index: 1000;
        }
        
        .chat-window.active {
            display: flex;
        }
        
        .chat-header {
            background: var(--primary);
            color: white;
            padding: 1rem;
            border-radius: 8px 8px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .chat-messages {
            flex: 1;
            padding: 1rem;
            overflow-y: auto;
            background: #f8f9fa;
        }
        
        .message {
            margin-bottom: 1rem;
            display: flex;
            flex-direction: column;
        }
        
        .message.user {
            align-items: flex-end;
        }
        
        .message.agent {
            align-items: flex-start;
        }
        
        .message-bubble {
            max-width: 80%;
            padding: 0.75rem 1rem;
            border-radius: 18px;
            word-wrap: break-word;
        }
        
        .message.user .message-bubble {
            background: var(--accent);
            color: white;
        }
        
        .message.agent .message-bubble {
            background: white;
            color: var(--primary);
            border: 1px solid #e0e0e0;
        }
        
        .message-time {
            font-size: 0.8rem;
            color: var(--secondary);
            margin-top: 0.25rem;
        }
        
        .chat-input {
            padding: 1rem;
            background: white;
            border-top: 1px solid #e0e0e0;
            display: flex;
            gap: 0.5rem;
            border-radius: 0 0 8px 8px;
        }
        
        .chat-input input {
            flex: 1;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 20px;
            outline: none;
        }
        
        .chat-input button {
            background: var(--accent);
            color: white;
            border: none;
            padding: 0.75rem 1rem;
            border-radius: 20px;
            cursor: pointer;
        }
        
        .close-chat {
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
        }
        
        @media (max-width: 768px) {
            .sessions-section {
                grid-template-columns: 1fr;
            }
            
            .chat-window {
                width: 100%;
                height: 100%;
                bottom: 0;
                right: 0;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-headset"></i>
                    <a href="index.html" style="color: white; text-decoration: none;">Wikibituary Agent</a>
                </div>
                <div class="user-info">
                    <span>Agent: <?php echo htmlspecialchars($user->first_name); ?></span>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <div class="dashboard">
        <div class="container">
            <h1 style="color: var(--primary); margin-bottom: 2rem;">
                <i class="fas fa-tachometer-alt"></i> Agent Dashboard
            </h1>

            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Sessions</h3>
                    <div class="stat-number"><?php echo $chat_stats['total_sessions']; ?></div>
                    <p>All time</p>
                </div>
                
                <div class="stat-card">
                    <h3>Active Sessions</h3>
                    <div class="stat-number"><?php echo $chat_stats['active_sessions']; ?></div>
                    <p>Currently active</p>
                </div>
                
                <div class="stat-card">
                    <h3>Waiting Sessions</h3>
                    <div class="stat-number"><?php echo $chat_stats['waiting_sessions']; ?></div>
                    <p>Need assignment</p>
                </div>
                
                <div class="stat-card">
                    <h3>My Sessions</h3>
                    <div class="stat-number"><?php echo count($agent_sessions); ?></div>
                    <p>Assigned to me</p>
                </div>
            </div>

            <!-- Sessions Panels -->
            <div class="sessions-section">
                <!-- My Active Sessions -->
                <div class="sessions-panel">
                    <h3>
                        <i class="fas fa-comments"></i>
                        My Active Sessions
                    </h3>
                    
                    <?php if (empty($agent_sessions)): ?>
                        <div class="no-sessions">
                            <i class="fas fa-comment-slash" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                            <p>No active sessions assigned to you.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($agent_sessions as $session): ?>
                            <div class="session-item active">
                                <div class="session-header">
                                    <div class="session-name"><?php echo htmlspecialchars($session['user_name']); ?></div>
                                    <div class="session-time"><?php echo date('H:i', strtotime($session['last_message_at'])); ?></div>
                                </div>
                                <div class="session-email"><?php echo htmlspecialchars($session['user_email'] ?? 'No email'); ?></div>
                                <div class="session-actions">
                                    <button class="btn btn-success" onclick="openChat(<?php echo $session['id']; ?>)">
                                        <i class="fas fa-comment"></i> Chat
                                    </button>
                                    <button class="btn btn-danger" onclick="closeSession(<?php echo $session['id']; ?>)">
                                        <i class="fas fa-times"></i> Close
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Waiting Sessions -->
                <div class="sessions-panel">
                    <h3>
                        <i class="fas fa-clock"></i>
                        Waiting Sessions
                    </h3>
                    
                    <?php if (empty($waiting_sessions)): ?>
                        <div class="no-sessions">
                            <i class="fas fa-check-circle" style="font-size: 2rem; margin-bottom: 1rem; color: var(--success);"></i>
                            <p>No sessions waiting for assignment.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($waiting_sessions as $session): ?>
                            <div class="session-item waiting">
                                <div class="session-header">
                                    <div class="session-name"><?php echo htmlspecialchars($session['user_name']); ?></div>
                                    <div class="session-time"><?php echo date('H:i', strtotime($session['created_at'])); ?></div>
                                </div>
                                <div class="session-email"><?php echo htmlspecialchars($session['user_email'] ?? 'No email'); ?></div>
                                <div class="session-actions">
                                    <button class="btn btn-warning" onclick="assignSession(<?php echo $session['id']; ?>)">
                                        <i class="fas fa-user-plus"></i> Assign to Me
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Chat Window -->
    <div id="chatWindow" class="chat-window">
        <div class="chat-header">
            <span id="chatUserName">Chat</span>
            <button class="close-chat" onclick="closeChat()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="chat-messages" id="chatMessages">
            <!-- Messages will be loaded here -->
        </div>
        <div class="chat-input">
            <input type="text" id="messageInput" placeholder="Type your message...">
            <button id="sendButton" onclick="sendMessage()">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <script>
        const API_BASE = '/api/chat';
        let currentSessionId = null;
        let messagePolling = null;

        // Assign session to current agent
        async function assignSession(sessionId) {
            try {
                const response = await fetch(`${API_BASE}?action=assign_session`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        session_id: sessionId
                    })
                });

                const result = await response.json();
                
                if (result.success) {
                    location.reload(); // Refresh to show updated sessions
                } else {
                    alert('Failed to assign session: ' + result.message);
                }
            } catch (error) {
                console.error('Assign session error:', error);
                alert('Failed to assign session');
            }
        }

        // Close session
        async function closeSession(sessionId) {
            if (!confirm('Are you sure you want to close this session?')) {
                return;
            }

            try {
                const response = await fetch(`${API_BASE}?action=close_session`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        session_id: sessionId
                    })
                });

                const result = await response.json();
                
                if (result.success) {
                    location.reload(); // Refresh to show updated sessions
                } else {
                    alert('Failed to close session: ' + result.message);
                }
            } catch (error) {
                console.error('Close session error:', error);
                alert('Failed to close session');
            }
        }

        // Open chat window
        async function openChat(sessionId) {
            currentSessionId = sessionId;
            
            // Get session details
            try {
                const response = await fetch(`${API_BASE}?action=get_session&session_id=${sessionId}`);
                const result = await response.json();
                
                if (result.success) {
                    document.getElementById('chatUserName').textContent = result.session.user_name;
                    document.getElementById('chatWindow').classList.add('active');
                    
                    loadMessages();
                    startMessagePolling();
                }
            } catch (error) {
                console.error('Open chat error:', error);
            }
        }

        // Close chat window
        function closeChat() {
            document.getElementById('chatWindow').classList.remove('active');
            stopMessagePolling();
            currentSessionId = null;
        }

        // Load messages
        async function loadMessages() {
            if (!currentSessionId) return;

            try {
                const response = await fetch(`${API_BASE}?action=get_messages&session_id=${currentSessionId}`);
                const result = await response.json();
                
                if (result.success) {
                    displayMessages(result.messages);
                }
            } catch (error) {
                console.error('Load messages error:', error);
            }
        }

        // Display messages
        function displayMessages(messages) {
            const chatMessages = document.getElementById('chatMessages');
            chatMessages.innerHTML = '';
            
            messages.forEach(message => {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${message.sender_type}`;
                
                const bubbleDiv = document.createElement('div');
                bubbleDiv.className = 'message-bubble';
                bubbleDiv.textContent = message.message_text;
                
                const timeDiv = document.createElement('div');
                timeDiv.className = 'message-time';
                timeDiv.textContent = new Date(message.created_at).toLocaleTimeString();
                
                messageDiv.appendChild(bubbleDiv);
                messageDiv.appendChild(timeDiv);
                chatMessages.appendChild(messageDiv);
            });
            
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        // Send message
        async function sendMessage() {
            const messageInput = document.getElementById('messageInput');
            const message = messageInput.value.trim();
            
            if (!message || !currentSessionId) return;

            messageInput.value = '';

            try {
                const response = await fetch(`${API_BASE}?action=send_message`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        session_id: currentSessionId,
                        message: message,
                        sender_type: 'agent'
                    })
                });

                const result = await response.json();
                
                if (result.success) {
                    loadMessages();
                } else {
                    alert('Failed to send message: ' + result.message);
                }
            } catch (error) {
                console.error('Send message error:', error);
                alert('Failed to send message');
            }
        }

        // Start message polling
        function startMessagePolling() {
            messagePolling = setInterval(loadMessages, 2000);
        }

        // Stop message polling
        function stopMessagePolling() {
            if (messagePolling) {
                clearInterval(messagePolling);
                messagePolling = null;
            }
        }

        // Event listeners
        document.getElementById('messageInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        // Cleanup on page unload
        window.addEventListener('beforeunload', function() {
            stopMessagePolling();
        });
    </script>
</body>
</html>
