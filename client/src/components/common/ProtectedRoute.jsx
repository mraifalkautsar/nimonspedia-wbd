import { Navigate, useLocation } from 'react-router-dom'
import { useEffect, useState } from 'react'
import { verifyAdmin } from '../../utils/auth'

/**
 * Protected Route Component
 * Redirects to login if user is not authenticated or not an admin
 */
export default function ProtectedRoute({ children }) {
  const location = useLocation()
  const [status, setStatus] = useState('idle')

  useEffect(() => {
    let mounted = true

    const token = localStorage.getItem('adminAccessToken')
    if (!token) {
      setStatus('unauthorized')
      return
    }
    setStatus('verifying')

    const verify = async () => {
      try {
        const timeoutMs = 5000
        const verifyPromise = verifyAdmin()
        const timeoutPromise = new Promise((_, reject) => setTimeout(() => reject(new Error('timeout')), timeoutMs))
        const resp = await Promise.race([verifyPromise, timeoutPromise])
        const u = resp?.data?.data?.user ?? resp
        if (u && mounted) {
          setStatus('authorized')
          return
        }
        if (mounted) setStatus('unauthorized')
      } catch (err) {
        if (mounted) setStatus('unauthorized')
        console.error("ProtectedRoute verification error:", err)
      }
    }

    verify()

    return () => { mounted = false }
  }, [])

  if (status === 'verifying' || status === 'idle') return null // block while verifying
  if (status === 'unauthorized') return <Navigate to="/login" replace state={{ from: location }} />

  return children
}
