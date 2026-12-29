import { api, onTabReturn } from '../core/api.js';
import {
  el,
  renderStudentShell,
  renderSkeleton,
  renderError,
  renderEmpty,
  renderProgressBar,
  renderBadge,
} from '../core/ui.js';
import { toBnDigits, formatDate, daysUntil } from '../core/format.js';

const root = document.getElementById('dashboard-root');

function renderScoreChart(series = []) {
  if (!series.length) {
    return el('p', { className: 'muted text-sm', text: 'পরীক্ষা দিলে এখানে বিষয়ভিত্তিক উন্নতির গ্রাফ দেখা যাবে।' });
  }
  const maxVal = 100;
  const w = 360;
  const h = 140;
  const barW = Math.max(24, Math.floor((w - 20) / series.length) - 10);

  const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
  svg.setAttribute('viewBox', `0 0 ${w} ${h + 24}`);
  svg.setAttribute('role', 'img');
  svg.setAttribute('aria-label', 'বিষয়ভিত্তিক ফলাফলের গ্রাফ');
  svg.style.width = '100%';
  svg.style.height = 'auto';

  series.forEach((item, i) => {
    const pct = Math.max(0, Math.min(maxVal, Number(item.percent ?? item.score ?? 0)));
    const barH = Math.round((pct / maxVal) * (h - 20));
    const x = 10 + i * (barW + 10);
    const y = h - barH;

    const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
    rect.setAttribute('x', x);
    rect.setAttribute('y', y);
    rect.setAttribute('width', barW);
    rect.setAttribute('height', Math.max(4, barH));
    rect.setAttribute('rx', '6');
    rect.setAttribute('fill', 'var(--primary)');
    svg.appendChild(rect);

    const lbl = document.createElementNS('http://www.w3.org/2000/svg', 'text');
    lbl.setAttribute('x', x + barW / 2);
    lbl.setAttribute('y', h + 16);
    lbl.setAttribute('text-anchor', 'middle');
    lbl.setAttribute('font-size', '11');
    lbl.setAttribute('fill', 'var(--muted)');
    lbl.textContent = (item.label || '').slice(0, 8);
    svg.appendChild(lbl);
  });

  const summary = series.map((s) => `${s.label}: ${toBnDigits(Math.round(s.percent ?? s.score ?? 0))}%`).join(' · ');
  return el('div', { className: 'stack-sm' }, [
    svg,
    el('p', { className: 'text-sm muted', text: summary }),
  ]);
}

async function loadDashboard() {
  renderSkeleton(root, 4, 'card');
  try {
    const [me, dash, notif] = await Promise.all([
      api.get('/api/me'),
      api.get('/api/dashboard'),
      api.get('/api/notifications').catch(() => ({ unread_count: 0 })),
    ]);

    if (me?.role === 'teacher') {
      window.location.replace('/teacher/index.html');
      return;
    }
    if (me?.profile_completed === false || me?.needs_onboarding) {
      window.location.replace('/onboarding.html');
      return;
    }

    const unreadCount = notif?.unread_count ?? 0;
    renderStudentShell({ active: 'dashboard', title: 'ড্যাশবোর্ড', unreadCount });

    const todayTasks = dash?.today_tasks || dash?.study_plan_items || [];
    const subjects = dash?.subjects || [];
    const upcomingExams = (dash?.upcoming_exams || []).slice().sort((a, b) => new Date(a.exam_date) - new Date(b.exam_date));
    const latestResult = dash?.latest_result || null;
    const creativeLimit = dash?.daily_creative_limit || { remaining: 3, limit: 3 };
    const mistakeSummary = dash?.mistakes_summary || { active_count: 0, recent: [] };
    const overallPct = dash?.overall_progress_percent ?? 0;
    const completedCount = dash?.completed_chapters_count ?? 0;
    const totalCount = dash?.total_chapters_count ?? 0;

    root.textContent = '';
    const grid = el('div', { className: 'golden-grid' });

    // Main column (61.8%)
    const mainCol = el('div', { className: 'stack-md' });

    // 1. Today's tasks (always at top)
    const todayCard = el('section', { className: 'card card-tint stack-sm' }, [
      el('div', { className: 'row-between' }, [
        el('h2', { className: 'card-title', text: 'আজকের কাজ', style: 'margin:0' }),
        el('a', { href: '/plan.html', className: 'btn btn-secondary btn-sm', text: 'পুরো প্ল্যান' }),
      ]),
    ]);
    if (!todayTasks.length) {
      todayCard.appendChild(el('p', { className: 'muted', text: 'আজকের জন্য কোনো কাজ বাকি নেই। সিলেবাস থেকে নতুন অধ্যায় বেছে নিতে পারেন।' }));
    } else {
      const list = el('div', { className: 'stack-sm' });
      for (const task of todayTasks.slice(0, 4)) {
        list.appendChild(
          el('div', { className: 'card row-between', style: 'padding: var(--s2) var(--s3)' }, [
            el('div', {}, [
              el('strong', { text: task.title || task.chapter_name || 'অধ্যায় অনুশীলন' }),
              task.reason ? el('div', { className: 'text-sm muted', text: task.reason }) : null,
            ]),
            task.chapter_id
              ? el('a', { href: `/chapter.html?id=${task.chapter_id}`, className: 'btn btn-primary btn-sm', text: 'শুরু করুন' })
              : null,
          ])
        );
      }
      todayCard.appendChild(list);
    }
    mainCol.appendChild(todayCard);

    // 2. Overall & Subject Progress
    const progressCard = el('section', { className: 'card stack-md' }, [
      el('div', { className: 'row-between' }, [
        el('h2', { className: 'card-title', text: 'সিলেবাস অগ্রগতি', style: 'margin:0' }),
        el('span', {
          className: 'badge badge-info',
          text: `সম্পন্ন ${toBnDigits(completedCount)} / ${toBnDigits(totalCount)} অধ্যায়`,
        }),
      ]),
      renderProgressBar(overallPct, 'মোট সিলেবাস সম্পন্ন'),
    ]);

    if (!subjects.length) {
      const emptyBox = el('div');
      renderEmpty(emptyBox, {
        title: 'এখনো কোনো বিষয় নির্বাচন করা হয়নি',
        message: 'আপনার পরীক্ষার জন্য বিষয় ও অধ্যায় সিলেবাসে যুক্ত করুন।',
        actionText: 'সিলেবাস সাজান',
        onAction: () => { window.location.href = '/syllabus.html'; },
      });
      progressCard.appendChild(emptyBox);
    } else {
      const subList = el('div', { className: 'stack-sm' });
      for (const sub of subjects) {
        subList.appendChild(
          el('div', { className: 'stack-sm', style: 'padding-top:var(--s2); border-top:1px solid var(--line)' }, [
            el('div', { className: 'row-between' }, [
              el('strong', { text: sub.name }),
              el('span', {
                className: 'text-sm muted',
                text: `সম্পন্ন ${toBnDigits(sub.completed_count ?? 0)}/${toBnDigits(sub.total_count ?? 0)} · আয়ত্ত ${toBnDigits(sub.mastered_count ?? 0)}`,
              }),
            ]),
            renderProgressBar(sub.progress_percent ?? 0),
          ])
        );
      }
      progressCard.appendChild(subList);
    }
    mainCol.appendChild(progressCard);

    // 3. Latest AI Result & Chart
    const resultCard = el('section', { className: 'card stack-sm' }, [
      el('h2', { className: 'card-title', text: 'সর্বশেষ মূল্যায়ন ও পরামর্শ' }),
    ]);
    if (latestResult) {
      resultCard.appendChild(
        el('div', { className: 'row-between' }, [
          el('div', {}, [
            el('strong', { text: latestResult.chapter_name || 'অধ্যায় পরীক্ষা' }),
            el('div', { className: 'text-sm muted', text: latestResult.advice || 'মূল্যায়নের বিস্তারিত দেখুন।' }),
          ]),
          el('div', { className: 'row' }, [
            renderBadge(latestResult.status || 'graded'),
            el('a', { href: `/result.html?id=${latestResult.attempt_id}`, className: 'btn btn-secondary btn-sm', text: 'ফল দেখুন' }),
          ]),
        ])
      );
    } else {
      resultCard.appendChild(el('p', { className: 'muted text-sm', text: 'এখনো কোনো পরীক্ষা দেওয়া হয়নি।' }));
    }
    resultCard.appendChild(renderScoreChart(dash?.subject_scores || []));
    mainCol.appendChild(resultCard);

    // Side column (38.2%)
    const sideCol = el('div', { className: 'stack-md' });

    // Daily Creative Limit
    const rem = creativeLimit.remaining ?? 0;
    const lim = creativeLimit.limit ?? 3;
    sideCol.appendChild(
      el('section', { className: 'card stack-sm' }, [
        el('h2', { className: 'card-title', text: 'আজকের সৃজনশীল সীমা' }),
        el('div', { className: 'row-between' }, [
          el('span', { text: `বাকি আছে: ${toBnDigits(rem)} / ${toBnDigits(lim)} টি` }),
          rem > 0
            ? el('span', { className: 'badge badge-success', text: '✔ পরীক্ষা দেওয়া যাবে' })
            : el('span', { className: 'badge badge-warning', text: '⚠ শুধু MCQ অনুশীলন' }),
        ]),
      ])
    );

    // Upcoming Exams
    const examCard = el('section', { className: 'card stack-sm' }, [
      el('div', { className: 'row-between' }, [
        el('h2', { className: 'card-title', text: 'আসন্ন পরীক্ষা', style: 'margin:0' }),
        el('a', { href: '/syllabus.html', className: 'text-sm', text: 'সম্পাদনা' }),
      ]),
    ]);
    if (!upcomingExams.length) {
      examCard.appendChild(el('p', { className: 'muted text-sm', text: 'কোনো পরীক্ষার তারিখ দেওয়া নেই।' }));
    } else {
      for (const ex of upcomingExams) {
        const d = daysUntil(ex.exam_date);
        examCard.appendChild(
          el('div', { className: 'card stack-sm', style: 'padding:var(--s2) var(--s3)' }, [
            el('div', { className: 'row-between' }, [
              el('strong', { text: ex.name }),
              d !== null
                ? el('span', {
                    className: `badge ${d <= 15 ? 'badge-warning' : 'badge-info'}`,
                    text: d >= 0 ? `${toBnDigits(d)} দিন বাকি` : 'সময় পার হয়েছে',
                  })
                : null,
            ]),
            el('div', { className: 'text-sm muted', text: `তারিখ: ${formatDate(ex.exam_date)}` }),
            ex.lagging_subject
              ? el('div', { className: 'text-sm', text: `পিছিয়ে থাকা বিষয়: ${ex.lagging_subject}` })
              : null,
            ex.remaining_chapters_count !== undefined
              ? el('div', { className: 'text-sm muted', text: `বাকি অধ্যায়: ${toBnDigits(ex.remaining_chapters_count)}টি` })
              : null,
          ])
        );
      }
    }
    sideCol.appendChild(examCard);

    // Weak / Mistakes Summary
    sideCol.appendChild(
      el('section', { className: 'card stack-sm' }, [
        el('div', { className: 'row-between' }, [
          el('h2', { className: 'card-title', text: 'দুর্বল অংশ ও ভুল', style: 'margin:0' }),
          el('a', { href: '/mistakes.html', className: 'btn btn-secondary btn-sm', text: 'সব দেখুন' }),
        ]),
        el('p', {
          className: 'muted text-sm',
          text: `সক্রিয় ভুল: ${toBnDigits(mistakeSummary.active_count ?? 0)}টি। নিয়মিত অনুশীলনে ভুল সংশোধন করুন।`,
        }),
      ])
    );

    grid.appendChild(mainCol);
    grid.appendChild(sideCol);
    root.appendChild(grid);
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadDashboard });
  }
}

loadDashboard();
onTabReturn(loadDashboard);
