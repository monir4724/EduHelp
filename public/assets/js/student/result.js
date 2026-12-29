import { api, onTabReturn } from '../core/api.js';
import {
  el,
  renderStudentShell,
  renderSkeleton,
  renderError,
  renderBadge,
  confirmModal,
  modal,
  setButtonLoading,
  toast,
} from '../core/ui.js';
import { getQueryParam, toBnDigits, formatDateTime } from '../core/format.js';

const attemptId = getQueryParam('id');
const root = document.getElementById('result-root');
let pollTimer = null;

function stopPolling() {
  if (pollTimer) {
    window.clearTimeout(pollTimer);
    pollTimer = null;
  }
}

async function handleRetryQuestion(questionId, chapterId, btn) {
  setButtonLoading(btn, true, 'শুরু হচ্ছে...');
  try {
    const res = await api.post('/api/attempts', {
      chapter_id: Number(chapterId),
      kind: 'retry',
      question_id: Number(questionId),
    });
    window.location.href = `/attempt.html?id=${res?.attempt?.id || res?.id}`;
  } catch (err) {
    toast(err.message, 'error');
    setButtonLoading(btn, false);
  }
}

async function handleCloseQuestion(questionId, btn) {
  const ok = await confirmModal({
    title: 'মডেল উত্তর দেখতে চান?',
    message: 'মডেল উত্তর দেখলে এই প্রশ্নে আর retry (পুনরায় চেষ্টা) করা যাবে না। আপনি কি নিশ্চিত?',
    confirmText: 'হ্যাঁ, মডেল উত্তর দেখুন',
  });
  if (!ok) return;

  setButtonLoading(btn, true, 'খুলছে...');
  try {
    await api.post(`/api/questions/${questionId}/close`, {});
    toast('মডেল উত্তর উন্মুক্ত হয়েছে', 'success');
    loadResult();
  } catch (err) {
    toast(err.message, 'error');
    setButtonLoading(btn, false);
  }
}

function openAppealModal(answerId) {
  const textarea = el('textarea', {
    className: 'textarea',
    placeholder: 'কোন অংশে কেন নম্বর বেশি পাওয়া উচিত বলে মনে করেন তা লিখুন...',
    required: true,
  });

  modal({
    title: 'ফলাফলের বিরুদ্ধে আপত্তি জানান',
    bodyEl: el('div', { className: 'stack-sm' }, [
      el('p', { className: 'text-sm muted', text: 'ফল পাওয়ার ৭ দিনের মধ্যে প্রতি উত্তরে ১ বার আপত্তি জানানো যায়। শিক্ষক আপনার উত্তর পুনর্মূল্যায়ন করবেন।' }),
      textarea,
    ]),
    actions: [
      { text: 'বাতিল', className: 'btn-secondary', onClick: (c) => c() },
      {
        text: 'আপত্তি জমা দিন',
        className: 'btn-primary',
        onClick: async (close) => {
          const reason = textarea.value.trim();
          if (!reason) return toast('আপত্তির কারণ লিখুন', 'warning');
          try {
            await api.post(`/api/answers/${answerId}/appeal`, { reason });
            toast('আপত্তি জমা হয়েছে', 'success');
            close();
            loadResult();
          } catch (err) {
            toast(err.message, 'error');
          }
        },
      },
    ],
  });
}

async function loadResult() {
  stopPolling();
  renderStudentShell({ active: 'dashboard', title: 'পরীক্ষার ফলাফল' });
  if (!attemptId) {
    renderError(root, { message: 'ফলাফল নির্বাচন করা হয়নি।' });
    return;
  }

  renderSkeleton(root, 3, 'card');
  try {
    const res = await api.get(`/api/attempts/${attemptId}/result`);
    const isPending = Boolean(res?.is_partial || res?.has_pending_grading);
    const items = res?.questions || res?.items || [];

    root.textContent = '';

    // Summary Card
    const kindLabel = res.kind === 'practice' ? 'অনুশীলন (Practice)' : res.kind === 'retry' ? 'পুনরায় চেষ্টা (Retry)' : 'মূল পরীক্ষা (Official)';
    const summaryCard = el('section', { className: 'card card-tint stack-sm' }, [
      el('div', { className: 'row-between' }, [
        el('div', {}, [
          el('h2', { text: res.chapter_name || 'অধ্যায়ের ফল', style: 'margin:0' }),
          el('div', { className: 'row', style: 'margin-top:var(--s1)' }, [
            el('span', { className: 'badge badge-neutral', text: kindLabel }),
            isPending
              ? el('span', { className: 'badge badge-warning', text: '⏳ আংশিক নম্বর (লিখিত মূল্যায়ন চলছে)' })
              : el('span', { className: 'badge badge-success', text: '✔ চূড়ান্ত নম্বর' }),
          ]),
        ]),
        el('div', { style: 'text-align:right' }, [
          el('div', {
            style: 'font-size: var(--t-h1); font-weight:700; color:var(--primary)',
            text: `${toBnDigits(res.score ?? 0)} / ${toBnDigits(res.total_marks ?? 0)}`,
          }),
          el('span', { className: 'text-sm muted', text: formatDateTime(res.submitted_at) }),
        ]),
      ]),
    ]);

    if (isPending) {
      summaryCard.appendChild(
        el('div', { className: 'alert alert-info text-sm', text: 'লিখিত উত্তরগুলো AI দ্বারা মূল্যায়ন হচ্ছে। প্রতি ১০ সেকেন্ডে ফলাফল স্বয়ংক্রিয়ভাবে হালনাগাদ হবে।' })
      );
      pollTimer = window.setTimeout(loadResult, 10000);
    }

    const questionsList = el('div', { className: 'stack-md' });

    for (const q of items) {
      const qCard = el('article', { className: 'card stack-md' }, [
        el('div', { className: 'row-between' }, [
          el('strong', { text: q.stem || `প্রশ্ন (${q.type})` }),
          el('div', { className: 'row' }, [
            q.graded_by === 'ai' ? el('span', { className: 'badge badge-info', text: 'AI মূল্যায়ন' }) : null,
            q.needs_review ? renderBadge('needs_review') : null,
          ]),
        ]),
      ]);

      if (q.stimulus) {
        qCard.appendChild(el('div', { className: 'stimulus-box text-sm', text: q.stimulus }));
      }

      for (const part of q.parts || []) {
        const partBox = el('div', { className: 'stack-sm', style: 'padding-top:var(--s2); border-top:1px solid var(--line)' });
        partBox.appendChild(
          el('div', { className: 'row-between' }, [
            el('strong', { text: `${part.label ? part.label + ') ' : ''}${part.prompt || ''}` }),
            el('div', { className: 'row' }, [
              renderBadge(part.status || 'graded'),
              el('span', { className: 'badge badge-neutral', text: `${toBnDigits(part.score ?? 0)} / ${toBnDigits(part.marks ?? 0)}` }),
            ]),
          ])
        );

        if (part.student_answer) {
          partBox.appendChild(el('p', { className: 'text-sm muted', text: `আপনার উত্তর: ${part.student_answer}` }));
        }

        // Criteria breakdown
        if (part.criteria?.length) {
          const critWrap = el('div', { className: 'stack-sm' });
          for (const c of part.criteria) {
            critWrap.appendChild(
              el('div', { className: 'card stack-sm', style: 'padding:var(--s2) var(--s3)' }, [
                el('div', { className: 'row-between' }, [
                  el('span', { className: 'text-sm', text: c.description }),
                  el('span', {
                    className: `badge ${c.score > 0 ? 'badge-success' : 'badge-error'}`,
                    text: `${toBnDigits(c.score)} / ${toBnDigits(c.max_score ?? 1)}`,
                  }),
                ]),
                c.evidence ? el('div', { className: 'evidence-quote', text: `প্রমাণ: "${c.evidence}"` }) : null,
                c.missing ? el('div', { className: 'text-sm', style: 'color:var(--error)', text: `বাদ পড়েছে: ${c.missing}` }) : null,
              ])
            );
          }
          partBox.appendChild(critWrap);
        }

        // AI Good / Improve feedback
        if (part.feedback?.good) {
          partBox.appendChild(el('p', { className: 'text-sm', style: 'color:var(--success)', text: `✔ সঠিক দিক: ${part.feedback.good}` }));
        }
        if (part.feedback?.improve) {
          partBox.appendChild(el('p', { className: 'text-sm', style: 'color:var(--warning)', text: `উন্নতির উপায়: ${part.feedback.improve}` }));
        }

        // Appeal status or button
        if (part.appeal) {
          partBox.appendChild(
            el('div', { className: 'alert alert-info text-sm' }, [
              el('span', { text: `আপত্তি অবস্থা: ${part.appeal.status_label || part.appeal.status}` }),
              part.appeal.previous_score !== undefined
                ? el('span', { text: `আগের নম্বর: ${toBnDigits(part.appeal.previous_score)} → নতুন: ${toBnDigits(part.score)}` })
                : null,
            ])
          );
        } else if (part.can_appeal && part.answer_id) {
          partBox.appendChild(
            el('button', {
              type: 'button',
              className: 'btn btn-secondary btn-sm',
              text: 'নম্বর নিয়ে আপত্তি জানান',
              onClick: () => openAppealModal(part.answer_id),
            })
          );
        }

        // Model answer if unlocked
        if (part.model_answer) {
          partBox.appendChild(
            el('div', { className: 'alert alert-success text-sm' }, [
              el('div', {}, [
                el('strong', { text: 'মডেল উত্তর: ' }),
                el('span', { text: part.model_answer }),
              ]),
            ])
          );
        }

        qCard.appendChild(partBox);
      }

      // Retry & Close for Model Answer actions
      if (q.can_retry || q.can_close_for_model) {
        const actionRow = el('div', { className: 'row' });
        if (q.can_retry) {
          const rBtn = el('button', {
            type: 'button',
            className: 'btn btn-primary btn-sm',
            text: `পুনরায় চেষ্টা (${toBnDigits(q.retries_left ?? 2)} বার বাকি)`,
            onClick: () => handleRetryQuestion(q.id, res.chapter_id, rBtn),
          });
          actionRow.appendChild(rBtn);
        }
        if (q.can_close_for_model) {
          const cBtn = el('button', {
            type: 'button',
            className: 'btn btn-secondary btn-sm',
            text: 'মডেল উত্তর দেখুন',
            onClick: () => handleCloseQuestion(q.id, cBtn),
          });
          actionRow.appendChild(cBtn);
        }
        qCard.appendChild(actionRow);
      }

      questionsList.appendChild(qCard);
    }

    root.appendChild(el('div', { className: 'stack-md' }, [
      summaryCard,
      questionsList,
      el('div', { className: 'row' }, [
        el('a', { href: `/chapter.html?id=${res.chapter_id}`, className: 'btn btn-secondary', text: 'অধ্যায়ে ফিরুন' }),
        el('a', { href: '/dashboard.html', className: 'btn btn-secondary', text: 'ড্যাশবোর্ডে যান' }),
      ]),
    ]));
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadResult });
  }
}

loadResult();
onTabReturn(loadResult);
