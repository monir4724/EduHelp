/**
 * EduHelp Shared UI Components (XSS-safe: uses textContent, never innerHTML for data)
 */
import { getStatusMeta, toBnDigits } from './format.js';
import { api } from './api.js';
import { icon } from './icons.js';

export function el(tag, attrs = {}, children = []) {
  const node = document.createElement(tag);
  for (const [k, v] of Object.entries(attrs || {})) {
    if (v === null || v === undefined || v === false) continue;
    if (k === 'className') {
      node.className = v;
    } else if (k === 'text') {
      node.textContent = String(v);
    } else if (k === 'dataset' && typeof v === 'object') {
      for (const [dk, dv] of Object.entries(v)) {
        if (dv !== undefined && dv !== null) node.dataset[dk] = String(dv);
      }
    } else if (k.startsWith('on') && typeof v === 'function') {
      node.addEventListener(k.slice(2).toLowerCase(), v);
    } else if (v === true) {
      node.setAttribute(k, '');
    } else {
      node.setAttribute(k, String(v));
    }
  }

  const list = Array.isArray(children) ? children : [children];
  for (const child of list) {
    if (child === null || child === undefined || child === false) continue;
    if (typeof child === 'string' || typeof child === 'number') {
      node.appendChild(document.createTextNode(String(child)));
    } else if (child instanceof Node) {
      node.appendChild(child);
    }
  }
  return node;
}

let toastRegion = null;
export function toast(message, tone = 'info', duration = 4000) {
  if (!toastRegion) {
    toastRegion = el('div', { className: 'toast-region', role: 'status', 'aria-live': 'polite' });
    document.body.appendChild(toastRegion);
  }
  const icons = { info: 'ℹ', success: '✔', warning: '⚠', error: '!' };
  const t = el('div', { className: `toast is-${tone}` }, [
    el('span', { 'aria-hidden': 'true', text: icons[tone] || 'ℹ' }),
    el('span', { text: message }),
  ]);
  toastRegion.appendChild(t);
  window.setTimeout(() => {
    t.remove();
  }, duration);
}

export function setButtonLoading(btn, loading, loadingText = 'অপেক্ষা করুন...') {
  if (!btn) return;
  if (loading) {
    if (!btn.dataset.origText) btn.dataset.origText = btn.textContent;
    btn.disabled = true;
    btn.textContent = '';
    btn.appendChild(el('span', { className: 'btn-spinner', 'aria-hidden': 'true' }));
    btn.appendChild(el('span', { text: loadingText }));
  } else {
    btn.disabled = false;
    btn.textContent = btn.dataset.origText || btn.textContent;
  }
}

export function clearFieldErrors(form) {
  if (!form) return;
  form.querySelectorAll('.field-error').forEach((n) => n.remove());
  form.querySelectorAll('[aria-invalid="true"]').forEach((n) => n.removeAttribute('aria-invalid'));
}

export function showFieldErrors(form, errors) {
  clearFieldErrors(form);
  if (!form || !errors) return;
  for (const [field, msgs] of Object.entries(errors)) {
    const input = form.querySelector(`[name="${field}"]`);
    const text = Array.isArray(msgs) ? msgs[0] : String(msgs);
    if (input) {
      input.setAttribute('aria-invalid', 'true');
      const err = el('div', { className: 'field-error', role: 'alert' }, [
        el('span', { 'aria-hidden': 'true', text: '!' }),
        el('span', { text }),
      ]);
      input.insertAdjacentElement('afterend', err);
    }
  }
}

export function renderBadge(status, customLabel = null) {
  const meta = getStatusMeta(status);
  return el('span', { className: `badge badge-${meta.tone}` }, [
    el('span', { 'aria-hidden': 'true', text: meta.icon }),
    el('span', { text: customLabel || meta.label }),
  ]);
}

export function renderProgressBar(percent, label = '', toneClass = '') {
  const clamped = Math.max(0, Math.min(100, Math.round(Number(percent) || 0)));
  const fillClass = `progress-fill ${clamped >= 70 ? 'is-success' : ''} ${toneClass}`.trim();
  return el('div', { className: 'progress-wrap' }, [
    label
      ? el('div', { className: 'progress-head' }, [
          el('span', { text: label }),
          el('span', { text: `${toBnDigits(clamped)}%` }),
        ])
      : null,
    el('div', {
      className: 'progress-track',
      role: 'progressbar',
      'aria-label': label || 'Progress',
      'aria-valuenow': clamped,
      'aria-valuemin': 0,
      'aria-valuemax': 100,
    }, [
      el('div', {
        className: fillClass,
        style: `width: ${clamped}%`,
      }),
    ]),
  ]);
}

export function renderSkeleton(container, count = 3, type = 'card') {
  container.textContent = '';
  const wrap = el('div', { className: 'stack-md', 'aria-busy': 'true', 'aria-label': 'লোড হচ্ছে' });
  for (let i = 0; i < count; i++) {
    wrap.appendChild(el('div', { className: `skeleton skeleton-${type}` }));
  }
  container.appendChild(wrap);
}

export function renderEmpty(container, { title = 'কোনো তথ্য নেই', message = '', actionText = '', onAction = null, image = '/assets/img/goal-target.jpg', imageAlt = '' } = {}) {
  container.textContent = '';
  container.appendChild(
    el('div', { className: 'empty-state stack-sm' }, [
      image
        ? el('img', {
            src: image,
            alt: imageAlt || title,
            className: 'empty-illus',
          })
        : null,
      el('h3', { text: title, style: 'margin:0' }),
      message ? el('p', { className: 'muted text-sm', text: message, style: 'margin:0 auto; max-width:44ch' }) : null,
      actionText && onAction
        ? el('div', { style: 'padding-top:var(--s2)' }, [
            el('button', { type: 'button', className: 'btn btn-primary', text: actionText, onClick: onAction }),
          ])
        : null,
    ])
  );
}

export function renderError(container, { message = 'তথ্য লোড করা যায়নি।', onRetry = null } = {}) {
  container.textContent = '';
  container.appendChild(
    el('div', { className: 'alert alert-error', role: 'alert' }, [
      el('div', {}, [
        el('strong', { text: 'সমস্যা হয়েছে: ' }),
        el('span', { text: message }),
      ]),
      onRetry
        ? el('button', { type: 'button', className: 'btn btn-secondary btn-sm', text: 'আবার চেষ্টা', onClick: onRetry })
        : null,
    ])
  );
}

export function renderSaveStatus(node, state) {
  if (!node) return;
  node.className = 'save-status';
  if (state === 'saving') {
    node.textContent = '⏳ save হচ্ছে...';
  } else if (state === 'saved') {
    node.classList.add('is-saved');
    node.textContent = '✔ save হয়েছে';
  } else if (state === 'error') {
    node.classList.add('is-error');
    node.textContent = '! save হয়নি — আবার চেষ্টা চলছে';
  } else {
    node.textContent = '';
  }
}

export function modal({ title, bodyEl, actions = [], onClose = null }) {
  const prevFocus = document.activeElement;
  const backdrop = el('div', { className: 'modal-backdrop', role: 'dialog', 'aria-modal': 'true' });

  function close() {
    backdrop.remove();
    document.removeEventListener('keydown', onKey);
    if (prevFocus && typeof prevFocus.focus === 'function') prevFocus.focus();
    if (typeof onClose === 'function') onClose();
  }

  function onKey(e) {
    if (e.key === 'Escape') close();
  }
  document.addEventListener('keydown', onKey);

  const closeBtn = el('button', {
    type: 'button',
    className: 'btn btn-ghost btn-sm',
    'aria-label': 'বন্ধ করুন',
    text: '✕',
    onClick: close,
  });

  const actionRow = el('div', { className: 'modal-actions' }, actions.map((a) =>
    el('button', {
      type: 'button',
      className: `btn ${a.className || 'btn-secondary'}`,
      text: a.text,
      onClick: () => a.onClick?.(close),
    })
  ));

  const box = el('div', { className: 'modal' }, [
    el('div', { className: 'modal-head' }, [el('h2', { text: title, style: 'margin:0' }), closeBtn]),
    bodyEl,
    actions.length ? actionRow : null,
  ]);

  backdrop.appendChild(box);
  backdrop.addEventListener('click', (e) => {
    if (e.target === backdrop) close();
  });

  document.body.appendChild(backdrop);
  closeBtn.focus();
  return { close, box };
}

export function confirmModal({ title, message, confirmText = 'নিশ্চিত', cancelText = 'বাতিল', danger = false }) {
  return new Promise((resolve) => {
    let resolved = false;
    modal({
      title,
      bodyEl: el('p', { text: message }),
      onClose: () => {
        if (!resolved) resolve(false);
      },
      actions: [
        {
          text: cancelText,
          className: 'btn-secondary',
          onClick: (close) => {
            resolved = true;
            close();
            resolve(false);
          },
        },
        {
          text: confirmText,
          className: danger ? 'btn-danger' : 'btn-primary',
          onClick: (close) => {
            resolved = true;
            close();
            resolve(true);
          },
        },
      ],
    });
  });
}

/**
 * KaTeX Math/Chemistry Formula Toolbar
 */
const MATH_SNIPPETS = [
  { label: 'ভগ্নাংশ', tex: '\\frac{a}{b}' },
  { label: 'বর্গমূল', tex: '\\sqrt{x}' },
  { label: 'ঘাত', tex: 'x^{2}' },
  { label: 'সাবস্ক্রিপ্ট', tex: 'H_{2}O' },
  { label: 'তীর (→)', tex: '\\rightarrow ' },
  { label: 'উভমুখী', tex: '\\rightleftharpoons ' },
  { label: 'সমান নয়', tex: '\\neq ' },
  { label: 'ডিগ্রি (°)', tex: '^{\\circ}' },
];

export function initMathToolbar(textarea, previewEl = null) {
  const toolbar = el('div', { className: 'math-toolbar', role: 'toolbar', 'aria-label': 'সূত্র ও সমীকরণ' });

  function updatePreview() {
    if (!previewEl) return;
    const val = textarea.value.trim();
    if (!val) {
      previewEl.classList.add('hidden');
      previewEl.textContent = '';
      return;
    }
    previewEl.classList.remove('hidden');
    if (window.katex && val.includes('$')) {
      previewEl.textContent = '';
      const parts = val.split(/(\$[^$]+\$)/g);
      for (const part of parts) {
        if (part.startsWith('$') && part.endsWith('$') && part.length > 2) {
          const span = document.createElement('span');
          try {
            window.katex.render(part.slice(1, -1), span, { throwOnError: false });
          } catch {
            span.textContent = part;
          }
          previewEl.appendChild(span);
        } else {
          previewEl.appendChild(document.createTextNode(part));
        }
      }
    } else {
      previewEl.textContent = val;
    }
  }

  for (const item of MATH_SNIPPETS) {
    toolbar.appendChild(
      el('button', {
        type: 'button',
        className: 'math-btn',
        title: item.label,
        text: item.label,
        onClick: () => {
          const start = textarea.selectionStart ?? textarea.value.length;
          const end = textarea.selectionEnd ?? textarea.value.length;
          const insert = `$${item.tex}$`;
          textarea.value = textarea.value.slice(0, start) + insert + textarea.value.slice(end);
          textarea.focus();
          const pos = start + insert.length;
          textarea.setSelectionRange(pos, pos);
          textarea.dispatchEvent(new Event('input', { bubbles: true }));
        },
      })
    );
  }

  if (previewEl) {
    textarea.addEventListener('input', updatePreview);
    updatePreview();
  }

  textarea.insertAdjacentElement('beforebegin', toolbar);
}

/**
 * Student Navigation Shell — Midnight Navy Collapsible Sidebar + Shared Top Navbar
 */
export function renderStudentShell({ active = 'dashboard', title = 'EduHelp', unreadCount = 0, userName = 'শিক্ষার্থী', userSub = 'Student Panel', breadcrumb = [] }) {
  const navItems = [
    { id: 'dashboard', label: 'Dashboard', href: '/dashboard.html', ic: 'dashboard' },
    { id: 'syllabus', label: 'My Syllabus', href: '/syllabus.html', ic: 'book' },
    { id: 'exam-center', label: 'Exam Center', href: '/exam-center.html', ic: 'calendar' },
    { id: 'take-test', label: 'Take Test', href: '/take-test.html', ic: 'edit' },
    { id: 'results', label: 'My Results', href: '/results.html', ic: 'chart' },
    { id: 'mistakes', label: 'Mistake Tracker', href: '/mistakes.html', ic: 'alert' },
    { id: 'plan', label: 'Study Plan', href: '/plan.html', ic: 'checkSquare' },
    { id: 'notifications', label: 'Notifications', href: '/notifications.html', ic: 'bell', badge: unreadCount },
    { id: 'profile', label: 'My Profile', href: '/profile.html', ic: 'user' },
    { id: 'settings', label: 'Settings', href: '/settings.html', ic: 'settings' },
  ];

  const sidebarMount = document.getElementById('student-sidebar');
  let backdrop = document.getElementById('student-sidebar-backdrop');
  if (!backdrop && sidebarMount) {
    backdrop = el('div', { id: 'student-sidebar-backdrop', className: 'sidebar-backdrop hidden' });
    document.body.appendChild(backdrop);
  }

  function closeDrawer() {
    sidebarMount?.classList.remove('is-open');
    backdrop?.classList.add('hidden');
  }
  backdrop?.addEventListener('click', closeDrawer);

  if (sidebarMount) {
    sidebarMount.textContent = '';
    const brandRow = el('div', { className: 'sb-brand' }, [
      el('a', { href: '/dashboard.html', className: 'brand-logo' }, [
        el('span', { className: 'brand-mark' }, [icon('gradCap', 20)]),
        el('span', { className: 'brand-text', text: 'EduHelp' }),
      ]),
      el('button', {
        type: 'button',
        className: 'sb-collapse-btn',
        'aria-label': 'সাইডবার সংকুচিত করুন',
        onClick: () => sidebarMount.classList.toggle('is-collapsed'),
      }, [icon('chevronLeft', 16)]),
    ]);
    sidebarMount.appendChild(brandRow);

    const ul = el('ul', { className: 'nav-list' });
    for (const item of navItems) {
      ul.appendChild(
        el('li', {}, [
          el('a', {
            href: item.href,
            className: `nav-link ${active === item.id ? 'is-active' : ''}`,
          }, [
            el('span', { className: 'nav-link-inner' }, [
              icon(item.ic, 18),
              el('span', { className: 'sb-label', text: item.label }),
            ]),
            item.badge > 0 ? el('span', { className: 'sb-badge', text: String(item.badge) }) : null,
          ]),
        ])
      );
    }
    sidebarMount.appendChild(ul);

    const initial = (userName || 'S').trim().charAt(0).toUpperCase();
    sidebarMount.appendChild(
      el('div', { className: 'sb-user' }, [
        el('div', { className: 'avatar-circle', text: initial }),
        el('div', { className: 'sb-user-info' }, [
          el('div', { className: 'sb-user-name', text: userName }),
          el('div', { className: 'sb-user-role', text: userSub }),
        ]),
      ])
    );

    const logoutBtn = el('button', {
      type: 'button',
      className: 'btn btn-primary btn-sm',
      style: 'width:100%; margin-top:var(--s2)',
      onClick: async () => {
        try {
          await api.post('/api/logout', {});
        } finally {
          window.location.replace('/login.html');
        }
      },
    }, [
      icon('logout', 15),
      el('span', { className: 'sb-label', text: 'Log Out' }),
    ]);
    sidebarMount.appendChild(logoutBtn);
  }

  const topbarMount = document.getElementById('student-topbar');
  if (topbarMount) {
    topbarMount.textContent = '';
    const leftGroup = el('div', { className: 'row' }, [
      el('button', {
        type: 'button',
        className: 'mobile-menu-btn',
        'aria-label': 'মেনু খুলুন',
        onClick: () => {
          sidebarMount?.classList.add('is-open');
          backdrop?.classList.remove('hidden');
        },
      }, [icon('menu', 18)]),
      el('div', {}, [
        breadcrumb.length
          ? el('div', { className: 'breadcrumb' }, breadcrumb.map((b, i) =>
              i === breadcrumb.length - 1 ? el('span', { text: b.label }) : el('span', {}, [el('a', { href: b.href, text: b.label }), ' / '])
            ))
          : null,
        el('h1', { text: title, style: 'margin:0; font-size: var(--t-h3)' }),
      ]),
    ]);

    const searchBox = el('div', { className: 'topbar-search' }, [
      icon('search', 15),
      el('input', {
        type: 'search',
        placeholder: 'Search chapters, results...',
        'aria-label': 'Search',
        onKeydown: (e) => {
          if (e.key === 'Enter' && e.currentTarget.value.trim()) {
            window.location.href = `/syllabus.html?q=${encodeURIComponent(e.currentTarget.value.trim())}`;
          }
        },
      }),
    ]);

    const initial = (userName || 'S').trim().charAt(0).toUpperCase();
    const rightGroup = el('div', { className: 'row' }, [
      searchBox,
      el('a', {
        href: '/notifications.html',
        className: 'btn btn-secondary btn-sm',
        'aria-label': 'Notifications',
        style: 'padding:0 10px',
      }, [
        icon('bell', 16),
        unreadCount > 0 ? el('span', { className: 'badge badge-warning', text: String(unreadCount) }) : null,
      ]),
      el('a', {
        href: '/profile.html',
        className: 'avatar-circle',
        title: userName,
        'aria-label': 'My Profile',
        style: 'text-decoration:none',
        text: initial,
      }),
    ]);

    topbarMount.appendChild(leftGroup);
    topbarMount.appendChild(rightGroup);
  }
}

/**
 * Admin Navigation Shell (Sidebar + Mobile Drawer + Topbar Search & Logout)
 */
export function renderAdminShell({ active = 'overview', title = 'অ্যাডমিন প্যানেল', searchValue = '', onSearch = null }) {
  const navItems = [
    { id: 'overview', label: 'ওভারভিউ', href: '/admin/index.html' },
    { id: 'curriculum', label: 'কারিকুলাম', href: '/admin/curriculum.html' },
    { id: 'content', label: 'প্রশ্ন ব্যাংক', href: '/admin/content.html' },
    { id: 'rules', label: 'নিয়ম ও সীমা', href: '/admin/rules.html' },
    { id: 'ai-results', label: 'AI মূল্যায়ন', href: '/admin/ai-results.html' },
    { id: 'schools', label: 'স্কুল ও কাঠামো', href: '/admin/schools.html' },
    { id: 'users', label: 'ব্যবহারকারী', href: '/admin/users.html' },
    { id: 'logs', label: 'অডিট লগ', href: '/admin/logs.html' },
  ];

  const sidebar = document.getElementById('admin-sidebar');
  const backdrop = document.getElementById('admin-backdrop');
  const topbar = document.getElementById('admin-topbar');

  function toggleDrawer(open) {
    if (!sidebar || !backdrop) return;
    sidebar.classList.toggle('is-open', open);
    backdrop.classList.toggle('hidden', !open);
  }

  if (backdrop) {
    backdrop.addEventListener('click', () => toggleDrawer(false));
  }

  if (sidebar) {
    sidebar.textContent = '';
    sidebar.appendChild(
      el('div', { className: 'row-between' }, [
        el('a', { href: '/admin/index.html', className: 'brand-logo' }, [
          el('span', { className: 'brand-mark', text: 'A' }),
          el('span', {}, ['Edu', el('span', { className: 'brand-accent', text: 'Help' }), ' Admin']),
        ]),
        el('button', {
          type: 'button',
          className: 'btn btn-ghost btn-sm admin-menu-btn',
          'aria-label': 'মেনু বন্ধ করুন',
          text: '✕',
          onClick: () => toggleDrawer(false),
        }),
      ])
    );

    const ul = el('ul', { className: 'nav-list' });
    for (const item of navItems) {
      ul.appendChild(
        el('li', {}, [
          el('a', {
            href: item.href,
            className: `nav-link ${active === item.id ? 'is-active' : ''}`,
            text: item.label,
          }),
        ])
      );
    }
    sidebar.appendChild(ul);
  }

  if (topbar) {
    topbar.textContent = '';
    const left = el('div', { className: 'row' }, [
      el('button', {
        type: 'button',
        className: 'btn btn-secondary btn-sm admin-menu-btn',
        'aria-label': 'মেনু খুলুন',
        text: '☰ মেনু',
        onClick: () => toggleDrawer(true),
      }),
      el('h1', { text: title, style: 'margin:0; font-size: var(--t-h3)' }),
    ]);

    const right = el('div', { className: 'row' });
    if (typeof onSearch === 'function') {
      const searchInput = el('input', {
        type: 'search',
        className: 'input',
        placeholder: 'খুঁজুন...',
        value: searchValue,
        style: 'min-height:38px; width:min(220px, 50vw)',
        'aria-label': 'তালিকায় খুঁজুন',
      });
      searchInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') onSearch(searchInput.value.trim());
      });
      right.appendChild(searchInput);
    }

    const logoutBtn = el('button', {
      type: 'button',
      className: 'btn btn-secondary btn-sm',
      text: 'লগআউট',
      onClick: async () => {
        setButtonLoading(logoutBtn, true, 'বের হচ্ছে...');
        try {
          await api.post('/api/admin/logout', {});
        } finally {
          window.location.href = '/admin/login.html';
        }
      },
    });
    right.appendChild(logoutBtn);

    topbar.appendChild(left);
    topbar.appendChild(right);
  }
}

/**
 * Teacher Navigation Shell
 */
export function renderTeacherShell({ active = 'evaluations' }) {
  const header = document.getElementById('teacher-header');
  if (!header) return;
  header.textContent = '';
  const inner = el('div', { className: 'teacher-header-inner' }, [
    el('div', { className: 'row' }, [
      el('a', { href: '/teacher/index.html', className: 'brand-logo' }, [
        el('span', { className: 'brand-mark', text: 'T' }),
        el('span', {}, ['Edu', el('span', { className: 'brand-accent', text: 'Help' }), ' Teacher']),
      ]),
      el('nav', { className: 'row', 'aria-label': 'শিক্ষক নেভিগেশন' }, [
        el('a', {
          href: '/teacher/index.html',
          className: `btn btn-sm ${active === 'evaluations' ? 'btn-primary' : 'btn-secondary'}`,
          text: 'উত্তর যাচাই',
        }),
        el('a', {
          href: '/teacher/appeals.html',
          className: `btn btn-sm ${active === 'appeals' ? 'btn-primary' : 'btn-secondary'}`,
          text: 'আপত্তি নিষ্পত্তি',
        }),
      ]),
    ]),
    el('button', {
      type: 'button',
      className: 'btn btn-secondary btn-sm',
      text: 'লগআউট',
      onClick: async (e) => {
        const btn = e.currentTarget;
        setButtonLoading(btn, true, 'বের হচ্ছে...');
        try {
          await api.post('/api/logout', {});
        } finally {
          window.location.href = '/login.html';
        }
      },
    }),
  ]);
  header.appendChild(inner);
}
