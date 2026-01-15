<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chat with {{ $user->name }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f0f2f5;
        }
        .chat-box{
            height:400px;
            overflow-y:auto;
            background:#ffffff;
            padding:15px;
            border-radius:6px;
        }
        .message-me{
            text-align:right;
        }
        .message-me span{
            background:#0d6efd;
            color:#fff;
            padding:6px 10px;
            border-radius:10px;
            display:inline-block;
            max-width:70%;
        }
        .message-other span{
            background:#e9ecef;
            padding:6px 10px;
            border-radius:10px;
            display:inline-block;
            max-width:70%;
        }
    </style>
</head>
<body>
 
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <strong>Chat with {{ $user->name }}</strong>
            <a href="{{ route('chat.users') }}" class="btn btn-sm btn-secondary float-end">Back</a>
        </div>

        <div class="card-body chat-box" id="messages">
            @foreach($messages as $msg)
                <div class="mb-2 {{ $msg->sender_id == auth()->id() ? 'message-me' : 'message-other' }}">
                    <span>{{ $msg->message }}</span>
                </div>
            @endforeach
        </div>

        <div class="card-footer">
            <div class="input-group">
                <input type="text" id="message" class="form-control" placeholder="Type a message...">
                <button class="btn btn-primary" id="send">Send</button>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let receiverId = {{ $user->id }};
let lastMessageId = {{ $messages->last()->id ?? 0 }};

// SEND MESSAGE (already working)
$('#send').click(function () {
    let message = $('#message').val().trim();
    if(message === '') return;

    $.post("{{ route('chat.send') }}", {
        _token: "{{ csrf_token() }}",
        receiver_id: receiverId,
        message: message
    }, function (res) {

        $('#messages').append(`
            <div class="mb-2 message-me">
                <span>${res.message}</span>
            </div>
        `);

        lastMessageId = res.id;
        $('#message').val('');
        scrollBottom();
    });
});

// ENTER KEY
$('#message').keypress(function(e){
    if(e.which === 13){
        $('#send').click();
    }
});

// REAL-TIME FETCH (EVERY 2 SECONDS)
setInterval(fetchMessages, 2000);

function fetchMessages()
{
    $.get("{{ url('/fetch-messages') }}/" + receiverId, function (messages) {

        messages.forEach(function(msg){
            if(msg.id > lastMessageId){

                let html = `
                    <div class="mb-2 ${msg.sender_id == {{ auth()->id() }} ? 'message-me' : 'message-other'}">
                        <span>${msg.message}</span>
                    </div>
                `;

                $('#messages').append(html);
                lastMessageId = msg.id;
                scrollBottom();
            }
        });
    });
}

function scrollBottom(){
    $('#messages').scrollTop($('#messages')[0].scrollHeight);
}
</script>


</body>
</html>
