import { useQuery } from '@tanstack/react-query'
import { useState } from 'react'
import adminApiClient from '../utils/adminadminApiClient'
import { useErrorHandler } from './useErrorHandler'

/**
 * useUsers - React Query hook for fetching paginated user list
 * 
 * @param {Object} params - Query parameters
 * @param {string} params.search - Search term for filtering users
 * @param {number} params.limit - Number of users per page (default: 10)
 * @returns {Object} Query state and pagination controls
 */
export function useUsers({ search = '', limit = 10 } = {}) {
  const [cursor, setCursor] = useState(null)
  const [previousCursors, setPreviousCursors] = useState([])
  const handleError = useErrorHandler()

  const queryKey = ['users', { search, limit, cursor }]

  const { data, isLoading, error, refetch } = useQuery({
    queryKey,
    queryFn: async () => {
      try {
        const params = new URLSearchParams()
        if (cursor) params.append('cursor', cursor)
        if (search) params.append('search', search)
        params.append('limit', limit.toString())

        const response = await adminApiClient.get(`/admin/users?${params.toString()}`)
        return response.data
      } catch (err) {
        handleError(err)
        throw err
      }
    },
    enabled: true,
    keepPreviousData: true,
  })

  // Extract users and pagination info from response
    const users = data?.data?.users || []
    const nextCursor = data?.data?.pagination?.nextCursor || null
    const hasNext = !!data?.data?.pagination?.hasMore  
    const hasPrevious = previousCursors.length > 0

  // Navigation functions
  const goToNext = () => {
    if (nextCursor) {
      setPreviousCursors((prev) => [...prev, cursor])
      setCursor(nextCursor)
    }
  }

  const goToPrevious = () => {
    if (hasPrevious) {
      const newPreviousCursors = [...previousCursors]
      const previousCursor = newPreviousCursors.pop()
      setPreviousCursors(newPreviousCursors)
      setCursor(previousCursor)
    }
  }

  // Reset pagination when search changes
  const resetPagination = () => {
    setCursor(null)
    setPreviousCursors([])
  }

  console.log('Users:', users);

  return {
    users,
    isLoading,
    error,
    hasNext,
    hasPrevious,
    goToNext,
    goToPrevious,
    resetPagination,
    refetch,
  }
}
