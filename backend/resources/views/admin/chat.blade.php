@extends('layouts.app')

@section('content')
@php $title = 'AI Assistant' @endphp

<style>
.chat-container {
    height: calc(100vh - 200px);
    display: flex;
    flex-direction: column;
}

.messages-area {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
}

.message {
    max-width: 80%;
    margin-bottom: 16px;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.message-user {
    margin-left: auto;
    text-align: right;
}

.message-bubble {
    padding: 12px 18px;
    border-radius: 18px;
    display: inline-block;
    text-align: left;
    white-space: pre-wrap;
    line-height: 1.6;
}

.message-user .message-bubble {
    background: linear-gradient(135deg, #0ea5e9, #0284c7);
    color: white;
    border-bottom-right-radius: 4px;
}

.message-ai .message-bubble {
    background: white;
    color: #1f2937;
    border: 1px solid #e5e7eb;
    border-bottom-left-radius: 4px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.message-time {
    font-size: 11px;
    color: #9ca3af;
    margin-top: 4px;
}

.input-area {
    padding: 20px;
    background: white;
    border-top: 1px solid #e5e7eb;
}

.suggestion-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 12px;
}

.chip {
    padding: 8px 14px;
    background: #f3f4f6;
    border: 1px solid #e5e7eb;
    border-radius: 20px;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s;
    color: #4b5563;
}

.chip:hover {
    background: #0ea5e9;
    color: white;
    border-color: #0ea5e9;
}

.typing-indicator {
    display: none;
    align-items: center;
    gap: 4px;
    padding: 12px 18px;
}

.typing-indicator span {
    width: 8px;
    height: 8px;
    background: #9ca3af;
    border-radius: 50%;
    animation: bounce 1.4s infinite ease-in-out;
}

.typing-indicator span:nth-child(1) { animation-delay: -0.32s; }
.typing-indicator span:nth-child(2) { animation-delay: -0.16s; }

@keyframes bounce {
    0%, 80%, 100% { transform: scale(0); }
    40% { transform: scale(1); }
}

.welcome-message {
    text-align: center;
    padding: 40px;
}

.welcome-message h3 {
    font-size: 24px;
    color: #1f2937;
    margin-bottom: 12px;
}

.welcome-message p {
    color: #6b7280;
    margin-bottom: 24px;
}

.ai-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #0ea5e9, #0284c7);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    margin-right: 12px;
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .chat-container {
        height: calc(100vh - 140px);
    }
    
    .messages-area {
        padding: 12px;
    }
    
    .message {
        max-width: 90%;
    }
    
    .message-bubble {
        padding: 10px 14px;
        font-size: 14px;
    }
    
    .input-area {
        padding: 12px;
    }
    
    .suggestion-chips {
        gap: 6px;
    }
    
    .chip {
        padding: 6px 12px;
        font-size: 12px;
    }
    
    .welcome-message {
        padding: 20px;
    }
    
    .welcome-message h3 {
        font-size: 18px;
    }
    
    .welcome-message p {
        font-size: 14px;
    }
    
    .ai-avatar {
        width: 32px;
        height: 32px;
        font-size: 12px;
    }
}

@media (max-width: 480px) {
    .message {
        max-width: 95%;
    }
    
    .message-bubble {
        padding: 8px 12px;
        font-size: 13px;
    }
    
    .chip {
        padding: 5px 10px;
        font-size: 11px;
    }
}
</style>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="chat-container">
        <!-- Messages Area -->
        <div class="messages-area" id="messagesArea">
            <!-- Welcome Message -->
            <div class="welcome-message" id="welcomeMessage">
                <div class="w-16 h-16 bg-gradient-to-br from-primary-400 to-primary-600 rounded-2xl mx-auto mb-4 flex items-center justify-center">
                    <i class="fas fa-robot text-white text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">AI School Assistant</h3>
                <p class="text-gray-500 mb-6">Ask me anything about your school data!</p>
                
                <div class="suggestion-chips justify-center">
                    <button class="chip" onclick="sendQuickQuestion('How many students in class 10?')">Students in Class 10</button>
                    <button class="chip" onclick="sendQuickQuestion('Show all teachers')">All Teachers</button>
                    <button class="chip" onclick="sendQuickQuestion('Who teaches Mathematics?')">Math Teachers</button>
                    <button class="chip" onclick="sendQuickQuestion('List all subjects')">All Subjects</button>
                    <button class="chip" onclick="sendQuickQuestion('Today\'s attendance')">Today's Attendance</button>
                    <button class="chip" onclick="sendQuickQuestion('How many classes?')">Total Classes</button>
                </div>
            </div>
            
            <!-- Messages will be inserted here -->
            <div id="messagesList"></div>
            
            <!-- Typing Indicator -->
            <div class="message message-ai typing-indicator" id="typingIndicator">
                <div class="ai-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="message-bubble">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
        
        <!-- Input Area -->
        <div class="input-area">
            <form id="chatForm" class="flex gap-3">
                @csrf
                <input type="text" id="questionInput" 
                    class="flex-1 px-5 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none" 
                    placeholder="Ask me anything about students, teachers, classes..."
                    autocomplete="off">
                <button type="submit" 
                    class="px-6 py-3 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl hover:from-primary-600 hover:to-primary-700 transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i>
                    Send
                </button>
            </form>
        </div>
    </div>
</div>

<script>
const messagesList = document.getElementById('messagesList');
const welcomeMessage = document.getElementById('welcomeMessage');
const typingIndicator = document.getElementById('typingIndicator');
const chatForm = document.getElementById('chatForm');
const questionInput = document.getElementById('questionInput');

function sendQuickQuestion(question) {
    questionInput.value = question;
    chatForm.dispatchEvent(new Event('submit'));
}

function addMessage(text, isUser = false, source = null) {
    // Hide welcome message on first message
    if (welcomeMessage) {
        welcomeMessage.style.display = 'none';
    }
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${isUser ? 'message-user' : 'message-ai'}`;
    
    const time = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
    
    // Source badge
    let sourceBadge = '';
    if (!isUser && source) {
        const badgeColor = source === 'database' ? 'bg-success-100 text-success-700' : 'bg-primary-100 text-primary-700';
        const badgeText = source === 'database' ? '📊 Database' : '🤖 AI';
        sourceBadge = `<span class="${badgeColor} text-xs px-2 py-0.5 rounded-full ml-2">${badgeText}</span>`;
    }
    
    if (isUser) {
        messageDiv.innerHTML = `
            <div class="message-bubble">${escapeHtml(text)}</div>
            <div class="message-time">${time}</div>
        `;
    } else {
        messageDiv.innerHTML = `
            <div class="flex items-start">
                <div class="ai-avatar flex-shrink-0">
                    <i class="fas fa-robot"></i>
                </div>
                <div>
                    <div class="message-bubble">${formatAnswer(text)}</div>
                    <div class="message-time">AI Assistant${sourceBadge} • ${time}</div>
                </div>
            </div>
        `;
    }
    
    messagesList.appendChild(messageDiv);
    scrollToBottom();
}

function formatAnswer(text) {
    // Convert markdown-style formatting to HTML
    text = escapeHtml(text);
    
    // Bold text
    text = text.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
    
    // Bullet points
    text = text.replace(/^•\s(.+)$/gm, '<div class="flex items-start gap-2"><span class="text-primary-500">•</span><span>$1</span></div>');
    
    // Line breaks
    text = text.replace(/\n/g, '<br>');
    
    return text;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function showTyping() {
    typingIndicator.style.display = 'flex';
    scrollToBottom();
}

function hideTyping() {
    typingIndicator.style.display = 'none';
}

function scrollToBottom() {
    const messagesArea = document.getElementById('messagesArea');
    messagesArea.scrollTop = messagesArea.scrollHeight;
}

chatForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const question = questionInput.value.trim();
    if (!question) return;
    
    // Add user message
    addMessage(question, true);
    questionInput.value = '';
    
    // Show typing indicator
    showTyping();
    
    try {
        const response = await fetch('{{ route("admin.chat.query") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ question: question })
        });
        
        const data = await response.json();
        
        // Hide typing and add AI response
        hideTyping();
        
        // Simulate typing delay for realism
        setTimeout(() => {
            addMessage(data.answer, false, data.source);
        }, 500);
        
    } catch (error) {
        hideTyping();
        addMessage('Sorry, I encountered an error. Please try again.', false);
    }
});

// Focus input on load
questionInput.focus();
</script>
@endsection
