import { api } from '../core/api.js';
import { el, setButtonLoading, showFieldErrors, clearFieldErrors, toast } from '../core/ui.js';
import { toBnDigits } from '../core/format.js';

let currentStep = 1;
const form = document.getElementById('onboarding-form');
const classSelect = document.getElementById('ob-class');
const mediumSelect = document.getElementById('ob-medium');
const streamWrap = document.getElementById('stream-group-wrap');
const streamSelect = document.getElementById('ob-stream');
const fourthSelect = document.getElementById('ob-fourth');
const stepBadge = document.getElementById('step-badge');
const prevBtn = document.getElementById('prev-btn');
const nextBtn = document.getElementById('next-btn');
const submitBtn = document.getElementById('submit-btn');
const alertBox = document.getElementById('onboarding-alert');

const EXAM_TEMPLATES = {
  three_exam: ['প্রথম সাময়িক', 'দ্বিতীয় সাময়িক', 'বার্ষিক'],
  two_exam: ['অর্ধবার্ষিক', 'বার্ষিক'],
};

function updateStepUI() {
  [1, 2, 3].forEach((n) => {
    document.getElementById(`step-${n}`).classList.toggle('hidden', n !== currentStep);
  });
  stepBadge.textContent = `ধাপ ${toBnDigits(currentStep)} / ৩`;
  prevBtn.classList.toggle('hidden', currentStep === 1);
  nextBtn.classList.toggle('hidden', currentStep === 3);
  submitBtn.classList.toggle('hidden', currentStep !== 3);
}

function toggleStreamVisibility() {
  const cls = Number(classSelect.value);
  const needsStream = cls >= 9;
  streamWrap.classList.toggle('hidden', !needsStream);
  streamSelect.required = needsStream;
  fourthSelect.required = needsStream;
  if (!needsStream) {
    streamSelect.value = '';
    fourthSelect.value = '';
  } else {
    loadFourthSubjects();
  }
}

async function loadFourthSubjects() {
  const cls = Number(classSelect.value);
  const medium = mediumSelect.value;
  const stream = streamSelect.value;
  if (cls < 9 || !stream) return;

  fourthSelect.textContent = '';
  fourthSelect.appendChild(el('option', { value: '', text: 'লোড হচ্ছে...' }));
  try {
    const data = await api.get(`/api/curriculum?class=${cls}&medium=${encodeURIComponent(medium)}&stream=${encodeURIComponent(stream)}`);
    const subjects = (data?.subjects || []).filter((s) => s.is_optional || s.is_fourth_subject || true);
    fourthSelect.textContent = '';
    fourthSelect.appendChild(el('option', { value: '', text: '৪র্থ বিষয় বাছাই করুন' }));
    for (const s of subjects) {
      fourthSelect.appendChild(el('option', { value: s.id, text: s.name }));
    }
  } catch {
    fourthSelect.textContent = '';
    fourthSelect.appendChild(el('option', { value: '', text: 'বিষয় লোড হয়নি' }));
  }
}

function renderExamDates() {
  const sys = document.getElementById('ob-exam-system').value;
  const wrap = document.getElementById('exam-dates-wrap');
  wrap.textContent = '';
  const names = EXAM_TEMPLATES[sys] || [];
  names.forEach((name, idx) => {
    wrap.appendChild(
      el('div', { className: 'field' }, [
        el('label', { for: `exam-date-${idx}`, text: `${name} পরীক্ষার সম্ভাব্য তারিখ` }),
        el('input', { id: `exam-date-${idx}`, type: 'date', className: 'input', dataset: { examName: name } }),
      ])
    );
  });
}

async function searchSchools() {
  const q = document.getElementById('school-search').value.trim();
  const box = document.getElementById('school-results');
  box.textContent = '';
  box.appendChild(el('p', { className: 'muted text-sm', text: 'খোঁজা হচ্ছে...' }));
  try {
    const res = await api.get(`/api/schools?q=${encodeURIComponent(q)}`);
    const list = res?.schools || res?.data || res || [];
    box.textContent = '';
    if (!list.length) {
      box.appendChild(el('p', { className: 'muted text-sm', text: 'কোনো প্রতিষ্ঠান পাওয়া যায়নি। নিচে থেকে নতুন যোগ করতে পারেন।' }));
      return;
    }
    for (const s of list) {
      box.appendChild(
        el('button', {
          type: 'button',
          className: 'btn btn-secondary btn-sm',
          style: 'justify-content:flex-start; width:100%',
          text: s.name,
          onClick: () => selectSchool(s),
        })
      );
    }
  } catch (err) {
    box.textContent = '';
    box.appendChild(el('p', { className: 'field-error', text: err.message }));
  }
}

function selectSchool(school) {
  document.getElementById('ob-school-id').value = school.id;
  const box = document.getElementById('selected-school-box');
  box.classList.remove('hidden');
  box.textContent = `নির্বাচিত প্রতিষ্ঠান: ${school.name}`;
}

document.getElementById('add-school-btn').addEventListener('click', async (e) => {
  const btn = e.currentTarget;
  const name = document.getElementById('new-school-name').value.trim();
  if (!name) {
    toast('প্রতিষ্ঠানের নাম লিখুন', 'warning');
    return;
  }
  setButtonLoading(btn, true, 'যোগ হচ্ছে...');
  try {
    const res = await api.post('/api/schools', { name });
    const school = res?.school || res;
    selectSchool(school);
    toast('প্রতিষ্ঠান যোগ হয়েছে', 'success');
  } catch (err) {
    toast(err.message, 'error');
  } finally {
    setButtonLoading(btn, false);
  }
});

document.getElementById('school-search-btn').addEventListener('click', searchSchools);
classSelect.addEventListener('change', toggleStreamVisibility);
mediumSelect.addEventListener('change', loadFourthSubjects);
streamSelect.addEventListener('change', loadFourthSubjects);
document.getElementById('ob-exam-system').addEventListener('change', renderExamDates);

prevBtn.addEventListener('click', () => {
  if (currentStep > 1) {
    currentStep -= 1;
    updateStepUI();
  }
});

nextBtn.addEventListener('click', () => {
  clearFieldErrors(form);
  if (currentStep === 1) {
    const name = form.name.value.trim();
    const cls = Number(form.class_level.value);
    if (!name || !cls) {
      toast('নাম ও শ্রেণি অবশ্যই দিতে হবে', 'warning');
      return;
    }
    if (cls >= 9 && (!form.stream.value || !form.fourth_subject_id.value)) {
      toast('৯ম–১২শ শ্রেণির জন্য গ্রুপ ও ৪র্থ বিষয় বাধ্যতামূলক', 'warning');
      return;
    }
  }
  if (currentStep < 3) {
    currentStep += 1;
    updateStepUI();
    if (currentStep === 2) searchSchools();
  }
});

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  clearFieldErrors(form);
  alertBox.textContent = '';

  const payload = {
    name: form.name.value.trim(),
    class_level: Number(form.class_level.value),
    medium: form.medium.value,
    academic_year: Number(form.academic_year.value),
    school_id: form.school_id.value ? Number(form.school_id.value) : null,
  };

  if (payload.class_level >= 9) {
    payload.stream = form.stream.value;
    payload.fourth_subject_id = Number(form.fourth_subject_id.value);
  }

  const exams = Array.from(document.querySelectorAll('#exam-dates-wrap input')).map((inp) => ({
    name: inp.dataset.examName,
    exam_date: inp.value || null,
  }));

  setButtonLoading(submitBtn, true, 'সংরক্ষণ হচ্ছে...');
  try {
    await api.put('/api/profile', payload);
    await api.post('/api/exams', {
      system_type: document.getElementById('ob-exam-system').value,
      school_id: payload.school_id,
      exams,
    });
    toast('প্রোফাইল তৈরি সম্পন্ন হয়েছে!', 'success');
    window.location.replace('/dashboard.html');
  } catch (err) {
    if (err.status === 422 && err.errors) {
      showFieldErrors(form, err.errors);
    }
    alertBox.appendChild(el('div', { className: 'alert alert-error', text: err.message }));
  } finally {
    setButtonLoading(submitBtn, false);
  }
});

async function init() {
  try {
    const me = await api.get('/api/me');
    if (me?.name && !form.name.value) form.name.value = me.name;
    if (me?.role === 'teacher') {
      window.location.replace('/teacher/index.html');
      return;
    }
  } catch {
    // 401 handled by api.js
  }
  renderExamDates();
  updateStepUI();
}

init();
