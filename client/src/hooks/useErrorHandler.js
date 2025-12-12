import { useCallback } from 'react'
import toast from 'react-hot-toast'
import { useNavigate } from 'react-router-dom'

/**
 * Custom hook for handling API errors consistently
 * Provides standardized error handling with toast notifications
 */
export function useErrorHandler() {

  const navigate = useNavigate()
  const clearAuth = useCallback(() => {
    localStorage.removeItem('adminAccessToken')
    localStorage.removeItem('adminUser')
  }, [])

  const handleError = useCallback((error, customMessage = null) => {
    console.error('API Error:', error)

    // Network error
    if (!error.response) {
      toast.error(customMessage || 'Network error. Please check your connection.')
      return
    }

    const status = error.response.status
    const errorMessage = error.response.data?.error || error.response.data?.message

    switch (status) {
      case 400:
        // Bad Request - validation errors
        toast.error(customMessage || errorMessage || 'Invalid request')
        break

      case 401:
        // Unauthorized - handled by interceptor, but show message
        toast.error('Session expired. Please login again.')
        clearAuth()
        navigate('/login', { replace: true })
        break

      case 403:
        // Forbidden
        toast.error('Access denied. You do not have permission.')
        break

      case 404:
        // Not found
        toast.error(customMessage || 'Resource not found')
        break

      case 409:
        // Conflict
        toast.error(customMessage || errorMessage || 'Conflict detected')
        break

      case 422:
        // Unprocessable entity - validation
        toast.error(customMessage || errorMessage || 'Validation failed')
        break

      case 429:
        // Too many requests
        toast.error('Too many requests. Please slow down.')
        break

      case 500:
      case 502:
      case 503:
      case 504:
        // Server errors
        toast.error(customMessage || 'Server error. Please try again later.')
        break

      default:
        toast.error(customMessage || errorMessage || 'An unexpected error occurred')
    }
  }, [navigate, clearAuth])

  return { handleError }
}

export default useErrorHandler
