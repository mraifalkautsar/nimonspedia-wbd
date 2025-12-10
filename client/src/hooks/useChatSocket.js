import { useEffect, useState, useCallback } from 'react';
import { io } from 'socket.io-client';

export function useChatSocket(activeRoom, currentUser) {
  const [socket, setSocket] = useState(null);
  const [connected, setConnected] = useState(false);
  const [messages, setMessages] = useState([]);

  // ID user yang lagi login (handle beberapa kemungkinan field)
  const myId =
    currentUser?.id ?? currentUser?.user_id ?? currentUser?.userId ?? null;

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

      setMessages(
        serverMessages
          .map((m) => mapServerMessageToUi(m, myId))
          .filter(Boolean)
      );
    });

    // pesan baru
    s.on('message_new', (serverMessage) => {
      const mapped = mapServerMessageToUi(serverMessage, myId);
      if (!mapped) return;

      setMessages((prev) => [...prev, mapped]);
    });

    return () => {
      s.off('chat_state');
      s.off('message_new');
      s.disconnect();
    };
    // kalau user ganti (myId berubah), mapping side juga ikut bener
  }, [myId]);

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
    setMessages,
  };
}

// helper: mapping dari DB → bentuk yang dimengerti ChatDetailLayout
function mapServerMessageToUi(m, myId) {
  if (!m) return null;

  const created = m.created_at ? new Date(m.created_at) : new Date();

  const side =
    myId != null && m.sender_id === myId ? 'receiver' : 'sender';

  const dateKey = created.toISOString().slice(0, 10); // "2025-12-10"
  const dateLabel = created.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
  });

  return {
    id: m.message_id ?? String(created.getTime()),
    side,
    text: m.content ?? '',
    time: created.toLocaleTimeString('id-ID', {
      hour: '2-digit',
      minute: '2-digit',
    }),
    dateKey,
    dateLabel,
  };
}