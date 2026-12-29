import { api, onTabReturn } from '../core/api.js';
import {
  el,
  renderAdminShell,
  renderSkeleton,
  renderError,
  renderEmpty,
  confirmModal,
  toast,
} from '../core/ui.js';
import { toBnDigits } from '../core/format.js';

const root = document.getElementById('admin-root');
let searchQuery = '';

async function updateUser(u, payload, msg) {
  try {
    await api.put(`/api/admin/users/${u.id}`, payload);
    toast(msg, 'success');
    loadUsers();
  } catch (err) {
    toast(err.message, 'error');
  }
}

async function loadUsers() {
  renderAdminShell({
    active: 'users',
    title: 'ব্যবহারকারী পরিচালনা',
    searchValue: searchQuery,
    onSearch: (q) => {
      searchQuery = q;
      loadUsers();
    },
  });
  renderSkeleton(root, 3, 'card');

  try {
    const qs = searchQuery ? `?q=${encodeURIComponent(searchQuery)}` : '';
    const res = await api.get(`/api/admin/users${qs}`);
    const users = res?.users || res?.data || [];

    root.textContent = '';
    if (!users.length) {
      renderEmpty(root, { title: 'কোনো ব্যবহারকারী পাওয়া যায়নি' });
      return;
    }

    const tbody = el('tbody');
    for (const u of users) {
      const nextRole = u.role === 'teacher' ? 'student' : 'teacher';
      const isDisabled = Boolean(u.deleted_at || u.is_disabled);

      tbody.appendChild(
        el('tr', {}, [
          el('td', { text: `#${toBnDigits(u.id)}` }),
          el('td', { text: u.name || '—' }),
          el('td', { text: u.email || '—' }),
          el('td', {}, [
            el('span', { className: 'badge badge-info', text: u.role === 'teacher' ? 'Teacher' : u.role === 'admin' ? 'Admin' : 'Student' }),
          ]),
          el('td', {}, [
            el('span', { className: `badge ${isDisabled ? 'badge-error' : 'badge-success'}`, text: isDisabled ? 'বন্ধ' : 'সক্রিয়' }),
          ]),
          el('td', {}, [
            u.role !== 'admin'
              ? el('div', { className: 'row' }, [
                  el('button', {
                    type: 'button',
                    className: 'btn btn-secondary btn-sm',
                    text: nextRole === 'teacher' ? 'Teacher বানান' : 'Student করুন',
                    onClick: () => updateUser(u, { role: nextRole }, 'ভূমিকা পরিবর্তন হয়েছে'),
                  }),
                  el('button', {
                    type: 'button',
                    className: `btn btn-sm ${isDisabled ? 'btn-primary' : 'btn-danger'}`,
                    text: isDisabled ? 'সক্রিয় করুন' : 'বন্ধ করুন',
                    onClick: async () => {
                      const ok = await confirmModal({
                        title: isDisabled ? 'অ্যাকাউন্ট সক্রিয় করবেন?' : 'অ্যাকাউন্ট বন্ধ করবেন?',
                        message: `${u.name || u.email}-এর অ্যাকাউন্টের অবস্থা পরিবর্তন করতে চান?`,
                        confirmText: 'নিশ্চিত',
                        danger: !isDisabled,
                      });
                      if (ok) updateUser(u, { is_disabled: !isDisabled }, 'অ্যাকাউন্টের অবস্থা হালনাগাদ হয়েছে');
                    },
                  }),
                ])
              : el('span', { className: 'text-sm muted', text: 'System Admin' }),
          ]),
        ])
      );
    }

    root.appendChild(
      el('div', { className: 'table-wrap' }, [
        el('table', { className: 'table' }, [
          el('thead', {}, [
            el('tr', {}, [
              el('th', { text: 'ID' }),
              el('th', { text: 'নাম' }),
              el('th', { text: 'ইমেইল' }),
              el('th', { text: 'ভূমিকা' }),
              el('th', { text: 'অবস্থা' }),
              el('th', { text: 'কাজ' }),
            ]),
          ]),
          tbody,
        ]),
      ])
    );
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadUsers });
  }
}

loadUsers();
onTabReturn(loadUsers);
