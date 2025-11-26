<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Чат з {{ $otherUser->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f8f9fa;
        }
        .chat-container {
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .chat-header {
            background: #007bff;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 1.2em;
        }
        .messages-container {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
            background: white;
        }
        .own-message {
            background: #007bff;
            color: white;
            margin-left: 20%;
            padding: 10px 15px;
            border-radius: 15px 15px 0 15px;
            margin-bottom: 10px;
        }
        .other-message {
            background: #f8f9fa;
            margin-right: 20%;
            padding: 10px 15px;
            border-radius: 15px 15px 15px 0;
            margin-bottom: 10px;
            border: 1px solid #e0e0e0;
        }
        .input-container {
            padding: 15px;
            background: white;
            border-top: 1px solid #e0e0e0;
        }
        .message-status {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 5px;
            font-size: 0.8em;
        }
    </style>
</head>
<body>
<div class="chat-container">
    <div class="chat-header">
        💬 Чат з {{ $otherUser->name }}
        <br>
        <small><a href="/chats" style="color: white; text-decoration: underline;">← До списку чатів</a></small>
    </div>

    <div class="messages-container" id="messagesContainer">
        @foreach($messages as $message)
            <div class="message @if($message->from_user_id == Auth::id()) own-message @else other-message @endif">
                <strong>{{ $message->sender->name }}:</strong>
                <p style="margin: 5px 0 0 0;">{{ html_entity_decode($message->message) }}</p>
                <div class="message-status">
                    <small style="opacity: 0.7;">{{ $message->created_at->format('H:i') }}</small>
                    @if($message->from_user_id == Auth::id())
                        <small style="opacity: 0.7;">
                            {{ $message->is_read ? '✅ Прочитано' : '🕒 Відправлено' }}
                        </small>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="input-container">
        <form action="{{ route('chat.send', $otherUser->id) }}" method="POST">
            @csrf
            <div class="input-group">
                <input type="text" name="message" class="form-control" placeholder="Напишіть повідомлення..." required>
                <button type="submit" class="btn btn-primary">Надіслати</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Автопрокрутка
    const container = document.getElementById('messagesContainer');
    container.scrollTop = container.scrollHeight;

    // Авто-оновлення
    setInterval(() => location.reload(), 2000);
</script>
</body>
</html>
