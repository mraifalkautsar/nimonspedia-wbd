import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query'
import adminApiClient from '../utils/adminadminApiClient'
import toast from 'react-hot-toast'

// Default feature flags - shown even if not in DB
const DEFAULT_FLAGS = [
  { flag_name: 'chat_enabled', description: 'Enable chat feature', is_enabled: true },
  { flag_name: 'auction_enabled', description: 'Enable auction feature', is_enabled: true },
  { flag_name: 'checkout_enabled', description: 'Enable store feature', is_enabled: true },
]

/**
 * useGlobalFlags - Hook for managing global feature flags
 */
export function useGlobalFlags() {
  const queryClient = useQueryClient()

  // Fetch all global flags
  const { data: dbFlags, isLoading, error } = useQuery({
    queryKey: ['globalFlags'],
    queryFn: async () => {
      const response = await adminApiClient.get('/admin/flags')
      return response.data.data.flags
    },
  })

  // Merge default flags with DB flags
  // If flag exists in DB, use DB value; otherwise use default (enabled)
  const flags = DEFAULT_FLAGS.map(defaultFlag => {
    const dbFlag = dbFlags?.find(f => f.flag_name === defaultFlag.flag_name)
    return dbFlag || defaultFlag
  })

  // Create new flag - not implemented in backend yet
  const createMutation = useMutation({
    mutationFn: async (flagData) => {
      // Backend doesn't have POST /admin/flags endpoint
      // Using enable endpoint as workaround
      const response = await adminApiClient.post('/admin/flags/enable', {
        flag_name: flagData.flag_name,
      })
      return response.data
    },
    onSuccess: () => {
      queryClient.invalidateQueries(['globalFlags'])
      toast.success('Feature flag created successfully')
    },
    onError: (error) => {
      toast.error(error.response?.data?.error || 'Failed to create flag')
    },
  })

  // Update flag (enable/disable)
  const updateMutation = useMutation({
    mutationFn: async ({ flag_name, is_enabled_by_default, disabled_reason }) => {
      if (is_enabled_by_default) {
        const response = await adminApiClient.post('/admin/flags/enable', { flag_name })
        return response.data
      } else {
        const response = await adminApiClient.post('/admin/flags/disable', { 
          flag_name, 
          reason: disabled_reason || 'Disabled by admin'
        })
        return response.data
      }
    },
    onSuccess: () => {
      queryClient.invalidateQueries(['globalFlags'])
      toast.success('Feature flag updated successfully')
    },
    onError: (error) => {
      toast.error(error.response?.data?.error || 'Failed to update flag')
    },
  })

  // Delete flag - not implemented in backend
  const deleteMutation = useMutation({
    mutationFn: async (flagName) => {
      // Backend doesn't have DELETE endpoint, disable instead
      const response = await adminApiClient.post('/admin/flags/disable', {
        flag_name: flagName,
        reason: 'Deleted by admin',
      })
      return response.data
    },
    onSuccess: () => {
      queryClient.invalidateQueries(['globalFlags'])
      toast.success('Feature flag deleted successfully')
    },
    onError: (error) => {
      toast.error(error.response?.data?.error || 'Failed to delete flag')
    },
  })

  return {
    flags, // <-- use the merged flags array
    isLoading,
    error,
    createFlag: createMutation.mutate,
    updateFlag: updateMutation.mutate,
    deleteFlag: deleteMutation.mutate,
    isCreating: createMutation.isPending,
    isUpdating: updateMutation.isPending || deleteMutation.isPending,
  }
}

/**
 * useUserFlags - Hook for managing individual user's feature flags
 */
export function useUserFlags(userId) {
  const queryClient = useQueryClient()

  // Fetch user's flags
  const { data: dbUserFlags, isLoading, error } = useQuery({
    queryKey: ['userFlags', userId],
    queryFn: async () => {
      const response = await adminApiClient.get(`/admin/flags/users/${userId}`)
      return response.data.data.flags
    },
    enabled: !!userId,
  })

  // Merge default flags with user flags from DB
  // Show user's individual flag state (not affected by global)
  // TRUE if: not in DB OR enabled in DB
  // FALSE if: disabled in DB
  const flags = DEFAULT_FLAGS.map(defaultFlag => {
    const userFlag = dbUserFlags?.find(f => f.flag_name === defaultFlag.flag_name)
    
    if (userFlag && userFlag.has_override) {
      // User has override in DB - use their individual state
      return {
        flag_name: userFlag.flag_name,
        is_enabled: userFlag.user_override_enabled,
        disabled_reason: userFlag.user_override_enabled ? null : userFlag.user_override_reason,
        has_override: true,
      }
    }
    
    // No user override - default to enabled (true)
    return {
      flag_name: defaultFlag.flag_name,
      is_enabled: true,
      disabled_reason: null,
      has_override: false,
    }
  })

  // Update user flag (enable/disable)
  const updateMutation = useMutation({
    mutationFn: async ({ flagName, isEnabled, disabledReason }) => {
      if (isEnabled) {
        const response = await adminApiClient.post(`/admin/flags/users/${userId}/enable`, {
          flag_name: flagName,
        })
        return response.data
      } else {
        // Validate reason length
        if (!disabledReason || disabledReason.trim().length < 20) {
          throw new Error('Reason must be at least 20 characters')
        }
        const response = await adminApiClient.post(`/admin/flags/users/${userId}/disable`, {
          flag_name: flagName,
          reason: disabledReason,
        })
        return response.data
      }
    },
    onSuccess: () => {
      queryClient.invalidateQueries(['userFlags', userId])
      toast.success('User flag updated successfully')
    },
    onError: (error) => {
      toast.error(error.message || error.response?.data?.error || 'Failed to update user flag')
    },
  })

  return {
    flags: flags || [],
    isLoading,
    error,
    updateFlag: updateMutation.mutate,
    isUpdating: updateMutation.isPending,
  }
}
