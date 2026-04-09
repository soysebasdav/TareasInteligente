document.addEventListener('DOMContentLoaded', () => {
  const formMessages = document.querySelectorAll('[data-auto-hide]');
  formMessages.forEach((element) => {
    const delay = parseInt(element.getAttribute('data-auto-hide'), 10);
    if (!Number.isNaN(delay) && delay > 0) {
      setTimeout(() => element.classList.add('is-hidden'), delay);
    }
  });

  const body = document.body;
  const timeoutMinutes = parseInt(body.dataset.sessionTimeoutMinutes || '0', 10);
  const logoutUrl = body.dataset.sessionLogoutUrl || '';
  const pingUrl = body.dataset.sessionPingUrl || '';
  const csrfToken = body.dataset.csrfToken || '';

  if (Number.isNaN(timeoutMinutes) || timeoutMinutes <= 0 || !logoutUrl || !pingUrl || !csrfToken) {
    return;
  }

  const timeoutMs = timeoutMinutes * 60 * 1000;
  const heartbeatIntervalMs = Math.max(15000, Math.min(60000, Math.floor(timeoutMs / 2)));

  let logoutTimer = null;
  let lastInteractionAt = Date.now();
  let heartbeatInFlight = false;

  const forceLogout = (reason = 'inactive') => {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = logoutUrl;
    form.style.display = 'none';

    const tokenInput = document.createElement('input');
    tokenInput.type = 'hidden';
    tokenInput.name = '_token';
    tokenInput.value = csrfToken;

    const reasonInput = document.createElement('input');
    reasonInput.type = 'hidden';
    reasonInput.name = 'reason';
    reasonInput.value = reason;

    form.appendChild(tokenInput);
    form.appendChild(reasonInput);
    document.body.appendChild(form);
    form.submit();
  };

  const scheduleLogout = () => {
    window.clearTimeout(logoutTimer);
    logoutTimer = window.setTimeout(() => {
      forceLogout('inactive');
    }, timeoutMs);
  };

  const sendHeartbeat = () => {
    if (heartbeatInFlight) {
      return;
    }

    heartbeatInFlight = true;

    fetch(pingUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: `_token=${encodeURIComponent(csrfToken)}`,
      keepalive: true
    }).catch(() => {
      // Si falla el ping, dejamos que el control server-side actúe en la próxima petición.
    }).finally(() => {
      heartbeatInFlight = false;
    });
  };

  const registerActivity = () => {
    lastInteractionAt = Date.now();
    scheduleLogout();
  };

  const events = ['click', 'keydown', 'mousedown', 'scroll', 'touchstart'];
  events.forEach((eventName) => {
    document.addEventListener(eventName, registerActivity, { passive: true });
  });

  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) {
      registerActivity();
    }
  });

  window.setInterval(() => {
    const now = Date.now();
    const isRecentlyActive = (now - lastInteractionAt) < timeoutMs;

    if (isRecentlyActive) {
      sendHeartbeat();
    }
  }, heartbeatIntervalMs);

  scheduleLogout();
});
