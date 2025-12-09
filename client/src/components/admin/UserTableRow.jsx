import { memo } from 'react'

/**
 * UserTableRow component - Individual row in user table
 * Memoized to prevent unnecessary re-renders during pagination
 */
const UserTableRow = memo(function UserTableRow({ user, onManageFlags }) {
  // Format balance as Indonesian Rupiah
  const formatBalance = (balance) => {
    return new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      minimumFractionDigits: 0,
    }).format(balance)
  }

  // Format date
  const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('id-ID', {
      year: 'numeric',
      month: 'short',
      day: 'numeric',
    })
  }

  // Get role badge styles
  const getRoleBadgeClass = (role) => {
    const baseClasses = 'inline-flex items-center rounded-full px-2 py-1 text-xs font-medium'
    
    switch (role) {
      case 'ADMIN':
        return `${baseClasses} bg-purple-100 text-purple-800`
      case 'SELLER':
        return `${baseClasses} bg-blue-100 text-blue-800`
      case 'BUYER':
        return `${baseClasses} bg-green-100 text-green-800`
      default:
        return `${baseClasses} bg-gray-100 text-gray-800`
    }
  }

  return (
    <tr className="table-row">
      <td className="table-cell table-cell--id">{user.user_id}</td>
      <td className="table-cell table-cell--name">{user.name}</td>
      <td className="table-cell table-cell--email">{user.email}</td>
      <td className="table-cell">
        <span className={getRoleBadgeClass(user.role)}>{user.role}</span>
      </td>
      <td className="table-cell">{formatBalance(user.balance)}</td>
      <td className="table-cell">{formatDate(user.created_at)}</td>
      <td className="table-cell table-cell--actions">
        <button onClick={() => onManageFlags(user)} className="btn-link">
          Kelola Flags
        </button>
      </td>
    </tr>
  )
})

export default UserTableRow
