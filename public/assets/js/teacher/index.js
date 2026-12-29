import { api, onTabReturn } from '../core/api.js';
import {
  el,
  renderTeacherShell,
  renderSkeleton,
  renderError,
  renderEmpty,
  renderBadge,
  setButtonLoading,
  toast,
} from '../core/ui.js';
import { toBnDigits } from '../core/format.js';

const root = document.getElementById('teacher-root');
let queueFilter = '';
let selectedIdx = 0;
let mobileTab = 'answer'; // 'answer' | 'rubric'
let items = [];

function renderSplitView() {
  root.textContent = '';

  const filterSel = el('select', { className: 'select', style: 'max-width:220px', 'aria-label': 'রিভিউ ফিল্টার' }, [
    el('option', { value: '', text: 'সব উত্তর' }),
    el('option', { value: 'new', text: 'নতুন AI মূল্যায়ন' }),
    el('option', { value: 'appealed', text: 'আপত্তি আছে' }),
    el('option', { value: 'reviewed', text: 'দেখা শেষ' }),
  ]);
  filterSel.value = queueFilter;
  filterSel.addEventListener('change', () => {
    queueFilter = filterSel.value;
    selectedIdx = 0;
    loadEvaluations();
  });

  const topBar = el('div', { className: 'row-between', style: 'margin-bottom:var(--s3)' }, [
    el('div', { className: 'row' }, [
      filterSel,
      el('span', { className: 'text-sm muted', text: `মোট ${toBnDigits(items.length)}টি উত্তর` }),
    ]),
    items.length > 1
      ? el('button', {
          type: 'button',
          className: 'btn btn-secondary btn-sm',
          text: 'পরের উত্তর →',
          onClick: () => {
            selectedIdx = (selectedIdx + 1) % items.length;
            renderSplitView();
          },
        })
      : null,
  ]);

  root.appendChild(topBar);

  if (!items.length) {
    const box = el('div');
    renderEmpty(box, { title: 'যাচাই করার জন্য কোনো উত্তর নেই' });
    root.appendChild(box);
    return;
  }

  selectedIdx = Math.max(0, Math.min(items.length - 1, selectedIdx));
  const ev = items[selectedIdx];

  // Mobile Tabs
  const mTabs = el('div', { className: 'mobile-tabs' }, [
    el('button', {
      type: 'button',
      className: `btn btn-sm ${mobileTab === 'answer' ? 'btn-primary' : 'btn-secondary'}`,
      text: 'প্রশ্ন ও উত্তর',
      onClick: () => { mobileTab = 'answer'; renderSplitView(); },
    }),
    el('button', {
      type: 'button',
      className: `btn btn-sm ${mobileTab === 'rubric' ? 'btn-primary' : 'btn-secondary'}`,
      text: 'Rubric ও নম্বর',
      onClick: () => { mobileTab = 'rubric'; renderSplitView(); },
    }),
  ]);
  root.appendChild(mTabs);

  // Left: Question, Stimulus, Student Answer & Images (61.8%)
  const leftPane = el('section', {
    className: `card stack-md ${mobileTab !== 'answer' ? 'hidden-mobile' : ''}`,
  }, [
    el('div', { className: 'row-between' }, [
      el('strong', { text: `উত্তর #${toBnDigits(ev.answer_id || ev.id)}` }),
      renderBadge(ev.status || 'graded'),
    ]),
    ev.stimulus
      ? el('div', { className: 'stimulus-box text-sm', text: ev.stimulus })
      : null,
    el('div', {}, [
      el('strong', { className: 'text-sm', text: 'প্রশ্ন:' }),
      el('p', { text: ev.prompt || ev.stem || '—', style: 'margin:var(--s1) 0 0' }),
    ]),
    el('div', { style: 'padding-top:var(--s2); border-top:1px solid var(--line)' }, [
      el('strong', { className: 'text-sm', text: 'শিক্ষার্থীর উত্তর:' }),
      el('p', { text: ev.answer_text || '(ফাঁকা উত্তর)', style: 'margin:var(--s1) 0 0; white-space:pre-wrap' }),
    ]),
  ]);

  if (ev.images?.length) {
    const imgGrid = el('div', { className: 'img-preview-grid' }, ev.images.map((img) =>
      el('a', { href: img.signed_url || img.url, target: '_blank', rel: 'noopener' }, [
        el('img', { src: img.signed_url || img.url, alt: 'শিক্ষার্থীর খাতার ছবি', style: 'width:120px; height:120px; object-fit:cover; border-radius:var(--r-input)' }),
      ])
    ));
    leftPane.appendChild(imgGrid);
  }

  // Right: Rubric & Override Form (38.2%)
  const criteriaScores = {};
  const criteriaList = ev.criteria || [];
  const critNodes = criteriaList.map((c) => {
    criteriaScores[c.id] = Number(c.score ?? 0);
    const sel = el('select', { className: 'select', style: 'width:80px; min-height:36px', 'aria-label': c.description }, [
      el('option', { value: '0', text: '০', selected: criteriaScores[c.id] === 0 }),
      el('option', { value: '1', text: '১', selected: criteriaScores[c.id] === 1 }),
    ]);
    sel.addEventListener('change', () => {
      criteriaScores[c.id] = Number(sel.value);
    });
    return el('div', { className: 'row-between', style: 'padding:var(--s2) 0; border-bottom:1px solid var(--line)' }, [
      el('span', { className: 'text-sm', text: c.description, style: 'flex:1' }),
      sel,
    ]);
  });

  const reasonInp = el('textarea', {
    className: 'textarea',
    required: true,
    placeholder: 'নম্বর সংশোধনের কারণ লিখুন (বাধ্যতামূলক)...',
  });

  const submitBtn = el('button', { type: 'submit', className: 'btn btn-primary', text: 'নম্বর সংশোধন ও সংরক্ষণ' });

  const rightPane = el('form', {
    className: `card stack-md ${mobileTab !== 'rubric' ? 'hidden-mobile' : ''}`,
    onSubmit: async (e) => {
      e.preventDefault();
      const reason = reasonInp.value.trim();
      if (!reason) return toast('সংশোধনের কারণ অবশ্যই লিখতে হবে', 'warning');
      setButtonLoading(submitBtn, true, 'সংরক্ষণ হচ্ছে...');
      try {
        await api.post(`/api/teacher/answers/${ev.answer_id || ev.id}/override`, {
          criteria: criteriaScores,
          reason,
        });
        toast('নম্বর সংশোধন হয়েছে', 'success');
        if (selectedIdx < items.length - 1) selectedIdx += 1;
        loadEvaluations();
      } catch (err) {
        toast(err.message, 'error');
        setButtonLoading(submitBtn, false);
      }
    },
  }, [
    el('div', { className: 'row-between' }, [
      el('h2', { className: 'card-title', text: 'Rubric ও নম্বর', style: 'margin:0' }),
      el('span', { className: 'badge badge-info', text: `AI নম্বর: ${toBnDigits(ev.ai_score ?? ev.score ?? 0)}` }),
    ]),
    ev.previous_score !== undefined && ev.previous_score !== null
      ? el('div', { className: 'text-sm muted', text: `আগের নম্বর: ${toBnDigits(ev.previous_score)}` })
      : null,
    el('div', { className: 'stack-sm' }, critNodes),
    el('div', { className: 'field' }, [
      el('label', { text: 'সংশোধনের কারণ *' }),
      reasonInp,
    ]),
    submitBtn,
  ]);

  if (mobileTab === 'answer') rightPane.classList.add('hidden');
  if (mobileTab === 'rubric') leftPane.classList.add('hidden');
  // Ensure desktop always shows both via inline media check or CSS class
  if (window.innerWidth >= 900) {
    leftPane.classList.remove('hidden');
    rightPane.classList.remove('hidden');
  }

  root.appendChild(el('div', { className: 'teacher-split' }, [leftPane, rightPane]));
}

async function loadEvaluations() {
  renderTeacherShell({ active: 'evaluations' });
  renderSkeleton(root, 3, 'card');
  try {
    const qs = queueFilter ? `?filter=${encodeURIComponent(queueFilter)}` : '';
    const res = await api.get(`/api/teacher/evaluations${qs}`);
    items = res?.evaluations || res?.data || [];
    renderSplitView();
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadEvaluations });
  }
}

window.addEventListener('resize', () => {
  if (items.length) renderSplitView();
});

loadEvaluations();
onTabReturn(loadEvaluations);
