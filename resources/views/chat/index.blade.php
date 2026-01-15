<!DOCTYPE html>
<html>
<head>
    <title>Chat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0d6efd;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --border: #dee2e6;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .chat-container {
            height: 95vh;
            margin-top: 2vh;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            background: white;
        }
        
        .users {
            background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);
            border-right: 1px solid var(--border);
            overflow-y: auto;
            padding: 0;
        }
        
        .users-header {
            background: linear-gradient(135deg, var(--primary) 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
            margin: 0;
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(13, 110, 253, 0.2);
        }
        
        .user-list-item {
            border: none;
            border-bottom: 1px solid var(--border);
            padding: 15px 20px;
            margin: 0;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--dark);
            text-decoration: none;
            position: relative;
        }
        
        .user-list-item:hover {
            background: rgba(13, 110, 253, 0.08);
            transform: translateX(5px);
        }
        
        .user-list-item.active {
            background: linear-gradient(90deg, rgba(13, 110, 253, 0.1) 0%, rgba(13, 110, 253, 0.05) 100%);
            border-left: 4px solid var(--primary);
            color: var(--primary);
            font-weight: 500;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, #0b5ed7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 18px;
        }
        
        .user-info {
            flex: 1;
        }
        
        .user-name {
            font-weight: 500;
            margin-bottom: 2px;
        }
        
        .user-status {
            font-size: 12px;
            color: var(--gray);
        }
        
        .chat-box {
            height: 68vh;
            overflow-y: auto;
            background: linear-gradient(180deg, #ffffff 0%, #fafafa 100%);
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .chat-header {
            background: white;
            padding: 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .selected-user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, #0b5ed7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 20px;
        }
        
        .selected-user-info h5 {
            margin: 0;
            font-weight: 600;
            color: var(--dark);
        }
        
        .selected-user-info .status {
            font-size: 14px;
            color: #28a745;
            font-weight: 500;
        }
        
        .message {
            max-width: 70%;
            padding: 12px 18px;
            border-radius: 18px;
            position: relative;
            animation: fadeIn 0.3s ease;
            word-wrap: break-word;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .message.me {
            align-self: flex-end;
            background: linear-gradient(135deg, var(--primary) 0%, #0b5ed7 100%);
            color: white;
            border-bottom-right-radius: 5px;
        }
        
        .message.other {
            align-self: flex-start;
            background: white;
            color: var(--dark);
            border: 1px solid var(--border);
            border-bottom-left-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }
        
        .message-time {
            font-size: 11px;
            opacity: 0.7;
            margin-top: 5px;
            display: block;
        }
        
        .message.me .message-time {
            text-align: right;
            color: rgba(255, 255, 255, 0.9);
        }
        
        .message.other .message-time {
            text-align: left;
            color: var(--gray);
        }
        
        .input-container {
            padding: 20px;
            background: white;
            border-top: 1px solid var(--border);
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .message-input {
            flex: 1;
            border-radius: 25px;
            padding: 12px 20px;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
            font-size: 15px;
        }
        
        .message-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        
        .send-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, #0b5ed7 100%);
            border: none;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .send-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
        }
        
        .no-chat-selected {
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--gray);
            padding: 40px;
            text-align: center;
        }
        
        .no-chat-icon {
            font-size: 80px;
            color: var(--light-gray);
            margin-bottom: 20px;
        }
        
        .no-chat-selected h4 {
            color: var(--gray);
            margin-bottom: 10px;
            font-weight: 500;
        }
        
        .no-chat-selected p {
            max-width: 300px;
        }
        
        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--light);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--light-gray);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--gray);
        }
        
        .online-dot {
            width: 10px;
            height: 10px;
            background: #28a745;
            border-radius: 50%;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .typing-indicator {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 10px 15px;
            background: white;
            border-radius: 15px;
            border: 1px solid var(--border);
            align-self: flex-start;
            width: fit-content;
            margin-bottom: 5px;
        }
        
        .typing-dot {
            width: 8px;
            height: 8px;
            background: var(--gray);
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }
        
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }
        
        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-5px); }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-11 col-xl-10 chat-container">
            <div class="row h-100">

                <!-- LEFT USERS PANEL -->
                <div class="col-md-4 col-lg-3 users">
                    <h5 class="users-header">
                        <i class="fas fa-users me-2"></i>Chat Users
                    </h5>
                    @foreach($users as $u)
                        <a href="{{ route('chat.index',['user'=>$u->id]) }}"
                           class="user-list-item {{ request('user')==$u->id?'active':'' }}">
                            <div class="user-avatar">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <div class="user-info">
                                <div class="user-name">{{ $u->name }}</div>
                                <div class="user-status">Online</div>
                            </div>
                            <div class="online-dot"></div>
                        </a>
                    @endforeach
                </div>

                <!-- RIGHT CHAT PANEL -->
                <div class="col-md-8 col-lg-9 d-flex flex-column p-0">
                    @if($selectedUser)
                        <!-- Chat Header -->
                        <div class="chat-header">
                            <div class="selected-user-avatar">
                                {{ strtoupper(substr($selectedUser->name, 0, 1)) }}
                            </div>
                            <div class="selected-user-info">
                                <h5>{{ $selectedUser->name }}</h5>
                                <div class="status">
                                    <i class="fas fa-circle me-1" style="font-size: 10px;"></i>
                                    Online
                                </div>
                            </div>
                        </div>

                        <!-- Messages Area -->
                        <div id="messages" class="chat-box">
                            @foreach($messages as $m)
                                <div class="message {{ $m->sender_id==auth()->id()?'me':'other' }}">
                                    {{ $m->message }}
                                    <span class="message-time">
                                        {{ $m->created_at->format('h:i A') }}
                                    </span>
                                </div>
                            @endforeach
                            <!-- Typing indicator would go here -->
                            <!-- <div class="typing-indicator" id="typingIndicator" style="display:none;">
                                <div class="typing-dot"></div>
                                <div class="typing-dot"></div>
                                <div class="typing-dot"></div>
                            </div> -->
                        </div>

                        <!-- Message Input -->
                        <div class="input-container">
                            <input type="text" 
                                   id="message" 
                                   class="form-control message-input" 
                                   placeholder="Type your message here..." 
                                   autocomplete="off">
                            <button class="send-btn" id="sendBtn">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    @else
                        <!-- No Chat Selected -->
                        <div class="no-chat-selected">
                            <div class="no-chat-icon">
                                <i class="fas fa-comments"></i>
                            </div>
                            <h4>Welcome to Chat</h4>
                            <p class="text-muted">Select a user from the left panel to start a conversation</p>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@if($selectedUser)
<script>
let receiverId = {{ $selectedUser->id }};
let lastId = {{ $messages->last()->id ?? 0 }};

// Send message on Enter key or button click
function sendMessage() {
    let messageInput = $('#message');
    let message = messageInput.val().trim();
    
    if(message === '') return;
    
    // Disable input while sending
    messageInput.prop('disabled', true);
    
    $.post("{{ route('chat.send') }}", {
        _token: "{{ csrf_token() }}",
        receiver_id: receiverId,
        message: message
    }, res => {
        // Append sent message
        let now = new Date();
        let timeString = now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        
        $('#messages').append(`
            <div class="message me">
                ${message}
                <span class="message-time">${timeString}</span>
            </div>
        `);
        
        // Clear input and re-enable
        messageInput.val('').prop('disabled', false);
        lastId = res.id;
        
        // Scroll to bottom
        scrollToBottom();
    }).fail(() => {
        messageInput.prop('disabled', false);
        alert('Failed to send message. Please try again.');
    });
}

// Scroll to bottom of chat
function scrollToBottom() {
    let chatBox = $('.chat-box');
    chatBox.scrollTop(chatBox[0].scrollHeight);
}

// Event Listeners
$('#message').keypress(function(e) {
    if(e.which === 13 && !e.shiftKey) {
        e.preventDefault();
        sendMessage();
    }
});

$('#sendBtn').click(sendMessage);

// Fetch new messages
function fetchMessages() {
    $.get("{{ url('/fetch-messages') }}/" + receiverId, msgs => {
        msgs.forEach(m => {
            if(m.id > lastId) {
                let isMe = m.sender_id == {{ auth()->id() }};
                let time = new Date(m.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                
                $('#messages').append(`
                    <div class="message ${isMe ? 'me' : 'other'}">
                        ${m.message}
                        <span class="message-time">${time}</span>
                    </div>
                `);
                
                lastId = m.id;
                
                // Only auto-scroll if user is near bottom
                let chatBox = $('.chat-box');
                let isNearBottom = chatBox[0].scrollHeight - chatBox.scrollTop() - chatBox.innerHeight() < 100;
                
                if(isNearBottom) {
                    scrollToBottom();
                }
            }
        });
    });
}

// Initialize scroll to bottom
setTimeout(scrollToBottom, 100);

// Fetch messages every 2 seconds
setInterval(fetchMessages, 2000);
</script>
@endif

</body>
</html>