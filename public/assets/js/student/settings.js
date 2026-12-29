import { api } from '../core/api.js';
import {
  el,
  renderStudentShell,
  renderSkeleton,
  renderError,
  setButtonLoading,
  showFieldErrors,
  clearFieldErrors,
  confirmModal,
  toast,
} from '../core/ui.js';

const root = document.getElementById('settings-root');

async function handleDeleteAccount(btn) {
  const first = await confirmModal({
    title: 'অ্যাকাউন্ট মুছে ফেলতে চান?',
    message: 'আপনার সব পরীক্ষা, উত্তর, ছবি এবং অগ্রগতি স্থায়ীভাবে মুছে যাবে।',
    confirmText: 'এগিয়ে যান',
    danger: true,
  });
  if (!first) return;

  const second = await confirmModal({
    title: 'চূড়ান্ত নিশ্চিতকরণ',
    message: 'একবার মুছলে আর ফিরিয়ে আনা যাবে না। আপনি কি সম্পূর্ণ নিশ্চিত?',
    confirmText: 'হ্যাঁ, স্থায়ীভাবে মুছুন',
    danger: true,
  });
  if (!second) return;

  setButtonLoading(btn, true, 'মুছছে...');
  try {
    await api.del('/api/account');
    window.location.replace('/index.html');
  } catch (err) {
    toast(err.message, 'error');
    setButtonLoading(btn, false);
  }
}

async function loadSettings() {
  renderStudentShell({ active: 'settings', title: 'প্রোফাইল ও সেটিংস' });
  renderSkeleton(root, 3, 'card');

  try {
    const [profileRes, schoolsRes] = await Promise.all([
      api.get('/api/profile'),
      api.get('/api/schools').catch(() => ({ schools: [] })),
    ]);
    const p = profileRes?.profile || profileRes;
    const schools = schoolsRes?.schools || schoolsRes?.data || [];

    root.textContent = '';

    const form = el('form', { className: 'card stack-sm', novalidate: true }, [
      el('h2', { className: 'card-title', text: 'ব্যক্তিগত ও শিক্ষার তথ্য' }),
      el('div', { className: 'field' }, [
        el('label', { for: 'st-name', text: 'নাম' }),
        el('input', { id: 'st-name', name: 'name', type: 'text', className: 'input', value: p.name || '', required: true }),
      ]),
      el('div', { className: 'grid-2' }, [
        el('div', { className: 'field' }, [
          el('label', { for: 'st-class', text: 'শ্রেণি' }),
          el('select', { id: 'st-class', name: 'class_level', className: 'select' }, [6, 7, 8, 9, 10, 11, 12].map((c) =>
            el('option', { value: c, text: `${c}ম শ্রেণি`, selected: Number(p.class_level) === c })
          )),
        ]),
        el('div', { className: 'field' }, [
          el('label', { for: 'st-medium', text: 'মাধ্যম' }),
          el('select', { id: 'st-medium', name: 'medium', className: 'select' }, [
            el('option', { value: 'bangla', text: 'বাংলা মাধ্যম', selected: p.medium === 'bangla' }),
            el('option', { value: 'english', text: 'ইংরেজি ভার্সন', selected: p.medium === 'english' }),
          ]),
        ]),
      ]),
      el('div', { id: 'st-stream-wrap', className: Number(p.class_level) >= 9 ? 'field' : 'field hidden' }, [
        el('label', { for: 'st-stream', text: 'গ্রুপ' }),
        el('select', { id: 'st-stream', name: 'stream', className: 'select' }, [
          el('option', { value: '', text: 'বাছাই করুন' }),
          el('option', { value: 'science', text: 'বিজ্ঞান', selected: p.stream === 'science' }),
          el('option', { value: 'humanities', text: 'মানবিক', selected: p.stream === 'humanities' }),
          el('option', { value: 'business', text: 'ব্যবসায় শিক্ষা', selected: p.stream === 'business' }),
        ]),
      ]),
      el('div', { className: 'field' }, [
        el('label', { for: 'st-school', text: 'শিক্ষাপ্রতিষ্ঠান' }),
        el('select', { id: 'st-school', name: 'school_id', className: 'select' }, [
          el('option', { value: '', text: 'নির্বাচিত নয়' }),
          ...schools.map((s) => el('option', { value: s.id, text: s.name, selected: Number(p.school_id) === Number(s.id) })),
        ]),
      ]),
      el('div', { className: 'field' }, [
        el('label', { className: 'row', style: 'cursor:pointer' }, [
          el('input', { type: 'checkbox', name: 'email_reminders', checked: p.email_reminders !== false }),
          el('span', { text: 'সন্ধ্যা ৬টায় ইমেইল রিমাইন্ডার পেতে চাই' }),
        ]),
      ]),
    ]);

    const classSel = form.querySelector('#st-class');
    const streamWrap = form.querySelector('#st-stream-wrap');
    classSel.addEventListener('change', () => {
      streamWrap.classList.toggle('hidden', Number(classSel.value) < 9);
    });

    const saveBtn = el('button', { type: 'submit', className: 'btn btn-primary', text: 'পরিবর্তন সংরক্ষণ করুন' });
    form.appendChild(saveBtn);

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      clearFieldErrors(form);
      setButtonLoading(saveBtn, true, 'সংরক্ষণ হচ্ছে...');
      try {
        const cls = Number(form.class_level.value);
        const payload = {
          name: form.name.value.trim(),
          class_level: cls,
          medium: form.medium.value,
          school_id: form.school_id.value ? Number(form.school_id.value) : null,
          email_reminders: form.email_reminders.checked,
        };
        if (cls >= 9) payload.stream = form.stream.value;
        await api.put('/api/profile', payload);
        toast('প্রোফাইল হালনাগাদ হয়েছে', 'success');
      } catch (err) {
        if (err.status === 422 && err.errors) showFieldErrors(form, err.errors);
        toast(err.message, 'error');
      } finally {
        setButtonLoading(saveBtn, false);
      }
    });

    const logoutBtn = el('button', {
      type: 'button',
      className: 'btn btn-secondary',
      text: 'লগআউট করুন',
      onClick: async () => {
        setButtonLoading(logoutBtn, true, 'বের হচ্ছে...');
        try {
          await api.post('/api/logout', {});
        } finally {
          window.location.replace('/login.html');
        }
      },
    });

    const delBtn = el('button', {
      type: 'button',
      className: 'btn btn-danger',
      text: 'অ্যাকাউন্ট মুছে ফেলুন',
      onClick: () => handleDeleteAccount(delBtn),
    });

    const accountCard = el('section', { className: 'card stack-sm' }, [
      el('h2', { className: 'card-title', text: 'অ্যাকাউন্ট পরিচালনা' }),
      el('div', { className: 'row-between' }, [logoutBtn, delBtn]),
    ]);

    root.appendChild(el('div', { className: 'stack-md', style: 'max-width:680px' }, [form, accountCard]));
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadSettings });
  }
}

loadSettings();
