export async function fetchJson(url, opts = {}) {
    const res = await fetch(url, {
        headers: { 'Content-Type': 'application/json', ...(opts.headers || {}) },
        ...opts,
    })

    const text = await res.text()
    let data = null
    try { data = text ? JSON.parse(text) : null } catch { data = text }

    if (!res.ok) {
        const msg = (data && data.message) ? data.message : `HTTP ${res.status}`
        throw new Error(msg)
    }
    return data
}
