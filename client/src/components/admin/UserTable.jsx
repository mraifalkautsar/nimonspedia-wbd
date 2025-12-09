import UserTableRow from './UserTableRow'
import LoadingState from './LoadingState'
import EmptyState from './EmptyState'

/**
 * UserTable component - Main table displaying user list
 */
export default function UserTable({ users, isLoading, searchTerm, onClearSearch, onManageFlags }) {
  return (
    <div className="table-wrap">
      <table className="data-table">
        <thead className="table-head">
          <tr>
            <th className="th">ID</th>
            <th className="th">Nama</th>
            <th className="th">Email</th>
            <th className="th">Role</th>
            <th className="th">Balance</th>
            <th className="th">Tanggal Daftar</th>
            <th className="th th--actions">Actions</th>
          </tr>
        </thead>
        <tbody className="table-body">
          {isLoading ? (
            <tr>
              <td colSpan="7" className="td-loading">
                <LoadingState rows={5} />
              </td>
            </tr>
          ) : users.length === 0 ? (
            <tr>
              <td colSpan="7" className="td-loading">
                <EmptyState searchTerm={searchTerm} onClear={onClearSearch} />
              </td>
            </tr>
          ) : (
            users.map((user) => (
              <UserTableRow
                key={user.user_id}
                user={user}
                onManageFlags={onManageFlags}
              />
            ))
          )}
        </tbody>
      </table>
    </div>
  )
}
