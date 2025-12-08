export async function fetchChatRooms() {
  const res = await fetch('/api/chat/rooms', {
    credentials: 'include',
  });
  const data = await res.json();
  if (!data.success) throw new Error(data.error || 'Failed to load chat rooms');
  return data.data;
}

export async function fetchMessages({ storeId, buyerId, limit = 50, before }) {
  const params = new URLSearchParams({
    store_id: storeId,
    buyer_id: buyerId,
    limit: String(limit),
  });
  if (before) params.append('before', before);

  const res = await fetch(`/api/chat/messages?${params.toString()}`, {
    credentials: 'include',
  });
  const data = await res.json();
  if (!data.success) throw new Error(data.error || 'Failed to load messages');
  return data.data;
}

export async function markMessagesAsRead({ storeId, buyerId }) {
  const res = await fetch('/api/chat/messages/read', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    credentials: 'include',
    body: JSON.stringify({ store_id: storeId, buyer_id: buyerId }),
  });
  const data = await res.json();
  if (!data.success) throw new Error(data.error || 'Failed to mark as read');
  return data;
}