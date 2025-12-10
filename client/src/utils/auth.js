import adminApiClient from './adminApiClient'

/**
 * Verify current admin access token by calling backend /admin/auth/me.
 * Returns user object on success, or throws an error.
 */
export async function verifyAdmin() {
  const resp = await adminApiClient.get('/admin/auth/me')
  const user = resp?.data?.data?.user
  if (!user) throw new Error('Not authenticated')
  return user
}

export default { verifyAdmin }
