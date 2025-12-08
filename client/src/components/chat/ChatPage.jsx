import { useState } from 'react';
import { ChatSidebar } from './ChatSidebar';
import { ChatRoom } from './ChatRoom';

export function ChatPage() {
  const [activeRoom, setActiveRoom] = useState(null);

  return (
    <div className="chat-page">
      <ChatSidebar activeRoom={activeRoom} onSelectRoom={setActiveRoom} />
      <ChatRoom room={activeRoom} />
    </div>
  );
}