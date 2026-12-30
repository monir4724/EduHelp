import { api, onTabReturn } from '../core/api.js';
import { el, renderAdminShell, renderSkeleton, renderError, setButtonLoading, toast } from '../core/ui.js';

const root = document.getElementById('admin-root');

async function loadRules() {
  renderAdminShell({ active: 'rules', title: 'নিয়ম ও দৈনিক সীমা' });
  renderSkeleton(root, 3, 'card');

  try {
    const res = await api.get('/api/admin/rules');
    const dailyLimit = res?.settings?.daily_creative_limit ?? 3;
    const blueprints = res?.blueprints || [];
    const schemes = res?.mark_schemes || [];

    root.textContent = '';

    // Daily Creative Limit
    const limitInp = el('input', { id: 'daily-creative-limit', type: 'number', className: 'input', value: dailyLimit, min: 1, max: 20, style: 'max-width:140px' });
    const limitBtn = el('button', {
      type: 'button',
      className: 'btn btn-primary btn-sm',
      text: 'সীমা সংরক্ষণ',
      onClick: async () => {
        setButtonLoading(limitBtn, true, 'সেভ হচ্ছে...');
        try {
          await api.put('/api/admin/settings', { daily_creative_limit: Number(limitInp.value) });
          toast('দৈনিক সীমা হালনাগাদ হয়েছে', 'success');
        } catch (err) {
          toast(err.message, 'error');
        } finally {
          setButtonLoading(limitBtn, false);
        }
      },
    });

    const limitCard = el('section', { className: 'card stack-sm' }, [
      el('h2', { className: 'card-title', text: 'দৈনিক সৃজনশীল সীমা' }),
      el('div', { className: 'row' }, [
        el('label', { for: 'daily-creative-limit', text: 'প্রতিদিন সর্বোচ্চ সৃজনশীল প্রশ্ন:' }),
        limitInp,
        limitBtn,
      ]),
    ]);

    // Blueprints
    const bpCard = el('section', { className: 'card stack-sm' }, [
      el('h2', { className: 'card-title', text: 'অধ্যায় পরীক্ষার গঠন ও সময় (Blueprints)' }),
    ]);
    for (const bp of blueprints) {
      const subName = bp.subject_name || `বিষয় #${bp.subject_id}`;
      const mcqC = el('input', { type: 'number', className: 'input', value: bp.mcq_count ?? 10, style: 'width:80px', 'aria-label': `${subName} MCQ সংখ্যা` });
      const shortC = el('input', { type: 'number', className: 'input', value: bp.short_count ?? 3, style: 'width:80px', 'aria-label': `${subName} সংক্ষিপ্ত সংখ্যা` });
      const creC = el('input', { type: 'number', className: 'input', value: bp.creative_count ?? 1, style: 'width:80px', 'aria-label': `${subName} সৃজনশীল সংখ্যা` });
      const saveBp = el('button', {
        type: 'button',
        className: 'btn btn-secondary btn-sm',
        text: 'সেভ',
        onClick: async () => {
          await api.put(`/api/admin/blueprints/${bp.subject_id}`, {
            mcq_count: Number(mcqC.value),
            short_count: Number(shortC.value),
            creative_count: Number(creC.value),
          });
          toast('Blueprint সংরক্ষণ হয়েছে', 'success');
        },
      });
      bpCard.appendChild(
        el('div', { className: 'row-between', style: 'padding:var(--s2) 0; border-top:1px solid var(--line)' }, [
          el('strong', { text: subName }),
          el('div', { className: 'row' }, [
            el('span', { className: 'text-sm', text: 'MCQ:' }), mcqC,
            el('span', { className: 'text-sm', text: 'সংক্ষিপ্ত:' }), shortC,
            el('span', { className: 'text-sm', text: 'সৃজনশীল:' }), creC,
            saveBp,
          ]),
        ])
      );
    }

    // Mark Schemes
    const msCard = el('section', { className: 'card stack-sm' }, [
      el('h2', { className: 'card-title', text: 'সাময়িক/বার্ষিক নম্বর বণ্টন' }),
    ]);
    for (const ms of schemes) {
      const subName = ms.subject_name || `বিষয় #${ms.subject_id}`;
      const creM = el('input', { type: 'number', className: 'input', value: ms.creative ?? 50, style: 'width:80px', 'aria-label': `${subName} সৃজনশীল নম্বর` });
      const shortM = el('input', { type: 'number', className: 'input', value: ms.short ?? 20, style: 'width:80px', 'aria-label': `${subName} সংক্ষিপ্ত নম্বর` });
      const mcqM = el('input', { type: 'number', className: 'input', value: ms.mcq ?? 30, style: 'width:80px', 'aria-label': `${subName} MCQ নম্বর` });
      const pracM = el('input', { type: 'number', className: 'input', value: ms.practical ?? 0, style: 'width:80px', 'aria-label': `${subName} ব্যবহারিক নম্বর` });
      const saveMs = el('button', {
        type: 'button',
        className: 'btn btn-secondary btn-sm',
        text: 'সেভ',
        onClick: async () => {
          await api.put(`/api/admin/mark-schemes/${ms.subject_id}`, {
            creative: Number(creM.value),
            short: Number(shortM.value),
            mcq: Number(mcqM.value),
            practical: Number(pracM.value),
          });
          toast('নম্বর বণ্টন সংরক্ষণ হয়েছে', 'success');
        },
      });
      msCard.appendChild(
        el('div', { className: 'row-between', style: 'padding:var(--s2) 0; border-top:1px solid var(--line)' }, [
          el('strong', { text: subName }),
          el('div', { className: 'row' }, [
            el('span', { className: 'text-sm', text: 'সৃজনশীল:' }), creM,
            el('span', { className: 'text-sm', text: 'সংক্ষিপ্ত:' }), shortM,
            el('span', { className: 'text-sm', text: 'MCQ:' }), mcqM,
            el('span', { className: 'text-sm', text: 'ব্যবহারিক:' }), pracM,
            saveMs,
          ]),
        ])
      );
    }

    root.appendChild(el('div', { className: 'stack-md' }, [limitCard, bpCard, msCard]));
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadRules });
  }
}

loadRules();
onTabReturn(loadRules);
