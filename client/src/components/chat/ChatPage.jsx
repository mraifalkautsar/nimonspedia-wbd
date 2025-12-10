// client/src/components/chat/ChatPage.jsx
import { useEffect, useMemo, useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import { ChatDetailLayout } from './ChatDetailLayout';
import { useAuthUser } from '../../hooks/useAuthUser';
import {
  fetchChatRooms,
  // fetchMessages,          // ❌ TIDAK DIPAKAI LAGI
  // sendChatMessage,       // ❌ TIDAK DIPAKAI LAGI
  markMessagesAsRead,
  ensureRoom,
  fetchStoresForChat,
} from '../../api/chat';
import { useChatSocket } from '../../hooks/useChatSocket';

function formatRoomDateLabel(lastMessageAt) {
  if (!lastMessageAt) return '';

  const d = new Date(lastMessageAt);
  const now = new Date();
  const diffMs = now - d;
  const diffMinutes = Math.floor(diffMs / (60 * 1000));

  // < 1 jam → "x menit yang lalu"
  if (diffMinutes < 60) {
    if (diffMinutes <= 1) return 'Baru saja';
    return `${diffMinutes} menit yang lalu`;
  }

  const sameDay = d.toDateString() === now.toDateString();

  // Hari ini → HH.MM
  if (sameDay) {
    return d.toLocaleTimeString('id-ID', {
      hour: '2-digit',
      minute: '2-digit',
    });
  }

  // Hari lain → "10 Des" / "15 Des"
  return d.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'short',
  });
}

export function ChatPage() {
  const { user, loading: authLoading } = useAuthUser();
  const [searchParams] = useSearchParams();

  const storeIdFromUrl = searchParams.get('store_id');
  const roleParam = searchParams.get('role');

  const roleUpper = (roleParam || user?.role || '').toUpperCase();
  const isBuyer = roleUpper === 'BUYER';

  const [rooms, setRooms] = useState([]);
  const [roomsLoading, setRoomsLoading] = useState(true);
  const [roomsError, setRoomsError] = useState(null);

  const [activeRoomId, setActiveRoomId] = useState(null);

  // utk dropdown "+ Chat Room"
  const [storeOptions, setStoreOptions] = useState([]);
  const [storesLoading, setStoresLoading] = useState(false);

  const activeRoom = useMemo(
    () => rooms.find((r) => r.id === activeRoomId) || null,
    [rooms, activeRoomId]
  );

  // =========================
  // 1. Load daftar toko untuk buyer
  // =========================
  useEffect(() => {
    if (!user || !isBuyer) return;

    setStoresLoading(true);
    fetchStoresForChat({ user })
      .then((data) => {
        setStoreOptions(data || []);
      })
      .catch((err) => {
        console.error('Failed to load store options', err);
      })
      .finally(() => setStoresLoading(false));
  }, [user, isBuyer]);

  // =========================
  // 2. Load daftar rooms
  // =========================
  useEffect(() => {
    if (!user) return;

    setRoomsLoading(true);
    setRoomsError(null);

    fetchChatRooms({ role: roleUpper, user })
      .then(async (data) => {
        let roomsData = data || [];

        // datang dari store detail & sebagai BUYER:
        // pastikan room ada (ensureRoom), lalu reload rooms
        if (storeIdFromUrl && isBuyer) {
          const storeIdNum = Number(storeIdFromUrl);
          const buyerId = user.user_id ?? user.id;

          if (!Number.isNaN(storeIdNum) && buyerId) {
            const existing = roomsData.find(
              (r) => Number(r.store_id) === storeIdNum
            );

            if (!existing) {
              try {
                await ensureRoom({
                  storeId: storeIdNum,
                  buyerId,
                  user,
                });
                roomsData = await fetchChatRooms({ role: roleUpper, user });
              } catch (err) {
                console.error('ensureRoom failed:', err);
              }
            }
          }
        }

        // 🔹 Tambah dateLabel untuk setiap room
        roomsData = roomsData.map((room) => ({
          ...room,
          dateLabel: formatRoomDateLabel(room.lastMessageAt),
        }));

        setRooms(roomsData);

        if (roomsData.length > 0) {
          if (storeIdFromUrl) {
            const storeIdNum = Number(storeIdFromUrl);
            const target = roomsData.find(
              (r) => Number(r.store_id) === storeIdNum
            );
            if (target) {
              setActiveRoomId(target.id);
              return;
            }
          }
          setActiveRoomId((prev) => prev ?? roomsData[0].id);
        } else {
          setActiveRoomId(null);
        }
      })
      .catch((err) => {
        console.error('Failed to load rooms', err);
        setRoomsError(err.message || 'Failed to load chat rooms');
      })
      .finally(() => setRoomsLoading(false));
  }, [user, roleUpper, storeIdFromUrl, isBuyer]);

  // =========================
  // 3. Socket: messages & send
  // =========================
  const {
    connected,
    sendMessage: sendSocketMessage,
    messages, // ✅ pesan dari socket (chat_state + message_new)
    // setMessages,    // kalau mau dipakai nanti masih tersedia
  } = useChatSocket(
    activeRoom
      ? {
          store_id: activeRoom.store_id,
          buyer_id: activeRoom.buyer_id,
        }
      : null,
    user
  );

  // =========================
  // 4. Mark messages as read (tetap lewat HTTP)
  // =========================
  useEffect(() => {
    if (!user || !activeRoom) return;

    const { store_id, buyer_id } = activeRoom;
    if (!store_id || !buyer_id) return;

    markMessagesAsRead({
      storeId: store_id,
      buyerId: buyer_id,
      user,
    }).catch((err) => {
      console.warn('Failed to mark as read:', err);
    });
  }, [user, activeRoom]);

  const handleSelectRoom = (room) => {
    setActiveRoomId(room.id);
  };

  // FULL SOCKET: cukup emit ke server, server yang insert + broadcast.
  const handleSendMessage = async (text) => {
    if (!text.trim() || !activeRoom || !user) return;
    if (!connected) {
      alert('Koneksi chat sedang terputus, coba beberapa saat lagi.');
      return;
    }

    const trimmed = text.trim();
    sendSocketMessage(trimmed);
  };

  // =========================
  // 5. Loading / no user
  // =========================
  if (authLoading && !user) {
    return (
      <div className="chat-page">
        <div style={{ margin: 'auto', color: '#6b7280', fontSize: 14 }}>
          Memuat data pengguna...
        </div>
      </div>
    );
  }

  if (!user) {
    return (
      <div className="chat-page">
        <div style={{ margin: 'auto', color: '#6b7280', fontSize: 14 }}>
          Anda belum login. Silakan login terlebih dahulu.
        </div>
      </div>
    );
  }

  // =========================
  // 6. Render utama
  // =========================
  return (
    <div className="chat-page">
      {roomsError && (
        <div
          style={{
            position: 'absolute',
            top: 8,
            left: 8,
            right: 8,
            zIndex: 10,
            padding: '8px 12px',
            background: '#fee2e2',
            color: '#b91c1c',
            fontSize: 12,
            borderRadius: 4,
          }}
        >
          {roomsError}
        </div>
      )}

      <ChatDetailLayout
        rooms={rooms}
        messages={messages} // ✅ sekarang langsung dari socket
        activeRoomId={activeRoomId}
        onSelectRoom={handleSelectRoom}
        onSendMessage={handleSendMessage}
        canCreateRoom={isBuyer}
        storeOptions={storeOptions}
        storesLoading={storesLoading}
        onCreateRoom={(storeId) => {
          if (!user || !isBuyer) return;
          const buyerId = user.user_id ?? user.id;
          ensureRoom({ storeId, buyerId, user })
            .then(() => fetchChatRooms({ role: roleUpper, user }))
            .then((data) => {
              let roomsData = data || [];
              // 🔹 tambahkan dateLabel juga di sini
              roomsData = roomsData.map((room) => ({
                ...room,
                dateLabel: formatRoomDateLabel(room.lastMessageAt),
              }));
              setRooms(roomsData);
              const target = roomsData.find(
                (r) => Number(r.store_id) === Number(storeId)
              );
              if (target) setActiveRoomId(target.id);
            })
            .catch((err) => {
              console.error('Failed to create room', err);
              alert(err.message || 'Gagal membuat room');
            });
        }}
      />
    </div>
  );
}
