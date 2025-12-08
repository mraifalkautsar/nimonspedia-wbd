import React from 'react'
import AdminHeader from './AdminHeader'

export default function AdminLayout({ children }) {
  return (
    <div className="admin-root">
      <AdminHeader />
      <main className="admin-main">{children}</main>
    </div>
  )
}
