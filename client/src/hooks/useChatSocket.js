import { useEffect, useRef, useState } from 'react';
import { io } from 'socket.io-client';

let socketSingleton = null;

function getSocket() {
  if (!socketSingleton) {
    const user = window.__USER__;
    // Bisa dari Vite env, atau dari window.__SOCKET_URL__, fallback ke localhost
    const SOCKET_URL =
      (typeof import.meta !== 'undefined' && import.meta.env?.VITE_SOCKET_URL) ||
      window.__SOCKET_URL__ ||
      'http://localhost:3001';

    socketSingleton = io(SOCKET_URL, {
      withCredentials: true,
      query: {
        userId: user?.user_id,
        role: user?.role,
      },
    });
  }
  return socketSingleton;
}

export function useChatSocket({ storeId, buyerId, onNewMessage }) {
  const [typingUsers, setTypingUsers] = useState({});
  const roomRef = useRef({ storeId, buyerId });

  useEffect(() => {
    const socket = getSocket();
    roomRef.current = { storeId, buyerId };

    if (!storeId || !buyerId) return;

    socket.emit('join_room', { store_id: storeId, buyer_id: buyerId });

    const handleMessageNew = (message) => {
      if (
        message.store_id === roomRef.current.storeId &&
        message.buyer_id === roomRef.current.buyerId
      ) {
        onNewMessage?.(message);
      }
    };

    const handleTyping = (data) => {
      const { store_id, buyer_id, user_id, is_typing } = data;
      if (
        store_id === roomRef.current.storeId &&
        buyer_id === roomRef.current.buyerId
      ) {
        setTypingUsers((prev) => {
          const copy = { ...prev };
          if (is_typing) {
            copy[user_id] = Date.now();
          } else {
            delete copy[user_id];
          }
          return copy;
        });
      }
    };

    socket.on('message_new', handleMessageNew);
    socket.on('typing', handleTyping);

    return () => {
      socket.off('message_new', handleMessageNew);
      socket.off('typing', handleTyping);
    };
  }, [storeId, buyerId, onNewMessage]);

  function sendMessage({ message_type, content, product_id = null }) {
    const socket = getSocket();
    if (!storeId || !buyerId || !content) return;
    socket.emit('send_message', {
      store_id: storeId,
      buyer_id: buyerId,
      message_type,
      content,
      product_id,
    });
  }

  let typing = false;
  const now = Date.now();
  Object.values(typingUsers).forEach((ts) => {
    if (now - ts < 4000) typing = true;
  });

  function emitTyping(isTyping) {
    const socket = getSocket();
    if (!storeId || !buyerId) return;
    socket.emit('typing', {
      store_id: storeId,
      buyer_id: buyerId,
      is_typing: isTyping,
    });
  }

  return {
    sendMessage,
    emitTyping,
    isTyping: typing,
  };
}