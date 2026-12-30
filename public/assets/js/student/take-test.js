import { api, onTabReturn } from '../core/api.js';
import { el, renderStudentShell, renderSkeleton, renderError, renderEmpty, renderBadge, setButtonLoading, toast } from '../core/ui.js';

const root = document.getElementById('take-test-root');

async function startTest(chapterId, kind, btn) {
  setButtonLoading(btn, true, 'Starting...');
  try {
    const res = await api.post('/api/attempts', { chapter_id: Number(chapterId), kind });
    window.location.href = `/attempt.html?id=${res?.attempt?.id || res?.id}`;
  } catch (err) {
    toast(err.message, 'error');
    setButtonLoading(btn, false);
  }
}

async function loadTakeTest() {
  renderSkeleton(root, 3, 'card');
  try {
    const [me, dash, curr, notif] = await Promise.all([
      api.get('/api/me'),
      api.get('/api/dashboard'),
      api.get('/api/curriculum'),
      api.get('/api/notifications').catch(() => ({ unread_count: 0 })),
    ]);

    renderStudentShell({
      active: 'take-test',
      title: 'Take Test',
      unreadCount: notif?.unread_count ?? 0,
      userName: me.name || 'Student',
      breadcrumb: [{ label: 'Dashboard', href: '/dashboard.html' }, { label: 'Take Test' }],
    });

    const limit = dash?.daily_creative_limit || { used: 0, limit: 3, remaining: 3 };
    const subjects = curr?.subjects || [];
    root.textContent = '';

    const banner = el('div', { className: `card row-between`, style: 'padding:var(--s4) var(--s5)' }, [
      el('div', { className: 'row', style: 'align-items:center; flex-wrap:nowrap' }, [
        el('img', { src: '/assets/img/exam-calendar.jpg', alt: 'Test schedule', className: 'card-illus-sm' }),
        el('div', {}, [
          el('strong', { className: 'text-navy', text: `Daily Creative Questions: ${limit.used ?? (limit.limit - limit.remaining)} / ${limit.limit ?? 3} used` }),
          el('div', { className: 'text-xs muted', text: limit.remaining > 0 ? 'Default test: 10 MCQ + 3 Short + 1 Creative (configured by admin). Timers are enforced by the server.' : 'Daily limit reached. Only non-official MCQ practice is available today.' }),
        ]),
      ]),
      el('span', { className: `badge ${limit.remaining > 0 ? 'badge-success' : 'badge-warning'}`, text: limit.remaining > 0 ? `${limit.remaining} left today` : 'MCQ only' }),
    ]);

    if (!subjects.length) {
      root.appendChild(banner);
      const box = el('div', { style: 'margin-top:var(--s4)' });
      renderEmpty(box, { title: 'No chapters available', message: 'Select subjects in My Syllabus first.' });
      root.appendChild(box);
      return;
    }

    const list = el('div', { className: 'stack-md' });
    for (const sub of subjects) {
      const card = el('section', { className: 'card stack-sm' }, [
        el('h2', { className: 'card-title', text: sub.name }),
      ]);

      for (const ch of sub.chapters || []) {
        const isDone = ch.progress_status === 'completed';
        const officialBtn = el('button', {
          type: 'button',
          className: 'btn btn-primary btn-sm',
          text: 'নিজেকে যাচাই করুন',
          disabled: !isDone || limit.remaining <= 0,
          onClick: () => startTest(ch.id, 'official', officialBtn),
        });
        const mcqBtn = el('button', {
          type: 'button',
          className: 'btn btn-secondary btn-sm',
          text: 'MCQ Practice',
          onClick: () => startTest(ch.id, 'practice', mcqBtn),
        });

        card.appendChild(
          el('div', { className: 'row-between', style: 'padding:var(--s3) 0; border-top:1px solid var(--border)' }, [
            el('div', {}, [
              el('strong', { className: 'text-navy', text: ch.name }),
              el('div', { className: 'row', style: 'margin-top:4px; gap:6px' }, [
                renderBadge(ch.progress_status || 'not_started'),
                ch.is_mastered ? el('span', { className: 'badge badge-success', text: 'Mastered' }) : null,
              ]),
            ]),
            el('div', { className: 'row' }, [officialBtn, mcqBtn]),
          ])
        );
      }
      list.appendChild(card);
    }

    root.appendChild(el('div', { className: 'stack-md' }, [banner, list]));
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadTakeTest });
  }
}

loadTakeTest();
onTabReturn(loadTakeTest);
