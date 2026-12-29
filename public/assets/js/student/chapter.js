import { api, onTabReturn } from '../core/api.js';
import {
  el,
  renderStudentShell,
  renderSkeleton,
  renderError,
  renderBadge,
  setButtonLoading,
  toast,
} from '../core/ui.js';
import { getQueryParam, formatDateTime, toBnDigits } from '../core/format.js';

const root = document.getElementById('chapter-root');
const chapterId = getQueryParam('id');

async function startAttempt(kind, btn) {
  setButtonLoading(btn, true, 'শুরু হচ্ছে...');
  try {
    const res = await api.post('/api/attempts', { chapter_id: Number(chapterId), kind });
    const attemptId = res?.attempt?.id || res?.id;
    window.location.href = `/attempt.html?id=${attemptId}`;
  } catch (err) {
    toast(err.message, 'error');
    setButtonLoading(btn, false);
  }
}

async function updateProgress(status, btn) {
  setButtonLoading(btn, true, 'হালনাগাদ হচ্ছে...');
  try {
    await api.put(`/api/chapters/${chapterId}/progress`, { status });
    toast('অধ্যায়ের অবস্থা হালনাগাদ হয়েছে', 'success');
    loadChapter();
  } catch (err) {
    toast(err.message, 'error');
    setButtonLoading(btn, false);
  }
}

async function loadChapter() {
  renderStudentShell({ active: 'syllabus', title: 'অধ্যায়ের বিবরণ' });
  if (!chapterId) {
    renderError(root, { message: 'অধ্যায় নির্বাচন করা হয়নি।' });
    return;
  }

  renderSkeleton(root, 3, 'card');
  try {
    const ch = await api.get(`/api/chapters/${chapterId}`);
    const status = ch?.progress_status || 'not_started';
    const isCompleted = status === 'completed';
    const attempts = ch?.attempts || [];

    root.textContent = '';

    // Breadcrumb
    const breadcrumb = el('nav', { className: 'breadcrumb', 'aria-label': 'ব্রেডক্রাম্ব' }, [
      el('a', { href: '/syllabus.html', text: 'সিলেবাস' }),
      el('span', { text: '›' }),
      el('span', { text: ch.subject_name || 'বিষয়' }),
      el('span', { text: '›' }),
      el('span', { text: ch.name || 'অধ্যায়' }),
    ]);

    // Header & Status Card
    const statusBtns = ['not_started', 'in_progress', 'completed'].map((st) => {
      const labels = { not_started: 'শুরু হয়নি', in_progress: 'চলছে', completed: 'সম্পন্ন' };
      const btn = el('button', {
        type: 'button',
        className: `btn btn-sm ${status === st ? 'btn-primary' : 'btn-secondary'}`,
        text: labels[st],
        onClick: () => updateProgress(st, btn),
      });
      return btn;
    });

    const testBtn = el('button', {
      type: 'button',
      className: 'btn btn-primary',
      text: 'নিজেকে যাচাই করুন',
      disabled: !isCompleted,
      onClick: () => startAttempt('official', testBtn),
    });

    const practiceBtn = el('button', {
      type: 'button',
      className: 'btn btn-secondary',
      text: 'MCQ অনুশীলন',
      onClick: () => startAttempt('practice', practiceBtn),
    });

    const mainCard = el('section', { className: 'card stack-md' }, [
      el('div', { className: 'row-between' }, [
        el('div', {}, [
          el('h2', { text: ch.name, style: 'margin:0' }),
          el('p', { className: 'text-sm muted', text: ch.subject_name || '' }),
        ]),
        el('div', { className: 'row' }, [
          renderBadge(status),
          ch.is_mastered
            ? el('span', { className: 'badge badge-success', text: '★ অধ্যায় আয়ত্ত হয়েছে' })
            : el('span', { className: 'badge badge-neutral', text: 'আয়ত্ত বাকি' }),
        ]),
      ]),
      el('div', { className: 'stack-sm' }, [
        el('strong', { className: 'text-sm', text: 'পড়ার অবস্থা পরিবর্তন করুন:' }),
        el('div', { className: 'row' }, statusBtns),
      ]),
      el('div', { className: 'alert alert-info text-sm' }, [
        el('span', {
          text: isCompleted
            ? 'অধ্যায় পড়া শেষ হয়েছে। এখন পূর্ণ পরীক্ষা দিতে পারেন। অধ্যায় শেষের অন্তত ২ দিন পর নতুন প্রশ্নে ৭০%+ পেলে আয়ত্ত সম্পূর্ণ হবে।'
            : 'পূর্ণ অধ্যায় পরীক্ষা দেওয়ার আগে অধ্যায়ের অবস্থা "সম্পন্ন" করুন। তবে যেকোনো সময় MCQ অনুশীলন করতে পারবেন।',
        }),
      ]),
      el('div', { className: 'row' }, [testBtn, practiceBtn]),
    ]);

    // Previous Attempts
    const historyCard = el('section', { className: 'card stack-sm' }, [
      el('h3', { text: 'আগের পরীক্ষার ফল' }),
    ]);
    if (!attempts.length) {
      historyCard.appendChild(el('p', { className: 'muted text-sm', text: 'এই অধ্যায়ে এখনো কোনো পরীক্ষা দেওয়া হয়নি।' }));
    } else {
      for (const att of attempts) {
        historyCard.appendChild(
          el('div', { className: 'row-between', style: 'padding:var(--s2) 0; border-top:1px solid var(--line)' }, [
            el('div', {}, [
              el('strong', { text: att.kind === 'practice' ? 'MCQ অনুশীলন' : att.kind === 'retry' ? 'পুনরায় চেষ্টা' : 'মূল পরীক্ষা' }),
              el('div', { className: 'text-sm muted', text: formatDateTime(att.created_at) }),
            ]),
            el('div', { className: 'row' }, [
              att.score !== undefined && att.score !== null
                ? el('span', { className: 'badge badge-info', text: `${toBnDigits(att.score)} / ${toBnDigits(att.total_marks || 0)}` })
                : null,
              renderBadge(att.status || 'submitted'),
              el('a', {
                href: att.status === 'in_progress' ? `/attempt.html?id=${att.id}` : `/result.html?id=${att.id}`,
                className: 'btn btn-secondary btn-sm',
                text: att.status === 'in_progress' ? 'চালিয়ে যান' : 'ফল দেখুন',
              }),
            ]),
          ])
        );
      }
    }

    root.appendChild(el('div', { className: 'stack-md' }, [breadcrumb, mainCard, historyCard]));
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadChapter });
  }
}

loadChapter();
onTabReturn(loadChapter);
