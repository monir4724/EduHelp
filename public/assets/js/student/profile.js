import { api } from '../core/api.js';
import { el, renderStudentShell, renderSkeleton, renderError } from '../core/ui.js';

const root = document.getElementById('profile-root');

async function loadProfile() {
  renderSkeleton(root, 2, 'card');
  try {
    const [me, profRes, schoolsRes, notif] = await Promise.all([
      api.get('/api/me'),
      api.get('/api/profile'),
      api.get('/api/schools').catch(() => ({ schools: [] })),
      api.get('/api/notifications').catch(() => ({ unread_count: 0 })),
    ]);

    const p = profRes?.profile || {};
    const school = (schoolsRes?.schools || []).find((s) => Number(s.id) === Number(p.school_id));

    renderStudentShell({
      active: 'profile',
      title: 'My Profile',
      unreadCount: notif?.unread_count ?? 0,
      userName: me.name || 'Student',
      breadcrumb: [{ label: 'Dashboard', href: '/dashboard.html' }, { label: 'My Profile' }],
    });

    const initial = (p.name || me.name || 'S').charAt(0).toUpperCase();
    root.textContent = '';

    const items = [
      ['Full Name', p.name || me.name],
      ['Email (Google)', p.email || me.email],
      ['Class', p.class_level ? `Class ${p.class_level}` : '—'],
      ['Medium', p.medium === 'english' ? 'English Version' : 'Bangla Medium'],
      ['Academic Year', p.academic_year || 2026],
      ['Institution', school?.name || 'Not selected'],
    ];
    if (Number(p.class_level) >= 9) {
      items.push(['Group (Stream)', p.stream || '—']);
    }

    root.appendChild(
      el('div', { className: 'card stack-md', style: 'max-width:720px' }, [
        el('div', { className: 'row-between' }, [
          el('div', { className: 'row' }, [
            el('div', { className: 'avatar-circle', style: 'width:52px; height:52px; font-size:1.25rem', text: initial }),
            el('div', {}, [
              el('h2', { text: p.name || me.name, style: 'margin:0' }),
              el('div', { className: 'text-sm muted', text: p.email || me.email }),
            ]),
          ]),
          el('a', { href: '/settings.html', className: 'btn btn-primary btn-sm', text: 'Edit Profile' }),
        ]),
        el('div', { className: 'grid-2' }, items.map(([k, v]) =>
          el('div', { style: 'padding:var(--s3); background:var(--bg-secondary); border-radius:10px; border:1px solid var(--border)' }, [
            el('div', { className: 'text-xs subtle fw-600', text: k }),
            el('div', { className: 'text-sm fw-600 text-navy', style: 'margin-top:2px', text: String(v) }),
          ])
        )),
        el('div', { className: 'alert alert-info text-xs', text: 'Historical assessment results are preserved if you update your class level.' }),
      ])
    );
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadProfile });
  }
}

loadProfile();
