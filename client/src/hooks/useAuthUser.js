import { useEffect, useState } from 'react';

export function useAuthUser() {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    let cancelled = false;

    async function fetchUser() {
      try {
        const res = await fetch('/api/auth/me', {
          credentials: 'include', // bawa cookie PHP session
        });

        if (!res.ok) {
          // 401 / error lain → anggap belum login
          if (!cancelled) {
            setUser(null);
            setLoading(false);
          }
          return;
        }

        const data = await res.json();
        if (!cancelled) {
          setUser(data);
          setLoading(false);
        }
      } catch (err) {
        console.error('Failed to fetch /api/auth/me', err);
        if (!cancelled) {
          setUser(null);
          setLoading(false);
        }
      }
    }

    fetchUser();

    return () => {
      cancelled = true;
    };
  }, []);

  return { user, loading };
}
