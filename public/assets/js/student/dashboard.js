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
import { icon } from '../core/icons.js';
import { formatDate, daysUntil } from '../core/format.js';

const root = document.getElementById('dashboard-root');
let chartInstances = [];

function destroyCharts() {
  chartInstances.forEach((c) => c?.destroy?.());
  chartInstances = [];
}

function getDhakaGreeting() {
  const hour = Number(
    new Intl.DateTimeFormat('en-US', { timeZone: 'Asia/Dhaka', hour: '2-digit', hour12: false }).format(new Date())
  );
  if (hour < 12) return 'Good morning';
  if (hour < 17) return 'Good afternoon';
  return 'Good evening';
}

function renderProgressRing(percent) {
  const p = Math.max(0, Math.min(100, Math.round(Number(percent) || 0)));
  const r = 38;
  const c = 2 * Math.PI * r;
  const offset = c * (1 - p / 100);
  const ns = 'http://www.w3.org/2000/svg';
  const svg = document.createElementNS(ns, 'svg');
  svg.setAttribute('viewBox', '0 0 96 96');
  svg.setAttribute('class', 'ring-svg');
  svg.setAttribute('role', 'img');
  svg.setAttribute('aria-label', `Overall syllabus progress ${p}%`);

  const bg = document.createElementNS(ns, 'circle');
  bg.setAttribute('cx', '48'); bg.setAttribute('cy', '48'); bg.setAttribute('r', String(r));
  bg.setAttribute('fill', 'none'); bg.setAttribute('stroke', '#E4EBF3'); bg.setAttribute('stroke-width', '8');

  const fg = document.createElementNS(ns, 'circle');
  fg.setAttribute('cx', '48'); fg.setAttribute('cy', '48'); fg.setAttribute('r', String(r));
  fg.setAttribute('fill', 'none'); fg.setAttribute('stroke', '#0F9D8A'); fg.setAttribute('stroke-width', '8');
  fg.setAttribute('stroke-linecap', 'round');
  fg.setAttribute('stroke-dasharray', String(c));
  fg.setAttribute('stroke-dashoffset', String(offset));
  fg.setAttribute('transform', 'rotate(-90 48 48)');

  const txt = document.createElementNS(ns, 'text');
  txt.setAttribute('x', '48'); txt.setAttribute('y', '53');
  txt.setAttribute('text-anchor', 'middle');
  txt.setAttribute('font-family', 'Manrope, sans-serif');
  txt.setAttribute('font-size', '18'); txt.setAttribute('font-weight', '700');
  txt.setAttribute('fill', '#142B45');
  txt.textContent = `${p}%`;

  svg.appendChild(bg);
  svg.appendChild(fg);
  svg.appendChild(txt);
  return svg;
}

function makeChartCard(title, subtitle, rightEl = null) {
  const canvas = el('canvas');
  const card = el('section', { className: 'card' }, [
    el('div', { className: 'card-head' }, [
      el('div', {}, [
        el('h2', { className: 'card-title', text: title }),
        subtitle ? el('p', { className: 'card-subtitle', text: subtitle }) : null,
      ]),
      rightEl,
    ]),
    el('div', { className: 'chart-canvas-wrap' }, [canvas]),
  ]);
  return { card, canvas };
}

function mountCharts({ subjects, subjectScores, mistakesList, planItems, studyConsistency, consistencyMode = 'weekly' }) {
  if (typeof window.Chart !== 'function') return;
  destroyCharts();

  const Chart = window.Chart;
  Chart.defaults.font.family = 'Inter, "Noto Sans Bengali", sans-serif';
  Chart.defaults.color = '#52647A';

  // 1. Weekly Study Consistency (Line — Cobalt Blue + Teal Target)
  const c1Canvas = document.getElementById('chart-consistency');
  if (c1Canvas) {
    const isWeekly = consistencyMode === 'weekly';
    const consistency = isWeekly ? studyConsistency?.weekly : studyConsistency?.monthly;
    const labels = consistency?.labels?.length ? consistency.labels : (isWeekly ? ['No activity'] : ['No activity']);
    const actual = consistency?.actual?.length ? consistency.actual : labels.map(() => 0);
    const target = consistency?.target?.length ? consistency.target : labels.map(() => 0);

    chartInstances.push(new Chart(c1Canvas, {
      type: 'line',
      data: {
        labels,
        datasets: [
          {
            label: 'Study Hours',
            data: actual,
            borderColor: '#2563EB',
            backgroundColor: 'rgba(37, 99, 235, 0.08)',
            borderWidth: 2.5,
            tension: 0.35,
            fill: true,
            pointRadius: 4,
            pointBackgroundColor: '#2563EB',
          },
          {
            label: 'Target',
            data: target,
            borderColor: '#0F9D8A',
            borderWidth: 2,
            borderDash: [6, 5],
            pointRadius: 0,
            fill: false,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } },
        scales: {
          y: { beginAtZero: true, grid: { color: '#E4EBF3' } },
          x: { grid: { display: false } },
        },
      },
    }));
  }

  // 2. Subject-wise Syllabus Status (Stacked Horizontal Bar)
  const c2Canvas = document.getElementById('chart-syllabus');
  if (c2Canvas) {
    const labels = subjects.length ? subjects.map((s) => s.name) : ['No Subjects'];
    const completed = subjects.length ? subjects.map((s) => s.completed_count ?? 0) : [0];
    const inProgress = subjects.length
      ? subjects.map((s) => Math.max(0, (s.in_progress_count ?? Math.min(1, (s.total_count ?? 0) - (s.completed_count ?? 0)))))
      : [0];
    const notStarted = subjects.length
      ? subjects.map((s, i) => Math.max(0, (s.total_count ?? 0) - completed[i] - inProgress[i]))
      : [0];

    chartInstances.push(new Chart(c2Canvas, {
      type: 'bar',
      data: {
        labels,
        datasets: [
          { label: 'Completed', data: completed, backgroundColor: '#2563EB', borderRadius: 4 },
          { label: 'In Progress', data: inProgress, backgroundColor: '#F2B84B', borderRadius: 4 },
          { label: 'Not Started', data: notStarted, backgroundColor: '#CBD5E1', borderRadius: 4 },
        ],
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } },
        scales: {
          x: { stacked: true, beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#E4EBF3' } },
          y: { stacked: true, grid: { display: false } },
        },
      },
    }));
  }

  // 3. Official Score Progression (Line — First-attempt Official scores only)
  const c3Canvas = document.getElementById('chart-scores');
  if (c3Canvas) {
    const labels = subjectScores.length ? subjectScores.map((s) => s.label) : ['No Official Scores'];
    const values = subjectScores.length ? subjectScores.map((s) => Number(s.percent ?? 0)) : [0];

    chartInstances.push(new Chart(c3Canvas, {
      type: 'line',
      data: {
        labels,
        datasets: [{
          label: 'Official Score (%)',
          data: values,
          borderColor: '#2563EB',
          backgroundColor: 'rgba(15, 157, 138, 0.08)',
          borderWidth: 2.5,
          tension: 0.3,
          fill: true,
          pointRadius: 5,
          pointBackgroundColor: '#0F9D8A',
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } },
        scales: {
          y: { beginAtZero: true, max: 100, grid: { color: '#E4EBF3' } },
          x: { grid: { display: false } },
        },
      },
    }));
  }

  // 4. Mistake Tracker (Stacked Horizontal Bar — clickable)
  const c4Canvas = document.getElementById('chart-mistakes');
  if (c4Canvas) {
    const grouped = new Map();
    for (const m of mistakesList) {
      const name = m.concept_name || m.chapter_name || 'General';
      if (!grouped.has(name)) grouped.set(name, { new: 0, practicing: 0, resolved: 0, repeated: 0 });
      const g = grouped.get(name);
      if (g[m.status] !== undefined) g[m.status] += 1;
      else g.new += 1;
    }
    const hasReal = grouped.size > 0;
    const labels = hasReal ? Array.from(grouped.keys()).slice(0, 5) : ['No Tracked Mistakes'];
    const newArr = hasReal ? labels.map((k) => grouped.get(k).new) : [0];
    const pracArr = hasReal ? labels.map((k) => grouped.get(k).practicing) : [0];
    const corrArr = hasReal ? labels.map((k) => grouped.get(k).resolved) : [0];
    const repArr = hasReal ? labels.map((k) => grouped.get(k).repeated) : [0];

    chartInstances.push(new Chart(c4Canvas, {
      type: 'bar',
      data: {
        labels,
        datasets: [
          { label: 'New', data: newArr, backgroundColor: '#E05D5D' },
          { label: 'In Practice', data: pracArr, backgroundColor: '#F2B84B' },
          { label: 'Corrected', data: corrArr, backgroundColor: '#0F9D8A' },
          { label: 'Repeated', data: repArr, backgroundColor: '#142B45' },
        ],
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        onClick: () => { window.location.href = '/mistakes.html'; },
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } },
        scales: {
          x: { stacked: true, beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#E4EBF3' } },
          y: { stacked: true, grid: { display: false } },
        },
      },
    }));
  }

  // 5. Weekly Study Plan (Stacked Bar)
  const c5Canvas = document.getElementById('chart-plan');
  if (c5Canvas) {
    const done = planItems.filter((p) => p.is_done).length;
    const pending = planItems.filter((p) => !p.is_done).length;

    chartInstances.push(new Chart(c5Canvas, {
      type: 'bar',
      data: {
        labels: ['This Week'],
        datasets: [
          { label: 'Completed', data: [done], backgroundColor: '#10B981', borderRadius: 6 },
          { label: 'Pending', data: [pending], backgroundColor: '#CBD5E1', borderRadius: 6 },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } },
        scales: {
          x: { stacked: true, grid: { display: false } },
          y: { stacked: true, beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#E4EBF3' } },
        },
      },
    }));
  }
}

async function loadDashboard() {
  renderSkeleton(root, 4, 'card');
  try {
    const [me, dash, notif, mistakesRes, planRes] = await Promise.all([
      api.get('/api/me'),
      api.get('/api/dashboard'),
      api.get('/api/notifications').catch(() => ({ unread_count: 0 })),
      api.get('/api/mistakes').catch(() => ({ mistakes: [] })),
      api.get('/api/plan').catch(() => ({ items: [] })),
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
    renderStudentShell({
      active: 'dashboard',
      title: 'Dashboard',
      unreadCount,
      userName: me.name || 'Student',
      userSub: 'Student Panel',
    });

    const subjects = dash?.subjects || [];
    const upcomingExams = (dash?.upcoming_exams || []).slice().sort((a, b) => new Date(a.exam_date) - new Date(b.exam_date));
    const nextExam = upcomingExams[0] || null;
    const daysLeft = nextExam ? daysUntil(nextExam.exam_date) : null;
    const todayTasks = dash?.today_tasks || [];
    const latestResult = dash?.latest_result || null;
    const creative = dash?.daily_creative_limit || { used: 0, limit: 3, remaining: 3 };
    const overallPct = dash?.overall_progress_percent ?? 0;
    const completedCount = dash?.completed_chapters_count ?? 0;
    const totalCount = dash?.total_chapters_count ?? 0;
    const remainingCount = Math.max(0, totalCount - completedCount);
    const mistakesList = mistakesRes?.mistakes || [];
    const planItems = planRes?.items || [];

    root.textContent = '';
    const pageWrap = el('div', { className: 'stack-lg anim-fade-up' });

    // A. Academic Snapshot with custom 3D vector illustration + Today's Priority
    const snapshotCard = el('section', { className: 'snapshot-card' }, [
      el('div', { style: 'max-width:420px; flex:1' }, [
        el('div', { className: 'text-xs fw-600 subtle', text: `${getDhakaGreeting()}, Academic Overview` }),
        el('h2', { text: `Welcome back, ${me.name || 'Student'}!`, style: 'font-size:1.55rem; margin:4px 0 var(--s2)' }),
        el('div', { className: 'snapshot-meta' }, [
          el('span', { className: 'badge badge-info', text: 'Academic Year 2026' }),
          nextExam ? el('span', { className: 'badge badge-warning', text: `${nextExam.name}: ${daysLeft !== null && daysLeft >= 0 ? `${daysLeft} days left` : 'Soon'}` }) : null,
        ]),
      ]),
      el('img', {
        src: '/assets/img/hero-student.jpg',
        alt: 'Student studying with laptop and books',
        className: 'snapshot-illustration',
      }),
    ]);

    const priorityCard = el('section', { className: 'priority-card' }, [
      el('div', {}, [
        el('div', { className: 'card-head', style: 'margin-bottom:var(--s2)' }, [
          el('h2', { className: 'card-title', text: "Today's Priority" }),
          el('a', { href: '/plan.html', className: 'text-xs fw-600', text: 'View Plan' }),
        ]),
        todayTasks.length
          ? el('div', {}, todayTasks.slice(0, 3).map((t) =>
              el('div', { className: 'priority-item' }, [
                el('div', {}, [
                  el('div', { className: 'fw-600 text-navy', text: t.title || t.chapter_name || 'Revision task' }),
                  t.reason ? el('div', { className: 'text-xs muted', text: t.reason }) : null,
                ]),
                t.chapter_id ? el('a', { href: `/chapter.html?id=${t.chapter_id}`, className: 'btn btn-secondary btn-sm', text: 'Open' }) : null,
              ])
            ))
          : el('p', { className: 'muted text-sm', text: 'No pending priority tasks right now.' }),
      ]),
      el('div', { style: 'padding-top:var(--s3)' }, [
        el('a', { href: '/take-test.html', className: 'btn btn-primary', style: 'width:100%', text: 'Take Chapter Test' }),
      ]),
    ]);

    pageWrap.appendChild(el('div', { className: 'snapshot-grid' }, [snapshotCard, priorityCard]));

    // B. 4 Smart Analytics KPI Cards (Vibrant 3D-style icon containers, clean white cards)
    const kpiData = [
      { label: 'Overall Progress', val: `${overallPct}%`, sub: 'Completed / selected chapters', ic: 'target', tone: 'kpi-icon-teal' },
      { label: 'Completed Chapters', val: `${completedCount} / ${totalCount}`, sub: `${remainingCount} chapters remaining`, ic: 'checkSquare', tone: 'kpi-icon-emerald' },
      { label: 'Upcoming Exam', val: nextExam && daysLeft !== null ? `${Math.max(0, daysLeft)} Days` : 'Not Set', sub: nextExam ? `${nextExam.name} · ${formatDate(nextExam.exam_date)}` : 'Configure in Exam Center', ic: 'calendar', tone: 'kpi-icon-amber' },
      { label: 'Daily Creative Limit', val: `${creative.used ?? (creative.limit - creative.remaining)} / ${creative.limit ?? 3} Used`, sub: creative.remaining > 0 ? `${creative.remaining} remaining today` : 'MCQ practice only today', ic: 'edit', tone: 'kpi-icon-cobalt' },
    ];

    pageWrap.appendChild(
      el('div', { className: 'kpi-grid' }, kpiData.map((k) =>
        el('article', { className: 'kpi-card kpi-card-illus' }, [
          el('span', { className: `kpi-icon-3d ${k.tone}` }, [icon(k.ic, 22)]),
          el('div', {}, [
            el('div', { className: 'kpi-label', text: k.label }),
            el('div', { className: 'kpi-value', style: 'margin-top:2px; font-size:1.45rem', text: k.val }),
            el('div', { className: 'kpi-sub', style: 'margin-top:1px', text: k.sub }),
          ]),
        ])
      ))
    );

    // C. Charts Row 1: Weekly Study Consistency (Demo-labeled) + Subject-wise Syllabus Status
    const toggleWrap = el('div', { className: 'seg-tabs', role: 'tablist', 'aria-label': 'Study consistency timeframe' });
    const wkBtn = el('button', { type: 'button', role: 'tab', 'aria-selected': 'true', className: 'seg-tab is-active', text: 'Weekly' });
    const moBtn = el('button', { type: 'button', role: 'tab', 'aria-selected': 'false', className: 'seg-tab', text: 'Monthly' });
    wkBtn.addEventListener('click', () => {
      wkBtn.classList.add('is-active'); moBtn.classList.remove('is-active');
      wkBtn.setAttribute('aria-selected', 'true'); moBtn.setAttribute('aria-selected', 'false');
      mountCharts({ subjects, subjectScores: dash?.subject_scores || [], mistakesList, planItems, studyConsistency: dash?.study_consistency, consistencyMode: 'weekly' });
    });
    moBtn.addEventListener('click', () => {
      moBtn.classList.add('is-active'); wkBtn.classList.remove('is-active');
      moBtn.setAttribute('aria-selected', 'true'); wkBtn.setAttribute('aria-selected', 'false');
      mountCharts({ subjects, subjectScores: dash?.subject_scores || [], mistakesList, planItems, studyConsistency: dash?.study_consistency, consistencyMode: 'monthly' });
    });
    toggleWrap.appendChild(wkBtn);
    toggleWrap.appendChild(moBtn);

    const c1 = makeChartCard('Study Consistency', 'Recorded test-section study time vs target', toggleWrap);
    c1.canvas.id = 'chart-consistency';
    const c2 = makeChartCard('Subject-wise Syllabus Status', 'Completed vs In Progress vs Not Started');
    c2.canvas.id = 'chart-syllabus';
    pageWrap.appendChild(el('div', { className: 'charts-row charts-row-main' }, [c1.card, c2.card]));

    // Charts Row 2: Official Score Progression + Mistake Tracker
    const c3 = makeChartCard('Official Score Progression', 'First-attempt official scores only (retries excluded)', el('a', { href: '/results.html', className: 'text-xs fw-600', text: 'All Results' }));
    c3.canvas.id = 'chart-scores';
    const c4 = makeChartCard('Mistake Tracker by Concept', 'Click a bar to inspect history', el('a', { href: '/mistakes.html', className: 'text-xs fw-600', text: 'Open Tracker' }));
    c4.canvas.id = 'chart-mistakes';
    pageWrap.appendChild(el('div', { className: 'charts-row charts-row-2' }, [c3.card, c4.card]));

    // D. Subject Cards (Curriculum-driven) + Weekly Study Plan & Recent Results
    const subjectsSection = el('section', { className: 'stack-md' }, [
      el('div', { className: 'row-between' }, [
        el('h2', { text: 'My Subjects & Mastery', style: 'margin:0' }),
        el('a', { href: '/syllabus.html', className: 'btn btn-secondary btn-sm', text: 'Manage Syllabus' }),
      ]),
    ]);

    if (!subjects.length) {
      const box = el('div');
      renderEmpty(box, {
        title: 'No subjects selected',
        message: 'Set up your curriculum chapters in My Syllabus to track progress.',
        actionText: 'Open My Syllabus',
        onAction: () => { window.location.href = '/syllabus.html'; },
      });
      subjectsSection.appendChild(box);
    } else {
      subjectsSection.appendChild(
        el('div', { className: 'grid-3' }, subjects.map((sub) =>
          el('article', { className: 'card card-hover stack-sm' }, [
            el('div', { className: 'row-between' }, [
              el('div', { className: 'row', style: 'gap:10px' }, [
                el('span', { className: 'icon-box icon-box-sm icon-blue' }, [icon('book', 16)]),
                el('strong', { className: 'text-navy', text: sub.name }),
              ]),
              el('span', { className: 'badge badge-info tabular', text: `${sub.progress_percent ?? 0}%` }),
            ]),
            renderProgressBar(sub.progress_percent ?? 0, `${sub.name} progress`, 'is-teal'),
            el('div', { className: 'row-between text-xs muted' }, [
              el('span', { text: `Completed: ${sub.completed_count ?? 0}/${sub.total_count ?? 0}` }),
              el('span', { className: 'badge badge-success', text: `Mastered: ${sub.mastered_count ?? 0}` }),
            ]),
            el('a', { href: '/syllabus.html', className: 'btn btn-secondary btn-sm', style: 'width:100%', text: 'Continue Learning' }),
          ])
        ))
      );
    }
    pageWrap.appendChild(subjectsSection);

    // Bottom Row: Weekly Study Plan Chart + Recent Official Result
    const c5 = makeChartCard('Weekly Study Plan', 'Rule-based tasks overview', el('a', { href: '/plan.html', className: 'text-xs fw-600', text: 'Manage Plan' }));
    c5.canvas.id = 'chart-plan';

    const recentResultCard = el('section', { className: 'card stack-sm' }, [
      el('div', { className: 'card-head', style: 'margin-bottom:0' }, [
        el('h2', { className: 'card-title', text: 'Recent Official Result' }),
        el('a', { href: '/results.html', className: 'text-xs fw-600', text: 'History' }),
      ]),
      el('div', { className: 'row', style: 'align-items:center; flex-wrap:nowrap' }, [
        el('img', {
          src: latestResult ? '/assets/img/trophy-award.jpg' : '/assets/img/exam-calendar.jpg',
          alt: latestResult ? 'Achievement trophy' : 'Upcoming exam calendar',
          className: 'card-illus-sm',
        }),
        el('div', { className: 'stack-xs', style: 'flex:1' }, [
          latestResult
            ? el('div', { className: 'stack-xs' }, [
                el('div', { className: 'row-between' }, [
                  el('strong', { className: 'text-navy', text: latestResult.chapter_name || 'Chapter Assessment' }),
                  renderBadge(latestResult.status || 'graded'),
                ]),
                el('p', { className: 'text-sm muted', style: 'margin:0', text: latestResult.advice || 'View criterion-level breakdown.' }),
                el('a', { href: `/result.html?id=${latestResult.attempt_id}`, className: 'btn btn-secondary btn-sm', text: 'View Feedback' }),
              ])
            : el('div', { className: 'stack-xs' }, [
                el('strong', { className: 'text-navy', text: nextExam ? `${nextExam.name}` : 'Ready for your first test?' }),
                el('p', { className: 'text-sm muted', style: 'margin:0', text: 'Complete a chapter test to unlock rubric feedback and official score tracking.' }),
                el('a', { href: '/take-test.html', className: 'btn btn-primary btn-sm', text: 'Start Preparing' }),
              ]),
        ]),
      ]),
    ]);

    pageWrap.appendChild(el('div', { className: 'charts-row charts-row-2' }, [c5.card, recentResultCard]));
    root.appendChild(pageWrap);

    mountCharts({ subjects, subjectScores: dash?.subject_scores || [], mistakesList, planItems, studyConsistency: dash?.study_consistency, consistencyMode: 'weekly' });
  } catch (err) {
    renderError(root, { message: err.message, onRetry: loadDashboard });
  }
}

loadDashboard();
onTabReturn(loadDashboard);
