import { api, uploadFile } from '../core/api.js';
import {
  el,
  renderSkeleton,
  renderError,
  renderBadge,
  renderSaveStatus,
  confirmModal,
  initMathToolbar,
  setButtonLoading,
  toast,
} from '../core/ui.js';
import { createServerTimer } from '../core/timer.js';
import { getQueryParam, toBnDigits } from '../core/format.js';

const attemptId = getQueryParam('id');
const root = document.getElementById('attempt-root');
const titleEl = document.getElementById('attempt-title');
const saveIndicator = document.getElementById('save-indicator');
const timerBox = document.getElementById('timer-box');
const footer = document.getElementById('attempt-footer');
const prevQBtn = document.getElementById('prev-q-btn');
const nextQBtn = document.getElementById('next-q-btn');
const submitSecBtn = document.getElementById('submit-sec-btn');
const submitAllBtn = document.getElementById('submit-all-btn');

let attemptData = null;
let activeSection = null;
let currentQIndex = 0;
let timerCtrl = null;
const pendingSaves = new Map();
const debounceTimers = new Map();

function getSectionLabel(type) {
  if (type === 'mcq') return 'বহুনির্বাচনি (MCQ)';
  if (type === 'short') return 'সংক্ষিপ্ত প্রশ্ন';
  if (type === 'creative') return 'সৃজনশীল প্রশ্ন';
  return type;
}

function getDefaultDurationText(sec) {
  if (sec.type === 'mcq') return '১০ মিনিট';
  if (sec.type === 'short') return '৯ মিনিট';
  return 'প্রতি প্রশ্নে ২০ মিনিট';
}

function stopTimer() {
  if (timerCtrl) {
    timerCtrl.stop();
    timerCtrl = null;
  }
}

async function handleConflict(err) {
  toast(err.message || 'তথ্যে পরিবর্তন হয়েছে, নতুন অবস্থা আনা হচ্ছে।', 'warning');
  await loadAttempt();
}

async function saveAnswer(partId, payload, isRetry = false) {
  renderSaveStatus(saveIndicator, 'saving');
  try {
    const res = await api.put(`/api/attempts/${attemptId}/answers/${partId}`, payload);
    pendingSaves.delete(partId);
    renderSaveStatus(saveIndicator, 'saved');
    return res;
  } catch (err) {
    if (err.status === 409) {
      await handleConflict(err);
      return null;
    }
    renderSaveStatus(saveIndicator, 'error');
    if (!isRetry) {
      window.setTimeout(() => {
        if (pendingSaves.has(partId)) {
          saveAnswer(partId, pendingSaves.get(partId), true);
        }
      }, 3000);
    }
    return null;
  }
}

function scheduleAutosave(partId, payload) {
  pendingSaves.set(partId, payload);
  renderSaveStatus(saveIndicator, 'saving');
  if (debounceTimers.has(partId)) {
    window.clearTimeout(debounceTimers.get(partId));
  }
  const t = window.setTimeout(() => {
    debounceTimers.delete(partId);
    saveAnswer(partId, payload);
  }, 2000);
  debounceTimers.set(partId, t);
}

async function flushPendingSaves() {
  for (const [partId, timer] of debounceTimers.entries()) {
    window.clearTimeout(timer);
    debounceTimers.delete(partId);
  }
  for (const [partId, payload] of pendingSaves.entries()) {
    await saveAnswer(partId, payload);
  }
}

async function startSection(sec) {
  const limitInfo = attemptData?.daily_creative_limit;
  const isCreative = sec.type === 'creative';
  const msg = isCreative && limitInfo
    ? `এই অংশের সময়: ${getDefaultDurationText(sec)}। আজ আপনার বাকি সৃজনশীল সীমা: ${toBnDigits(limitInfo.remaining ?? 0)} / ${toBnDigits(limitInfo.limit ?? 3)} টি। শুরু করলে ১টি সীমা গণনা হবে।`
    : `এই অংশের সময়: ${getDefaultDurationText(sec)}। একবার শুরু করলে সময় চলতে থাকবে।`;

  const ok = await confirmModal({
    title: `${getSectionLabel(sec.type)} শুরু করবেন?`,
    message: msg,
    confirmText: 'শুরু করুন',
  });
  if (!ok) return;

  try {
    await api.post(`/api/attempts/${attemptId}/sections/${sec.id}/start`, {});
    await loadAttempt();
  } catch (err) {
    if (err.status === 409) {
      await handleConflict(err);
    } else {
      toast(err.message, 'error');
    }
  }
}

async function submitSection(sec, auto = false) {
  if (!auto) {
    const questions = sec.questions || [];
    const unanswered = questions.filter((q) => !q.parts?.some((p) => p.answer_text || p.selected_option_id)).length;
    const ok = await confirmModal({
      title: `${getSectionLabel(sec.type)} জমা দেবেন?`,
      message: unanswered > 0
        ? `এখনো ${toBnDigits(unanswered)}টি প্রশ্নের উত্তর দেওয়া হয়নি। তবুও জমা দেবেন?`
        : 'সব প্রশ্নের উত্তর দেওয়া হয়েছে। অংশটি জমা দেবেন?',
      confirmText: 'জমা দিন',
    });
    if (!ok) return;
  }

  await flushPendingSaves();
  try {
    await api.post(`/api/attempts/${attemptId}/sections/${sec.id}/submit`, {});
    toast(auto ? 'সময় শেষ — উত্তর স্বয়ংক্রিয়ভাবে জমা হয়েছে' : 'অংশটি জমা হয়েছে', auto ? 'warning' : 'success');
    stopTimer();
    await loadAttempt();
  } catch (err) {
    if (err.status === 409) await handleConflict(err);
    else toast(err.message, 'error');
  }
}

async function submitFullAttempt() {
  const ok = await confirmModal({
    title: 'পুরো পরীক্ষা জমা দেবেন?',
    message: 'জমা দিলে বাকি সব অংশ বন্ধ হয়ে যাবে এবং মূল্যায়ন শুরু হবে।',
    confirmText: 'হ্যাঁ, জমা দিন',
  });
  if (!ok) return;

  setButtonLoading(submitAllBtn, true, 'জমা হচ্ছে...');
  await flushPendingSaves();
  try {
    await api.post(`/api/attempts/${attemptId}/submit`, {});
    stopTimer();
    window.location.replace(`/result.html?id=${attemptId}`);
  } catch (err) {
    if (err.status === 409) await handleConflict(err);
    else toast(err.message, 'error');
    setButtonLoading(submitAllBtn, false);
  }
}

function renderImageUploader(part) {
  const wrap = el('div', { className: 'stack-sm' });
  const images = part.images || [];
  const progressText = el('div', { className: 'text-sm muted hidden' });

  const previewGrid = el('div', { className: 'img-preview-grid' });
  function drawPreviews() {
    previewGrid.textContent = '';
    for (const img of images) {
      const item = el('div', { className: 'img-preview-item' }, [
        el('img', { src: img.url || img.signed_url, alt: 'উত্তরের ছবি' }),
        el('button', {
          type: 'button',
          className: 'img-remove-btn',
          'aria-label': 'ছবি মুছুন',
          text: '✕',
          onClick: async () => {
            try {
              await api.del(`/api/images/${img.id}`);
              const idx = images.findIndex((i) => i.id === img.id);
              if (idx >= 0) images.splice(idx, 1);
              drawPreviews();
              toast('ছবি মুছে ফেলা হয়েছে', 'success');
            } catch (err) {
              toast(err.message, 'error');
            }
          },
        }),
      ]);
      previewGrid.appendChild(item);
    }
  }
  drawPreviews();

  const fileInput = el('input', {
    type: 'file',
    accept: 'image/jpeg,image/png',
    className: 'sr-only',
    id: `img-upload-${part.id}`,
  });

  fileInput.addEventListener('change', async () => {
    const file = fileInput.files?.[0];
    if (!file) return;
    if (images.length >= 3) {
      toast('সর্বোচ্চ ৩টি ছবি যোগ করা যাবে', 'warning');
      return;
    }
    if (file.size > 2 * 1024 * 1024) {
      toast('প্রতিটি ছবি সর্বোচ্চ ২ MB হতে পারবে', 'warning');
      return;
    }
    if (!part.answer_id) {
      const saved = await saveAnswer(part.id, { answer_text: part.answer_text || ' ' });
      if (saved?.answer_id) part.answer_id = saved.answer_id;
    }
    if (!part.answer_id) {
      toast('ছবি যোগ করার আগে উত্তর বক্সে কিছু লিখুন', 'warning');
      return;
    }

    const fd = new FormData();
    fd.append('image', file);
    progressText.classList.remove('hidden');
    progressText.textContent = 'আপলোড হচ্ছে: ০%';
    try {
      const res = await uploadFile(`/api/answers/${part.answer_id}/images`, fd, (pct) => {
        progressText.textContent = `আপলোড হচ্ছে: ${toBnDigits(pct)}%`;
      });
      images.push(res.image || res);
      drawPreviews();
      toast('ছবি যুক্ত হয়েছে', 'success');
    } catch (err) {
      toast(err.message, 'error');
    } finally {
      progressText.classList.add('hidden');
      fileInput.value = '';
    }
  });

  wrap.appendChild(
    el('div', { className: 'row' }, [
      el('label', {
        for: `img-upload-${part.id}`,
        className: 'btn btn-secondary btn-sm',
        text: `📷 ছবি যোগ (${toBnDigits(images.length)}/৩)`,
      }),
      fileInput,
      el('span', { className: 'text-sm muted', text: 'JPG/PNG, সর্বোচ্চ ২ MB' }),
    ])
  );
  wrap.appendChild(progressText);
  wrap.appendChild(previewGrid);
  return wrap;
}

function renderActiveQuestion() {
  root.textContent = '';
  const sec = activeSection;
  const questions = sec.questions || [];
  if (!questions.length) {
    root.appendChild(el('p', { className: 'muted', text: 'এই অংশে কোনো প্রশ্ন নেই।' }));
    return;
  }

  currentQIndex = Math.max(0, Math.min(questions.length - 1, currentQIndex));
  const q = questions[currentQIndex];

  // Question Number Grid
  const grid = el('div', { className: 'q-grid', role: 'navigation', 'aria-label': 'প্রশ্ন নম্বর' }, questions.map((item, idx) => {
    const answered = item.parts?.some((p) => p.answer_text || p.selected_option_id);
    return el('button', {
      type: 'button',
      className: `q-num-btn ${idx === currentQIndex ? 'is-current' : answered ? 'is-answered' : ''}`,
      text: toBnDigits(idx + 1),
      onClick: () => {
        currentQIndex = idx;
        renderActiveQuestion();
      },
    });
  }));

  const qCard = el('article', { className: 'card stack-md' }, [
    el('div', { className: 'row-between' }, [
      el('span', { className: 'badge badge-info', text: `${getSectionLabel(sec.type)} · প্রশ্ন ${toBnDigits(currentQIndex + 1)}/${toBnDigits(questions.length)}` }),
    ]),
  ]);

  if (q.stimulus) {
    qCard.appendChild(el('div', { className: 'stimulus-box' }, [
      el('strong', { className: 'text-sm', text: 'উদ্দীপক:' }),
      el('p', { text: q.stimulus, style: 'margin: var(--s1) 0 0; white-space: pre-wrap' }),
    ]));
  }

  if (q.stem && !q.stimulus) {
    qCard.appendChild(el('h2', { className: 'card-title', text: q.stem }));
  }

  // Parts (MCQ options or Written boxes)
  for (const part of q.parts || []) {
    if (sec.type === 'mcq') {
      const optsWrap = el('div', { className: 'stack-sm', role: 'radiogroup', 'aria-label': q.stem || 'বিকল্প' });
      for (const opt of part.options || []) {
        const radio = el('input', {
          type: 'radio',
          name: `mcq-${part.id}`,
          value: opt.id,
          checked: Number(part.selected_option_id) === Number(opt.id),
          onChange: () => {
            part.selected_option_id = opt.id;
            saveAnswer(part.id, { selected_option_id: opt.id });
          },
        });
        optsWrap.appendChild(
          el('label', { className: 'mcq-option' }, [radio, el('span', { text: opt.text })])
        );
      }
      qCard.appendChild(optsWrap);
    } else {
      const partBox = el('div', { className: 'stack-sm', style: 'padding-top:var(--s2); border-top:1px solid var(--line)' });
      if (part.prompt || part.label) {
        partBox.appendChild(el('div', { className: 'row-between' }, [
          el('strong', { text: `${part.label ? part.label + ') ' : ''}${part.prompt || ''}` }),
          part.marks ? el('span', { className: 'badge badge-neutral', text: `নম্বর: ${toBnDigits(part.marks)}` }) : null,
        ]));
      }
      const textarea = el('textarea', {
        className: 'textarea',
        placeholder: 'আপনার উত্তর এখানে লিখুন...',
        value: part.answer_text || '',
      });
      textarea.value = part.answer_text || '';
      const preview = el('div', { className: 'math-preview hidden' });

      textarea.addEventListener('input', () => {
        part.answer_text = textarea.value;
        scheduleAutosave(part.id, { answer_text: textarea.value });
      });

      partBox.appendChild(textarea);
      partBox.appendChild(preview);
      initMathToolbar(textarea, preview);

      if (sec.type === 'creative' || sec.type === 'short') {
        partBox.appendChild(renderImageUploader(part));
      }

      qCard.appendChild(partBox);
    }
  }

  prevQBtn.disabled = currentQIndex === 0;
  nextQBtn.disabled = currentQIndex >= questions.length - 1;

  root.appendChild(el('div', { className: 'stack-md' }, [grid, qCard]));
}

function renderSectionSelector(sections) {
  root.textContent = '';
  footer.classList.add('hidden');
  stopTimer();
  timerBox.textContent = '⏳ অপেক্ষমাণ';
  timerBox.className = 'timer-pill';

  const list = el('div', { className: 'stack-md' }, [
    el('div', { className: 'card stack-sm' }, [
      el('h2', { className: 'card-title', text: 'পরীক্ষার অংশসমূহ' }),
      el('p', { className: 'muted text-sm', text: 'প্রতিটি অংশের সময় আলাদা। যে অংশটি শুরু করতে চান তার পাশের বাটনে ক্লিক করুন।' }),
    ]),
  ]);

  for (const sec of sections) {
    const isDone = sec.status === 'submitted';
    const isRunning = sec.status === 'in_progress';
    list.appendChild(
      el('div', { className: 'card row-between' }, [
        el('div', {}, [
          el('strong', { text: getSectionLabel(sec.type) }),
          el('div', { className: 'text-sm muted', text: `সময়: ${getDefaultDurationText(sec)}` }),
        ]),
        el('div', { className: 'row' }, [
          renderBadge(sec.status || 'not_started'),
          !isDone
            ? el('button', {
                type: 'button',
                className: 'btn btn-primary btn-sm',
                text: isRunning ? 'চালিয়ে যান' : 'শুরু করুন',
                onClick: () => startSection(sec),
              })
            : null,
        ]),
      ])
    );
  }

  const allDone = sections.every((s) => s.status === 'submitted');
  list.appendChild(
    el('div', { className: 'row-between' }, [
      el('a', { href: '/dashboard.html', className: 'btn btn-secondary', text: 'ড্যাশবোর্ডে ফিরুন' }),
      el('button', {
        type: 'button',
        className: 'btn btn-primary',
        text: allDone ? 'ফলাফল দেখুন' : 'পরীক্ষা জমা দিন',
        onClick: () => {
          if (allDone) window.location.href = `/result.html?id=${attemptId}`;
          else submitFullAttempt();
        },
      }),
    ])
  );

  root.appendChild(list);
}

async function loadAttempt() {
  if (!attemptId) {
    renderError(root, { message: 'পরীক্ষা নির্বাচন করা হয়নি।' });
    return;
  }
  renderSkeleton(root, 3, 'card');
  try {
    attemptData = await api.get(`/api/attempts/${attemptId}`);
    if (attemptData.status === 'submitted' || attemptData.status === 'graded' || attemptData.status === 'finalized') {
      window.location.replace(`/result.html?id=${attemptId}`);
      return;
    }

    titleEl.textContent = attemptData.chapter_name || 'অধ্যায় পরীক্ষা';
    const sections = attemptData.sections || [];
    activeSection = sections.find((s) => s.status === 'in_progress') || null;

    if (!activeSection) {
      renderSectionSelector(sections);
      return;
    }

    footer.classList.remove('hidden');
    stopTimer();
    if (activeSection.deadline_at) {
      timerCtrl = createServerTimer({
        deadlineAt: activeSection.deadline_at,
        serverNow: attemptData.server_now,
        onTick: ({ formatted, isWarning }) => {
          timerBox.textContent = `⏳ ${formatted}`;
          timerBox.classList.toggle('is-warning', isWarning);
        },
        onExpire: () => submitSection(activeSection, true),
      });
    }

    renderActiveQuestion();
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadAttempt });
  }
}

prevQBtn.addEventListener('click', () => {
  if (currentQIndex > 0) {
    currentQIndex -= 1;
    renderActiveQuestion();
  }
});

nextQBtn.addEventListener('click', () => {
  const total = activeSection?.questions?.length || 0;
  if (currentQIndex < total - 1) {
    currentQIndex += 1;
    renderActiveQuestion();
  }
});

submitSecBtn.addEventListener('click', () => {
  if (activeSection) submitSection(activeSection, false);
});

submitAllBtn.addEventListener('click', submitFullAttempt);

loadAttempt();
