import { api, onTabReturn } from '../core/api.js';
import { el, renderAdminShell, renderSkeleton, renderError } from '../core/ui.js';
import { toBnDigits } from '../core/format.js';

const root = document.getElementById('admin-root');

async function loadOverview() {
  renderAdminShell({ active: 'overview', title: 'ওভারভিউ' });
  renderSkeleton(root, 3, 'card');

  try {
    await api.get('/api/admin/me');
    const stats = await api.get('/api/admin/stats');

    const cards = [
      { label: 'মোট ব্যবহারকারী', value: stats.users_count ?? 0, href: '/admin/users.html', tone: 'info' },
      { label: 'মোট পরীক্ষা (Attempts)', value: stats.attempts_count ?? 0, href: '/admin/ai-results.html', tone: 'info' },
      { label: 'অপেক্ষমাণ AI মূল্যায়ন', value: stats.pending_evaluations_count ?? 0, href: '/admin/ai-results.html?status=pending', tone: 'warning' },
      { label: 'ব্যর্থ AI মূল্যায়ন', value: stats.failed_evaluations_count ?? 0, href: '/admin/ai-results.html?status=failed', tone: 'error' },
      { label: 'খসড়া (Draft) প্রশ্ন', value: stats.draft_questions_count ?? 0, href: '/admin/content.html?status=draft', tone: 'neutral' },
    ];

    root.textContent = '';
    const grid = el('div', { className: 'stat-grid' }, cards.map((c) =>
      el('a', { href: c.href, className: 'card stat-card stack-sm' }, [
        el('span', { className: 'text-sm muted', text: c.label }),
        el('div', { className: 'stat-value', text: toBnDigits(c.value) }),
        el('span', { className: 'text-sm', text: 'বিস্তারিত দেখুন →' }),
      ])
    ));
    root.appendChild(grid);
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadOverview });
  }
}

loadOverview();
onTabReturn(loadOverview);
