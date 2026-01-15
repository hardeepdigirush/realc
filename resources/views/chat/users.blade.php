<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{ background:#f0f2f5; }
        .avatar{
            width:42px;height:42px;
            display:flex;align-items:center;justify-content:center;
            font-weight:bold;
        }
        .last-msg{
            font-size:13px;color:#6c757d;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <strong>Users</strong>
        </div>

        <div class="list-group list-group-flush" id="users-list">
            @foreach($users as $user)
                <a href="{{ route('chat.start', $user->id) }}"
                   class="list-group-item d-flex align-items-center justify-content-between">

                    <div class="d-flex align-items-center">
                        <div class="avatar bg-primary text-white rounded-circle me-3">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>

                        <div>
                            <strong>{{ $user->name }}</strong><br>
                            <span class="last-msg">
                                {{ $user->last_message ?? 'No messages yet' }}
                            </span>
                        </div>
                    </div>

                    <div class="text-end">
                        @if($user->total_messages > 0)
                            <span class="badge bg-success">
                                {{ $user->total_messages }}
                            </span>
                        @endif
                        <div class="small text-muted">
                            {{ $user->last_message_time }}
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
setInterval(function () {
    $.get("{{ route('chat.users.refresh') }}", function (html) {
        let newList = $(html).find('#users-list').html();
        $('#users-list').html(newList);
    });
}, 2000);
</script>

</body>
</html>
