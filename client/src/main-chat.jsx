import React from 'react';
import ReactDOM from 'react-dom/client';
import { ChatPage } from './components/chat/ChatPage';

ReactDOM.createRoot(document.getElementById('chat-root')).render(
  <React.StrictMode>
    <ChatPage />
  </React.StrictMode>
);