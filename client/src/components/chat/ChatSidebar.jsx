import { useEffect, useState } from 'react';
import { fetchChatRooms } from '../../api/chat';

export function ChatSidebar({ activeRoom, onSelectRoom }) {
  const [rooms, setRooms] = useState([]);
  const [keyword, setKeyword] = useState('');
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    let mounted = true;
    fetchChatRooms()
      .then((data) => {
        if (mounted) {
          setRooms(data);
          setLoading(false);
        }
      })
      .catch(() => setLoading(false));
    return () => {
      mounted = false;
    };
  }, []);

  const filtered = rooms.filter((room) => {
    const name =
      room.store_name || room.buyer_name || `${room.store_id}-${room.buyer_id}`;
    return name.toLowerCase().includes(keyword.toLowerCase());
  });

  return (
    <div className="chat-sidebar">
      <div className="chat-sidebar__header">
        <h2>Chats</h2>
        <input
          type="text"
          placeholder="Cari toko / pembeli..."
          value={keyword}
          onChange={(e) => setKeyword(e.target.value)}
        />
      </div>

      {loading && <div className="chat-sidebar__loading">Loading...</div>}

      {!loading && filtered.length === 0 && (
        <div className="chat-sidebar__empty">
          Belum ada percakapan.
        </div>
      )}

      <ul className="chat-sidebar__list">
        {filtered.map((room) => {
          const id = `${room.store_id}-${room.buyer_id}`;
          const active =
            activeRoom &&
            activeRoom.storeId === room.store_id &&
            activeRoom.buyerId === room.buyer_id;
          return (
            <li
              key={id}
              className={`chat-sidebar__item ${active ? 'active' : ''}`}
              onClick={() =>
                onSelectRoom({
                  storeId: room.store_id,
                  buyerId: room.buyer_id,
                  displayName: room.store_name || room.buyer_name,
                })
              }
            >
              <div className="chat-sidebar__item-main">
                <div className="chat-sidebar__name">
                  {room.store_name || room.buyer_name || 'Chat'}
                </div>
                {room.unread_count > 0 && (
                  <span className="chat-sidebar__badge">
                    {room.unread_count}
                  </span>
                )}
              </div>
              <div className="chat-sidebar__preview">
                {room.last_message_preview || 'Belum ada pesan'}
              </div>
            </li>
          );
        })}
      </ul>
    </div>
  );
}