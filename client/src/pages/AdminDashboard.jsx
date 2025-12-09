import { useState } from 'react'
import AdminLayout from '../components/layout/AdminLayout'
import SearchBar from '../components/admin/SearchBar'
import UserTable from '../components/admin/UserTable'
import Pagination from '../components/admin/Pagination'
import UserFlagsModal from '../components/admin/UserFlagsModal'
import GlobalFlagsSection from '../components/admin/GlobalFlagsSection'
import { useUsers } from '../hooks/useUsers'
import { useGlobalFlags, useUserFlags } from '../hooks/useFlags'

export default function AdminDashboard() {
  const [search, setSearch] = useState('')
  const [selectedUser, setSelectedUser] = useState(null)
  const [showUserFlagsModal, setShowUserFlagsModal] = useState(false)

  // Fetch users with React Query
  const {
    users,
    isLoading,
    hasNext,
    hasPrevious,
    goToNext,
    goToPrevious,
    resetPagination,
  } = useUsers({ search, limit: 10 })

  // Fetch global flags
  const {
    flags: globalFlags,
    isLoading: isLoadingGlobalFlags,
    createFlag,
    updateFlag: updateGlobalFlag,
    deleteFlag,
    isCreating,
    isUpdating: isUpdatingGlobal,
  } = useGlobalFlags()

  // Fetch user flags (only when modal is open)
  const {
    flags: userFlags,
    updateFlag: updateUserFlag,
    isUpdating: isUpdatingUser,
  } = useUserFlags(selectedUser?.user_id)

  // Handle search - reset pagination when search changes
  const handleSearch = (value) => {
    if (value !== search) {
      setSearch(value)
      resetPagination()
    }
  }

  // Handle clear search
  const handleClearSearch = () => {
    setSearch('')
    resetPagination()
  }

  // Handle manage flags - open modal
  const handleManageFlags = (user) => {
    setSelectedUser(user)
    setShowUserFlagsModal(true)
  }

  // Handle close modal
  const handleCloseModal = () => {
    setShowUserFlagsModal(false)
    setSelectedUser(null)
  }

  // Handle update user flag
  const handleUpdateUserFlag = ({ userId, flagName, isEnabled, disabledReason }) => {
    updateUserFlag({ flagName, isEnabled, disabledReason })
  }

  return (
    <AdminLayout>
      <div className="page-container">
        {/* Header */}
        <div className="page-header">
          <div>
            <h1 className="page-title">User Management</h1>
            <p className="page-subtitle">Manage users and their feature flags</p>
          </div>
        </div>

        {/* Search */}
        <div className="section">
          <SearchBar onSearch={handleSearch} />
        </div>

        {/* User Table */}
        <div className="section">
          <UserTable
            users={users}
            isLoading={isLoading}
            searchTerm={search}
            onClearSearch={handleClearSearch}
            onManageFlags={handleManageFlags}
          />
        </div>

        {/* Pagination */}
        {!isLoading && users.length > 0 && (
          <div className="section">
            <Pagination
              hasNext={hasNext}
              hasPrevious={hasPrevious}
              onNext={goToNext}
              onPrevious={goToPrevious}
              isLoading={isLoading}
            />
          </div>
        )}

        {/* Global Flags Section */}
        <div className="section section--flags">
          <GlobalFlagsSection
            flags={globalFlags}
            isLoading={isLoadingGlobalFlags}
            onCreateFlag={createFlag}
            onUpdateFlag={updateGlobalFlag}
            onDeleteFlag={deleteFlag}
            isCreating={isCreating}
            isUpdating={isUpdatingGlobal}
          />
        </div>

        {/* User Flags Modal */}
        <UserFlagsModal
          user={selectedUser}
          isOpen={showUserFlagsModal}
          onClose={handleCloseModal}
          userFlags={userFlags}
          globalFlags={globalFlags}
          onUpdateFlag={handleUpdateUserFlag}
          isUpdating={isUpdatingUser}
        />
      </div>
    </AdminLayout>
  )
}

