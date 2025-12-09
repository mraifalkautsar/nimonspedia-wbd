import { create } from 'zustand'
import { persist } from 'zustand/middleware'

// Admin auth store with persistent storage
export const useAuthStore = create(
  persist(
    (set, get) => ({
      accessToken: null,
      user: null,

      // Set authentication data
      setAuth: (accessToken, user) => {
        // Explicitly clear any legacy refreshToken that may remain in persisted storage
        set({ accessToken, user})
      },

      // Clear auth state
      clearAuth: () => {
        set({ accessToken: null, user: null })
      },

      // Logout (client-side) - clear local auth state
      logout: () => {
        set({ accessToken: null, user: null })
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
