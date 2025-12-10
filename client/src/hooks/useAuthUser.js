// client/src/hooks/useAuthUser.js (contoh)
import { useEffect, useState } from 'react';

export function useAuthUser() {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchUser = async () => {
      try {
        const res = await fetch('/api/me', {
          credentials: 'include',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',   // <-- kunci
          },
        });

        if (res.status === 401) {
          setUser(null);
        } else if (res.ok) {
          const data = await res.json();
          setUser(data);
        } else {
          console.error('Failed to load /api/me', res.status);
          setUser(null);
        }
      } catch (e) {
        console.error('Error fetching /api/me', e);
        setUser(null);
      } finally {
        setLoading(false);
      }
    };

    fetchUser();
  }, []);

  return { user, loading };
}
