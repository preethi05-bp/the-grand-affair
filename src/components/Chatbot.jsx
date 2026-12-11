import { useEffect } from 'react';
import { createChat } from '@n8n/chat';
import '@n8n/chat/style.css';

let chatInitialized = false;

export default function Chatbot() {
  useEffect(() => {
    const webhookUrl = import.meta.env.VITE_N8N_CHAT_URL;

    if (!webhookUrl) {
      console.error('Missing VITE_N8N_CHAT_URL in .env');
      return;
    }

    if (chatInitialized) return;

    createChat({
      webhookUrl,
      target: '#n8n-chat',
      mode: 'window',
      defaultLanguage: 'en',
      initialMessages: [
        'Welcome to THE GRAND AFFAIR! How may I help you plan your celebration?',
      ],
      i18n: {
        en: {
          title: 'THE GRAND AFFAIR',
          subtitle: 'Every Celebration, A Masterpiece.',
          getStarted: 'Start a conversation',
          inputPlaceholder: 'Ask us about your celebration...',
        },
      },
    });

    chatInitialized = true;
  }, []);

  return <div id="n8n-chat" />;
}

import '../styles/chatbot.css';
