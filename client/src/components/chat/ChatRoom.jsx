import { useEffect, useRef, useState } from 'react';
import { fetchMessages, markMessagesAsRead } from '../../api/chat';
import { useChatSocket } from '../../hooks/useChatSocket';

export function ChatRoom({ room }) {
  const [messages, setMessages] = useState([]);
  const [input, setInput] = useState('');
  const [loading, setLoading] = useState(false);
  const [loadingOlder, setLoadingOlder] = useState(false);
  const listRef = useRef(null);

  const { sendMessage, emitTyping, isTyping } = useChatSocket({
    storeId: room?.storeId,
    buyerId: room?.buyerId,
    onNewMessage: (msg) => {
      setMessages((prev) => [...prev, msg]);
      scrollToBottom();
    },
  });

  function scrollToBottom() {
    requestAnimationFrame(() => {
      if (listRef.current) {
        listRef.current.scrollTop = listRef.current.scrollHeight;
      }
    });
  }

  useEffect(() => {
    if (!room) return;
    setLoading(true);
    fetchMessages({
      storeId: room.storeId,
      buyerId: room.buyerId,
      limit: 50,
    })
      .then((data) => {
        setMessages(data);
        scrollToBottom();
        return markMessagesAsRead({
          storeId: room.storeId,
          buyerId: room.buyerId,
        });
      })
      .catch(() => {})
      .finally(() => setLoading(false));
  }, [room?.storeId, room?.buyerId]);

  async function loadOlder() {
    if (!messages.length || !room) return;
    setLoadingOlder(true);
    const oldest = messages[0];
    try {
      const older = await fetchMessages({
        storeId: room.storeId,
        buyerId: room.buyerId,
        limit: 50,
        before: oldest.created_at,
      });
      if (older.length > 0) {
        setMessages((prev) => [...older, ...prev]);
      }
    } finally {
      setLoadingOlder(false);
    }
  }

  function handleSend(e) {
    e.preventDefault();
    if (!input.trim() || !room) return;
    sendMessage({
      message_type: 'text',
      content: input.trim(),
      product_id: null,
    });
    setInput('');
    emitTyping(false);
  }

  function handleInputChange(e) {
    setInput(e.target.value);
    emitTyping(true);
    if (handleInputChange._timeout) {
      clearTimeout(handleInputChange._timeout);
    }
    handleInputChange._timeout = setTimeout(() => {
      emitTyping(false);
    }, 2000);
  }

  if (!room) {
    return (
      <div className="chat-room chat-room--empty">
        <p>Pilih percakapan di sebelah kiri.</p>
      </div>
    );
  }

  const currentUser = window.__USER__;

  return (
    <div className="chat-room">
      <div className="chat-room__header">
        <h2>{room.displayName || 'Chat'}</h2>
      </div>
      <div className="chat-room__messages">
        <button
          className="chat-room__load-older"
          onClick={loadOlder}
          disabled={loadingOlder}
        >
          {loadingOlder ? 'Memuat...' : 'Muat pesan lama'}
        </button>

        <div className="chat-room__list" ref={listRef}>
          {loading && <div>Loading messages...</div>}
          {!loading &&
            messages.map((msg) => {
              const isMine = msg.sender_id === currentUser?.user_id;
              return (
                <div
                  key={msg.message_id}
                  className={`chat-bubble ${isMine ? 'mine' : 'theirs'}`}
                >
                  <div className="chat-bubble__content">
                    {msg.message_type === 'text' && msg.content}
                    {msg.message_type === 'image' && (
                      <img src={msg.content} alt="attachment" />
                    )}
                    {msg.message_type === 'item_preview' && (
                      <span>{msg.content}</span>
                    )}
                  </div>
                  <div className="chat-bubble__meta">
                    <span className="chat-bubble__time">
                      {new Date(msg.created_at).toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit',
                      })}
                    </span>
                    {isMine && (
                      <span className="chat-bubble__status">
                        {msg.is_read ? '✓✓' : '✓'}
                      </span>
                    )}
                  </div>
                </div>
              );
            })}
        </div>

        {isTyping && (
          <div className="chat-room__typing">
            Lawan bicara sedang mengetik...
          </div>
        )}
      </div>

      <form className="chat-room__input" onSubmit={handleSend}>
        <input
          type="text"
          placeholder="Tulis pesan..."
          value={input}
          onChange={handleInputChange}
        />
        <button type="submit">Kirim</button>
      </form>
    </div>
  );
}