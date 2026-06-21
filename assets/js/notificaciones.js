/**
 * Alertas en navegador y suscripción push (MiSaludPlus+)
 */
(function () {
  const token = localStorage.getItem('token');
  if (!token) return;

  const BASE = '/MiSaludPlus';
  const POLL_MS = 30000;

  function urlBase64ToUint8Array(base64String) {
    const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
    const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
    const raw = atob(base64);
    const arr = new Uint8Array(raw.length);
    for (let i = 0; i < raw.length; ++i) arr[i] = raw.charCodeAt(i);
    return arr;
  }

  async function mostrarNotificacion(item) {
    if (!('Notification' in window) || Notification.permission !== 'granted') {
      return;
    }
    const titulo = (item.icono || '🔔') + ' ' + item.titulo;
    const n = new Notification(titulo, {
      body: item.mensaje,
      icon: BASE + '/assets/img/icon-192.png',
      tag: 'msp-rem-' + item.id,
      requireInteraction: false,
    });
    n.onclick = () => {
      window.focus();
      window.location.href = BASE + '/pages/habitos.php';
      n.close();
    };

    await fetch(BASE + '/api/notificaciones/marcar.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Authorization: 'Bearer ' + token,
      },
      body: JSON.stringify({ recordatorio_id: item.id, canal: 'navegador' }),
    });
  }

  async function revisarPendientes() {
    try {
      const res = await fetch(BASE + '/api/notificaciones/pendientes.php?canal=navegador', {
        headers: { Authorization: 'Bearer ' + token },
      });
      const data = await res.json();
      if (!data.pendientes || !data.pendientes.length) return;

      if (Notification.permission === 'granted') {
        for (const item of data.pendientes) {
          await mostrarNotificacion(item);
        }
      } else if (Notification.permission !== 'denied') {
        const p = await Notification.requestPermission();
        if (p === 'granted') {
          for (const item of data.pendientes) {
            await mostrarNotificacion(item);
          }
        }
      }
    } catch (e) {
      console.warn('MSP notificaciones:', e);
    }
  }

  async function registrarServiceWorker() {
    if (!('serviceWorker' in navigator)) return null;
    try {
      return await navigator.serviceWorker.register(BASE + '/sw.js', { scope: BASE + '/' });
    } catch (e) {
      console.warn('Service Worker:', e);
      return null;
    }
  }

  async function suscribirPush() {
    if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
      alert('Push no soportado en este navegador');
      return false;
    }

    const vapidRes = await fetch(BASE + '/api/notificaciones/vapid-public.php');
    const vapidData = await vapidRes.json();
    if (!vapidData.habilitado || !vapidData.publicKey) {
      alert('Push no configurado en el servidor. Edita config/push.php con claves VAPID.');
      return false;
    }

    const perm = await Notification.requestPermission();
    if (perm !== 'granted') return false;

    const reg = await registrarServiceWorker();
    if (!reg) return false;

    let sub = await reg.pushManager.getSubscription();
    if (!sub) {
      sub = await reg.pushManager.subscribe({
        userVisibleOnly: true,
        applicationServerKey: urlBase64ToUint8Array(vapidData.publicKey),
      });
    }

    const res = await fetch(BASE + '/api/notificaciones/push-subscribe.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Authorization: 'Bearer ' + token,
      },
      body: JSON.stringify({ subscription: sub.toJSON() }),
    });
    const data = await res.json();
    return !!data.mensaje;
  }

  window.MSPNotificaciones = {
    revisar: revisarPendientes,
    suscribirPush,
    solicitarPermiso: () => Notification.requestPermission(),
  };

  registrarServiceWorker();
  revisarPendientes();
  setInterval(revisarPendientes, POLL_MS);
})();
