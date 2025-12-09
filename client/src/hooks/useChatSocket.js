import { useEffect, useState, useCallback } from 'react';
import { io } from 'socket.io-client';

export function useChatSocket(activeRoom) {
  const [socket, setSocket] = useState(null);
  const [connected, setConnected] = useState(false);
  const [messages, setMessages] = useState([]);

  useEffect(() => {
    // connect ke origin sekarang, path /socket.io/ (nginx sudah proxy ke node)
    const s = io('/', {
      path: '/socket.io/',
      withCredentials: true,
      transports: ['websocket', 'polling'],
    });

    setSocket(s);

    s.on('connect', () => {
      console.log('Chat socket connected', s.id);
      setConnected(true);
    });

    s.on('disconnect', (reason) => {
      console.log('Chat socket disconnected:', reason);
      setConnected(false);
    });

    s.on('connect_error', (err) => {
      console.error('Chat socket error:', err);
    });

    // dari chatSocket.js: chat_state { room, messages }
    s.on('chat_state', (payload) => {
      const { messages: serverMessages } = payload || {};
      if (!Array.isArray(serverMessages)) return;

      setMessages(serverMessages.map(mapServerMessageToUi));
    });

    // pesan baru
    s.on('message_new', (serverMessage) => {
      setMessages((prev) => [...prev, mapServerMessageToUi(serverMessage)]);
    });

    return () => {
      s.off('chat_state');
      s.off('message_new');
      s.disconnect();
    };
  }, []);

  // --- join room ketika activeRoom berubah ---
  useEffect(() => {
    if (!socket || !connected || !activeRoom) return;

    const { store_id, buyer_id } = activeRoom;
    if (!store_id || !buyer_id) return;

    console.log('Join room', { store_id, buyer_id });
    socket.emit('join_room', { store_id, buyer_id });
  }, [socket, connected, activeRoom]);

  // --- kirim pesan ---
  const sendMessage = useCallback(
    (text) => {
      if (!socket || !connected || !activeRoom) return;
      const trimmed = text.trim();
      if (!trimmed) return;

      const { store_id, buyer_id } = activeRoom;

      socket.emit('send_message', {
        store_id,
        buyer_id,
        message_type: 'text',
        content: trimmed,
      });
    },
    [socket, connected, activeRoom]
  );

  return {
    socket,
    connected,
    messages,
    sendMessage,
    setMessages, // expose kalau mau combine dengan dummy local
  };
}

// helper: mapping dari DB → bentuk yang dimengerti ChatDetailLayout
function mapServerMessageToUi(m) {
  if (!m) return null;

  // m: { message_id, sender_id, message_type, content, created_at, ... }
  const created = m.created_at ? new Date(m.created_at) : new Date();

  return {
    id: m.message_id ?? String(created.getTime()),
    // asumsi: sender (toko) di kiri, buyer di kanan. 
    // Nanti bisa diubah kalau kamu tau user_id sekarang.
    side: 'sender',
    text: m.content ?? '',
    time: created.toLocaleTimeString('id-ID', {
      hour: '2-digit',
      minute: '2-digit',
    }),
    // optional date label
    dateLabel: created.toLocaleDateString('id-ID', {
      day: '2-digit',
      month: 'short',
      year: 'numeric',
    }),
  };
}
