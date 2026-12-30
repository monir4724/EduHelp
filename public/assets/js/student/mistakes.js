import { api, onTabReturn } from '../core/api.js';
import {
  el,
  renderStudentShell,
  renderSkeleton,
  renderError,
  renderEmpty,
  renderBadge,
  setButtonLoading,
  toast,
} from '../core/ui.js';
import { formatDate } from '../core/format.js';

const root = document.getElementById('mistakes-root');
let statusFilter = '';

async function startMistakeAttempt(payload, btn) {
  setButtonLoading(btn, true, 'শুরু হচ্ছে...');
  try {
    const res = await api.post('/api/attempts', payload);
    window.location.href = `/attempt.html?id=${res?.attempt?.id || res?.id}`;
  } catch (err) {
    toast(err.message, 'error');
    setButtonLoading(btn, false);
  }
}

async function loadMistakes() {
  renderStudentShell({ active: 'mistakes', title: 'ভুলের তালিকা ও সংশোধন' });
  renderSkeleton(root, 3, 'card');

  try {
    const query = statusFilter ? `?status=${encodeURIComponent(statusFilter)}` : '';
    const res = await api.get(`/api/mistakes${query}`);
    const list = res?.mistakes || res?.data || res || [];

    root.textContent = '';

    const filterSel = el('select', { className: 'select', style: 'max-width:220px', 'aria-label': 'ভুলের অবস্থা ফিল্টার' }, [
      el('option', { value: '', text: 'সব ভুল' }),
      el('option', { value: 'new', text: 'নতুন ভুল' }),
      el('option', { value: 'practicing', text: 'অনুশীলন চলছে' }),
      el('option', { value: 'repeated', text: 'পুনরাবৃত্ত' }),
      el('option', { value: 'resolved', text: 'সংশোধিত' }),
    ]);
    filterSel.value = statusFilter;
    filterSel.addEventListener('change', () => {
      statusFilter = filterSel.value;
      loadMistakes();
    });

    root.appendChild(
      el('div', { className: 'row-between', style: 'margin-bottom:var(--s3)' }, [
        el('p', { className: 'muted text-sm', text: 'একই কনসেপ্টের ২টি নতুন প্রশ্নে ৭০%+ নম্বর পেলে ভুল "সংশোধিত" হবে।', style: 'margin:0' }),
        filterSel,
      ])
    );

    if (!list.length) {
      const box = el('div');
      renderEmpty(box, {
        title: 'কোনো ভুল পাওয়া যায়নি',
        message: 'পরীক্ষা দিলে আপনার ভুলগুলো কনসেপ্ট অনুযায়ী এখানে জমা হবে।',
        image: '/assets/img/study-notes.jpg',
        imageAlt: 'Clean checklist notebook illustration',
      });
      root.appendChild(box);
      return;
    }

    const wrap = el('div', { className: 'stack-md' });
    for (const m of list) {
      const retryBtn = m.question_id
        ? el('button', {
            type: 'button',
            className: 'btn btn-secondary btn-sm',
            text: 'পুনরায় চেষ্টা',
            onClick: () => startMistakeAttempt({ chapter_id: m.chapter_id, kind: 'retry', question_id: m.question_id }, retryBtn),
          })
        : null;

      const masteryBtn = el('button', {
        type: 'button',
        className: 'btn btn-primary btn-sm',
        text: 'Mastery Check',
        disabled: m.mastery_unlocked === false,
        onClick: () => startMistakeAttempt({ chapter_id: m.chapter_id, kind: 'mastery', concept_id: m.concept_id }, masteryBtn),
      });

      wrap.appendChild(
        el('article', { className: 'card stack-sm' }, [
          el('div', { className: 'row-between' }, [
            el('div', {}, [
              el('strong', { text: m.concept_name || 'কনসেপ্ট' }),
              el('div', { className: 'text-sm muted', text: `${m.subject_name || ''} · ${m.chapter_name || ''}` }),
            ]),
            renderBadge(m.status || 'new'),
          ]),
          el('div', { className: 'text-sm muted', text: `ভুলের ধরন: ${m.mistake_type || 'ধারণাগত'} · তারিখ: ${formatDate(m.created_at)}` }),
          m.mastery_unlocked === false && m.mastery_unlock_at
            ? el('div', { className: 'text-sm', style: 'color:var(--warning)', text: `Mastery Check খুলবে: ${formatDate(m.mastery_unlock_at)}` })
            : null,
          el('div', { className: 'row' }, [retryBtn, masteryBtn]),
        ])
      );
    }
    root.appendChild(wrap);
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadMistakes });
  }
}

loadMistakes();
onTabReturn(loadMistakes);
