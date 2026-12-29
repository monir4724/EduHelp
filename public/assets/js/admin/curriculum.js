import { api, onTabReturn } from '../core/api.js';
import { el, renderAdminShell, renderSkeleton, renderError, modal, toast } from '../core/ui.js';

const root = document.getElementById('admin-root');

function openCurriculumModal(type, parentId = null, existing = null) {
  const labels = {
    version: 'কারিকুলাম ভার্সন',
    subject: 'বিষয়',
    paper: 'পত্র',
    chapter: 'অধ্যায়',
    concept: 'কনসেপ্ট',
  };
  const form = el('form', { className: 'stack-sm' }, [
    el('div', { className: 'field' }, [
      el('label', { for: 'curr-name', text: `${labels[type] || type}-এর নাম` }),
      el('input', { id: 'curr-name', name: 'name', type: 'text', className: 'input', value: existing?.name || '', required: true }),
    ]),
    type === 'subject'
      ? el('div', { className: 'field' }, [
          el('label', { for: 'curr-cls', text: 'শ্রেণি (৬–১২)' }),
          el('input', { id: 'curr-cls', name: 'class_level', type: 'number', className: 'input', value: existing?.class_level || 9, min: 6, max: 12 }),
        ])
      : null,
  ]);

  modal({
    title: existing ? `${labels[type]} সম্পাদনা` : `নতুন ${labels[type]} যোগ`,
    bodyEl: form,
    actions: [
      { text: 'বাতিল', className: 'btn-secondary', onClick: (c) => c() },
      {
        text: 'সংরক্ষণ',
        className: 'btn-primary',
        onClick: async (close) => {
          const payload = { name: form.name.value.trim(), parent_id: parentId };
          if (form.class_level) payload.class_level = Number(form.class_level.value);
          if (!payload.name) return toast('নাম দিন', 'warning');
          try {
            if (existing) {
              await api.put(`/api/admin/curriculum/${type}/${existing.id}`, payload);
            } else {
              await api.post(`/api/admin/curriculum/${type}`, payload);
            }
            toast('সংরক্ষণ হয়েছে', 'success');
            close();
            loadCurriculum();
          } catch (err) {
            toast(err.message, 'error');
          }
        },
      },
    ],
  });
}

async function toggleActive(type, item) {
  try {
    await api.put(`/api/admin/curriculum/${type}/${item.id}`, { is_active: !item.is_active });
    toast(item.is_active ? 'বন্ধ করা হয়েছে' : 'চালু করা হয়েছে', 'success');
    loadCurriculum();
  } catch (err) {
    toast(err.message, 'error');
  }
}

function renderNode(type, item, childType, childrenList, addLabel) {
  const box = el('div', { className: 'tree-node' }, [
    el('div', { className: 'tree-item' }, [
      el('div', { className: 'row' }, [
        el('strong', { text: item.name }),
        el('span', {
          className: `badge ${item.is_active !== false ? 'badge-success' : 'badge-neutral'}`,
          text: item.is_active !== false ? 'চালু' : 'বন্ধ',
        }),
      ]),
      el('div', { className: 'row' }, [
        el('button', { type: 'button', className: 'btn btn-secondary btn-sm', text: 'সম্পাদনা', onClick: () => openCurriculumModal(type, null, item) }),
        el('button', { type: 'button', className: 'btn btn-secondary btn-sm', text: item.is_active !== false ? 'বন্ধ করুন' : 'চালু করুন', onClick: () => toggleActive(type, item) }),
        childType
          ? el('button', { type: 'button', className: 'btn btn-primary btn-sm', text: `+ ${addLabel}`, onClick: () => openCurriculumModal(childType, item.id) })
          : null,
      ]),
    ]),
  ]);

  for (const ch of childrenList || []) {
    if (childType === 'subject') {
      box.appendChild(renderNode('subject', ch, 'chapter', ch.chapters || ch.papers, 'অধ্যায়'));
    } else if (childType === 'chapter') {
      box.appendChild(renderNode('chapter', ch, 'concept', ch.concepts, 'কনসেপ্ট'));
    } else if (childType === 'concept') {
      box.appendChild(renderNode('concept', ch, null, [], ''));
    }
  }
  return box;
}

async function loadCurriculum() {
  renderAdminShell({ active: 'curriculum', title: 'কারিকুলাম' });
  renderSkeleton(root, 3, 'card');
  try {
    const res = await api.get('/api/admin/curriculum');
    const versions = res?.versions || res?.data || [];
    root.textContent = '';

    root.appendChild(
      el('div', { className: 'row-between', style: 'margin-bottom:var(--s3)' }, [
        el('p', { className: 'muted text-sm', text: 'ভার্সন → বিষয় → অধ্যায় → কনসেপ্ট পরিচালনা করুন।', style: 'margin:0' }),
        el('button', { type: 'button', className: 'btn btn-primary btn-sm', text: '+ নতুন ভার্সন', onClick: () => openCurriculumModal('version') }),
      ])
    );

    const treeWrap = el('div', { className: 'stack-md' });
    for (const v of versions) {
      treeWrap.appendChild(renderNode('version', v, 'subject', v.subjects, 'বিষয়'));
    }
    root.appendChild(treeWrap);
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadCurriculum });
  }
}

loadCurriculum();
onTabReturn(loadCurriculum);
