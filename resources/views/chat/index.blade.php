<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Мої чати</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .chat-container {
            height: 100vh;
            display: flex;
        }
        .chats-list {
            width: 350px;
            border-right: 1px solid #e0e0e0;
            background: #f8f9fa;
            display: flex;
            flex-direction: column;
        }
        .chat-area {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .chat-header {
            background: #007bff;
            color: white;
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        .messages-container {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
            background: white;
        }
        .chat-item {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            cursor: pointer;
            transition: background 0.2s;
        }
        .chat-item:hover, .chat-item.active {
            background: #e9ecef;
        }
        .empty-state {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
        }
        .search-results {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #e0e0e0;
            background: white;
            position: absolute;
            width: 100%;
            z-index: 1000;
            display: none;
        }
        .search-result-item {
            padding: 10px 15px;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
        }
        .search-result-item:hover {
            background: #f8f9fa;
        }
        .message {
            margin-bottom: 15px;
            padding: 10px 15px;
            border-radius: 15px;
            max-width: 70%;
        }
        .own-message {
            background: #007bff;
            color: white;
            margin-left: auto;
            border-radius: 15px 15px 0 15px;
        }
        .other-message {
            background: #f8f9fa;
            margin-right: auto;
            border: 1px solid #e0e0e0;
            border-radius: 15px 15px 15px 0;
        }
    </style>
</head>
<body>
<div class="chat-container">
    <!-- Список чатів зліва -->
    <div class="chats-list">
        <div class="chat-header">
            <h5 class="mb-3">💬 Мої чати</h5>

            <!-- Пошук користувачів -->
            <div class="position-relative">
                <input type="text"
                       id="userSearch"
                       class="form-control form-control-sm"
                       placeholder="🔍 Пошук користувачів..."
                       autocomplete="off">
                <div class="search-results" id="searchResults"></div>
            </div>
        </div>

        <!-- Список існуючих чатів -->
        <div style="flex: 1; overflow-y: auto;" id="chatsList">
            @if($chats->count() > 0)
                @foreach($chats as $chat)
                    <div class="chat-item" onclick="loadChat({{ $chat->id }}, this)">
                        <strong>{{ $chat->name }}</strong>
                        <div class="text-muted small">{{ $chat->email }}</div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <div class="text-center">
                        <div class="fs-1 mb-3">💬</div>
                        <p>У вас ще немає чатів</p>
                        <small class="text-muted">Знайдіть користувача вище</small>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Область чату справа -->
    <div class="chat-area" id="chatArea">
        <div class="chat-header text-center">
            <h5 class="mb-0">Оберіть чат</h5>
        </div>
        <div class="empty-state" id="emptyChat">
            <div class="text-center">
                <div class="fs-1 mb-3">👈</div>
                <p>Оберіть чат зі списку зліва</p>
                <small class="text-muted">або знайдіть нового користувача</small>
            </div>
        </div>

        <!-- Активний чат (прихований спочатку) -->
        <div id="activeChat" style="display: none;">
            <div class="chat-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0" id="activeChatUserName">Чат</h5>
                <button class="btn btn-sm btn-light" onclick="closeChat()">✕</button>
            </div>
            <div class="messages-container" id="messagesContainer"></div>
            <div style="padding: 15px; border-top: 1px solid #e0e0e0;">
                <form id="messageForm">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="message" class="form-control" placeholder="Напишіть повідомлення..." required>
                        <button type="submit" class="btn btn-primary">Надіслати</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let currentChatUserId = null;

    // Завантажити чат
    function loadChat(userId, element) {
        currentChatUserId = userId;

        // Підсвітка активного чату
        document.querySelectorAll('.chat-item').forEach(item => item.classList.remove('active'));
        if (element) element.classList.add('active');

        // Завантажити повідомлення
        fetch(`/chat/${userId}`)
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const messages = doc.querySelector('.messages-container');

                if (messages) {
                    document.getElementById('messagesContainer').innerHTML = messages.innerHTML;
                    document.getElementById('activeChatUserName').textContent = `Чат з ${element.querySelector('strong').textContent}`;

                    // Показати активний чат
                    document.getElementById('emptyChat').style.display = 'none';
                    document.getElementById('activeChat').style.display = 'block';

                    // Прокрутити до низу
                    const container = document.getElementById('messagesContainer');
                    container.scrollTop = container.scrollHeight;

                    // ДОДАТИ ПРОСТІ ОБРОБНИКИ
                    setupMessageHandlers();
                }
            });
    }

    // Закрити чат
    function closeChat() {
        document.getElementById('emptyChat').style.display = 'flex';
        document.getElementById('activeChat').style.display = 'none';
        document.querySelectorAll('.chat-item').forEach(item => item.classList.remove('active'));
        currentChatUserId = null;
    }

    // ПРОСТЕ ДОДАВАННЯ ОБРОБНИКІВ
    function setupMessageHandlers() {
        const messageForm = document.getElementById('messageForm');
        const messageInput = document.querySelector('#messageForm input[name="message"]');
        const submitButton = document.querySelector('#messageForm button[type="submit"]');

        // Обробник форми
        messageForm.onsubmit = function(e) {
            e.preventDefault();
            sendMessage();
        };

        // Обробник кнопки
        submitButton.onclick = function(e) {
            e.preventDefault();
            sendMessage();
        };

        // Обробник Enter
        messageInput.onkeypress = function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                sendMessage();
            }
        };

        console.log('Обробники встановлені!');
    }

    // Функція відправки повідомлення
    // Функція відправки повідомлення
    function sendMessage() {
        if (!currentChatUserId) {
            alert('Оберіть чат спочатку');
            return;
        }

        const messageInput = document.querySelector('#messageForm input[name="message"]');
        const message = messageInput.value.trim();

        if (!message) return;

        console.log('Відправляємо:', message);

        const formData = new FormData();
        formData.append('message', message);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

        fetch(`/chat/${currentChatUserId}/send`, {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                console.log('Відповідь:', data);
                if (data.success) {
                    messageInput.value = '';
                    // Оновити чат
                    const activeElement = document.querySelector('.chat-item.active');
                    if (activeElement) {
                        loadChat(currentChatUserId, activeElement);
                    }
                } else {
                    alert('Помилка: ' + (data.error || 'Невідома помилка'));
                }
            })
            .catch(error => {
                console.error('Помилка:', error);
                alert('Помилка мережі');
            });
    }

    // Пошук користувачів
    document.getElementById('userSearch').addEventListener('input', function(e) {
        const searchTerm = e.target.value;
        const resultsContainer = document.getElementById('searchResults');

        if (searchTerm.length < 2) {
            resultsContainer.style.display = 'none';
            return;
        }

        fetch(`/chat/search-users?search=${encodeURIComponent(searchTerm)}`)
            .then(response => response.json())
            .then(users => {
                if (users.length > 0) {
                    resultsContainer.innerHTML = users.map(user => `
                            <div class="search-result-item" onclick="startChat(${user.id}, '${user.name.replace(/'/g, "\\'")}')">
                                <strong>${user.name}</strong><br>
                                <small class="text-muted">${user.email}</small>
                            </div>
                        `).join('');
                    resultsContainer.style.display = 'block';
                } else {
                    resultsContainer.innerHTML = '<div class="search-result-item text-muted">Користувачів не знайдено</div>';
                    resultsContainer.style.display = 'block';
                }
            });
    });

    // Почати новий чат
    function startChat(userId, userName) {
        document.getElementById('searchResults').style.display = 'none';
        document.getElementById('userSearch').value = '';

        // Додати в список чатів
        const chatsList = document.getElementById('chatsList');
        const chatItem = document.createElement('div');
        chatItem.className = 'chat-item';
        chatItem.innerHTML = `<strong>${userName}</strong><div class="text-muted small">Новий чат</div>`;
        chatItem.onclick = function() { loadChat(userId, this); };
        chatsList.appendChild(chatItem);

        // Завантажити чат
        loadChat(userId, chatItem);
    }

    // Сховати результати пошуку
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.position-relative')) {
            document.getElementById('searchResults').style.display = 'none';
        }
    });

    // Авто-оновлення активного чату
    setInterval(() => {
        if (currentChatUserId) {
            const activeElement = document.querySelector('.chat-item.active');
            if (activeElement) {
                loadChat(currentChatUserId, activeElement);
            }
        }
    }, 3000);

    console.log('JavaScript завантажено!');
</script>
</body>
</html>
