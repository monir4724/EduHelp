import { api, onTabReturn } from '../core/api.js';
import {
  el,
  renderAdminShell,
  renderSkeleton,
  renderError,
  renderEmpty,
  renderBadge,
  confirmModal,
  setButtonLoading,
  toast,
} from '../core/ui.js';
import { toBnDigits } from '../core/format.js';

const root = document.getElementById('admin-root');
const urlParams = new URLSearchParams(window.location.search);
let filters = {
  status: urlParams.get('status') || '',
  type: urlParams.get('type') || '',
  page: Number(urlParams.get('page') || 1),
  q: urlParams.get('q') || '',
};

function syncUrl() {
  const u = new URL(window.location.href);
  ['status', 'type', 'q'].forEach((k) => {
    if (filters[k]) u.searchParams.set(k, filters[k]);
    else u.searchParams.delete(k);
  });
  u.searchParams.set('page', String(filters.page));
  window.history.replaceState({}, '', u);
}

function openQuestionEditor(existing = null) {
  const isPublished = existing?.status === 'published';
  const qType = existing?.type || 'mcq';

  root.textContent = '';

  const form = el('form', { className: 'card stack-sm' }, [
    el('div', { className: 'row-between' }, [
      el('h2', { text: existing ? `প্রশ্ন #${toBnDigits(existing.id)} সম্পাদনা` : 'নতুন প্রশ্ন যোগ', style: 'margin:0' }),
      existing ? el('span', { className: 'badge badge-info', text: `ভার্সন ${toBnDigits(existing.version_number ?? 1)}` }) : null,
    ]),
    isPublished
      ? el('div', { className: 'alert alert-warning text-sm', text: 'প্রকাশিত প্রশ্ন সম্পাদনা করলে একটি নতুন খসড়া (Draft) ভার্সন তৈরি হবে।' })
      : null,
  ]);

  const typeSel = el('select', { name: 'type', className: 'select', disabled: Boolean(existing) }, [
    el('option', { value: 'mcq', text: 'MCQ', selected: qType === 'mcq' }),
    el('option', { value: 'short', text: 'সংক্ষিপ্ত', selected: qType === 'short' }),
    el('option', { value: 'creative', text: 'সৃজনশীল', selected: qType === 'creative' }),
    el('option', { value: 'writing', text: 'লিখন (Writing)', selected: qType === 'writing' }),
  ]);

  const chapterInp = el('input', { name: 'chapter_id', type: 'number', className: 'input', value: existing?.chapter_id || '', required: true, placeholder: 'অধ্যায় ID' });
  const conceptInp = el('input', { name: 'concept_id', type: 'number', className: 'input', value: existing?.concept_id || '', required: true, placeholder: 'কনসেপ্ট ID' });
  const stemInp = el('textarea', { name: 'stem', className: 'textarea', placeholder: 'প্রশ্ন বা উদ্দীপক লিখুন...' });
  stemInp.value = existing?.stimulus || existing?.stem || '';

  const mcqKeyInp = el('input', { name: 'correct_option', type: 'number', className: 'input', min: 1, max: 4, value: existing?.correct_option || 1 });
  const optInputs = [1, 2, 3, 4].map((n) =>
    el('input', { name: `opt_${n}`, type: 'text', className: 'input', placeholder: `বিকল্প ${toBnDigits(n)}`, value: existing?.options?.[n - 1]?.text || '' })
  );

  const marksInp = el('input', { name: 'marks', type: 'number', className: 'input', value: existing?.marks || 10 });
  const criteriaSumInp = el('input', { name: 'criteria_sum', type: 'number', className: 'input', value: existing?.criteria_sum || 10 });
  const modelInp = el('textarea', { name: 'model_answer', className: 'textarea', placeholder: 'মডেল উত্তর ও মূল পয়েন্ট...' });
  modelInp.value = existing?.model_answer || '';

  const previewBox = el('div', { className: 'card stack-sm' }, [
    el('h3', { text: 'শিক্ষার্থীর প্রিভিউ (Student Preview)' }),
    el('div', { id: 'student-preview-body', className: 'stack-sm' }),
  ]);

  function updatePreview() {
    const pBody = previewBox.querySelector('#student-preview-body');
    pBody.textContent = '';
    pBody.appendChild(el('p', { text: stemInp.value || '(প্রশ্ন/উদ্দীপক এখানে দেখা যাবে)', style: 'white-space:pre-wrap' }));
    if (typeSel.value === 'mcq') {
      optInputs.forEach((inp, i) => {
        if (inp.value) pBody.appendChild(el('div', { className: 'mcq-option', text: `${toBnDigits(i + 1)}. ${inp.value}` }));
      });
    } else {
      pBody.appendChild(el('span', { className: 'badge badge-neutral', text: `নম্বর: ${toBnDigits(marksInp.value)}` }));
    }
  }

  stemInp.addEventListener('input', updatePreview);
  optInputs.forEach((i) => i.addEventListener('input', updatePreview));
  typeSel.addEventListener('change', updatePreview);

  form.appendChild(el('div', { className: 'grid-2' }, [
    el('div', { className: 'field' }, [el('label', { text: 'ধরন' }), typeSel]),
    el('div', { className: 'field' }, [el('label', { text: 'অধ্যায় ID' }), chapterInp]),
  ]));
  form.appendChild(el('div', { className: 'field' }, [el('label', { text: 'কনসেপ্ট ID *' }), conceptInp]));
  form.appendChild(el('div', { className: 'field' }, [el('label', { text: 'প্রশ্ন / উদ্দীপক' }), stemInp]));
  form.appendChild(el('div', { className: 'stack-sm' }, [
    el('strong', { className: 'text-sm', text: 'MCQ বিকল্প ও সঠিক উত্তর (১–৪)' }),
    ...optInputs,
    el('div', { className: 'field' }, [el('label', { text: 'সঠিক বিকল্প নম্বর' }), mcqKeyInp]),
  ]));
  form.appendChild(el('div', { className: 'grid-2' }, [
    el('div', { className: 'field' }, [el('label', { text: 'মোট নম্বর' }), marksInp]),
    el('div', { className: 'field' }, [el('label', { text: 'Criteria যোগফল' }), criteriaSumInp]),
  ]));
  form.appendChild(el('div', { className: 'field' }, [el('label', { text: 'মডেল উত্তর' }), modelInp]));

  const saveBtn = el('button', { type: 'submit', className: 'btn btn-primary', text: isPublished ? 'নতুন ভার্সন তৈরি করুন' : 'খসড়া সংরক্ষণ' });
  const publishBtn = existing && !isPublished
    ? el('button', {
        type: 'button',
        className: 'btn btn-secondary',
        text: 'Publish করুন',
        onClick: async () => {
          if (!conceptInp.value) return toast('Publish করতে কনসেপ্ট ট্যাগ আবশ্যিক', 'error');
          if (typeSel.value === 'mcq') {
            const k = Number(mcqKeyInp.value);
            if (!k || k < 1 || k > 4 || !optInputs[k - 1].value.trim()) {
              return toast('MCQ-তে ঠিক ১টি সঠিক বিকল্প থাকতে হবে', 'error');
            }
          } else if (Number(marksInp.value) !== Number(criteriaSumInp.value)) {
            return toast('Criteria-এর যোগফল ও মোট নম্বর সমান হতে হবে', 'error');
          }
          setButtonLoading(publishBtn, true, 'প্রকাশ হচ্ছে...');
          try {
            await api.post(`/api/admin/versions/${existing.version_id || existing.id}/publish`, {});
            toast('প্রশ্ন প্রকাশিত হয়েছে', 'success');
            loadQuestions();
          } catch (err) {
            toast(err.message, 'error');
            setButtonLoading(publishBtn, false);
          }
        },
      })
    : null;

  form.appendChild(el('div', { className: 'row' }, [
    el('button', { type: 'button', className: 'btn btn-secondary', text: 'ফিরে যান', onClick: loadQuestions }),
    saveBtn,
    publishBtn,
  ]));

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    setButtonLoading(saveBtn, true, 'সংরক্ষণ হচ্ছে...');
    try {
      const payload = {
        type: typeSel.value,
        chapter_id: Number(chapterInp.value),
        concept_id: Number(conceptInp.value),
        stem: stemInp.value.trim(),
        stimulus: typeSel.value === 'creative' ? stemInp.value.trim() : null,
        marks: Number(marksInp.value),
        model_answer: modelInp.value.trim(),
        options: optInputs.map((o, idx) => ({ text: o.value.trim(), is_correct: Number(mcqKeyInp.value) === idx + 1 })),
      };
      if (!existing) {
        await api.post('/api/admin/questions', payload);
      } else if (isPublished) {
        const ok = await confirmModal({
          title: 'নতুন ভার্সন তৈরি করবেন?',
          message: 'প্রকাশিত প্রশ্ন সরাসরি বদলানো যায় না; একটি নতুন খসড়া ভার্সন তৈরি হবে।',
          confirmText: 'হ্যাঁ, তৈরি করুন',
        });
        if (!ok) return setButtonLoading(saveBtn, false);
        await api.post(`/api/admin/questions/${existing.id}/versions`, payload);
      } else {
        await api.put(`/api/admin/versions/${existing.version_id || existing.id}`, payload);
      }
      toast('সংরক্ষণ হয়েছে', 'success');
      loadQuestions();
    } catch (err) {
      toast(err.message, 'error');
      setButtonLoading(saveBtn, false);
    }
  });

  updatePreview();
  root.appendChild(el('div', { className: 'split-editor' }, [form, previewBox]));
}

async function loadQuestions() {
  renderAdminShell({
    active: 'content',
    title: 'প্রশ্ন ব্যাংক',
    searchValue: filters.q,
    onSearch: (q) => {
      filters.q = q;
      filters.page = 1;
      syncUrl();
      loadQuestions();
    },
  });
  renderSkeleton(root, 3, 'card');

  try {
    const qs = new URLSearchParams();
    if (filters.status) qs.set('status', filters.status);
    if (filters.type) qs.set('type', filters.type);
    if (filters.q) qs.set('q', filters.q);
    qs.set('page', String(filters.page));

    const res = await api.get(`/api/admin/questions?${qs.toString()}`);
    const list = res?.questions || res?.data || [];

    root.textContent = '';

    const statusSel = el('select', { className: 'select', 'aria-label': 'অবস্থা' }, [
      el('option', { value: '', text: 'সব অবস্থা' }),
      el('option', { value: 'draft', text: 'খসড়া (Draft)' }),
      el('option', { value: 'published', text: 'প্রকাশিত (Published)' }),
    ]);
    statusSel.value = filters.status;
    statusSel.addEventListener('change', () => {
      filters.status = statusSel.value;
      filters.page = 1;
      syncUrl();
      loadQuestions();
    });

    const typeSel = el('select', { className: 'select', 'aria-label': 'ধরন' }, [
      el('option', { value: '', text: 'সব ধরন' }),
      el('option', { value: 'mcq', text: 'MCQ' }),
      el('option', { value: 'short', text: 'সংক্ষিপ্ত' }),
      el('option', { value: 'creative', text: 'সৃজনশীল' }),
    ]);
    typeSel.value = filters.type;
    typeSel.addEventListener('change', () => {
      filters.type = typeSel.value;
      filters.page = 1;
      syncUrl();
      loadQuestions();
    });

    root.appendChild(
      el('div', { className: 'row-between', style: 'margin-bottom:var(--s3)' }, [
        el('div', { className: 'filter-bar', style: 'margin:0' }, [statusSel, typeSel]),
        el('button', { type: 'button', className: 'btn btn-primary btn-sm', text: '+ নতুন প্রশ্ন', onClick: () => openQuestionEditor(null) }),
      ])
    );

    if (!list.length) {
      const box = el('div');
      renderEmpty(box, { title: 'কোনো প্রশ্ন পাওয়া যায়নি', actionText: 'নতুন প্রশ্ন যোগ করুন', onAction: () => openQuestionEditor(null) });
      root.appendChild(box);
      return;
    }

    const tbody = el('tbody');
    for (const q of list) {
      tbody.appendChild(
        el('tr', {}, [
          el('td', { text: `#${toBnDigits(q.id)}` }),
          el('td', { text: q.type?.toUpperCase() || '—' }),
          el('td', { text: (q.stem || q.stimulus || '').slice(0, 70) }),
          el('td', {}, [renderBadge(q.status || 'draft')]),
          el('td', {}, [
            el('div', { className: 'row' }, [
              el('button', { type: 'button', className: 'btn btn-secondary btn-sm', text: 'সম্পাদনা', onClick: () => openQuestionEditor(q) }),
              el('button', {
                type: 'button',
                className: 'btn btn-secondary btn-sm',
                text: q.is_active !== false ? 'বন্ধ করুন' : 'চালু করুন',
                onClick: async () => {
                  await api.put(`/api/admin/questions/${q.id}/active`, { is_active: q.is_active === false });
                  toast('হালনাগাদ হয়েছে', 'success');
                  loadQuestions();
                },
              }),
            ]),
          ]),
        ])
      );
    }

    root.appendChild(
      el('div', { className: 'table-wrap' }, [
        el('table', { className: 'table' }, [
          el('thead', {}, [
            el('tr', {}, [
              el('th', { text: 'ID' }),
              el('th', { text: 'ধরন' }),
              el('th', { text: 'প্রশ্ন' }),
              el('th', { text: 'অবস্থা' }),
              el('th', { text: 'কাজ' }),
            ]),
          ]),
          tbody,
        ]),
      ])
    );
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadQuestions });
  }
}

loadQuestions();
onTabReturn(loadQuestions);
