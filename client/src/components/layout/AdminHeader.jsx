import React, { useState } from 'react'
import { useNavigate, Link } from 'react-router-dom' // Added Link
import toast from 'react-hot-toast'

export default function AdminHeader() {
  const user = JSON.parse(localStorage.getItem('adminUser'))
  const navigate = useNavigate()
  const logout = 
    async () => {
      localStorage.removeItem('adminAccessToken')
      localStorage.removeItem('adminUser')
      navigate('/login', { replace: true })
    }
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
      <nav className="admin-nav"> {/* Added nav for links */}
        <Link to="/app/admin" className="admin-nav-item">User & Flag Management</Link>
        <Link to="/app/admin/reviews" className="admin-nav-item">Review Management</Link>
      </nav>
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


