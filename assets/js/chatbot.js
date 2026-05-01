/**
 * Chatbot Widget
 * Interactive customer support chatbot
 */

class Chatbot {
    constructor() {
        this.isOpen = false;
        this.responses = {
            'hello': 'Hello! 👋 Welcome to our store. How can I help you today?',
            'hi': 'Hi there! 😊 How can I assist you?',
            'hey': 'Hey! What can I do for you?',
            'help': 'I can help you with:\n• Finding products\n• Order status\n• Shipping information\n• Returns & refunds\n• Account issues\n\nWhat do you need help with?',
            'products': 'We have a wide range of electronics! 📱💻\n\n• Smartphones\n• Laptops\n• Headphones\n• Smart Watches\n• Accessories\n\nWould you like to browse our products?',
            'shipping': '🚚 Shipping Information:\n\n• Free shipping on orders over $500\n• Standard: 3-5 business days\n• Express: 1-2 business days\n• International: 7-14 days\n\nNeed more details?',
            'return': '↩️ Return Policy:\n\n• 30-day money-back guarantee\n• Products must be unused\n• Original packaging required\n• Free return shipping\n\nWould you like to initiate a return?',
            'order': '📦 To check your order status:\n\n1. Go to your Profile page\n2. Click on "Order History"\n3. Select the order to view details\n\nNeed help with a specific order?',
            'payment': '💳 We accept:\n\n• Credit/Debit Cards\n• PayPal\n• Stripe\n• Apple Pay\n• Google Pay\n\nAll payments are 100% secure!',
            'discount': '🎉 Current Offers:\n\n• New customer: 10% off first order\n• Free shipping over $500\n• Seasonal sales\n• Bundle discounts\n\nCheck our products page for more!',
            'contact': '📞 Contact Us:\n\n• Email: support@ecommerce.com\n• Phone: 1-800-SHOP-NOW\n• Live Chat: Available 24/7\n• Hours: Mon-Fri 9AM-6PM\n\nHow else can I help?',
            'thanks': 'You\'re welcome! 😊 Is there anything else I can help you with?',
            'thank you': 'Happy to help! 🎉 Don\'t hesitate to ask if you need anything else.',
            'bye': 'Goodbye! 👋 Have a great day! Come back if you need help.',
        };
        
        this.init();
    }
    
    init() {
        this.createChatbot();
        this.attachEventListeners();
    }
    
    createChatbot() {
        // Create toggle button
        const toggleBtn = document.createElement('button');
        toggleBtn.className = 'chatbot-toggle';
        toggleBtn.innerHTML = `
            <span class="icon-chat">💬</span>
            <span class="icon-close">✕</span>
        `;
        document.body.appendChild(toggleBtn);
        
        // Create chatbot window
        const chatWindow = document.createElement('div');
        chatWindow.className = 'chatbot-window';
        chatWindow.innerHTML = `
            <div class="chatbot-header">
                <div class="chatbot-header-info">
                    <div class="chatbot-avatar">🤖</div>
                    <div class="chatbot-title">
                        <h3>Shop Assistant</h3>
                        <div class="chatbot-status">
                            <span class="status-dot"></span>
                            <p>Online</p>
                        </div>
                    </div>
                </div>
                <button class="chatbot-close">✕</button>
            </div>
            
            <div class="chatbot-messages" id="chatMessages">
                <div class="chat-message bot">
                    <div class="message-avatar">🤖</div>
                    <div>
                        <div class="message-content">
                            <div class="welcome-message">
                                <h4>Welcome! 👋</h4>
                                <p>I'm your shopping assistant. How can I help you today?</p>
                            </div>
                        </div>
                        <div class="quick-replies">
                            <button class="quick-reply-btn" data-message="Browse products">Browse products</button>
                            <button class="quick-reply-btn" data-message="Shipping info">Shipping info</button>
                            <button class="quick-reply-btn" data-message="Track order">Track order</button>
                            <button class="quick-reply-btn" data-message="Return policy">Return policy</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="chatbot-input">
                <input type="text" 
                       id="chatInput" 
                       placeholder="Type your message..." 
                       autocomplete="off">
                <button class="chatbot-send" id="chatSend">➤</button>
            </div>
        `;
        document.body.appendChild(chatWindow);
    }
    
    attachEventListeners() {
        const toggleBtn = document.querySelector('.chatbot-toggle');
        const closeBtn = document.querySelector('.chatbot-close');
        const chatWindow = document.querySelector('.chatbot-window');
        const chatInput = document.getElementById('chatInput');
        const chatSend = document.getElementById('chatSend');
        const chatMessages = document.getElementById('chatMessages');
        
        // Toggle chatbot
        toggleBtn.addEventListener('click', () => {
            this.isOpen = !this.isOpen;
            chatWindow.classList.toggle('open', this.isOpen);
            toggleBtn.classList.toggle('active', this.isOpen);
            
            if (this.isOpen) {
                chatInput.focus();
            }
        });
        
        // Close button
        closeBtn.addEventListener('click', () => {
            this.isOpen = false;
            chatWindow.classList.remove('open');
            toggleBtn.classList.remove('active');
        });
        
        // Send message on button click
        chatSend.addEventListener('click', () => {
            this.sendMessage();
        });
        
        // Send message on Enter key
        chatInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                this.sendMessage();
            }
        });
        
        // Quick reply buttons
        chatMessages.addEventListener('click', (e) => {
            if (e.target.classList.contains('quick-reply-btn')) {
                const message = e.target.dataset.message;
                chatInput.value = message;
                this.sendMessage();
            }
        });
    }
    
    sendMessage() {
        const chatInput = document.getElementById('chatInput');
        const message = chatInput.value.trim();
        
        if (!message) return;
        
        // Add user message
        this.addMessage(message, 'user');
        chatInput.value = '';
        
        // Show typing indicator
        this.showTyping();
        
        // Get and show bot response
        setTimeout(() => {
            this.hideTyping();
            const response = this.getResponse(message);
            this.addMessage(response, 'bot');
        }, 1000 + Math.random() * 1000);
    }
    
    addMessage(text, sender) {
        const chatMessages = document.getElementById('chatMessages');
        const messageDiv = document.createElement('div');
        messageDiv.className = `chat-message ${sender}`;
        
        const avatar = sender === 'bot' ? '🤖' : '👤';
        const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        
        messageDiv.innerHTML = `
            <div class="message-avatar">${avatar}</div>
            <div>
                <div class="message-content">${text.replace(/\n/g, '<br>')}</div>
                <div class="message-time">${time}</div>
            </div>
        `;
        
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    showTyping() {
        const chatMessages = document.getElementById('chatMessages');
        const typingDiv = document.createElement('div');
        typingDiv.className = 'chat-message bot';
        typingDiv.id = 'typingIndicator';
        
        typingDiv.innerHTML = `
            <div class="message-avatar">🤖</div>
            <div class="typing-indicator">
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
            </div>
        `;
        
        chatMessages.appendChild(typingDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    hideTyping() {
        const typingIndicator = document.getElementById('typingIndicator');
        if (typingIndicator) {
            typingIndicator.remove();
        }
    }
    
    getResponse(message) {
        const lowerMessage = message.toLowerCase();
        
        // Check for keywords
        for (const [keyword, response] of Object.entries(this.responses)) {
            if (lowerMessage.includes(keyword)) {
                return response;
            }
        }
        
        // Default responses
        const defaults = [
            "I'm not sure I understand. Could you rephrase that? 😊",
            "Interesting question! Let me help you with that. What specifically do you need?",
            "I'd be happy to help! Can you provide more details?",
            "Thanks for your message! Could you be more specific so I can assist you better?",
            "I'm here to help! Try asking about products, shipping, orders, or returns."
        ];
        
        return defaults[Math.floor(Math.random() * defaults.length)];
    }
}

// Initialize chatbot when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    // Only initialize if chatbot CSS is loaded
    if (document.querySelector('link[href*="chatbot.css"]')) {
        new Chatbot();
        console.log('💬 Chatbot initialized');
    }
});
