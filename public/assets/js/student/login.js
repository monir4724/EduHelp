import { api } from '../core/api.js';
import { el, setButtonLoading } from '../core/ui.js';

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

const demoForm = document.getElementById('demo-login-form');
if (demoForm) {
  demoForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const alertBox = document.getElementById('demo-login-alert');
    const btn = document.getElementById('demo-login-btn');
    alertBox.textContent = '';

    setButtonLoading(btn, true, 'লগইন হচ্ছে...');
    try {
      const res = await api.post(
        '/api/demo-login',
        {
          email: demoForm.email.value.trim(),
          password: demoForm.password.value,
        },
        { skipAuthRedirect: true }
      );
      window.location.replace(res?.redirect || '/dashboard.html');
    } catch (err) {
      alertBox.appendChild(el('div', { className: 'alert alert-error text-sm', text: err.message }));
      setButtonLoading(btn, false);
    }
  });
}

checkSession();
