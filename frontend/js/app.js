/**
 * Women in Tech (WIT) - Frontend JS
 * CSRF: every mutating request automatically carries X-CSRF-Token + wit_csrf
 */

const API_BASE = '../backend/api';
const CSRF_FIELD = 'wit_csrf';

let csrfToken = null;

async function getCsrf(forceRefresh = false) {
  if (csrfToken && !forceRefresh) return csrfToken;
  const res = await fetch(`${API_BASE}/auth.php?action=csrf`, {
    credentials: 'same-origin',
    headers: { Accept: 'application/json' },
  });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) throw new Error(data.error || 'Failed to obtain CSRF token');
  csrfToken = data.csrf_token;
  return csrfToken;
}

function clearCsrf() {
  csrfToken = null;
}

async function api(endpoint, options = {}) {
  const method = (options.method || 'GET').toUpperCase();
  const isMutating = ['POST', 'PUT', 'PATCH', 'DELETE'].includes(method);
  const headers = { Accept: 'application/json', ...(options.headers || {}) };
  let body = options.body;

  if (isMutating) {
    const token = await getCsrf();
    headers['X-CSRF-Token'] = token;
    if (body instanceof FormData) {
      if (!body.has(CSRF_FIELD)) body.append(CSRF_FIELD, token);
    } else if (body && typeof body === 'object') {
      body = { ...body, [CSRF_FIELD]: token };
    } else if (body == null) {
      body = { [CSRF_FIELD]: token };
    }
  }

  if (body && typeof body === 'object' && !(body instanceof FormData)) {
    headers['Content-Type'] = headers['Content-Type'] || 'application/json';
    body = JSON.stringify(body);
  }

  const res = await fetch(`${API_BASE}/${endpoint}`, {
    credentials: 'same-origin',
    ...options,
    method,
    headers,
    body,
  });

  const data = await res.json().catch(() => ({}));
  if (res.status === 403 && (data.error || '').toLowerCase().includes('csrf')) {
    clearCsrf();
  }
  if (!res.ok) {
    const err = new Error(data.error || res.statusText);
    err.status = res.status;
    err.data = data;
    throw err;
  }
  return data;
}

function showAlert(el, message, type = 'error') {
  if (!el) return;
  el.className = `alert alert-${type}`;
  el.textContent = message;
  el.classList.remove('hidden');
}

function hideAlert(el) {
  if (el) el.classList.add('hidden');
}

function badgeClass(status) {
  return `badge badge-${status || 'pending'}`;
}

function formatDate(iso) {
  if (!iso) return '—';
  return new Date(iso).toLocaleString('en-KE', { timeZone: 'Africa/Nairobi' });
}

async function checkAuth() {
  try {
    const data = await api('auth.php?action=me');
    return data.user;
  } catch {
    return null;
  }
}

function requireAuthRedirect() {
  checkAuth().then(u => {
    if (!u) window.location.href = 'login.html';
  });
}

function logout() {
  api('auth.php?action=logout', { method: 'POST' })
    .catch(() => {})
    .finally(() => {
      clearCsrf();
      window.location.href = 'login.html';
    });
}

function goToDashboard(role) {
  const map = {
    admin: 'dashboard-admin.html',
    intake: 'dashboard-intake.html',
    review: 'dashboard-review.html',
    approval: 'dashboard-approval.html',
  };
  window.location.href = map[role] || 'dashboard-intake.html';
}

window.WIT = {
  api, getCsrf, clearCsrf, showAlert, hideAlert, badgeClass, formatDate,
  checkAuth, requireAuthRedirect, logout, goToDashboard,
};
