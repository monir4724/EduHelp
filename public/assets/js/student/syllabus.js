import { api, onTabReturn } from '../core/api.js';
import {
  el,
  renderStudentShell,
  renderSkeleton,
  renderError,
  renderEmpty,
  renderBadge,
  renderProgressBar,
  setButtonLoading,
  modal,
  toast,
} from '../core/ui.js';
import { getQueryParam, toBnDigits } from '../core/format.js';

const root = document.getElementById('syllabus-root');
let state = {
  exams: [],
  curriculum: null,
  selectedExamId: getQueryParam('exam') ? Number(getQueryParam('exam')) : null,
  search: '',
  statusFilter: '',
};

function openAddExamModal() {
  const form = el('form', { className: 'stack-sm' }, [
    el('div', { className: 'field' }, [
      el('label', { for: 'new-exam-name', text: 'পরীক্ষার নাম' }),
      el('input', { id: 'new-exam-name', name: 'name', type: 'text', className: 'input', required: true, placeholder: 'যেমন: প্রাক-নির্বাচনী' }),
    ]),
    el('div', { className: 'field' }, [
      el('label', { for: 'new-exam-date', text: 'সম্ভাব্য তারিখ' }),
      el('input', { id: 'new-exam-date', name: 'exam_date', type: 'date', className: 'input' }),
    ]),
  ]);

  modal({
    title: 'নতুন পরীক্ষা যোগ করুন',
    bodyEl: form,
    actions: [
      { text: 'বাতিল', className: 'btn-secondary', onClick: (c) => c() },
      {
        text: 'যোগ করুন',
        className: 'btn-primary',
        onClick: async (close) => {
          const name = form.name.value.trim();
          if (!name) return toast('পরীক্ষার নাম দিন', 'warning');
          try {
            await api.post('/api/exams', { exams: [{ name, exam_date: form.exam_date.value || null }] });
            toast('পরীক্ষা যোগ হয়েছে', 'success');
            close();
            loadSyllabus();
          } catch (err) {
            toast(err.message, 'error');
          }
        },
      },
    ],
  });
}

async function saveExamDate(exam, newDate, btn) {
  setButtonLoading(btn, true, 'সেভ হচ্ছে...');
  try {
    await api.put(`/api/exams/${exam.id}`, { name: exam.name, exam_date: newDate || null });
    toast('পরীক্ষার তারিখ হালনাগাদ হয়েছে', 'success');
    loadSyllabus();
  } catch (err) {
    toast(err.message, 'error');
  } finally {
    setButtonLoading(btn, false);
  }
}

async function saveSelectedChapters(examId, chapterIds, btn) {
  setButtonLoading(btn, true, 'সেভ হচ্ছে...');
  try {
    await api.put(`/api/exams/${examId}/chapters`, { chapter_ids: chapterIds });
    toast('সিলেবাস সংরক্ষণ হয়েছে', 'success');
    loadSyllabus();
  } catch (err) {
    toast(err.message, 'error');
  } finally {
    setButtonLoading(btn, false);
  }
}

function renderView() {
  root.textContent = '';
  const exams = state.exams || [];
  if (!exams.length) {
    renderEmpty(root, {
      title: 'কোনো পরীক্ষা তৈরি করা নেই',
      message: 'প্রথমে আপনার একটি পরীক্ষা তৈরি করুন, তারপর অধ্যায় নির্বাচন করুন।',
      actionText: 'পরীক্ষা যোগ করুন',
      onAction: openAddExamModal,
    });
    return;
  }

  const currentExam = exams.find((e) => e.id === state.selectedExamId) || exams[0];
  state.selectedExamId = currentExam.id;

  // Exam selector bar
  const examTabs = el('div', { className: 'row-between card' }, [
    el('div', { className: 'row' }, exams.map((ex) =>
      el('button', {
        type: 'button',
        className: `btn btn-sm ${ex.id === currentExam.id ? 'btn-primary' : 'btn-secondary'}`,
        text: ex.name,
        onClick: () => {
          state.selectedExamId = ex.id;
          const url = new URL(window.location.href);
          url.searchParams.set('exam', String(ex.id));
          window.history.replaceState({}, '', url);
          renderView();
        },
      })
    )),
    el('button', { type: 'button', className: 'btn btn-secondary btn-sm', text: '+ পরীক্ষা যোগ', onClick: openAddExamModal }),
  ]);

  // Exam date & school structure bar
  const dateInput = el('input', {
    type: 'date',
    className: 'input',
    value: currentExam.exam_date ? String(currentExam.exam_date).slice(0, 10) : '',
    style: 'width:auto',
    'aria-label': 'পরীক্ষার তারিখ',
  });
  const saveDateBtn = el('button', {
    type: 'button',
    className: 'btn btn-secondary btn-sm',
    text: 'তারিখ সেভ',
    onClick: () => saveExamDate(currentExam, dateInput.value, saveDateBtn),
  });

  const examMetaCard = el('div', { className: 'card row-between' }, [
    el('div', { className: 'row' }, [
      el('strong', { text: `${currentExam.name} তারিখ:` }),
      dateInput,
      saveDateBtn,
    ]),
    currentExam.school_verified
      ? el('span', { className: 'badge badge-success', text: '✔ স্কুল কাঠামো যাচাইকৃত' })
      : el('span', { className: 'badge badge-neutral', text: 'ব্যক্তিগত কাঠামো' }),
  ]);

  // Search & Status filter
  const searchInp = el('input', {
    type: 'search',
    className: 'input',
    placeholder: 'অধ্যায় খুঁজুন...',
    value: state.search,
    style: 'max-width:260px',
  });
  searchInp.addEventListener('input', () => {
    state.search = searchInp.value.trim().toLowerCase();
    renderSubjectsList(subjectsWrap, currentExam);
  });

  const filterSel = el('select', { className: 'select', style: 'max-width:200px', 'aria-label': 'অবস্থা অনুযায়ী ফিল্টার' }, [
    el('option', { value: '', text: 'সব অবস্থা' }),
    el('option', { value: 'not_started', text: 'শুরু হয়নি' }),
    el('option', { value: 'in_progress', text: 'চলছে' }),
    el('option', { value: 'completed', text: 'সম্পন্ন' }),
  ]);
  filterSel.value = state.statusFilter;
  filterSel.addEventListener('change', () => {
    state.statusFilter = filterSel.value;
    renderSubjectsList(subjectsWrap, currentExam);
  });

  const subjectsWrap = el('div', { className: 'stack-md' });
  const selectedIds = new Set(currentExam.chapter_ids || []);

  const saveChaptersBtn = el('button', {
    type: 'button',
    className: 'btn btn-primary',
    text: 'নির্বাচিত অধ্যায় সেভ করুন',
    onClick: () => saveSelectedChapters(currentExam.id, Array.from(selectedIds), saveChaptersBtn),
  });

  function renderSubjectsList(container, exam) {
    container.textContent = '';
    const subjects = state.curriculum?.subjects || [];
    for (const sub of subjects) {
      const chapters = (sub.chapters || []).filter((ch) => {
        const matchSearch = !state.search || (ch.name || '').toLowerCase().includes(state.search);
        const matchStatus = !state.statusFilter || (ch.progress_status || 'not_started') === state.statusFilter;
        return matchSearch && matchStatus;
      });

      const scheme = sub.mark_scheme;
      const subCard = el('section', { className: 'card stack-sm' }, [
        el('div', { className: 'row-between' }, [
          el('h2', { className: 'card-title', text: sub.name, style: 'margin:0' }),
          scheme
            ? el('span', {
                className: 'text-sm muted',
                text: `নম্বর: সৃজনশীল ${toBnDigits(scheme.creative ?? 0)} · সংক্ষিপ্ত ${toBnDigits(scheme.short ?? 0)} · MCQ ${toBnDigits(scheme.mcq ?? 0)}`,
              })
            : null,
        ]),
        renderProgressBar(sub.progress_percent ?? 0, 'অগ্রগতি'),
      ]);

      if (!chapters.length) {
        subCard.appendChild(el('p', { className: 'text-sm muted', text: 'এই ফিল্টারে কোনো অধ্যায় নেই।' }));
      } else {
        for (const ch of chapters) {
          const cb = el('input', {
            type: 'checkbox',
            checked: selectedIds.has(ch.id),
            'aria-label': `${ch.name} নির্বাচন`,
            onChange: () => {
              if (cb.checked) selectedIds.add(ch.id);
              else selectedIds.delete(ch.id);
            },
          });

          subCard.appendChild(
            el('div', { className: 'row-between', style: 'padding: var(--s2) 0; border-top:1px solid var(--line)' }, [
              el('label', { className: 'row', style: 'cursor:pointer; flex:1' }, [
                cb,
                el('span', { text: ch.name }),
              ]),
              el('div', { className: 'row' }, [
                renderBadge(ch.progress_status || 'not_started'),
                ch.is_mastered
                  ? el('span', { className: 'badge badge-success', text: '★ আয়ত্ত' })
                  : el('span', { className: 'badge badge-neutral', text: 'আয়ত্ত বাকি' }),
                el('a', { href: `/chapter.html?id=${ch.id}`, className: 'btn btn-secondary btn-sm', text: 'খুলুন' }),
              ]),
            ])
          );
        }
      }
      container.appendChild(subCard);
    }
  }

  renderSubjectsList(subjectsWrap, currentExam);

  root.appendChild(
    el('div', { className: 'stack-md' }, [
      examTabs,
      examMetaCard,
      el('div', { className: 'row-between' }, [
        el('div', { className: 'row' }, [searchInp, filterSel]),
        saveChaptersBtn,
      ]),
      subjectsWrap,
    ])
  );
}

async function loadSyllabus() {
  renderStudentShell({ active: 'syllabus', title: 'সিলেবাস ও পরীক্ষা' });
  renderSkeleton(root, 3, 'card');
  try {
    const [examsRes, currRes] = await Promise.all([
      api.get('/api/exams'),
      api.get('/api/curriculum'),
    ]);
    state.exams = examsRes?.exams || examsRes?.data || examsRes || [];
    state.curriculum = currRes;
    renderView();
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadSyllabus });
  }
}

loadSyllabus();
onTabReturn(loadSyllabus);
