import { api, onTabReturn } from '../core/api.js';
import {
  el,
  renderStudentShell,
  renderSkeleton,
  renderError,
  renderEmpty,
  renderBadge,
  toast,
} from '../core/ui.js';

const root = document.getElementById('plan-root');

async function togglePlanItem(item, done) {
  try {
    await api.put(`/api/plan/${item.id}`, { is_done: done });
    toast(done ? 'কাজটি সম্পন্ন হিসেবে চিহ্নিত হয়েছে' : 'কাজটি বাকি তালিকায় ফিরেছে', 'success');
    loadPlan();
  } catch (err) {
    toast(err.message, 'error');
  }
}

async function loadPlan() {
  renderStudentShell({ active: 'plan', title: 'পড়ার পরিকল্পনা' });
  renderSkeleton(root, 3, 'card');

  try {
    const res = await api.get('/api/plan');
    const items = res?.items || res?.plan || res?.data || res || [];
    root.textContent = '';

    if (!items.length) {
      renderEmpty(root, {
        title: 'কোনো পড়ার পরিকল্পনা নেই',
        message: 'আপনার সিলেবাস ও পরীক্ষার তারিখ অনুযায়ী স্বয়ংক্রিয়ভাবে পরিকল্পনা তৈরি হবে।',
        actionText: 'সিলেবাসে যান',
        image: '/assets/img/study-notes.jpg',
        imageAlt: 'Study checklist notebook illustration',
        onAction: () => { window.location.href = '/syllabus.html'; },
      });
      return;
    }

    const wrap = el('div', { className: 'stack-sm' });
    for (const item of items) {
      const cb = el('input', {
        type: 'checkbox',
        checked: Boolean(item.is_done),
        'aria-label': `${item.title || 'কাজ'} সম্পন্ন`,
        onChange: () => togglePlanItem(item, cb.checked),
      });

      wrap.appendChild(
        el('div', { className: 'card row-between' }, [
          el('label', { className: 'row', style: 'cursor:pointer; flex:1' }, [
            cb,
            el('div', {}, [
              el('strong', {
                text: item.title || item.chapter_name || 'অনুশীলন',
                style: item.is_done ? 'text-decoration:line-through; color:var(--muted)' : '',
              }),
              item.reason ? el('div', { className: 'text-sm muted', text: item.reason }) : null,
            ]),
          ]),
          el('div', { className: 'row' }, [
            renderBadge(item.is_done ? 'completed' : 'in_progress', item.is_done ? 'শেষ' : 'বাকি'),
            item.chapter_id
              ? el('a', { href: `/chapter.html?id=${item.chapter_id}`, className: 'btn btn-secondary btn-sm', text: 'খুলুন' })
              : null,
          ]),
        ])
      );
    }
    root.appendChild(wrap);
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadPlan });
  }
}

loadPlan();
onTabReturn(loadPlan);
