import { api, onTabReturn } from '../core/api.js';
import {
  el,
  renderAdminShell,
  renderSkeleton,
  renderError,
  renderEmpty,
  confirmModal,
  modal,
  toast,
} from '../core/ui.js';
import { toBnDigits } from '../core/format.js';

const root = document.getElementById('admin-root');

function openMergeModal(sourceSchool, allSchools) {
  const others = allSchools.filter((s) => s.id !== sourceSchool.id);
  const sel = el('select', { className: 'select' }, others.map((s) =>
    el('option', { value: s.id, text: `${s.name} (#${toBnDigits(s.id)})` })
  ));

  modal({
    title: `"${sourceSchool.name}" একত্র (Merge) করুন`,
    bodyEl: el('div', { className: 'stack-sm' }, [
      el('p', { className: 'text-sm muted', text: 'এই স্কুলের সব শিক্ষার্থী ও পরীক্ষার কাঠামো নিচের নির্বাচিত মূল স্কুলে স্থানান্তর হবে।' }),
      sel,
    ]),
    actions: [
      { text: 'বাতিল', className: 'btn-secondary', onClick: (c) => c() },
      {
        text: 'একত্র করুন',
        className: 'btn-danger',
        onClick: async (close) => {
          const ok = await confirmModal({
            title: 'একত্র করার চূড়ান্ত নিশ্চিতকরণ',
            message: `"${sourceSchool.name}"-কে নির্বাচিত স্কুলে একত্র করতে চান?`,
            confirmText: 'হ্যাঁ, একত্র করুন',
            danger: true,
          });
          if (!ok) return;
          try {
            await api.post(`/api/admin/schools/${sourceSchool.id}/merge`, { target_school_id: Number(sel.value) });
            toast('স্কুল একত্র করা হয়েছে', 'success');
            close();
            loadSchools();
          } catch (err) {
            toast(err.message, 'error');
          }
        },
      },
    ],
  });
}

async function loadSchools() {
  renderAdminShell({ active: 'schools', title: 'স্কুল ও পরীক্ষার কাঠামো' });
  renderSkeleton(root, 3, 'card');

  try {
    const res = await api.get('/api/admin/schools');
    const schools = res?.schools || res?.data || [];

    root.textContent = '';
    if (!schools.length) {
      renderEmpty(root, { title: 'কোনো স্কুল পাওয়া যায়নি' });
      return;
    }

    const wrap = el('div', { className: 'stack-md' });
    for (const s of schools) {
      const sysList = el('div', { className: 'stack-sm' });
      for (const sys of s.exam_systems || []) {
        sysList.appendChild(
          el('div', { className: 'row-between', style: 'padding-top:var(--s2); border-top:1px solid var(--line)' }, [
            el('span', { className: 'text-sm', text: `${sys.name || sys.system_type} (${sys.academic_year || ''})` }),
            sys.is_verified
              ? el('span', { className: 'badge badge-success', text: '✔ যাচাইকৃত' })
              : el('button', {
                  type: 'button',
                  className: 'btn btn-primary btn-sm',
                  text: 'কাঠামো যাচাই করুন',
                  onClick: async () => {
                    await api.put(`/api/admin/exam-systems/${sys.id}/verify`, { is_verified: true });
                    toast('কাঠামো যাচাই হয়েছে', 'success');
                    loadSchools();
                  },
                }),
          ])
        );
      }

      wrap.appendChild(
        el('article', { className: 'card stack-sm' }, [
          el('div', { className: 'row-between' }, [
            el('strong', { text: `${s.name} (#${toBnDigits(s.id)})` }),
            el('button', {
              type: 'button',
              className: 'btn btn-secondary btn-sm',
              text: 'Duplicate একত্র করুন',
              onClick: () => openMergeModal(s, schools),
            }),
          ]),
          sysList,
        ])
      );
    }
    root.appendChild(wrap);
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadSchools });
  }
}

loadSchools();
onTabReturn(loadSchools);
