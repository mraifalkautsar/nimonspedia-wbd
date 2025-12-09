const API_BASE = '/node/api/chat';

async function handleJsonResponse(res, defaultErrorMessage) {
  let json;
  try {
    json = await res.json();
  } catch (e) {
    throw new Error(defaultErrorMessage || 'Invalid JSON response');
  }

  if (!res.ok || !json?.success) {
    throw new Error(json?.error || defaultErrorMessage || 'Request failed');
  }

  // balikkan hanya bagian `data` biar enak dipakai di frontend
  return json.data;
}
 
//Ambil daftar room chat untuk user yang sedang login.
export async function fetchChatRooms(opts = {}) {
  const params = new URLSearchParams();

  if (opts.role) {
    // kirim ke backend dalam bentuk uppercase biar konsisten dengan DB (BUYER / SELLER)
    params.set('role', String(opts.role).toUpperCase());
  }

  const url =
    params.toString().length > 0
      ? `${API_BASE}/rooms?${params.toString()}`
      : `${API_BASE}/rooms`;

  const res = await fetch(url, {
    method: 'GET',
    credentials: 'include', // bawa cookie/sesi
    headers: {
      Accept: 'application/json',
    },
  });

  return handleJsonResponse(res, 'Failed to load chat rooms');
}

//Ambil riwayat pesan dalam satu room.
export async function fetchMessages({ storeId, buyerId, limit = 50, before }) {
  const params = new URLSearchParams({
    store_id: String(storeId),
    buyer_id: String(buyerId),
    limit: String(limit),
  });

  if (before) {
    params.append('before', before);
  }

  const res = await fetch(`${API_BASE}/messages?${params.toString()}`, {
    method: 'GET',
    credentials: 'include',
    headers: {
      Accept: 'application/json',
    },
  });

  return handleJsonResponse(res, 'Failed to load messages');
}

//Kirim pesan via HTTP (selain lewat Socket.IO).
export async function sendChatMessage({
  storeId,
  buyerId,
  messageType = 'text',
  content,
  productId = null,
}) {
  const res = await fetch(`${API_BASE}/messages`, {
    method: 'POST',
    credentials: 'include',
    headers: {
      'Content-Type': 'application/json',
      Accept: 'application/json',
    },
    body: JSON.stringify({
      store_id: storeId,
      buyer_id: buyerId,
      message_type: messageType,
      content,
      product_id: productId,
    }),
  });

  return handleJsonResponse(res, 'Failed to send message');
}

export async function markMessagesAsRead({ storeId, buyerId }) {
  const res = await fetch(`${API_BASE}/messages/read`, {
    method: 'POST',
    credentials: 'include',
    headers: {
      'Content-Type': 'application/json',
      Accept: 'application/json',
    },
    body: JSON.stringify({
      store_id: storeId,
      buyer_id: buyerId,
    }),
  });

  return handleJsonResponse(res, 'Failed to mark as read');
}
