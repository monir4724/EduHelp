import { api } from '../core/api.js';
import { el } from '../core/ui.js';

async function checkSession() {
  const statusEl = document.getElementById('login-status');
  const loginBtn = document.getElementById('google-login-btn');

  try {
    const me = await api.get('/api/me', { skipAuthRedirect: true });
    if (!me) return;

    if (me.role === 'teacher') {
      window.location.replace('/teacher/index.html');
      return;
    }

    if (me.role === 'student') {
      if (me.profile_completed === false || me.needs_onboarding) {
        window.location.replace('/onboarding.html');
      } else {
        window.location.replace('/dashboard.html');
      }
    }
  } catch (err) {
    if (err.status !== 401 && statusEl && loginBtn) {
      statusEl.insertBefore(
        el('div', { className: 'alert alert-warning text-sm', text: err.message }),
        loginBtn
      );
    }
  }
}

checkSession();
