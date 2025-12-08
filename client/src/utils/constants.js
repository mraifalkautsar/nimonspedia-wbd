// API Configuration
export const API_BASE_URL = import.meta.env.VITE_API_URL || 'http://localhost:3001/api'

// Feature flags
export const FEATURE_FLAGS = {
  CHECKOUT: 'checkout_enabled',
  CHAT: 'chat_enabled',
  AUCTION: 'auction_enabled'
}

// User roles
export const USER_ROLES = {
  ADMIN: 'ADMIN',
  BUYER: 'BUYER',
  SELLER: 'SELLER'
}

// Pagination
export const DEFAULT_PAGE_SIZE = 10

// Debounce delays
export const SEARCH_DEBOUNCE_DELAY = 300

// Validation
export const MIN_REASON_LENGTH = 10
export const MIN_GLOBAL_REASON_LENGTH = 20

// Toast durations
export const TOAST_DURATION = {
  SUCCESS: 3000,
  ERROR: 5000
}
