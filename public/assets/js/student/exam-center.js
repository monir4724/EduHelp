import { api, onTabReturn } from '../core/api.js';
import { el, renderStudentShell, renderSkeleton, renderError, renderEmpty, setButtonLoading, toast } from '../core/ui.js';
import { formatDate, daysUntil } from '../core/format.js';

const root = document.getElementById('exam-center-root');

async function loadExamCenter() {
  renderSkeleton(root, 3, 'card');
  try {
    const [me, examsRes, notif] = await Promise.all([
      api.get('/api/me'),
      api.get('/api/exams'),
      api.get('/api/notifications').catch(() => ({ unread_count: 0 })),
    ]);

    renderStudentShell({
      active: 'exam-center',
      title: 'Exam Center',
      unreadCount: notif?.unread_count ?? 0,
      userName: me.name || 'Student',
      breadcrumb: [{ label: 'Dashboard', href: '/dashboard.html' }, { label: 'Exam Center' }],
    });

    const exams = examsRes?.exams || [];
    root.textContent = '';

    if (!exams.length) {
      renderEmpty(root, {
        title: 'No examinations configured',
        message: 'Add your school examinations in My Syllabus to start planning.',
        actionText: 'Open My Syllabus',
        onAction: () => { window.location.href = '/syllabus.html'; },
      });
      return;
    }

    const grid = el('div', { className: 'grid-2' }, exams.map((ex) => {
      const d = daysUntil(ex.exam_date);
      const dateInput = el('input', {
        type: 'date',
        className: 'input',
        value: ex.exam_date ? String(ex.exam_date).slice(0, 10) : '',
        'aria-label': `${ex.name} date`,
      });
      const saveBtn = el('button', {
        type: 'button',
        className: 'btn btn-secondary btn-sm',
        text: 'Update Date',
        onClick: async () => {
          setButtonLoading(saveBtn, true, 'Saving...');
          try {
            await api.put(`/api/exams/${ex.id}`, { name: ex.name, exam_date: dateInput.value || null });
            toast('Exam date updated', 'success');
            loadExamCenter();
          } catch (err) {
            toast(err.message, 'error');
            setButtonLoading(saveBtn, false);
          }
        },
      });

      return el('article', { className: 'card card-hover stack-md' }, [
        el('div', { className: 'row', style: 'justify-content:space-between; align-items:center; flex-wrap:nowrap' }, [
          el('div', { className: 'row', style: 'align-items:center; flex-wrap:nowrap; min-width:0' }, [
            el('img', { src: '/assets/img/exam-calendar.jpg', alt: 'Exam calendar', className: 'card-illus-sm' }),
            el('div', { style: 'min-width:0' }, [
              el('h2', { className: 'card-title', text: ex.name }),
              el('div', { className: 'card-subtitle', text: ex.exam_date ? formatDate(ex.exam_date) : 'Date not set' }),
            ]),
          ]),
          d !== null
            ? el('span', { className: `badge ${d <= 15 ? 'badge-warning' : 'badge-info'} tabular`, text: d >= 0 ? `${d} days left` : 'Passed' })
            : el('span', { className: 'badge badge-neutral', text: 'Pending date' }),
        ]),
        el('div', { className: 'row-between text-sm muted' }, [
          el('span', { text: `Selected chapters: ${(ex.chapter_ids || []).length}` }),
          ex.school_verified ? el('span', { className: 'badge badge-success', text: 'School Verified' }) : el('span', { className: 'badge badge-neutral', text: 'Personal' }),
        ]),
        el('div', { className: 'row' }, [dateInput, saveBtn]),
        el('div', { className: 'row' }, [
          el('a', { href: `/syllabus.html?exam=${ex.id}`, className: 'btn btn-primary btn-sm', text: 'Manage Chapters' }),
        ]),
      ]);
    }));

    root.appendChild(el('div', { className: 'stack-md' }, [
      el('div', { className: 'alert alert-info', text: 'Your configured Two-Exam or Three-Exam structure is preserved. Adjust dates or chapter selections anytime.' }),
      grid,
    ]));
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadExamCenter });
  }
}

loadExamCenter();
onTabReturn(loadExamCenter);
