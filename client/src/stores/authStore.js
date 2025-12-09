import { create } from 'zustand'
import { persist } from 'zustand/middleware'

// Admin auth store with persistent storage
export const useAuthStore = create(
  persist(
    (set, get) => ({
      accessToken: null,
      refreshToken: null,
      user: null,

      // Set authentication data
      setAuth: (accessToken, refreshToken, user) => {
        set({ accessToken, refreshToken, user })
      },

      // Update just the access token (for refresh)
      setAccessToken: (accessToken) => {
        set({ accessToken })
      },

      // Clear auth state
      clearAuth: () => {
        set({ accessToken: null, refreshToken: null, user: null })
      },

      // Logout with API call
      logout: async () => {
        const { refreshToken } = get()
        
        // Call logout API if refresh token exists
        if (refreshToken) {
          try {
            await fetch(`${import.meta.env.VITE_API_URL || 'http://localhost:8000/node'}/admin/auth/logout`, {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json'
              },
              body: JSON.stringify({ refreshToken })
            })
          } catch (error) {
            console.error('Logout API error:', error)
          }
        }
        
        // Clear state
        set({ accessToken: null, refreshToken: null, user: null })
      },

      // Check if user is authenticated and is admin
      isAuthenticated: () => {
        const { accessToken, user } = get()
        return !!accessToken && user?.role === 'ADMIN'
      }
    }),
    {
      name: 'admin-auth',
      getStorage: () => localStorage
    }
  )
)

export default useAuthStore
