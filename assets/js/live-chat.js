// live-chat.js
class LiveChat {
    constructor() {
        this.sessionId = null;
        this.isOpen = false;
        this.isDuringBusinessHours = false;
        this.pollingInterval = null;
        this.lastMessageId = 0;
        this.typingTimer = null;
        
        this.initializeChat();
    }

    initializeChat() {
        // Check business hours
        this.checkBusinessHours();
        
        // Event listeners
        document.getElementById('chatToggle').addEventListener('click', () => this.toggleChat());
        document.getElementById('chatClose').addEventListener('click', () => this.closeChat());
        document.getElementById('sendButton').addEventListener('click', () => this.sendMessage());
        document.getElementById('chatInput').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') this.sendMessage();
        });
        
        // Input typing detection
        document.getElementById('chatInput').addEventListener('input', () => this.handleTyping());
        
        // Update status every minute
        setInterval(() => this.checkBusinessHours(), 60000);
    }

    async checkBusinessHours() {
        try {
            const response = await fetch('live-chat-api.php?action=check_hours');
            const data = await response.json();
            this.isDuringBusinessHours = data.during_business_hours;
            this.updateChatButton();
        } catch (error) {
            console.error('Error checking business hours:', error);
            // Fallback to client-side check
            this.isDuringBusinessHours = this.isDuringBusinessHoursClientSide();
            this.updateChatButton();
        }
    }

    isDuringBusinessHoursClientSide() {
        const current_time = new Date();
        const current_hour = current_time.getHours();
        const current_day = current_time.getDay(); // 0 = Sunday, 1 = Monday, etc.
        
        // Business hours: Monday-Friday, 9 AM - 6 PM
        if (current_day >= 1 && current_day <= 5) {
            if (current_hour >= 9 && current_hour < 18) {
                return true;
            }
        }
        return false;
    }

    updateChatButton() {
        const button = document.getElementById('chatToggle');
        const statusDot = document.getElementById('statusDot');
        const statusText = document.getElementById('statusText');
        const chatButtonText = document.getElementById('chatButtonText');
        const businessHours = document.getElementById('businessHours');
        
        if (this.isDuringBusinessHours) {
            button.classList.remove('offline');
            statusDot.classList.remove('offline');
            statusText.textContent = 'Online';
            chatButtonText.textContent = 'Live Chat';
            businessHours.style.display = 'none';
        } else {
            button.classList.add('offline');
            statusDot.classList.add('offline');
            statusText.textContent = 'Offline';
            chatButtonText.textContent = 'Leave Message';
            businessHours.style.display = 'block';
        }
    }

    toggleChat() {
        const container = document.getElementById('chatContainer');
        this.isOpen = !this.isOpen;
        
        if (this.isOpen) {
            container.classList.add('active');
            this.startChat();
            document.getElementById('chatInput').focus();
        } else {
            container.classList.remove('active');
            this.stopPolling();
        }
    }

    closeChat() {
        this.isOpen = false;
        document.getElementById('chatContainer').classList.remove('active');
        this.stopPolling();
    }

    async startChat() {
        try {
            const response = await fetch('live-chat-api.php?action=start_session', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    user_name: this.getUserName(),
                    user_email: this.getUserEmail()
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.sessionId = data.session_id;
                this.lastMessageId = 0;
                document.getElementById('chatInput').disabled = false;
                document.getElementById('sendButton').disabled = false;
                
                if (data.welcome_message) {
                    this.addSystemMessage(data.welcome_message);
                }
                
                this.startPolling();
            } else {
                this.addSystemMessage(data.message || 'Sorry, we are currently unavailable. Please try again during business hours.');
            }
        } catch (error) {
            console.error('Error starting chat:', error);
            this.addSystemMessage('Error connecting to chat service. Please try again later.');
        }
    }

    getUserName() {
        // Try to get from session or use guest
        return 'Guest User';
    }

    getUserEmail() {
        // Try to get from session or use null
        return null;
    }

    async sendMessage() {
        const input = document.getElementById('chatInput');
        const message = input.value.trim();
        
        if (!message || !this.sessionId) return;
        
        // Add user message immediately
        this.addMessage(message, 'user');
        input.value = '';
        
        try {
            const response = await fetch('live-chat-api.php?action=send_message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    session_id: this.sessionId,
                    message: message
                })
            });
            
            const data = await response.json();
            
            if (!data.success) {
                this.addSystemMessage('Failed to send message. Please try again.');
            }
        } catch (error) {
            console.error('Error sending message:', error);
            this.addSystemMessage('Network error. Please check your connection.');
        }
    }

    async pollMessages() {
        if (!this.sessionId) return;
        
        try {
            const response = await fetch(`live-chat-api.php?action=get_messages&session_id=${this.sessionId}&last_id=${this.lastMessageId}`);
            const data = await response.json();
            
            if (data.success && data.messages) {
                data.messages.forEach(message => {
                    this.addMessage(message.message_text, message.sender_type, message.created_at, message.first_name, message.last_name);
                    this.lastMessageId = Math.max(this.lastMessageId, message.id);
                });
                
                // Scroll to bottom
                this.scrollToBottom();
            }
        } catch (error) {
            console.error('Error polling messages:', error);
        }
    }

    startPolling() {
        this.pollingInterval = setInterval(() => this.pollMessages(), 2000);
    }

    stopPolling() {
        if (this.pollingInterval) {
            clearInterval(this.pollingInterval);
            this.pollingInterval = null;
        }
    }

    addMessage(text, type, timestamp = null, firstName = null, lastName = null) {
        const messagesContainer = document.getElementById('chatMessages');
        const welcome = document.querySelector('.chat-welcome');
        
        // Hide welcome message after first real message
        if (welcome && type !== 'system') {
            welcome.style.display = 'none';
        }
        
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${type}`;
        
        let senderName = '';
        if (type === 'agent' && firstName) {
            senderName = `<div class="message-sender" style="font-size: 0.8rem; font-weight: bold; margin-bottom: 2px; color: var(--primary);">${firstName} ${lastName}</div>`;
        }
        
        const time = timestamp ? new Date(timestamp).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) : new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        
        messageDiv.innerHTML = `
            ${senderName}
            <div class="message-text">${this.escapeHtml(text)}</div>
            <div class="message-time">${time}</div>
        `;
        
        messagesContainer.appendChild(messageDiv);
        this.scrollToBottom();
    }

    addSystemMessage(text) {
        this.addMessage(text, 'system');
    }

    handleTyping() {
        // Show typing indicator (simplified - in real app, send to server)
        // Clear previous timer
        if (this.typingTimer) clearTimeout(this.typingTimer);
        
        // Show typing for 1 second after user stops typing
        this.typingTimer = setTimeout(() => {
            // This would typically send a "user is typing" event to server
        }, 1000);
    }

    scrollToBottom() {
        const messagesContainer = document.getElementById('chatMessages');
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}

// Initialize chat when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.liveChat = new LiveChat();
});
