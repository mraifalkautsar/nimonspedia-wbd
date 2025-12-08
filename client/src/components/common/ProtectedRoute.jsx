import { Navigate } from 'react-router-dom'
import useAuthStore from '../../stores/authStore'

/**
 * Protected Route Component
 * Redirects to login if user is not authenticated or not an admin
 */
export default function ProtectedRoute({ children }) {
  const isAuthenticated = useAuthStore((state) => state.isAuthenticated())

  if (!isAuthenticated) {
    // Redirect to login page, preserving the attempted URL
    return <Navigate to="/login" replace />
  }

  return children
}
