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
  async (error) => {
    const originalRequest = error.config

    // If error is 401 and we haven't retried yet
    if (error.response?.status === 401 && !originalRequest._retry) {
      originalRequest._retry = true

      try {
        // Get refresh token from localStorage
        const authData = localStorage.getItem('admin-auth')
        if (!authData) {
          throw new Error('No auth data found')
        }

        const { state } = JSON.parse(authData)
        if (!state?.refreshToken) {
          throw new Error('No refresh token found')
        }

        // Call refresh endpoint
        const { data } = await axios.post(`${API_BASE_URL}/admin/auth/refresh`, {
          refreshToken: state.refreshToken
        })

        // Update token in localStorage
        const newAuthData = {
          state: {
            accessToken: data.data.accessToken,
            refreshToken: state.refreshToken,
            user: state.user
          },
          version: 0
        }
        localStorage.setItem('admin-auth', JSON.stringify(newAuthData))

        // Retry original request with new token
        originalRequest.headers.Authorization = `Bearer ${data.data.accessToken}`
        return apiClient(originalRequest)
      } catch (refreshError) {
        // Refresh failed - clear auth and redirect to login
        localStorage.removeItem('admin-auth')
        window.location.href = 'app/login'
        return Promise.reject(refreshError)
      }
    }

    return Promise.reject(error)
  }
)

export default adminApiClient
