import axios from 'axios'
import { API_BASE_URL } from './constants'

// Import auth store dynamically to avoid circular dependencies
let authStoreInstance = null
const getAuthStore = () => {
  if (!authStoreInstance) {
    authStoreInstance = import('../stores/authStore').then(module => module.default)
  }
  return authStoreInstance
}

// Create axios instance
const apiClient = axios.create({
  baseURL: API_BASE_URL,
  timeout: 10000,
  headers: {
    'Content-Type': 'application/json'
  }
})

// Request interceptor - Add auth token
apiClient.interceptors.request.use(
  (config) => {
    // Get token from localStorage (Zustand persist stores in this format)
    const authData = localStorage.getItem('admin-auth')
    if (authData) {
      try {
        const { state } = JSON.parse(authData)
        if (state?.accessToken) {
          config.headers.Authorization = `Bearer ${state.accessToken}`
        }
      } catch (error) {
        console.error('Error parsing auth data:', error)
      }
    }
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// Response interceptor - Handle token refresh
apiClient.interceptors.response.use(
  (response) => response,
  (error) => {
    // If unauthorized, clear local auth and redirect to login page
    if (error.response?.status === 401) {
      try { localStorage.removeItem('admin-auth') } catch (e) {}
      // Redirect to admin login (app is served under /app)
      if (typeof window !== 'undefined') window.location.href = '/app/login'
    }
    return Promise.reject(error)
  }
)

export default apiClient
