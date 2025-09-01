<div id="chat-widget">
  <button id="chat-toggle" class="chat-btn">💬</button>
  <div id="chat-box" class="chat-box hidden">
    <div class="chat-header">Assistente Aurora</div>
    <div id="chat-messages" class="chat-messages"></div>
    <input type="text" id="chat-input" placeholder="Digite sua mensagem..." />
  </div>
</div>

<style>
#chat-widget { position: fixed; bottom: 20px; right: 20px; font-family: sans-serif; }
.chat-btn { background: linear-gradient(90deg, #1e3a8a, #f97316); color: white; border: none; border-radius: 50%; padding: 15px; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,.3); }
.chat-box { width: 300px; height: 400px; background: #1f2937; color: white; border-radius: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,.4); display: flex; flex-direction: column; }
.chat-header { padding: 10px; font-weight: bold; background: linear-gradient(90deg,#1e3a8a,#f97316); border-radius: 1rem 1rem 0 0; }
.chat-messages { flex: 1; overflow-y: auto; padding: 10px; }
.chat-messages .user { text-align: right; margin: 5px; }
.chat-messages .bot { text-align: left; margin: 5px; }
#chat-input { border: none; padding: 10px; border-radius: 0 0 1rem 1rem; outline: none; }
.hidden { display: none; }
</style>

<script>
document.getElementById('chat-toggle').addEventListener('click', () => {
  document.getElementById('chat-box').classList.toggle('hidden');
});
document.getElementById('chat-input').addEventListener('keypress', (e) => {
  if (e.key === 'Enter') {
    const msg = e.target.value;
    e.target.value = '';
    const chat = document.getElementById('chat-messages');
    chat.innerHTML += `<div class="user"><b>Você:</b> ${msg}</div>`;
    fetch('/ChatController.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'message=' + encodeURIComponent(msg)
    }).then(r => r.json()).then(data => {
      chat.innerHTML += `<div class="bot"><b>Aurora:</b> ${data.reply}</div>`;
      chat.scrollTop = chat.scrollHeight;
    });
  }
});
</script>
