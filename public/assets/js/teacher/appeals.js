import { api, onTabReturn } from '../core/api.js';
import {
  el,
  renderTeacherShell,
  renderSkeleton,
  renderError,
  renderEmpty,
  renderBadge,
  setButtonLoading,
  toast,
} from '../core/ui.js';
import { toBnDigits, formatDateTime } from '../core/format.js';

const root = document.getElementById('teacher-root');

async function resolveAppeal(appealId, decision, reason, btn) {
  if (!reason.trim()) {
    toast('সিদ্ধান্তের কারণ লিখুন', 'warning');
    return;
  }
  setButtonLoading(btn, true, 'সংরক্ষণ হচ্ছে...');
  try {
    await api.put(`/api/teacher/appeals/${appealId}`, { status: decision, reason: reason.trim() });
    toast(decision === 'accepted' ? 'আপত্তি গৃহীত হয়েছে' : 'আপত্তি বাতিল হয়েছে', 'success');
    loadAppeals();
  } catch (err) {
    toast(err.message, 'error');
    setButtonLoading(btn, false);
  }
}

async function loadAppeals() {
  renderTeacherShell({ active: 'appeals' });
  renderSkeleton(root, 3, 'card');

  try {
    const res = await api.get('/api/teacher/appeals');
    const appeals = res?.appeals || res?.data || [];

    root.textContent = '';
    if (!appeals.length) {
      renderEmpty(root, { title: 'কোনো আপত্তি অপেক্ষমাণ নেই' });
      return;
    }

    const wrap = el('div', { className: 'stack-md' });
    for (const ap of appeals) {
      const reasonInp = el('textarea', {
        className: 'textarea',
        placeholder: 'আপত্তি গ্রহণ বা বাতিলের কারণ লিখুন...',
      });
      const acceptBtn = el('button', {
        type: 'button',
        className: 'btn btn-primary btn-sm',
        text: 'আপত্তি গ্রহণ করুন',
        onClick: () => resolveAppeal(ap.id, 'accepted', reasonInp.value, acceptBtn),
      });
      const rejectBtn = el('button', {
        type: 'button',
        className: 'btn btn-danger btn-sm',
        text: 'আপত্তি বাতিল করুন',
        onClick: () => resolveAppeal(ap.id, 'rejected', reasonInp.value, rejectBtn),
      });

      wrap.appendChild(
        el('article', { className: 'card stack-sm' }, [
          el('div', { className: 'row-between' }, [
            el('strong', { text: `আপত্তি #${toBnDigits(ap.id)} · উত্তর #${toBnDigits(ap.answer_id)}` }),
            renderBadge(ap.status || 'appealed'),
          ]),
          el('div', { className: 'text-sm muted', text: `তারিখ: ${formatDateTime(ap.created_at)} · বর্তমান নম্বর: ${toBnDigits(ap.current_score ?? 0)}` }),
          el('div', { className: 'alert alert-info text-sm', text: `শিক্ষার্থীর আপত্তি: ${ap.reason}` }),
          ap.answer_text ? el('p', { className: 'text-sm', text: `উত্তর: ${ap.answer_text}` }) : null,
          reasonInp,
          el('div', { className: 'row' }, [acceptBtn, rejectBtn]),
        ])
      );
    }
    root.appendChild(wrap);
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadAppeals });
  }
}

loadAppeals();
onTabReturn(loadAppeals);
