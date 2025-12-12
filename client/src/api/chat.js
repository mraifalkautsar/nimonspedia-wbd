const API_BASE = '/node/api/chat';
import axios from 'axios';

export async function uploadChatImage({ file, storeId, buyerId, user }) {
	const formData = new FormData();
	formData.append('image', file);
	formData.append('store_id', storeId);
	formData.append('buyer_id', buyerId);

	const response = await axios.post(`${API_BASE}/upload-image`, formData, {
		headers: {
			'Content-Type': 'multipart/form-data',
		},
		withCredentials: true,
	});

	return response.data;
}

// Build header dengan info user untuk Node chat API.
function buildAuthHeaders(user, extra = {}) {
    const headers = {
        Accept: 'application/json',
        ...extra,
    };

    if (user?.user_id) {
        headers['x-user-id'] = String(user.user_id);
    }
    if (user?.role) {
        headers['x-user-role'] = String(user.role).toUpperCase();
    }

    return headers;
}

async function handleJsonResponse(res, defaultErrorMessage) {
    let data;
    try {
        data = await res.json();
    } catch (e) {
        throw new Error(defaultErrorMessage || 'Invalid JSON response');
    }

    if (!res.ok || !data?.success) {
        throw new Error(data?.error || defaultErrorMessage || 'Request failed');
    }

    return data.data;
}

// Ambil daftar room chat untuk user yang sedang login.
export async function fetchChatRooms({ role, user }) {
    const params = new URLSearchParams();
    if (role) params.set('role', role);

    const url =
        params.toString().length > 0
            ? `${API_BASE}/rooms?${params.toString()}`
            : `${API_BASE}/rooms`;

    const res = await fetch(url, {
        method: 'GET',
        credentials: 'include',
        headers: buildAuthHeaders(user),
    });

    return handleJsonResponse(res, 'Failed to load chat rooms');
}

// Ambil riwayat pesan dalam satu room.
export async function fetchMessages({ storeId, buyerId, limit = 50, before, user }) {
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
        headers: buildAuthHeaders(user),
    });

    return handleJsonResponse(res, 'Failed to load messages');
}

// Kirim pesan via HTTP (selain lewat Socket.IO).
export async function sendChatMessage({
    storeId,
    buyerId,
    messageType = 'text',
    content,
    productId = null,
    user,
}) {
    const res = await fetch(`${API_BASE}/messages`, {
        method: 'POST',
        credentials: 'include',
        headers: buildAuthHeaders(user, {
            'Content-Type': 'application/json',
        }),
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

// Tandai pesan sebagai sudah dibaca.
export async function markMessagesAsRead({ storeId, buyerId, user }) {
    const res = await fetch(`${API_BASE}/messages/read`, {
        method: 'POST',
        credentials: 'include',
        headers: buildAuthHeaders(user, {
            'Content-Type': 'application/json',
        }),
        body: JSON.stringify({
            store_id: storeId,
            buyer_id: buyerId,
        }),
    });

    const json = await res.json();
    if (!res.ok || !json?.success) {
        throw new Error(json?.error || 'Failed to mark as read');
    }
    return json;
}

export async function ensureRoom({ storeId, buyerId, user }) {
    const res = await fetch(`${API_BASE}/rooms/ensure`, {
        method: 'POST',
        credentials: 'include',
        headers: buildAuthHeaders(user, {
            'Content-Type': 'application/json',
        }),
        body: JSON.stringify({
            store_id: storeId,
            buyer_id: buyerId ?? user?.user_id,
        }),
    });

    return handleJsonResponse(res, 'Failed to ensure room');
}

export async function fetchStoresForChat({ user }) {
    const res = await fetch(`${API_BASE}/stores`, {
        method: 'GET',
        credentials: 'include',
        headers: buildAuthHeaders(user),
    });

    return handleJsonResponse(res, 'Failed to load stores');
}

export async function fetchInvoicesForRoom({ storeId, buyerId, user }) {
    const params = new URLSearchParams({
        store_id: String(storeId),
        buyer_id: String(buyerId),
    });

    const res = await fetch(`${API_BASE}/invoices?${params.toString()}`, {
        method: 'GET',
        credentials: 'include',
        headers: buildAuthHeaders(user),
    });

    return handleJsonResponse(res, 'Failed to load invoices');
}

export async function fetchOrderDetail({ orderId, user }) {
    const res = await fetch(`${API_BASE}/orders/${orderId}`, {
        method: 'GET',
        credentials: 'include',
        headers: buildAuthHeaders(user),
    });

    return handleJsonResponse(res, 'Failed to load order details');
}