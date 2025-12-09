import { useState, useEffect } from 'react'
import useDebounce from '../../hooks/useDebounce'

/**
 * SearchBar component for filtering users
 * Debounces search input to avoid excessive API calls
 */
export default function SearchBar({ onSearch, placeholder = 'Search by name or email...' }) {
  const [searchTerm, setSearchTerm] = useState('')
  const debouncedSearch = useDebounce(searchTerm, 300)

  // Call onSearch when debounced value changes
  useEffect(() => {
    onSearch(debouncedSearch)
  }, [debouncedSearch, onSearch])

  const handleClear = () => {
    setSearchTerm('')
  }

  return (
    <div className="search-bar">
      <div className="search-input-wrap">
        <div className="search-icon" aria-hidden>
          <svg
            className="icon"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              strokeLinecap="round"
              strokeLinejoin="round"
              strokeWidth={2}
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
            />
          </svg>
        </div>

        <input
          type="text"
          value={searchTerm}
          onChange={(e) => setSearchTerm(e.target.value)}
          placeholder={placeholder}
          className="search-input"
        />

        {searchTerm && (
          <button
            onClick={handleClear}
            className="search-clear"
            aria-label="Clear search"
          >
            <svg className="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        )}
      </div>

      {searchTerm && searchTerm !== debouncedSearch && (
        <div className="search-hint">Searching...</div>
      )}
    </div>
  )
}
