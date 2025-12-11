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
    window.socket = s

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

    // pesan baru
    s.on('message_new', (serverMessage) => {
        const mapped = mapServerMessageToUi(serverMessage, myId);
        if (!mapped) return;

        setMessages((prev) => [...prev, mapped]);
    });

    // status: delivered
    s.on('message_delivered', ({ message_id }) => {
        setMessages((prev) =>
            prev.map((m) =>
              m.id === message_id ? { ...m, status: 'delivered' } : m
            )
        );
    });

    // status: read
    s.on('message_read', (payload) => {
        console.log('MESSAGE_READ payload:', payload);
        setMessages((prev) =>
            prev.map((m) =>
              // side === 'receiver' = pesan yang saya kirim
              m.side === 'receiver' ? { ...m, status: 'read' } : m
            )
        );
    });

    // typing indicator
    s.on('typing', (payload) => {
        const { user_id, is_typing, store_id, buyer_id } = payload || {};

        // jangan tampilkan typing dari diri sendiri
        if (!is_typing || (myId != null && user_id === myId)) {
            setTypingUser(null);
            return;
        }

        setTypingUser('Sedang mengetik...');

        if (typingTimerRef.current) {
            clearTimeout(typingTimerRef.current);
        }
        typingTimerRef.current = setTimeout(() => {
            setTypingUser(null);
        }, 5000);
    });

    s.on('older_messages', (payload) => {
        const list = Array.isArray(payload)
            ? payload
            : Array.isArray(payload?.messages)
                ? payload.messages
                : null;

        if (!list || list.length === 0) return;

        const mapped = list
            .map((m) => mapServerMessageToUi(m, myId))
            .filter(Boolean);

        setMessages((prev) => [...mapped, ...prev]); // prepend di depan
    });

    return () => {
        s.off('connect');
        s.off('disconnect');
        s.off('connect_error');
        s.off('chat_state');
        s.off('message_new');
        s.off('message_delivered');
        s.off('message_read');
        s.off('typing');
        s.off('older_messages');
        s.disconnect();

        if (window.socket === s) {
            delete window.socket;
        }
    };
    }, [myId]);

    // 2. JOIN ROOM SAAT GANTI
    useEffect(() => {
    if (!socket || !connected || !activeRoom) return;

    const { store_id, buyer_id } = activeRoom;
    if (!store_id || !buyer_id) return;

    console.log('Join room', { store_id, buyer_id });
    socket.emit('join_room', { store_id, buyer_id });
    
    // Clear typing indicator when switching rooms
    setTypingUser(null);
    if (typingTimerRef.current) {
        clearTimeout(typingTimerRef.current);
        typingTimerRef.current = null;
    }
    }, [socket, connected, activeRoom]);

    // 3. KIRIM PESAN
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

// 4. MAPPING PESAN SERVER
function mapServerMessageToUi(m, myId) {
    if (!m) return null;

    const created = m.created_at ? new Date(m.created_at) : new Date();

    // mapping: receiver = pesan saya (kanan)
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
        status: m.status || 'sent',
        createdAt: m.created_at || created.toISOString(),
        messageType: m.message_type || 'text',
        imageUrl: m.message_type === 'image' ? m.content : null,
    };
}