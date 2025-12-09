import { useState } from 'react'

export default function GlobalFlagsSection({ flags = [], isLoading, onCreateFlag, onUpdateFlag, onDeleteFlag, isCreating, isUpdating }) {
  const [showCreateForm, setShowCreateForm] = useState(false)
  const [newFlag, setNewFlag] = useState({ flag_name: '', description: '', is_enabled_by_default: true })
  const [editingFlags, setEditingFlags] = useState({})
  const [showConfirmModal, setShowConfirmModal] = useState(false)

  const handleToggleFlag = (flagName, currentEnabled) => setEditingFlags(prev => ({ ...prev, [flagName]: !currentEnabled }))

  const hasChanges = Object.keys(editingFlags).length > 0

  const handleSaveChanges = () => setShowConfirmModal(true)
  const handleConfirmSave = () => {
    Object.entries(editingFlags).forEach(([flagName, isEnabled]) => onUpdateFlag({ flag_name: flagName, is_enabled_by_default: isEnabled }))
    setEditingFlags({})
    setShowConfirmModal(false)
  }
  const handleCancelSave = () => setShowConfirmModal(false)
  const handleResetChanges = () => setEditingFlags({})

  const getFlagEnabled = (flag) => (flag.flag_name in editingFlags ? editingFlags[flag.flag_name] : flag.is_enabled)

  const handleCreateSubmit = (e) => {
    e.preventDefault()
    if (!newFlag.flag_name.trim()) return
    onCreateFlag({ flag_name: newFlag.flag_name.trim(), description: newFlag.description.trim() || null, is_enabled_by_default: newFlag.is_enabled_by_default })
    setNewFlag({ flag_name: '', description: '', is_enabled_by_default: true })
    setShowCreateForm(false)
  }

  const handleDelete = (flagName) => { if (window.confirm(`Remove flag "${flagName}"? This will affect all users.`)) onDeleteFlag(flagName) }

  return (
    <section className="flags-section">
      <header className="flags-header">
        <div>
          <h2 className="flags-title">Global Feature Flags</h2>
          <p className="flags-subtitle">Manage feature flags that apply to all users by default</p>
        </div>
        <button className="btn" onClick={() => setShowCreateForm(!showCreateForm)}>Create Flag</button>
      </header>

      {showCreateForm && (
        <form className="flag-create" onSubmit={handleCreateSubmit}>
          <input className="input" placeholder="Flag name (e.g., chat_enabled)" value={newFlag.flag_name} onChange={e => setNewFlag({ ...newFlag, flag_name: e.target.value })} required />
          <textarea className="input" placeholder="Description" value={newFlag.description} onChange={e => setNewFlag({ ...newFlag, description: e.target.value })} />
          <label className="checkbox-label"><input type="checkbox" checked={newFlag.is_enabled_by_default} onChange={e => setNewFlag({ ...newFlag, is_enabled_by_default: e.target.checked })} /> Enabled by default</label>
          <div className="flag-create-actions">
            <button type="button" className="btn btn--muted" onClick={() => setShowCreateForm(false)}>Cancel</button>
            <button type="submit" className="btn">{isCreating ? 'Creating...' : 'Create Flag'}</button>
          </div>
        </form>
      )}

      <div className="flags-list-wrap">
        {isLoading ? (
          <div className="flags-loading">Loading flags...</div>
        ) : flags.length === 0 ? (
          <div className="flags-empty">No flags. Create one to get started.</div>
        ) : (
          <ul className="flags-list">
            {flags.map(flag => (
              <li key={flag.flag_name} className="flag-item">
                <div className="flag-info">
                  <div className="flag-meta">
                    <h3 className="flag-name">{flag.flag_name}</h3>
                    {flag.description && <p className="flag-desc">{flag.description}</p>}
                    <p className="flag-updated">Updated {flag.updated_at ? new Date(flag.updated_at).toLocaleDateString('id-ID') : '-'}</p>
                  </div>
                </div>
                <div className="flag-actions">
                  <button onClick={() => handleToggleFlag(flag.flag_name, getFlagEnabled(flag))} className={`toggle ${getFlagEnabled(flag) ? 'toggle--on' : 'toggle--off'}`} disabled={isUpdating} aria-pressed={getFlagEnabled(flag)}>
                    <span className="toggle-knob" />
                  </button>
                  <button onClick={() => handleDelete(flag.flag_name)} className="btn btn--danger" disabled={isUpdating}>Delete</button>
                </div>
              </li>
            ))}
          </ul>
        )}
      </div>

      {hasChanges && (
        <div className="flags-save">
          <button onClick={handleSaveChanges} className="btn btn--primary">Simpan Perubahan</button>
          <button onClick={handleResetChanges} className="btn btn--muted">Batalkan</button>
        </div>
      )}

      {showConfirmModal && (
        <div className="modal-backdrop">
          <div className="modal">
            <h3>Konfirmasi Simpan Perubahan</h3>
            <p>Apakah Anda yakin ingin menyimpan perubahan pada status global feature flags?</p>
            <div className="modal-actions">
              <button onClick={handleCancelSave} className="btn btn--muted">Batal</button>
              <button onClick={handleConfirmSave} className="btn btn--primary">Simpan</button>
            </div>
          </div>
        </div>
      )}
    </section>
  )
}
