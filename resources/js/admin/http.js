/** JSON requests to our own admin routes, with the CSRF token. */
export async function request(url, { method = 'GET', body = null } = {}) {
    const headers = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
    };

    if (body && !(body instanceof FormData)) {
        headers['Content-Type'] = 'application/json';
        body = JSON.stringify(body);
    }

    const response = await fetch(url, { method, headers, body, credentials: 'same-origin' });
    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        const error = new Error(Object.values(data.errors ?? {})[0]?.[0] ?? data.message ?? response.statusText);
        error.status = response.status;
        throw error;
    }

    return data;
}
