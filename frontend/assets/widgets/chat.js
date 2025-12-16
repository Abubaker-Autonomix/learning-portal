// frontend/assets/widgets/chat.js

function initChat() {
    const chatBtn = document.createElement('button');
    chatBtn.className = 'fixed bottom-6 right-6 w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full shadow-lg flex items-center justify-center text-white z-50 hover:scale-110 transition-transform';
    chatBtn.innerHTML = '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>';
    chatBtn.onclick = toggleChat;
    document.body.appendChild(chatBtn);

    const chatWindow = document.createElement('div');
    chatWindow.id = 'chat-window';
    chatWindow.className = 'fixed bottom-24 right-6 w-80 h-96 bg-white dark:bg-gray-800 rounded-2xl shadow-2xl z-50 flex flex-col hidden overflow-hidden scale-0 transition-transform origin-bottom-right border border-gray-100 dark:border-gray-700';
    chatWindow.innerHTML = `
        <div class="h-16 bg-gray-100 dark:bg-gray-700 flex items-center px-4 border-b border-gray-200 dark:border-gray-600">
            <h3 class="font-bold text-gray-800 dark:text-white">Lumina AI Tutor</h3>
        </div>
        <div id="chat-messages" class="flex-1 p-4 overflow-y-auto space-y-4">
            <div class="flex"><div class="bg-gray-200 dark:bg-gray-700 p-3 rounded-lg rounded-tl-none max-w-[80%] text-sm">Hello! How can I help you today?</div></div>
        </div>
        <div class="p-3 border-t border-gray-200 dark:border-gray-700 flex">
            <input type="text" id="chat-input" class="flex-1 border dark:border-gray-600 rounded-l-lg px-3 py-2 outline-none dark:bg-gray-900 dark:text-white" placeholder="Ask something...">
            <button onclick="sendChat()" class="bg-indigo-600 text-white px-4 rounded-r-lg hover:bg-indigo-700">Send</button>
        </div>
    `;
    document.body.appendChild(chatWindow);
}

function toggleChat() {
    const w = document.getElementById('chat-window');
    w.classList.toggle('hidden');
    w.classList.toggle('scale-0');
}

async function sendChat() {
    const input = document.getElementById('chat-input');
    const msg = input.value.trim();
    if (!msg) return;

    const box = document.getElementById('chat-messages');

    // User Msg
    box.innerHTML += `<div class="flex justify-end"><div class="bg-indigo-600 text-white p-3 rounded-lg rounded-tr-none max-w-[80%] text-sm">${msg}</div></div>`;
    input.value = '';
    box.scrollTop = box.scrollHeight;

    // AI Reply
    const res = await fetch('../../backend/ai_chat.php', {
        method: 'POST',
        body: JSON.stringify({ message: msg })
    });
    const data = await res.json();

    box.innerHTML += `<div class="flex"><div class="bg-gray-200 dark:bg-gray-700 p-3 rounded-lg rounded-tl-none max-w-[80%] text-sm">${data.reply}</div></div>`;
    box.scrollTop = box.scrollHeight;
}

initChat();
