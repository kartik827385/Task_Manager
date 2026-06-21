<?php
// Must be first - NO OUTPUT BEFORE THIS
session_start();
include 'includes/config.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'header.php';
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Poppins', sans-serif;
    }

    .chatbot-container {
        min-height: calc(100vh - 200px);
        padding: 40px 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chatbot-box {
        background: white;
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        width: 100%;
        max-width: 600px;
        height: 700px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        animation: slideUp 0.5s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .chatbot-header {
        background: linear-gradient(135deg, #ff8c00 0%, #675f4e 100%);
        padding: 25px;
        color: white;
        text-align: center;
        border-bottom: 3px solid rgba(255, 255, 255, 0.2);
    }

    .chatbot-header h2 {
        margin: 0 0 5px 0;
        font-size: 24px;
        font-weight: 700;
    }

    .chatbot-header p {
        margin: 0;
        font-size: 14px;
        opacity: 0.9;
    }

    .messages-container {
        flex: 1;
        padding: 30px;
        overflow-y: auto;
        background: #f8f9fa;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .message {
        display: flex;
        margin-bottom: 15px;
        animation: fadeIn 0.3s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .message.user {
        justify-content: flex-end;
    }

    .message-content {
        max-width: 80%;
        padding: 12px 18px;
        border-radius: 15px;
        word-wrap: break-word;
        line-height: 1.5;
        font-size: 14px;
    }

    .message.user .message-content {
        background: linear-gradient(135deg, #dda732 0%, #94815e 100%);
        color: white;
        border-bottom-right-radius: 5px;
    }

    .message.bot .message-content {
        background: #e9ecef;
        color: #333;
        border-bottom-left-radius: 5px;
    }

    .bot-avatar {
        width: 35px;
        height: 35px;
        margin-right: 10px;
        background: linear-gradient(135deg, #e7b326 0%, #a4916b 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 18px;
        flex-shrink: 0;
    }

    .input-area {
        padding: 20px;
        background: white;
        border-top: 1px solid #e0e0e0;
        display: flex;
        gap: 10px;
    }

    .input-area input {
        flex: 1;
        border: 2px solid #e0e0e0;
        border-radius: 30px;
        padding: 12px 20px;
        font-size: 14px;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .input-area input:focus {
        outline: none;
        border-color: #ff8c00;
        box-shadow: 0 0 0 3px rgba(255, 140, 0, 0.1);
    }

    .input-area button {
        background: linear-gradient(135deg, #e78d20 0%, #766a55 100%);
        color: #ffffff;
        border: none;
        border-radius: 30px;
        padding: 12px 25px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .input-area button:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(219, 151, 42, 0.3);
    }

    .input-area button:active {
        transform: translateY(0);
    }

    .input-area button:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .typing-indicator {
        display: flex;
        gap: 5px;
        padding: 12px 18px;
    }

    .typing-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #999;
        animation: typing 1.4s infinite;
    }

    .typing-dot:nth-child(2) {
        animation-delay: 0.2s;
    }

    .typing-dot:nth-child(3) {
        animation-delay: 0.4s;
    }

    @keyframes typing {
        0%, 60%, 100% {
            opacity: 0.5;
            transform: translateY(0);
        }
        30% {
            opacity: 1;
            transform: translateY(-10px);
        }
    }

    .welcome-message {
        text-align: center;
        color: #666;
        padding: 20px;
        font-size: 14px;
    }

    // We need to hide the floating bot button while we are inside the actual chatbot
    .floating-chatbot-btn {
        display: none !important;
    }

    .back-button {
        position: fixed;
        top: 100px;
        left: 30px;
        width: 50px;
        height: 50px;
        background: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 50%;
        color: white;
        font-size: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1050;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        text-decoration: none;
    }

    .back-button:hover {
        background: rgba(255, 140, 0, 0.8);
        border-color: rgba(255, 140, 0, 0.5);
        color: white;
        transform: scale(1.1) translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 140, 0, 0.4);
    }

    /* Responsive */
    @media (max-width: 600px) {
        .chatbot-box {
            height: calc(100vh - 250px);
            max-width: 100%;
        }

        .message-content {
            max-width: 90%;
            font-size: 13px;
        }
    }
</style>

<button class="back-button" onclick="history.back()" title="Go Back">
    <i class="fa-solid fa-arrow-left"></i>
</button>

<div class="chatbot-container">
    <div class="chatbot-box">
        <div class="chatbot-header">
            <h2>🤖 Task Assistant</h2>
            <p>Your AI-powered task management helper</p>
        </div>

        <div class="messages-container" id="messagesContainer">
            <div class="welcome-message">
                <p>👋 Welcome! I'm your Task Management Assistant. Ask me anything about your tasks, get productivity tips, or just chat!</p>
            </div>
        </div>

        <div class="input-area">
            <input 
                type="text" 
                id="userInput" 
                placeholder="Type your message here..." 
                autocomplete="off"
            >
            <button id="sendBtn" onclick="sendMessage()">Send</button>
        </div>
    </div>
</div>

<script>
const messagesContainer = document.getElementById('messagesContainer');
const userInput = document.getElementById('userInput');
const sendBtn = document.getElementById('sendBtn');

// Clear welcome message when first real message is sent
let welcomeShown = true;

function sendMessage() {
    const message = userInput.value.trim();
    
    if (!message) return;
    
    // Remove welcome message on first real message
    if (welcomeShown) {
        messagesContainer.innerHTML = '';
        welcomeShown = false;
    }

    // Add user message to chat
    addMessage(message, 'user');
    
    // Clear input
    userInput.value = '';
    
    // Disable send button
    sendBtn.disabled = true;
    
    // Show typing indicator
    showTypingIndicator();
    
    // Send to backend
    fetch('assistant_api.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'message=' + encodeURIComponent(message)
    })
    .then(response => response.json())
    .then(data => {
        removeTypingIndicator();
        if (data.response) {
            addMessage(data.response, 'bot');
        } else if (data.error) {
            addMessage('Sorry, I encountered an error. Please try again.', 'bot');
        }
        sendBtn.disabled = false;
        userInput.focus();
    })
    .catch(error => {
        console.error('Error:', error);
        removeTypingIndicator();
        addMessage('Sorry, I encountered an error. Please try again.', 'bot');
        sendBtn.disabled = false;
        userInput.focus();
    });
}

function addMessage(text, sender) {
    const messageDiv = document.createElement('div');
    messageDiv.className = 'message ' + sender;
    
    if (sender === 'bot') {
        messageDiv.innerHTML = `
            <div class="bot-avatar">🤖</div>
            <div class="message-content">${text}</div>
        `;
    } else {
        messageDiv.innerHTML = `
            <div class="message-content">${escapeHtml(text)}</div>
        `;
    }
    
    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function showTypingIndicator() {
    const messageDiv = document.createElement('div');
    messageDiv.className = 'message bot';
    messageDiv.id = 'typingIndicator';
    messageDiv.innerHTML = `
        <div class="bot-avatar">🤖</div>
        <div class="typing-indicator">
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
        </div>
    `;
    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function removeTypingIndicator() {
    const indicator = document.getElementById('typingIndicator');
    if (indicator) {
        indicator.remove();
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Send message on Enter key
userInput.addEventListener('keypress', function(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        sendMessage();
    }
});

// Focus input on load
window.addEventListener('load', function() {
    userInput.focus();
});
</script>

<?php
include 'footer.php';
?>
