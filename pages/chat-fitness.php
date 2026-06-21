<?php include __DIR__ . '/../includes/header.php'; ?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600&family=Syne:wght@700;800&display=swap');

  .chat-wrap {
    max-width: 780px;
    margin: 0 auto;
    padding: 30px 20px;
  }

  .chat-header {
    text-align: center;
    margin-bottom: 28px;
  }

  .chat-header h1 {
    font-family: 'Syne', sans-serif;
    font-size: 2rem;
    color: #1a1a2e;
    margin-bottom: 6px;
  }

  .chat-header h1 span { color: #2ecc71; }

  .chat-header p {
    color: #888;
    font-size: 0.9rem;
  }

  .chat-box {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 4px 24px rgba(0,0,0,0.08);
    overflow: hidden;
  }

  .chat-messages {
    height: 460px;
    overflow-y: auto;
    padding: 24px;
    display: flex;
    flex-direction: column;
    gap: 16px;
    scroll-behavior: smooth;
  }

  .chat-messages::-webkit-scrollbar { width: 4px; }
  .chat-messages::-webkit-scrollbar-thumb { background: #e0e0e0; border-radius: 4px; }

  .msg {
    display: flex;
    gap: 10px;
    align-items: flex-start;
    animation: fadeUp 0.3s ease;
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .msg.user { flex-direction: row-reverse; }

  .avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
  }

  .avatar.bot { background: #e8f5ee; }
  .avatar.user-av { background: #2ecc71; color: white; font-size: 0.8rem; font-weight: 600; }

  .bubble {
    max-width: 75%;
    padding: 12px 16px;
    border-radius: 16px;
    font-size: 0.9rem;
    line-height: 1.6;
    font-family: 'Space Grotesk', sans-serif;
  }

  .msg.bot .bubble {
    background: #f4f7f6;
    color: #1a1a2e;
    border-bottom-left-radius: 4px;
  }

  .msg.user .bubble {
    background: #2ecc71;
    color: white;
    border-bottom-right-radius: 4px;
  }

  .bubble.typing span {
    display: inline-block;
    width: 7px; height: 7px;
    background: #aaa;
    border-radius: 50%;
    animation: bounce 1.2s infinite;
    margin: 0 2px;
  }

  .bubble.typing span:nth-child(2) { animation-delay: 0.2s; }
  .bubble.typing span:nth-child(3) { animation-delay: 0.4s; }

  @keyframes bounce {
    0%, 80%, 100% { transform: translateY(0); }
    40%           { transform: translateY(-6px); }
  }

  .chat-footer {
    border-top: 1px solid #f0f0f0;
    padding: 16px 20px;
    display: flex;
    gap: 10px;
    align-items: center;
    background: #fafafa;
  }

  .chat-footer input {
    flex: 1;
    border: 1.5px solid #e0e0e0;
    border-radius: 12px;
    padding: 12px 16px;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 0.9rem;
    outline: none;
    transition: border-color 0.2s;
    background: white;
    margin: 0;
  }

  .chat-footer input:focus { border-color: #2ecc71; }

  .chat-footer button {
    background: #2ecc71;
    color: white;
    border: none;
    border-radius: 12px;
    padding: 12px 20px;
    cursor: pointer;
    font-size: 1.1rem;
    transition: background 0.2s, transform 0.1s;
  }

  .chat-footer button:hover  { background: #27ae60; }
  .chat-footer button:active { transform: scale(0.96); }
  .chat-footer button:disabled { background: #ccc; cursor: not-allowed; }

  .sugerencias {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    padding: 0 24px 16px;
  }

  .sug-btn {
    background: #e8f5ee;
    color: #1a7a4a;
    border: none;
    border-radius: 20px;
    padding: 6px 14px;
    font-size: 0.8rem;
    cursor: pointer;
    font-family: 'Space Grotesk', sans-serif;
    transition: background 0.2s;
  }

  .sug-btn:hover { background: #c8ecd8; }
</style>

<div class="chat-wrap">
  <div class="chat-header">
    <h1>Chat <span>Fitness</span> IA</h1>
    <p>Tu asistente personal de salud y bienestar — pregunta lo que quieras</p>
  </div>

  <div class="chat-box">
    <div class="chat-messages" id="mensajes">
      <div class="msg bot">
        <div class="avatar bot">🏋️</div>
        <div class="bubble">
          ¡Hola! Soy tu asistente fitness de MiSaludPlus+. Puedo ayudarte con rutinas de ejercicio, nutrición, hidratación, descanso y hábitos saludables. ¿En qué te puedo ayudar hoy?
        </div>
      </div>
    </div>

    <div class="sugerencias">
      <button type="button" class="sug-btn" onclick="preguntar('¿Qué ejercicios puedo hacer en casa sin equipos?')">💪 Ejercicios en casa</button>
      <button type="button" class="sug-btn" onclick="preguntar('¿Cuánta agua debo tomar al día?')">💧 Hidratación</button>
      <button type="button" class="sug-btn" onclick="preguntar('¿Qué debo comer antes de entrenar?')">🍎 Nutrición</button>
      <button type="button" class="sug-btn" onclick="preguntar('¿Cómo mejorar mi calidad de sueño?')">😴 Descanso</button>
      <button type="button" class="sug-btn" onclick="preguntar('Dame una rutina de 30 minutos para principiantes')">🔥 Rutina básica</button>
    </div>

    <div class="chat-footer">
      <input type="text" id="inputMsg" placeholder="Escribe tu pregunta sobre fitness o salud..."
             onkeydown="if(event.key==='Enter') enviar()">
      <button type="button" id="btnEnviar" onclick="enviar()">➤</button>
    </div>
  </div>
</div>

<script>
const token = localStorage.getItem('token');
if (!token) window.location.href = '/MiSaludPlus/pages/login.php';

const historial = [
  {
    role: "user",
    content: "Eres FitBot, el asistente de salud y fitness de MiSaludPlus+. Responde SIEMPRE en español. Solo responde preguntas sobre: ejercicio, nutrición, hidratación, descanso, hábitos saludables, pérdida de peso, ganancia muscular y bienestar general. Si preguntan algo que no es de salud/fitness, redirige amablemente al tema. Sé motivador, claro y práctico. Usa listas cuando sea útil. Máximo 200 palabras por respuesta."
  },
  {
    role: "assistant",
    content: "Entendido, estoy listo para ayudarte con todo lo relacionado a fitness y salud."
  }
];

async function enviar() {
  const input = document.getElementById('inputMsg');
  const texto = input.value.trim();
  if (!texto) return;
  preguntar(texto);
  input.value = '';
}

async function preguntar(texto) {
  const contenedor = document.getElementById('mensajes');
  const btn = document.getElementById('btnEnviar');

  // Mostrar mensaje del usuario
  contenedor.innerHTML += `
    <div class="msg user">
      <div class="avatar user-av">TÚ</div>
      <div class="bubble">${escHtml(texto)}</div>
    </div>`;

  // Mostrar typing
  const typingId = 'typing-' + Date.now();
  contenedor.innerHTML += `
    <div class="msg bot" id="${typingId}">
      <div class="avatar bot">🏋️</div>
      <div class="bubble typing"><span></span><span></span><span></span></div>
    </div>`;

  contenedor.scrollTop = contenedor.scrollHeight;
  btn.disabled = true;
  document.getElementById('inputMsg').disabled = true;

  historial.push({ role: "user", content: texto });

  try {
    const res = await fetch("/MiSaludPlus/api/chat/fitness.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Authorization": "Bearer " + token
      },
      body: JSON.stringify({
        model: "claude-sonnet-4-20250514",
        max_tokens: 1000,
        system: "Eres FitBot, el asistente de salud y fitness de MiSaludPlus+. Responde SIEMPRE en español. Solo responde sobre: ejercicio, nutrición, hidratación, descanso, hábitos saludables, pérdida de peso, ganancia muscular y bienestar general. Si preguntan algo fuera del tema, redirige amablemente. Sé motivador, claro y práctico. Usa listas cuando sea útil. Máximo 200 palabras.",
        messages: historial.filter(m => m.role === "user" || m.role === "assistant").slice(-10)
      })
    });

    const data = await res.json();
    let respuesta;
    if (data.error) {
      respuesta = typeof data.error === "string" ? data.error : (data.error.message || "Error del servidor");
    } else {
      respuesta = data.content?.[0]?.text || "No pude obtener respuesta, intenta de nuevo.";
    }

    historial.push({ role: "assistant", content: respuesta });

    document.getElementById(typingId).remove();

    contenedor.innerHTML += `
      <div class="msg bot">
        <div class="avatar bot">🏋️</div>
        <div class="bubble">${formatear(respuesta)}</div>
      </div>`;

  } catch (e) {
    document.getElementById(typingId).remove();
    contenedor.innerHTML += `
      <div class="msg bot">
        <div class="avatar bot">🏋️</div>
        <div class="bubble" style="color:#e74c3c;">
          Hubo un error al conectar. Verifica tu conexión e intenta de nuevo.
        </div>
      </div>`;
  }

  btn.disabled = false;
  document.getElementById('inputMsg').disabled = false;
  document.getElementById('inputMsg').focus();
  contenedor.scrollTop = contenedor.scrollHeight;
}

function escHtml(text) {
  return text.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

function formatear(text) {
  return escHtml(text)
    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
    .replace(/\*(.*?)\*/g, '<em>$1</em>')
    .replace(/^- (.+)$/gm, '• $1')
    .replace(/\n/g, '<br>');
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
