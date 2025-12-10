import { useEffect, useState, useCallback, useRef } from 'react';
import { io } from 'socket.io-client';

export function useChatSocket(activeRoom, currentUser) {
  const [socket, setSocket] = useState(null);
  const [connected, setConnected] = useState(false);
  const [messages, setMessages] = useState([]);
  const [typingUser, setTypingUser] = useState(null);

  const typingTimerRef = useRef(null);

  const myId = currentUser?.user_id ?? null;

  // 1. INIT SOCKET
  useEffect(() => {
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

    // state awal room
    s.on('chat_state', (payload) => {
      const { messages: serverMessages } = payload || {};
      if (!Array.isArray(serverMessages)) return;

      setMessages(
        serverMessages
          .map((m) => mapServerMessageToUi(m, myId))
          .filter(Boolean)
      );
    });

    // message realtime
    s.on('message_new', (serverMessage) => {
      const mapped = mapServerMessageToUi(serverMessage, myId);
      if (!mapped) return;

      setMessages((prev) => [...prev, mapped]);
    });

    // typing indicator
    s.on('typing', (payload) => {
      const { user_id, is_typing } = payload || {};
      if (!is_typing || user_id === myId) {
        setTypingUser(null);
        return;
      }

      setTypingUser('Sedang mengetik...');

      if (typingTimerRef.current) {
        clearTimeout(typingTimerRef.current);
      }

      typingTimerRef.current = setTimeout(() => {
        setTypingUser(null);
      }, 3000);
    });

    return () => {
      s.off('connect');
      s.off('disconnect');
      s.off('connect_error');
      s.off('chat_state');
      s.off('message_new');
      s.off('typing');
      s.disconnect();
    };
  }, [myId]);

  // 2. JOIN ROOM SAAT activeRoom BERUBAH
  useEffect(() => {
    if (!socket || !connected || !activeRoom) return;

    const { store_id, buyer_id } = activeRoom;
    if (!store_id || !buyer_id) return;

    console.log('Join room', { store_id, buyer_id });
    socket.emit('join_room', { store_id, buyer_id });
  }, [socket, connected, activeRoom]);

  // 3. SEND MESSAGE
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
    typingUser,
  };
}

// 4. MAPPING MESSAGE
function mapServerMessageToUi(m, myId) {
  if (!m) return null;

  const created = m.created_at ? new Date(m.created_at) : new Date();

  const side =
    myId != null && m.sender_id === myId ? 'receiver' : 'sender';

  const dateKey = [
    created.getFullYear(),
    String(created.getMonth() + 1).padStart(2, '0'),
    String(created.getDate()).padStart(2, '0'),
  ].join('-');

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