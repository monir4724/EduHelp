/**
 * EduHelp Core API Wrapper
 * Handles same-origin cookies, Sanctum CSRF, X-XSRF-TOKEN, and standard error codes.
 */

function getCookie(name) {
  const match = document.cookie.match(new RegExp('(?:^|; )' + name.replace(/([.$?*|{}()[\]\\/+^])/g, '\\$1') + '=([^;]*)'));
  return match ? decodeURIComponent(match[1]) : null;
}

let csrfPromise = null;

export async function ensureCsrf(force = false) {
  if (!force && getCookie('XSRF-TOKEN')) return;
  if (!csrfPromise || force) {
    csrfPromise = fetch('/sanctum/csrf-cookie', {
      method: 'GET',
      credentials: 'same-origin',
      headers: { 'Accept': 'application/json', 'Cache-Control': 'no-store' },
    }).finally(() => {
      csrfPromise = null;
    });
  }
  await csrfPromise;
}

export class ApiError extends Error {
  constructor(message, { status = 0, errors = null, data = null, retryable = false } = {}) {
    super(message);
    this.name = 'ApiError';
    this.status = status;
    this.errors = errors;
    this.data = data;
    this.retryable = retryable;
  }
}

function redirectToLogin() {
  const isAdmin = window.location.pathname.startsWith('/admin');
  const target = isAdmin ? '/admin/login.html' : '/login.html';
  if (window.location.pathname !== target) {
    window.location.href = target;
  }
}

async function parseJsonSafe(res) {
  const text = await res.text();
  if (!text) return null;
  try {
    return JSON.parse(text);
  } catch {
    return null;
  }
}

export async function request(url, options = {}, _retried419 = false) {
  const method = (options.method || 'GET').toUpperCase();
  const isWrite = ['POST', 'PUT', 'PATCH', 'DELETE'].includes(method);

  if (isWrite) {
    await ensureCsrf();
  }

  const headers = {
    'Accept': 'application/json',
    'Cache-Control': 'no-store',
    ...(options.headers || {}),
  };

  let body = options.body;
  if (body && !(body instanceof FormData) && typeof body === 'object') {
    headers['Content-Type'] = 'application/json';
    body = JSON.stringify(body);
  }

  if (isWrite) {
    const xsrf = getCookie('XSRF-TOKEN');
    if (xsrf) headers['X-XSRF-TOKEN'] = xsrf;
  }

  let res;
  try {
    res = await fetch(url, {
      method,
      credentials: 'same-origin',
      headers,
      body,
      cache: 'no-store',
    });
  } catch {
    throw new ApiError('ইন্টারনেট সংযোগে সমস্যা হয়েছে। আবার চেষ্টা করুন।', { status: 0, retryable: true });
  }

  if (res.status === 419 && !_retried419) {
    await ensureCsrf(true);
    return request(url, options, true);
  }

  const data = await parseJsonSafe(res);
  const isJsonResponse = res.headers.get('content-type')?.includes('application/json');

  if (res.status === 401) {
    if (!options.skipAuthRedirect) {
      redirectToLogin();
    }
    throw new ApiError(data?.message || 'অনুগ্রহ করে আবার লগইন করুন।', { status: 401, data });
  }

  if (res.status === 403) {
    throw new ApiError(data?.message || 'এই কাজটি করার অনুমতি আপনার নেই।', { status: 403, data });
  }

  if (res.status === 409) {
    throw new ApiError(data?.message || 'তথ্যে পরিবর্তন হয়েছে বা সময় শেষ হয়েছে।', { status: 409, data });
  }

  if (res.status === 422) {
    throw new ApiError(data?.message || 'অনুগ্রহ করে সঠিক তথ্য দিন।', {
      status: 422,
      errors: data?.errors || {},
      data,
    });
  }

  if (res.status === 429) {
    throw new ApiError(data?.message || 'অনেকবার চেষ্টা হয়েছে, একটু পরে আবার চেষ্টা করুন।', {
      status: 429,
      data,
    });
  }

  if (!res.ok) {
    const message = data?.message || (isJsonResponse
      ? 'সার্ভারে সমস্যা হয়েছে। কিছুক্ষণ পর আবার চেষ্টা করুন।'
      : 'সার্ভার থেকে অপ্রত্যাশিত উত্তর এসেছে। Laravel backend চালু আছে কিনা যাচাই করুন।');
    throw new ApiError(message, {
      status: res.status,
      data,
      retryable: res.status >= 500,
    });
  }

  return data;
}

export const api = {
  get: (url, opts) => request(url, { ...opts, method: 'GET' }),
  post: (url, body, opts) => request(url, { ...opts, method: 'POST', body }),
  put: (url, body, opts) => request(url, { ...opts, method: 'PUT', body }),
  patch: (url, body, opts) => request(url, { ...opts, method: 'PATCH', body }),
  del: (url, body, opts) => request(url, { ...opts, method: 'DELETE', body }),
};

/**
 * Multipart upload with progress callback.
 */
export async function uploadFile(url, formData, onProgress) {
  await ensureCsrf();
  return new Promise((resolve, reject) => {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', url, true);
    xhr.withCredentials = true;
    xhr.setRequestHeader('Accept', 'application/json');
    const xsrf = getCookie('XSRF-TOKEN');
    if (xsrf) xhr.setRequestHeader('X-XSRF-TOKEN', xsrf);

    if (xhr.upload && typeof onProgress === 'function') {
      xhr.upload.addEventListener('progress', (e) => {
        if (e.lengthComputable) {
          onProgress(Math.round((e.loaded / e.total) * 100));
        }
      });
    }

    xhr.onload = () => {
      let data = null;
      try {
        data = xhr.responseText ? JSON.parse(xhr.responseText) : null;
      } catch {
        data = { message: xhr.responseText };
      }
      if (xhr.status >= 200 && xhr.status < 300) {
        resolve(data);
      } else if (xhr.status === 401) {
        redirectToLogin();
        reject(new ApiError('আবার লগইন করুন।', { status: 401, data }));
      } else {
        reject(new ApiError(data?.message || 'ছবি আপলোড করা যায়নি।', {
          status: xhr.status,
          errors: data?.errors || null,
          data,
          retryable: xhr.status >= 500,
        }));
      }
    };

    xhr.onerror = () => {
      reject(new ApiError('নেটওয়ার্ক সমস্যার কারণে ছবি আপলোড হয়নি।', { status: 0, retryable: true }));
    };

    xhr.send(formData);
  });
}

/**
 * Re-fetch fresh data when user returns to the browser tab.
 */
export function onTabReturn(callback) {
  const handler = () => {
    if (document.visibilityState === 'visible') {
      callback();
    }
  };
  document.addEventListener('visibilitychange', handler);
  return () => document.removeEventListener('visibilitychange', handler);
}
