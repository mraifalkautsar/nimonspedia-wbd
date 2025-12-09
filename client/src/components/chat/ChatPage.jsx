import { useMemo, useState, useEffect } from 'react';
import { ChatDetailLayout } from './ChatDetailLayout';
import { useAuthUser } from '../../hooks/useAuthUser';
import { useChatSocket } from '../../hooks/useChatSocket';

// sementara: dummy rooms, tambahkan store_id & buyer_id
const dummyRooms = [
  {
    id: 1,
    store_id: 1,
    buyer_id: 10,
    name: 'Nama Tokooooooo',
    roleLabel: 'penjual',
    dateLabel: '15 Okt',
    lastMessage: 'Hai, selamat datang di toko Bout...',
    unreadCount: 3,
  },
  {
    id: 2,
    store_id: 2,
    buyer_id: 10,
    name: 'Nama Toko Lain',
    roleLabel: 'penjual',
    dateLabel: '14 Okt',
    lastMessage: 'Halo kak, untuk varian hitam saat ini ready.',
    unreadCount: 0,
  },
];

export function ChatPage() {
  const { user, loading } = useAuthUser();

  const [rooms] = useState(dummyRooms);
  const [activeRoomId, setActiveRoomId] = useState(
    dummyRooms[0]?.id ?? null
  );

  const activeRoom = useMemo(
    () => rooms.find((r) => r.id === activeRoomId) || null,
    [rooms, activeRoomId]
  );

  // sambungkan ke socket, tergantung activeRoom
  const {
    messages,
    sendMessage,
    setMessages,
    connected,
  } = useChatSocket(
    activeRoom
      ? { store_id: activeRoom.store_id, buyer_id: activeRoom.buyer_id }
      : null
  );

  // sementara: isi awal messages dummy sekali di mount jika belum ada dari socket
  useEffect(() => {
    if (messages.length === 0) {
      const now = new Date();
      setMessages([
        {
          id: 'd1',
          side: 'sender',
          text: 'Halo, selamat datang di toko Boutiqueeeeee, jadi hari ini ada promo super spesial just for uuuuu',
          time: now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
          }),
          dateLabel: now.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
          }),
        },
        {
          id: 'd2',
          side: 'receiver',
          text: 'haiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiii',
          time: now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
          }),
        },
      ]);
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  const handleSelectRoom = (room) => {
    setActiveRoomId(room.id);
    // nanti bisa fetch riwayat chat room tsb via REST
  };

  const handleSendMessage = (text) => {
    if (!text.trim() || !activeRoom) return;

    // kirim ke socket (ke Node)
    sendMessage(text);

    // optimistik: langsung push ke UI sebagai pesan "user"
    const now = new Date();
    setMessages((prev) => [
      ...prev,
      {
        id: String(now.getTime()),
        side: 'receiver', // anggap user sebagai "kanan"
        text: text.trim(),
        time: now.toLocaleTimeString('id-ID', {
          hour: '2-digit',
          minute: '2-digit',
        }),
      },
    ]);
  };

  if (loading) {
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

  return (
    <div className="chat-page">
      <ChatDetailLayout
        rooms={rooms}
        messages={messages}
        activeRoomId={activeRoomId}
        onSelectRoom={handleSelectRoom}
        onSendMessage={handleSendMessage}
      />

      {/* debug kecil kalau mau */}
      {/* <pre>{JSON.stringify({ connected, user }, null, 2)}</pre> */}
    </div>
  );
}
