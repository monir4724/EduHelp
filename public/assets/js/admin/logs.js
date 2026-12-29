import { api, onTabReturn } from '../core/api.js';
import { el, renderAdminShell, renderSkeleton, renderError, renderEmpty } from '../core/ui.js';
import { formatDateTime } from '../core/format.js';

const root = document.getElementById('admin-root');
let actionFilter = '';

async function loadLogs() {
  renderAdminShell({
    active: 'logs',
    title: 'অডিট লগ',
    searchValue: actionFilter,
    onSearch: (q) => {
      actionFilter = q;
      loadLogs();
    },
  });
  renderSkeleton(root, 3, 'card');

  try {
    const qs = actionFilter ? `?q=${encodeURIComponent(actionFilter)}` : '';
    const res = await api.get(`/api/admin/logs${qs}`);
    const logs = res?.logs || res?.data || [];

    root.textContent = '';
    if (!logs.length) {
      renderEmpty(root, { title: 'কোনো লগ পাওয়া যায়নি' });
      return;
    }

    const tbody = el('tbody');
    for (const log of logs) {
      tbody.appendChild(
        el('tr', {}, [
          el('td', { text: formatDateTime(log.created_at) }),
          el('td', { text: log.actor_name || log.user_id || 'System' }),
          el('td', { text: log.action || '—' }),
          el('td', { text: `${log.target_type || ''} #${log.target_id || ''}` }),
        ])
      );
    }

    root.appendChild(
      el('div', { className: 'table-wrap' }, [
        el('table', { className: 'table' }, [
          el('thead', {}, [
            el('tr', {}, [
              el('th', { text: 'সময়' }),
              el('th', { text: 'কে' }),
              el('th', { text: 'কী করেছেন' }),
              el('th', { text: 'লক্ষ্য' }),
            ]),
          ]),
          tbody,
        ]),
      ])
    );
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadLogs });
  }
}

loadLogs();
onTabReturn(loadLogs);
