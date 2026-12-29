/**
 * Server-synced countdown timer.
 * Uses serverNow - Date.now() offset so device clock skew cannot alter deadlines.
 */
import { formatCountdown } from './format.js';

export function createServerTimer({ deadlineAt, serverNow, onTick, onExpire }) {
  const deadlineMs = new Date(deadlineAt).getTime();
  const serverMs = serverNow ? new Date(serverNow).getTime() : Date.now();
  const offsetMs = serverMs - Date.now();

  let intervalId = null;
  let expired = false;

  function step() {
    const nowServer = Date.now() + offsetMs;
    const remainingSec = Math.max(0, Math.floor((deadlineMs - nowServer) / 1000));
    const isWarning = remainingSec > 0 && remainingSec <= 120;

    if (typeof onTick === 'function') {
      onTick({
        remainingSec,
        formatted: formatCountdown(remainingSec),
        isWarning,
      });
    }

    if (remainingSec <= 0 && !expired) {
      expired = true;
      stop();
      if (typeof onExpire === 'function') onExpire();
    }
  }

  function start() {
    stop();
    step();
    if (!expired) {
      intervalId = window.setInterval(step, 1000);
    }
  }

  function stop() {
    if (intervalId !== null) {
      window.clearInterval(intervalId);
      intervalId = null;
    }
  }

  start();
  return { stop };
}
