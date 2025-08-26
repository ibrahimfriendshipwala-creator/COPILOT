<?php
// index.php - Homepage
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Assistant - Home</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }
        .container {
            max-width: 800px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h1 {
            font-size: 2.5em;
            margin-bottom: 20px;
            color: #0078d4;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }
        p {
            font-size: 1.2em;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .capabilities {
            list-style: none;
            padding: 0;
            margin-bottom: 40px;
        }
        .capabilities li {
            font-size: 1.1em;
            margin: 10px 0;
            padding: 10px;
            background: #f0f8ff;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }
        .capabilities li:hover {
            transform: scale(1.05);
        }
        .btn {
            background: #0078d4;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-size: 1.2em;
            cursor: pointer;
            transition: background 0.3s, box-shadow 0.3s;
            box-shadow: 0 5px 15px rgba(0, 120, 212, 0.3);
        }
        .btn:hover {
            background: #005a9e;
            box-shadow: 0 8px 20px rgba(0, 120, 212, 0.4);
        }
        .nav-btn {
            margin-top: 20px;
            font-size: 1em;
            background: #28a745;
            padding: 10px 20px;
            border-radius: 50px;
            cursor: pointer;
            color: white;
            transition: background 0.3s;
        }
        .nav-btn:hover {
            background: #218838;
        }
        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }
            h1 {
                font-size: 2em;
            }
            p, .capabilities li {
                font-size: 1em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to Your AI-Powered Assistant</h1>
        <p>Inspired by Microsoft Copilot, this assistant helps you generate text, assist with tasks, and provide smart suggestions using a free AI API.</p>
        <ul class="capabilities">
            <li>✅ Generate creative text, code, or ideas</li>
            <li>✅ Assist with tasks like summarization or email writing</li>
            <li>✅ Chat in real-time for questions and answers</li>
            <li>✅ Save and manage conversation history</li>
        </ul>
        <button class="btn" onclick="goToChat()">Start Chatting</button>
        <button class="nav-btn" onclick="goToHistory()">View History</button>
    </div>
    <script>
        function goToChat() {
            window.location.href = 'chat.php';
        }
        function goToHistory() {
            window.location.href = 'history.php';
        }
    </script>
</body>
</html>
php<?php
// chat.php - Chat Interface
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Assistant - Chat</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e0f7fa 0%, #80deea 100%);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            color: #333;
        }
        .header {
            background: #0078d4;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 1.5em;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .chat-container {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
            width: 100%;
        }
        .message {
            margin: 10px 0;
            padding: 15px;
            border-radius: 20px;
            max-width: 70%;
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .user {
            background: #dcf8c6;
            align-self: flex-end;
            margin-left: auto;
        }
        .ai {
            background: #ffffff;
            align-self: flex-start;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }
        .input-container {
            display: flex;
            padding: 15px;
            background: white;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        }
        #userInput {
            flex: 1;
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 50px;
            font-size: 1em;
            margin-right: 10px;
            outline: none;
            transition: border 0.3s;
        }
        #userInput:focus {
            border: 1px solid #0078d4;
        }
        #sendBtn {
            background: #0078d4;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            cursor: pointer;
            transition: background 0.3s;
        }
        #sendBtn:hover {
            background: #005a9e;
        }
        .examples {
            text-align: center;
            margin: 20px 0;
        }
        .example-btn {
            background: #f0f8ff;
            border: 1px solid #0078d4;
            color: #0078d4;
            padding: 10px 20px;
            margin: 5px;
            border-radius: 50px;
            cursor: pointer;
            transition: background 0.3s, color 0.3s;
        }
        .example-btn:hover {
            background: #0078d4;
            color: white;
        }
        .nav-btn {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            margin: 10px auto;
            display: block;
            transition: background 0.3s;
        }
        .nav-btn:hover {
            background: #218838;
        }
        .save-btn {
            background: #ffc107;
            color: #333;
            padding: 5px 10px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 5px;
            font-size: 0.8em;
            transition: background 0.3s;
        }
        .save-btn:hover {
            background: #e0a800;
        }
        @media (max-width: 600px) {
            .input-container {
                flex-direction: column;
            }
            #userInput {
                margin-right: 0;
                margin-bottom: 10px;
            }
            #sendBtn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="header">AI Assistant Chat</div>
    <div class="chat-container" id="chatContainer"></div>
    <div class="examples">
        <button class="example-btn" onclick="sendMessage('Summarize this text: [paste text here]')">Summarize Text</button>
        <button class="example-btn" onclick="sendMessage('Write an email about [topic]')">Write Email</button>
        <button class="example-btn" onclick="sendMessage('Explain how AI works')">Explain AI</button>
        <button class="example-btn" onclick="sendMessage('Generate code for a simple website')">Code Assistance</button>
    </div>
    <div class="input-container">
        <input type="text" id="userInput" placeholder="Type your message here..." onkeydown="handleKeyDown(event)">
        <button id="sendBtn" onclick="sendMessage()">Send</button>
    </div>
    <button class="nav-btn" onclick="goToHome()">Back to Home</button>
    <button class="nav-btn" onclick="goToHistory()">View History</button>
    <script>
        const apiKey = 'AIzaSyB8Ep3xl7IPNWR-Q0eoWFtNDhtlM0PH9zM';
        const apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' + apiKey;
        const chatContainer = document.getElementById('chatContainer');
        const userInput = document.getElementById('userInput');

        function handleKeyDown(event) {
            if (event.key === 'Enter') {
                sendMessage();
            }
        }

        async function sendMessage(prompt = null) {
            const message = prompt || userInput.value.trim();
            if (!message) return;

            addMessage('user', message);
            userInput.value = '';
            saveToHistory({ role: 'user', content: message });

            try {
                const response = await fetch(apiUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        contents: [{ parts: [{ text: message }] }]
                    })
                });

                if (!response.ok) {
                    throw new Error('API request failed');
                }

                const data = await response.json();
                const aiResponse = data.candidates[0].content.parts[0].text.trim();
                addMessage('ai', aiResponse);
                saveToHistory({ role: 'ai', content: aiResponse });
            } catch (error) {
                addMessage('ai', 'Sorry, there was an error: ' + error.message);
            }
        }

        function addMessage(role, content) {
            const messageDiv = document.createElement('div');
            messageDiv.classList.add('message', role);
            messageDiv.innerHTML = `<p>${content}</p>`;
            if (role === 'ai') {
                const saveBtn = document.createElement('button');
                saveBtn.classList.add('save-btn');
                saveBtn.textContent = 'Save Response';
                saveBtn.onclick = () => saveResponse(content);
                messageDiv.appendChild(saveBtn);
            }
            chatContainer.appendChild(messageDiv);
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        function saveToHistory(message) {
            let history = JSON.parse(localStorage.getItem('chatHistory')) || [];
            history.push(message);
            localStorage.setItem('chatHistory', JSON.stringify(history));
        }

        function saveResponse(content) {
            let saved = JSON.parse(localStorage.getItem('savedResponses')) || [];
            saved.push(content);
            localStorage.setItem('savedResponses', JSON.stringify(saved));
            alert('Response saved!');
        }

        function loadChat() {
            const history = JSON.parse(localStorage.getItem('chatHistory')) || [];
            history.forEach(msg => addMessage(msg.role, msg.content));
        }

        function goToHome() {
            window.location.href = 'index.php';
        }

        function goToHistory() {
            window.location.href = 'history.php';
        }

        loadChat();
    </script>
</body>
</html>
php<?php
// history.php - History and Saved Responses
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Assistant - History</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            color: #333;
        }
        .header {
            background: #0078d4;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 1.5em;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .history-container {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
            width: 100%;
        }
        .section {
            margin-bottom: 40px;
        }
        h2 {
            font-size: 1.8em;
            margin-bottom: 20px;
            color: #0078d4;
        }
        .item {
            background: white;
            padding: 15px;
            margin: 10px 0;
            border-radius: 15px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            position: relative;
            transition: transform 0.3s;
        }
        .item:hover {
            transform: translateY(-5px);
        }
        .role {
            font-weight: bold;
            color: #28a745;
        }
        .actions {
            position: absolute;
            right: 15px;
            top: 15px;
        }
        .btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 10px;
            cursor: pointer;
            margin-left: 5px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #c82333;
        }
        .copy-btn {
            background: #0078d4;
        }
        .copy-btn:hover {
            background: #005a9e;
        }
        .nav-btn {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            margin: 10px auto;
            display: block;
            transition: background 0.3s;
        }
        .nav-btn:hover {
            background: #218838;
        }
        .clear-btn {
            background: #ffc107;
            color: #333;
            padding: 10px 20px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            margin: 20px auto;
            display: block;
            transition: background 0.3s;
        }
        .clear-btn:hover {
            background: #e0a800;
        }
        @media (max-width: 600px) {
            .item {
                padding: 10px;
            }
            .actions {
                position: static;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="header">Chat History & Saved Responses</div>
    <div class="history-container">
        <div class="section">
            <h2>Chat History</h2>
            <div id="historyList"></div>
            <button class="clear-btn" onclick="clearHistory()">Clear History</button>
        </div>
        <div class="section">
            <h2>Saved Responses</h2>
            <div id="savedList"></div>
            <button class="clear-btn" onclick="clearSaved()">Clear Saved</button>
        </div>
    </div>
    <button class="nav-btn" onclick="goToHome()">Back to Home</button>
    <button class="nav-btn" onclick="goToChat()">Go to Chat</button>
    <script>
        function loadHistory() {
            const history = JSON.parse(localStorage.getItem('chatHistory')) || [];
            const historyList = document.getElementById('historyList');
            historyList.innerHTML = '';
            history.forEach((msg, index) => {
                const item = document.createElement('div');
                item.classList.add('item');
                item.innerHTML = `
                    <span class="role">${msg.role.toUpperCase()}:</span> ${msg.content}
                    <div class="actions">
                        <button class="copy-btn btn" onclick="copyText('${msg.content}')">Copy</button>
                        <button class="btn" onclick="deleteItem('history', ${index})">Delete</button>
                    </div>
                `;
                historyList.appendChild(item);
            });
        }

        function loadSaved() {
            const saved = JSON.parse(localStorage.getItem('savedResponses')) || [];
            const savedList = document.getElementById('savedList');
            savedList.innerHTML = '';
            saved.forEach((content, index) => {
                const item = document.createElement('div');
                item.classList.add('item');
                item.innerHTML = `
                    ${content}
                    <div class="actions">
                        <button class="copy-btn btn" onclick="copyText('${content}')">Copy</button>
                        <button class="btn" onclick="deleteItem('saved', ${index})">Delete</button>
                    </div>
                `;
                savedList.appendChild(item);
            });
        }

        function copyText(text) {
            navigator.clipboard.writeText(text).then(() => alert('Copied to clipboard!'));
        }

        function deleteItem(type, index) {
            let data = JSON.parse(localStorage.getItem(type === 'history' ? 'chatHistory' : 'savedResponses')) || [];
            data.splice(index, 1);
            localStorage.setItem(type === 'history' ? 'chatHistory' : 'savedResponses', JSON.stringify(data));
            type === 'history' ? loadHistory() : loadSaved();
        }

        function clearHistory() {
            if (confirm('Clear all history?')) {
                localStorage.removeItem('chatHistory');
                loadHistory();
            }
        }

        function clearSaved() {
            if (confirm('Clear all saved responses?')) {
                localStorage.removeItem('savedResponses');
                loadSaved();
            }
        }

        function goToHome() {
            window.location.href = 'index.php';
        }

        function goToChat() {
            window.location.href = 'chat.php';
        }

        loadHistory();
        loadSaved();
    </script>
</body>
</html>
