import { useState, useEffect } from 'react'

export default function UserFlagsModal({ user, isOpen, onClose, userFlags = [], globalFlags = [], onUpdateFlag, isUpdating }) {
  const [editingFlag, setEditingFlag] = useState(null)
  const [disabledReason, setDisabledReason] = useState('')

  useEffect(() => { if (!isOpen) { setEditingFlag(null); setDisabledReason('') } }, [isOpen])
  if (!isOpen || !user) return null

  const userFlagsMap = new Map((userFlags || []).map(f => [f.flag_name, f]))

  const handleToggleFlag = (flagName, currentEnabled) => {
    if (currentEnabled) {
      // prepare disable flow
      setEditingFlag(flagName)
      setDisabledReason('')
    } else {
      // enable immediately
      onUpdateFlag({ userId: user.user_id, flagName, isEnabled: true })
    }
  }

  const handleSaveDisable = () => {
    if (!editingFlag) return
    onUpdateFlag({ userId: user.user_id, flagName: editingFlag, isEnabled: false, disabledReason: disabledReason.trim() || null })
    setEditingFlag(null)
    setDisabledReason('')
  }

  const handleCancelDisable = () => { setEditingFlag(null); setDisabledReason('') }

  return (
    <div className="modal-backdrop">
      <div className="modal-wrap">
        <div className="modal-window">
          <header className="modal-header">
            <div>
              <h3 className="modal-title">Manage Feature Flags</h3>
              <p className="modal-subtitle">{user.name} ({user.email})</p>
            </div>
            <button className="btn-icon" onClick={onClose} aria-label="Close">✕</button>
          </header>

          <div className="modal-body">
            {(!globalFlags || globalFlags.length === 0) ? (
              <p className="muted">No feature flags available. Create global flags first.</p>
            ) : (
              <div className="flag-grid">
                {globalFlags.map(flag => {
                  const uf = userFlagsMap.get(flag.flag_name)
                  const isEnabled = uf?.is_enabled ?? true
                  const isEditing = editingFlag === flag.flag_name

                  return (
                    <div key={flag.flag_name} className="flag-card">
                      <div className="flag-main">
                        <div>
                          <h4 className="flag-card-title">{flag.flag_name}</h4>
                          {flag.description && <p className="flag-card-desc">{flag.description}</p>}
                          {!isEnabled && uf?.disabled_reason && <p className="flag-reason">Reason: {uf.disabled_reason}</p>}
                        </div>
                        <div className="flag-controls">
                          {!isEditing ? (
                            <button onClick={() => handleToggleFlag(flag.flag_name, isEnabled)} className={`toggle ${isEnabled ? 'toggle--on' : ''}`} disabled={isUpdating} aria-pressed={isEnabled}>
                              <span className="toggle-knob" />
                            </button>
                          ) : null}
                        </div>
                      </div>

                      {isEditing && (
                        <div className="flag-edit">
                          <textarea className="input" placeholder="Reason for disabling (min 20 chars)" value={disabledReason} onChange={e => setDisabledReason(e.target.value)} />
                          <div className="flag-edit-actions">
                            <button className="btn btn--muted" onClick={handleCancelDisable}>Cancel</button>
                            <button className="btn" onClick={handleSaveDisable}>Save</button>
                          </div>
                        </div>
                      )}
                    </div>
                  )
                })}
              </div>
            )}
          </div>

          <footer className="modal-footer">
            <div className="modal-footer-actions">
              <button onClick={onClose} className="btn btn--muted">Close</button>
            </div>
          </footer>
        </div>
      </div>
    </div>
  )
}
