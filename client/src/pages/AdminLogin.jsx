import React, { useState, useEffect } from 'react'
import { useNavigate } from 'react-router-dom'
import toast from 'react-hot-toast'
import adminApiClient from '../utils/adminApiClient'
import useErrorHandler from '../hooks/useErrorHandler'

export default function AdminLogin() {
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [loading, setLoading] = useState(false)
  const navigate = useNavigate()
  const isAuthenticated = 
    !!localStorage.getItem('adminAccessToken') && 
    !!localStorage.getItem('adminUser') &&
    JSON.parse(localStorage.getItem('adminUser')).role === 'ADMIN'

  const { handleError } = useErrorHandler()

  useEffect(() => {
    if (isAuthenticated) {
      navigate('app/admin', { replace: true })
    }
  }, [isAuthenticated, navigate])

  const handleSubmit = async (e) => {
    e.preventDefault()
    setLoading(true)
    console.log('Submitting login with:', { email, password })
    try {
      const resp = await adminApiClient.post('/admin/auth/login', { email, password })
      const { accessToken, user } = resp.data.data || {}
      localStorage.setItem('adminAccessToken', accessToken)
      localStorage.setItem('adminUser', JSON.stringify(user))
      toast.success('Login successful')
      navigate('app/admin')
    } catch (err) {
      handleError(err, 'Login failed. Please check your credentials.')
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="admin-login">
      <div className="login-card">
        <h2>Admin Login</h2>
        <form onSubmit={handleSubmit}>
          <label>
            Email
            <input type="email" value={email} onChange={(e) => setEmail(e.target.value)} required />
          </label>

          <label>
            Password
            <input type="password" value={password} onChange={(e) => setPassword(e.target.value)} required />
          </label>

          <div className="actions">
            <button type="submit" disabled={loading}>{loading ? 'Logging in...' : 'Login'}</button>
          </div>
        </form>
      </div>
    </div>
  )
}
