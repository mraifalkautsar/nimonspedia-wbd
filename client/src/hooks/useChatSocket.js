import { useEffect, useState, useCallback, useRef } from 'react';
import { io } from 'socket.io-client';

export function useChatSocket(activeRoom, currentUser) {
    const [socket, setSocket] = useState(null);
    const [connected, setConnected] = useState(false);
    const [messages, setMessages] = useState([]);
    const [typingUser, setTypingUser] = useState(null);
    const [messagesLoading, setMessagesLoading] = useState(false);
    const typingTimerRef = useRef(null);
    const myId = currentUser?.user_id ?? null;

    const activeTyping = typingUser && activeRoom &&
        Number(typingUser.store_id) === Number(activeRoom.store_id) &&
        Number(typingUser.buyer_id) === Number(activeRoom.buyer_id)
        ? typingUser.name
        : null;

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
        setMessagesLoading(false);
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
        const { store_id, buyer_id } = payload || {};
        
        setMessages((prev) =>
            prev.map((m) => {
                if (m.side === 'receiver') {
                    return { ...m, status: 'read' };
                }
                return m;
            })
        );
    });

    // typing indicator
    s.on('typing', (payload) => {
        const { user_id, is_typing, store_id, buyer_id, user_name } = payload || {};
        if (!is_typing || (myId != null && user_id === myId)) {
            setTypingUser(null);
            return;
        }
        setTypingUser({
            name: user_name || 'Pengguna',
            store_id,
            buyer_id,
        });

        if (typingTimerRef.current) {
            clearTimeout(typingTimerRef.current);
        }
        typingTimerRef.current = setTimeout(() => {
            setTypingUser(null);
        }, 3000);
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

    // Real-time read receipt update
    s.on('messages_read_update', (payload) => {
        const { store_id, buyer_id, reader_id } = payload || {};
        
        setMessages((prev) =>
            prev.map((msg) => {
                if (msg.side === 'receiver' && msg.status !== 'read') {
                    return { ...msg, status: 'read' };
                }
                return msg;
            })
        );
    });

    return () => {
        s.off('connect');
        s.off('disconnect');
        s.off('connect_error');
        s.off('chat_state');
        s.off('message_new');
        s.off('message_delivered');
        s.off('message_read');
        s.off('messages_read_update');
        s.off('typing');
        s.off('older_messages');
        s.disconnect();

        if (window.socket === s) {
            delete window.socket;
        }
    };
    }, [myId]);

    // 2. JOIN ROOM SAAT GANTI
    const roomStoreId = activeRoom?.store_id;
    const roomBuyerId = activeRoom?.buyer_id;

    useEffect(() => {
    if (!socket || !connected) return;
    if (!roomStoreId || !roomBuyerId) return;

    console.log('Join room', { store_id: roomStoreId, buyer_id: roomBuyerId });
    setMessagesLoading(true);
    socket.emit('join_room', { store_id: roomStoreId, buyer_id: roomBuyerId });
    
    setTypingUser(null);
    if (typingTimerRef.current) {
        clearTimeout(typingTimerRef.current);
        typingTimerRef.current = null;
    }
    }, [socket, connected, roomStoreId, roomBuyerId]);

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

    const sendProduct = useCallback(
        (product) => {
            if (!socket || !connected || !activeRoom || !product) return;

            const { store_id, buyer_id } = activeRoom;

            socket.emit('send_message', {
                store_id,
                buyer_id,
                message_type: 'item_preview',
                product_id: product.id,
                content: JSON.stringify({
                    kind: 'product',
                    product: {
                        id: product.id,
                        store_id: product.store_id,
                        name: product.name,
                        price: product.price,
                        priceFormatted: product.priceFormatted,
                        imageUrl: product.imageUrl,
                        productUrl: product.productUrl,
                    },
                }),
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
        typingUser: activeTyping,
        sendProduct,
        messagesLoading,
    };
}

// 4. MAPPING PESAN SERVER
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

    let product = null;
    let invoice = null;
    let messageText = m.content ?? '';

    if (m.message_type === 'item_preview' && m.content) {
        try {
            const preview = JSON.parse(m.content);
            if (preview?.kind === 'product') {
                product = preview.product;
                messageText = '';
            } else if (preview?.kind === 'invoice') {
                invoice = preview.invoice;
                messageText = '';
            }
        } catch (e) {
            // If parsing fails, messageText remains the raw JSON, which will be displayed.
        }
    }


    return {
        id: m.message_id ?? String(created.getTime()),
        side,
        text: messageText,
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
        productId: m.product_id,
        product: product,
        invoice: invoice,
    };
}