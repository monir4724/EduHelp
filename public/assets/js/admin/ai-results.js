import { api, onTabReturn } from '../core/api.js';
import {
  el,
  renderAdminShell,
  renderSkeleton,
  renderError,
  renderEmpty,
  renderBadge,
  setButtonLoading,
  toast,
} from '../core/ui.js';
import { getQueryParam, toBnDigits, formatDateTime } from '../core/format.js';

const root = document.getElementById('admin-root');
let statusFilter = getQueryParam('status') || '';

async function regradeAnswer(answerId, btn) {
  setButtonLoading(btn, true, 'চালানো হচ্ছে...');
  try {
    await api.post(`/api/admin/answers/${answerId}/regrade`, {});
    toast('পুনরায় মূল্যায়নের জন্য পাঠানো হয়েছে', 'success');
    loadEvaluations();
  } catch (err) {
    toast(err.message, 'error');
    setButtonLoading(btn, false);
  }
}

async function loadEvaluations() {
  renderAdminShell({ active: 'ai-results', title: 'AI মূল্যায়ন তদারকি' });
  renderSkeleton(root, 3, 'card');

  try {
    const qs = statusFilter ? `?status=${encodeURIComponent(statusFilter)}` : '';
    const res = await api.get(`/api/admin/evaluations${qs}`);
    const list = res?.evaluations || res?.data || [];

    root.textContent = '';

    const sel = el('select', { className: 'select', style: 'max-width:220px', 'aria-label': 'মূল্যায়ন অবস্থা' }, [
      el('option', { value: '', text: 'সব অবস্থা' }),
      el('option', { value: 'pending', text: 'অপেক্ষমাণ (Pending)' }),
      el('option', { value: 'failed', text: 'ব্যর্থ (Failed)' }),
      el('option', { value: 'graded', text: 'সম্পন্ন (Graded)' }),
    ]);
    sel.value = statusFilter;
    sel.addEventListener('change', () => {
      statusFilter = sel.value;
      const u = new URL(window.location.href);
      if (statusFilter) u.searchParams.set('status', statusFilter);
      else u.searchParams.delete('status');
      window.history.replaceState({}, '', u);
      loadEvaluations();
    });

    root.appendChild(el('div', { className: 'filter-bar' }, [sel]));

    if (!list.length) {
      const box = el('div');
      renderEmpty(box, { title: 'কোনো মূল্যায়ন পাওয়া যায়নি' });
      root.appendChild(box);
      return;
    }

    const tbody = el('tbody');
    for (const ev of list) {
      const regradeBtn = ev.status === 'failed'
        ? el('button', {
            type: 'button',
            className: 'btn btn-primary btn-sm',
            text: 'আবার চালান',
            onClick: () => regradeAnswer(ev.answer_id || ev.id, regradeBtn),
          })
        : null;

      tbody.appendChild(
        el('tr', {}, [
          el('td', { text: `#${toBnDigits(ev.answer_id || ev.id)}` }),
          el('td', {}, [renderBadge(ev.status)]),
          el('td', { text: ev.error_message || ev.reason || '—' }),
          el('td', { text: formatDateTime(ev.updated_at || ev.created_at) }),
          el('td', {}, [regradeBtn]),
        ])
      );
    }

    root.appendChild(
      el('div', { className: 'table-wrap' }, [
        el('table', { className: 'table' }, [
          el('thead', {}, [
            el('tr', {}, [
              el('th', { text: 'Answer ID' }),
              el('th', { text: 'অবস্থা' }),
              el('th', { text: 'কারণ / বার্তা' }),
              el('th', { text: 'সময়' }),
              el('th', { text: 'কাজ' }),
            ]),
          ]),
          tbody,
        ]),
      ])
    );
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadEvaluations });
  }
}

loadEvaluations();
onTabReturn(loadEvaluations);
