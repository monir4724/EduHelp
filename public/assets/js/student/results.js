import { api, onTabReturn } from '../core/api.js';
import { el, renderStudentShell, renderSkeleton, renderError, renderEmpty, renderBadge } from '../core/ui.js';
import { formatDateTime } from '../core/format.js';

const root = document.getElementById('results-root');

async function loadResults() {
  renderSkeleton(root, 3, 'card');
  try {
    const [me, curr, notif] = await Promise.all([
      api.get('/api/me'),
      api.get('/api/curriculum'),
      api.get('/api/notifications').catch(() => ({ unread_count: 0 })),
    ]);

    renderStudentShell({
      active: 'results',
      title: 'My Results & Performance',
      unreadCount: notif?.unread_count ?? 0,
      userName: me.name || 'Student',
      breadcrumb: [{ label: 'Dashboard', href: '/dashboard.html' }, { label: 'My Results' }],
    });

    // Gather attempts per active chapter
    const chapters = (curr?.subjects || []).flatMap((s) => (s.chapters || []).map((c) => ({ ...c, subject_name: s.name })));
    const chapterDetails = await Promise.all(
      chapters.map((c) => api.get(`/api/chapters/${c.id}`).catch(() => null))
    );

    const allAttempts = [];
    for (const det of chapterDetails) {
      if (!det?.attempts) continue;
      for (const a of det.attempts) {
        allAttempts.push({ ...a, subject_name: det.subject_name, chapter_name: det.name });
      }
    }
    allAttempts.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));

    root.textContent = '';
    if (!allAttempts.length) {
      renderEmpty(root, {
        title: 'No assessments recorded yet',
        message: 'Complete a chapter test to view your official scores and AI rubric feedback.',
        actionText: 'Take a Test',
        image: '/assets/img/trophy-award.jpg',
        imageAlt: 'Achievement trophy illustration',
        onAction: () => { window.location.href = '/take-test.html'; },
      });
      return;
    }

    const tbody = el('tbody');
    for (const a of allAttempts) {
      const kindBadge = a.kind === 'official'
        ? el('span', { className: 'badge badge-info', text: 'Official' })
        : a.kind === 'retry'
          ? el('span', { className: 'badge badge-warning', text: 'Retry' })
          : el('span', { className: 'badge badge-neutral', text: 'Practice' });

      tbody.appendChild(
        el('tr', {}, [
          el('td', {}, [kindBadge]),
          el('td', { text: a.subject_name || '—' }),
          el('td', { text: a.chapter_name || '—' }),
          el('td', { text: formatDateTime(a.created_at) }),
          el('td', { className: 'tabular fw-600 text-navy', text: a.score !== null && a.score !== undefined ? `${a.score} / ${a.total_marks}` : 'Pending' }),
          el('td', {}, [renderBadge(a.status || 'submitted')]),
          el('td', {}, [
            el('a', {
              href: a.status === 'in_progress' ? `/attempt.html?id=${a.id}` : `/result.html?id=${a.id}`,
              className: 'btn btn-secondary btn-sm',
              text: a.status === 'in_progress' ? 'Continue' : 'Details',
            }),
          ]),
        ])
      );
    }

    root.appendChild(el('div', { className: 'stack-md' }, [
      el('div', { className: 'alert alert-info', text: 'Official first-attempt scores and practice retries are always tracked separately.' }),
      el('div', { className: 'table-wrap' }, [
        el('table', { className: 'table' }, [
          el('thead', {}, [
            el('tr', {}, [
              el('th', { text: 'Type' }),
              el('th', { text: 'Subject' }),
              el('th', { text: 'Chapter' }),
              el('th', { text: 'Date' }),
              el('th', { text: 'Score' }),
              el('th', { text: 'Status' }),
              el('th', { text: 'Action' }),
            ]),
          ]),
          tbody,
        ]),
      ]),
    ]));
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadResults });
  }
}

loadResults();
onTabReturn(loadResults);
