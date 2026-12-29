import { api } from '../core/api.js';
import { el, setButtonLoading } from '../core/ui.js';

const form = document.getElementById('admin-login-form');
const alertBox = document.getElementById('admin-login-alert');
const btn = document.getElementById('admin-login-btn');

async function checkAdminSession() {
  try {
    const me = await api.get('/api/admin/me', { skipAuthRedirect: true });
    if (me?.role === 'admin' || me?.id) {
      window.location.replace('/admin/index.html');
    }
  } catch {
    // Stay on login page
  }
}

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  alertBox.textContent = '';
  const password = form.password.value;
  if (!password) return;

  setButtonLoading(btn, true, 'যাচাই হচ্ছে...');
  try {
    await api.post('/api/admin/login', { password }, { skipAuthRedirect: true });
    window.location.replace('/admin/index.html');
  } catch (err) {
    let msg = err.message;
    if (err.status === 401) msg = 'পাসওয়ার্ড সঠিক নয়।';
    else if (err.status === 429) msg = 'অনেকবার ভুল চেষ্টা হয়েছে। কিছুক্ষণ অপেক্ষা করে আবার চেষ্টা করুন।';
    alertBox.appendChild(el('div', { className: 'alert alert-error text-sm', text: msg }));
  } finally {
    setButtonLoading(btn, false);
  }
});

checkAdminSession();
