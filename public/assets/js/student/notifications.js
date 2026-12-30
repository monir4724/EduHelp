import { api, onTabReturn } from '../core/api.js';
import {
  el,
  renderStudentShell,
  renderSkeleton,
  renderError,
  renderEmpty,
  toast,
} from '../core/ui.js';
import { formatDateTime } from '../core/format.js';

const root = document.getElementById('notif-root');

async function openNotification(n) {
  try {
    if (!n.read_at) {
      await api.put(`/api/notifications/${n.id}/read`, {});
    }
    if (n.target_url) {
      window.location.href = n.target_url;
    } else if (n.attempt_id) {
      window.location.href = `/result.html?id=${n.attempt_id}`;
    } else if (n.chapter_id) {
      window.location.href = `/chapter.html?id=${n.chapter_id}`;
    } else {
      loadNotifications();
    }
  } catch (err) {
    toast(err.message, 'error');
  }
}

async function loadNotifications() {
  renderSkeleton(root, 3, 'card');
  try {
    const res = await api.get('/api/notifications');
    const items = res?.notifications || res?.data || [];
    const unread = res?.unread_count ?? items.filter((i) => !i.read_at).length;
    renderStudentShell({ active: 'notifications', title: 'নোটিফিকেশন', unreadCount: unread });

    root.textContent = '';
    if (!items.length) {
      renderEmpty(root, {
        title: 'কোনো নোটিফিকেশন নেই',
        message: 'পরীক্ষার রিমাইন্ডার এবং মূল্যায়নের খবর এখানে দেখতে পাবেন।',
        image: '/assets/img/notif-bell.jpg',
        imageAlt: 'Notification bell illustration',
      });
      return;
    }

    const wrap = el('div', { className: 'stack-sm' });
    for (const n of items) {
      const isUnread = !n.read_at;
      wrap.appendChild(
        el('button', {
          type: 'button',
          className: `card row-between ${isUnread ? 'card-tint' : ''}`,
          style: 'width:100%; text-align:left; cursor:pointer',
          onClick: () => openNotification(n),
        }, [
          el('div', {}, [
            el('strong', { text: n.title || 'বিজ্ঞপ্তি' }),
            n.body ? el('div', { className: 'text-sm muted', text: n.body }) : null,
            el('div', { className: 'text-sm muted', text: formatDateTime(n.created_at) }),
          ]),
          isUnread ? el('span', { className: 'badge badge-info', text: 'নতুন' }) : el('span', { className: 'text-sm muted', text: 'পড়া হয়েছে' }),
        ])
      );
    }
    root.appendChild(wrap);
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadNotifications });
  }
}

loadNotifications();
onTabReturn(loadNotifications);
