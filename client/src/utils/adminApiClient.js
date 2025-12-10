import axios from 'axios'
import { API_BASE_URL } from './constants'
const adminApiClient = axios.create({
  baseURL: API_BASE_URL,
  timeout: 10000,
  headers: {
    'Content-Type': 'application/json'
  }
})

// Request interceptor - Add auth token
adminApiClient.interceptors.request.use(
  (config) => {
    const accessToken = localStorage.getItem('adminAccessToken')
    if (accessToken) {
      config.headers.Authorization = `Bearer ${accessToken}`
    }
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// Response interceptor - Handle token refresh
adminApiClient.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      try {
        localStorage.removeItem('adminAccessToken')
        localStorage.removeItem('adminUser')
      } catch (e) {}
      if (typeof window !== 'undefined') window.location.href = '/app/login'
    }
    return Promise.reject(error)
  }
)

export default adminApiClient
