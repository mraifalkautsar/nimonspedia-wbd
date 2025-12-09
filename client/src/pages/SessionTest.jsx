import React, { useState } from 'react'

export default function SessionTest() {
  const [loading, setLoading] = useState(false)
  const [result, setResult] = useState(null)

  const handleCheck = async () => {
    setLoading(true)
    setResult(null)
    try {
      // Use relative /node/... so Vite dev proxy forwards to node backend
      const res = await fetch('/node/session/check', {
        method: 'GET',
        credentials: 'include',
        headers: { 'Accept': 'application/json' },
      })

      const payload = await (res.headers.get('content-type')?.includes('application/json') ? res.json() : res.text())
      setResult({
        ok: res.ok,
        status: res.status,
        payload,
      })
    } catch (err) {
      setResult({ ok: false, error: err.message })
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="page-container">
      <div className="page-header">
        <div>
          <h1 className="page-title">Session test (PHP → Redis → Node)</h1>
          <p className="page-subtitle">Verify that PHP session stored in Redis can be read by Node</p>
        </div>
      </div>

      <div className="section">
        <p className="search-hint">This will send your browser cookies (PHPSESSID) to the Node test endpoint via the dev proxy.</p>
        <div style={{ marginTop: 12 }}>
          <button className="btn" onClick={handleCheck} disabled={loading}>
            {loading ? 'Checking…' : 'Check Node /session/check'}
          </button>
        </div>
      </div>

      <div className="section" style={{ marginTop: 18 }}>
        <h3 style={{ marginBottom: 8 }}>Result</h3>
        {!result && <div className="empty-desc">No check performed yet.</div>}
        {result && (
          <div style={{ background: 'var(--surface)', padding: 12, borderRadius: 8, border: '1px solid var(--border)' }}>
            <div style={{ marginBottom: 8, fontSize: 13, color: 'var(--muted)' }}>
              Status: {result.ok ? 'OK' : 'Error'} — HTTP {result.status ?? '—'}
            </div>
            <pre style={{ whiteSpace: 'pre-wrap', fontSize: 13, color: 'var(--text)' }}>
              {result.error ? result.error : JSON.stringify(result.payload, null, 2)}
            </pre>
          </div>
        )}
      </div>
    </div>
  )
}