import React from 'react';
import ReactDOM from 'react-dom/client';
import { ChatPage } from './components/chat/ChatPage';
import './styles/chat.css';

const container = document.getElementById('chat-page'); // SESUAI dengan ChatController
if (container) {
  const root = ReactDOM.createRoot(container);
  root.render(
    <React.StrictMode>
      <ChatPage />
    </React.StrictMode>
  );
}
