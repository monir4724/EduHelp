/**
 * EduHelp Formatting Utilities (Asia/Dhaka timezone, Bengali numerals, status labels)
 */

const BN_DIGITS = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

export function toBnDigits(input) {
  if (input === null || input === undefined) return '';
  return String(input).replace(/\d/g, (d) => BN_DIGITS[Number(d)]);
}

export function formatDate(isoString) {
  if (!isoString) return '—';
  const d = new Date(isoString);
  if (Number.isNaN(d.getTime())) return String(isoString);
  return new Intl.DateTimeFormat('bn-BD', {
    timeZone: 'Asia/Dhaka',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  }).format(d);
}

export function formatDateTime(isoString) {
  if (!isoString) return '—';
  const d = new Date(isoString);
  if (Number.isNaN(d.getTime())) return String(isoString);
  return new Intl.DateTimeFormat('bn-BD', {
    timeZone: 'Asia/Dhaka',
    day: 'numeric',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  }).format(d);
}

export function formatCountdown(totalSeconds) {
  const s = Math.max(0, Math.floor(totalSeconds));
  const mins = Math.floor(s / 60);
  const secs = s % 60;
  return `${toBnDigits(String(mins).padStart(2, '0'))}:${toBnDigits(String(secs).padStart(2, '0'))}`;
}

export function daysUntil(isoDate) {
  if (!isoDate) return null;
  const now = new Date();
  const target = new Date(isoDate);
  if (Number.isNaN(target.getTime())) return null;
  const diff = Math.ceil((target.getTime() - now.getTime()) / (1000 * 60 * 60 * 24));
  return diff;
}

const STATUS_MAP = {
  not_started: { label: 'শুরু হয়নি', tone: 'neutral', icon: '○' },
  in_progress: { label: 'চলছে', tone: 'info', icon: '◔' },
  completed: { label: 'সম্পন্ন', tone: 'success', icon: '✔' },
  draft: { label: 'খসড়া', tone: 'neutral', icon: '✎' },
  published: { label: 'প্রকাশিত', tone: 'success', icon: '✔' },
  submitted: { label: 'জমা হয়েছে', tone: 'info', icon: '●' },
  queued: { label: 'অপেক্ষমাণ', tone: 'warning', icon: '⏳' },
  pending: { label: 'অপেক্ষমাণ', tone: 'warning', icon: '⏳' },
  grading: { label: 'মূল্যায়ন চলছে', tone: 'warning', icon: '⚙' },
  processing: { label: 'মূল্যায়ন চলছে', tone: 'warning', icon: '⚙' },
  graded: { label: 'মূল্যায়িত', tone: 'success', icon: '✔' },
  finalized: { label: 'চূড়ান্ত', tone: 'success', icon: '✔' },
  failed: { label: 'ব্যর্থ', tone: 'error', icon: '!' },
  appealed: { label: 'আপত্তি জমা', tone: 'warning', icon: '⚑' },
  accepted: { label: 'গৃহীত', tone: 'success', icon: '✔' },
  rejected: { label: 'বাতিল', tone: 'error', icon: '✕' },
  new: { label: 'নতুন ভুল', tone: 'error', icon: '!' },
  practicing: { label: 'অনুশীলন চলছে', tone: 'info', icon: '◔' },
  resolved: { label: 'সংশোধিত', tone: 'success', icon: '✔' },
  repeated: { label: 'পুনরাবৃত্ত', tone: 'warning', icon: '↻' },
  needs_review: { label: 'পর্যালোচনা প্রয়োজন', tone: 'warning', icon: '⚑' },
};

export function getStatusMeta(status) {
  return STATUS_MAP[status] || { label: status || '—', tone: 'neutral', icon: '•' };
}

export function getQueryParam(key) {
  return new URLSearchParams(window.location.search).get(key);
}
