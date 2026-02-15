const API = 'http://127.0.0.1:8000/api'

async function fetchJson(url, opts = {}) {
    const res = await fetch(url, {
        headers: { 'Content-Type': 'application/json', ...(opts.headers || {}) },
        ...opts,
    })

    const text = await res.text()
    let data = null
    try { data = text ? JSON.parse(text) : null } catch { data = text }

    if (!res.ok) throw new Error((data && data.message) ? data.message : `HTTP ${res.status}`)
    return data
}

export function listClients(showDeleted = false) {
    return fetchJson(`${API}/clients?show_deleted=${showDeleted ? 1 : 0}`)
}

export function createClient(payload) {
    return fetchJson(`${API}/clients`, { method: 'POST', body: JSON.stringify(payload) })
}

export function updateClient(id, payload) {
    return fetchJson(`${API}/clients/${id}`, { method: 'PUT', body: JSON.stringify(payload) })
}

export function softDeleteClient(id) {
    return fetchJson(`${API}/clients/${id}`, { method: 'DELETE' })
}

export function restoreClient(id) {
    return fetchJson(`${API}/clients/${id}/restore`, { method: 'POST' })
}

export function listContacts() {
    return fetchJson(`${API}/lookups/contacts`)
}
