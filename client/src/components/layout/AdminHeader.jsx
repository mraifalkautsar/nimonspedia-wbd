import React from 'react'
import useAuthStore from '../../stores/authStore'
import { useNavigate } from 'react-router-dom'

export default function AdminHeader() {
  const user = useAuthStore((s) => s.user)
  const clearAuth = useAuthStore((s) => s.clearAuth)
  const navigate = useNavigate()

  const handleLogout = async () => {
    clearAuth()
    navigate('/admin/login')
  }

  return (
    <header className="admin-header">
      <div className="brand">Admin Dashboard</div>
      <div className="admin-info">
        {user ? (
          <>
            <span className="admin-name">{user.name} &lt;{user.email}&gt;</span>
            <button className="btn-ghost" onClick={handleLogout}>Logout</button>
          </>
        ) : (
          <button onClick={() => navigate('/admin/login')}>Login</button>
        )}
      </div>
    </header>
  )
}
