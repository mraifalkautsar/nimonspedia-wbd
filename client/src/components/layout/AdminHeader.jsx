import React, { useState } from 'react'
import useAuthStore from '../../stores/authStore'
import { useNavigate } from 'react-router-dom'
import toast from 'react-hot-toast'

export default function AdminHeader() {
  const user = useAuthStore((s) => s.user)
  const logout = useAuthStore((s) => s.logout)
  const navigate = useNavigate()
  const [loggingOut, setLoggingOut] = useState(false)

  const handleLogout = async () => {
    if (loggingOut) return
    
    try {
      setLoggingOut(true)
      await logout()
      toast.success('Logged out successfully')
      navigate('/login', { replace: true })
    } catch (error) {
      console.error('Logout error:', error)
      toast.error('Logout failed, please try again')
    } finally {
      setLoggingOut(false)
    }
  }

  return (
    <header className="admin-header">
      <div className="brand">Admin Dashboard</div>
      <div className="admin-info">
        {user ? (
          <>
            <span className="admin-name">
              {user.name} &lt;{user.email}&gt;
              <span className="admin-role-badge">ADMIN</span>
            </span>
            <button 
              className="btn-ghost" 
              onClick={handleLogout}
              disabled={loggingOut}
            >
              {loggingOut ? 'Logging out...' : 'Logout'}
            </button>
          </>
        ) : (
          <button onClick={() => navigate('/login')}>Login</button>
        )}
      </div>
    </header>
  )
}

