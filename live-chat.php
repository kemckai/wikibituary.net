<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Chat - Wikibituary</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #7f8c8d;
            --accent: #3498db;
            --light: #ecf0f1;
            --success: #27ae60;
            --error: #e74c3c;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            min-height: 100vh;
            padding: 2rem;
        }
        
        .chat-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        
        .chat-header {
            background: var(--primary);
            color: white;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .chat-header h2 {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .status-indicator {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }
        
        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--success);
        }
        
        .status-dot.waiting {
            background: var(--error);
        }
        
        .chat-messages {
            height: 400px;
            overflow-y: auto;
            padding: 1rem;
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
        
        .message.system {
            align-items: center;
        }
        
        .message-bubble {
            max-width: 70%;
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
        
        .message.system .message-bubble {
            background: var(--light);
            color: var(--secondary);
            font-size: 0.9rem;
            text-align: center;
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
        }
        
        .chat-input input {
            flex: 1;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 20px;
            outline: none;
        }
        
        .chat-input input:focus {
            border-color: var(--accent);
        }
        
        .chat-input button {
            background: var(--accent);
            color: white;
            border: none;
            padding: 0.75rem 1rem;
            border-radius: 20px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .chat-input button:hover {
            background: #2980b9;
        }
        
        .chat-input button:disabled {
            background: var(--secondary);
            cursor: not-allowed;
        }
        
        .start-chat-form {
            padding: 2rem;
            text-align: center;
        }
        
        .start-chat-form h3 {
            color: var(--primary);
            margin-bottom: 1rem;
        }
        
        .form-group {
            margin-bottom: 1rem;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: var(--primary);
        }
        
        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            outline: none;
        }
        
        .form-group input:focus {
            border-color: var(--accent);
        }
        
        .btn {
            background: var(--accent);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #2980b9;
        }
        
        .loading {
            text-align: center;
            padding: 2rem;
            color: var(--secondary);
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 4px;
            margin: 1rem;
            border: 1px solid #f5c6cb;
        }
        
        .hidden {
            display: none;
        }
        
        @media (max-width: 600px) {
            .chat-container {
                margin: 1rem;
                border-radius: 8px;
            }
            
            .chat-messages {
                height: 300px;
            }
            
            .message-bubble {
                max-width: 85%;
            }
        }
    </style>
</head>
<body>
    <div class="chat-container">
        <!-- Start Chat Form -->
        <div id="startChatForm" class="start-chat-form">
            <h3><i class="fas fa-comments"></i> Start Live Chat</h3>
            <p style="color: var(--secondary); margin-bottom: 2rem;">
                Get instant help from our support team. We're here to assist you with any questions about memorials or our services.
            </p>
            
            <form id="chatStartForm">
                <div class="form-group">
                    <label for="userName">Your Name *</label>
                    <input type="text" id="userName" name="user_name" required 
                           value="<?php echo isset($_SESSION['user_id']) ? htmlspecialchars($_SESSION['username'] ?? '') : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="userEmail">Email (Optional)</label>
                    <input type="email" id="userEmail" name="user_email"
                           value="<?php echo isset($_SESSION['user_id']) ? htmlspecialchars($_SESSION['email'] ?? '') : ''; ?>">
                </div>
                
                <button type="submit" class="btn">
                    <i class="fas fa-comment"></i> Start Chat
                </button>
            </form>
        </div>

        <!-- Loading State -->
        <div id="loadingState" class="loading hidden">
            <i class="fas fa-spinner fa-spin"></i>
            <p>Connecting to support...</p>
        </div>

        <!-- Chat Interface -->
        <div id="chatInterface" class="hidden">
            <div class="chat-header">
                <h2>
                    <i class="fas fa-comments"></i>
                    Live Support
                </h2>
                <div class="status-indicator">
                    <div class="status-dot" id="statusDot"></div>
                    <span id="statusText">Connecting...</span>
                </div>
            </div>
            
            <div class="chat-messages" id="chatMessages">
                <!-- Messages will be loaded here -->
            </div>
            
            <div class="chat-input">
                <input type="text" id="messageInput" placeholder="Type your message..." disabled>
                <button id="sendButton" disabled>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>

        <!-- Error Display -->
        <div id="errorDisplay" class="error hidden"></div>
    </div>

    <script>
        const API_BASE = '/api/chat';
        let currentSessionId = null;
        let messagePolling = null;
        let isConnected = false;

        // DOM elements
        const startChatForm = document.getElementById('startChatForm');
        const loadingState = document.getElementById('loadingState');
        const chatInterface = document.getElementById('chatInterface');
        const errorDisplay = document.getElementById('errorDisplay');
        const chatStartForm = document.getElementById('chatStartForm');
        const chatMessages = document.getElementById('chatMessages');
        const messageInput = document.getElementById('messageInput');
        const sendButton = document.getElementById('sendButton');
        const statusDot = document.getElementById('statusDot');
        const statusText = document.getElementById('statusText');

        // Event listeners
        chatStartForm.addEventListener('submit', startChat);
        sendButton.addEventListener('click', sendMessage);
        messageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        // Start chat session
        async function startChat(e) {
            e.preventDefault();
            
            const formData = new FormData(chatStartForm);
            const data = {
                user_name: formData.get('user_name'),
                user_email: formData.get('user_email') || null
            };

            showLoading();
            
            try {
                const response = await fetch(`${API_BASE}?action=start_session`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();
                
                if (result.success) {
                    currentSessionId = result.session_id;
                    updateStatus(result.status);
                    showChatInterface();
                    loadMessages();
                    startMessagePolling();
                } else {
                    showError(result.message || 'Failed to start chat');
                }
            } catch (error) {
                console.error('Chat error:', error);
                showError('Failed to connect to chat service');
            }
        }

        // Send message
        async function sendMessage() {
            const message = messageInput.value.trim();
            if (!message || !currentSessionId) return;

            messageInput.value = '';
            sendButton.disabled = true;

            try {
                const response = await fetch(`${API_BASE}?action=send_message`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        session_id: currentSessionId,
                        message: message
                    })
                });

                const result = await response.json();
                
                if (result.success) {
                    loadMessages();
                } else {
                    showError(result.message || 'Failed to send message');
                }
            } catch (error) {
                console.error('Send message error:', error);
                showError('Failed to send message');
            } finally {
                sendButton.disabled = false;
                messageInput.focus();
            }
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

        // Update status
        function updateStatus(status) {
            statusDot.className = `status-dot ${status === 'waiting' ? 'waiting' : ''}`;
            
            switch (status) {
                case 'active':
                    statusText.textContent = 'Connected';
                    messageInput.disabled = false;
                    sendButton.disabled = false;
                    isConnected = true;
                    break;
                case 'waiting':
                    statusText.textContent = 'Waiting for agent...';
                    messageInput.disabled = false;
                    sendButton.disabled = false;
                    isConnected = false;
                    break;
                case 'closed':
                    statusText.textContent = 'Session closed';
                    messageInput.disabled = true;
                    sendButton.disabled = true;
                    isConnected = false;
                    stopMessagePolling();
                    break;
            }
        }

        // Show loading state
        function showLoading() {
            startChatForm.classList.add('hidden');
            chatInterface.classList.add('hidden');
            errorDisplay.classList.add('hidden');
            loadingState.classList.remove('hidden');
        }

        // Show chat interface
        function showChatInterface() {
            loadingState.classList.add('hidden');
            errorDisplay.classList.add('hidden');
            chatInterface.classList.remove('hidden');
        }

        // Show error
        function showError(message) {
            loadingState.classList.add('hidden');
            chatInterface.classList.add('hidden');
            errorDisplay.textContent = message;
            errorDisplay.classList.remove('hidden');
        }

        // Cleanup on page unload
        window.addEventListener('beforeunload', function() {
            stopMessagePolling();
        });
    </script>
</body>
</html>
