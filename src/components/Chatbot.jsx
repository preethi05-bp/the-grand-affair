import { useEffect, useRef, useState } from 'react';
import { createPortal } from 'react-dom';
import { createChat } from '@n8n/chat';
import '@n8n/chat/style.css';
import { MessageSquare, Minus, Maximize2, X } from 'lucide-react';
import '../styles/chatbot.css';

const WELCOME_TITLE = 'Welcome to The Grand Affair';
const WELCOME_SUBTITLE =
  'Every celebration deserves a masterpiece. How may we help you plan yours?';

const SUGGESTED_PROMPTS = [
  'Explore Wedding Themes',
  'Discover Our Packages',
  'Plan My Celebration',
  'Explore Our 360° Experience',
  'Speak About an Event',
];

function formatTimeStamp() {
  return new Intl.DateTimeFormat(undefined, {
    hour: 'numeric',
    minute: '2-digit',
  }).format(new Date());
}

export default function Chatbot() {
  const mountRef = useRef(null);
  const chatAppRef = useRef(null);
  const chatApiRef = useRef(null);

  const [isOpen, setIsOpen] = useState(false);
  const [isMinimized, setIsMinimized] = useState(false);
  const [hasConversation, setHasConversation] = useState(false);
  const [isSendingPrompt, setIsSendingPrompt] = useState(false);
  const [promptsSlot, setPromptsSlot] = useState(null);

  useEffect(() => {
    const webhookUrl = import.meta.env.VITE_N8N_CHAT_URL;

    if (!webhookUrl) {
      console.error('Missing VITE_N8N_CHAT_URL in .env');
      return undefined;
    }

    const mountEl = mountRef.current;
    if (!mountEl) return undefined;

    const chatApp = createChat({
      webhookUrl,
      target: mountEl,
      mode: 'fullscreen',
      loadPreviousSession: true,
      defaultLanguage: 'en',
      initialMessages: [`**${WELCOME_TITLE}**\n\n${WELCOME_SUBTITLE}`],
      i18n: {
        en: {
          title: 'THE GRAND AFFAIR',
          subtitle: 'Your Celebration Concierge',
          getStarted: 'Start a conversation',
          inputPlaceholder: 'Ask us about your celebration...',
        },
      },
    });

    chatAppRef.current = chatApp;
    chatApiRef.current = chatApp?.config?.globalProperties?.$chat || null;

    const slotEl = document.createElement('div');
    slotEl.className = 'tga-chat-prompts-slot';

    let initialHydrationDone = false;
    const hydrateTimer = window.setTimeout(() => {
      initialHydrationDone = true;
    }, 650);

    const syncDomState = () => {
      const chatBodyEl = mountEl.querySelector('.chat-layout > .chat-body');
      if (chatBodyEl && !chatBodyEl.contains(slotEl)) {
        chatBodyEl.appendChild(slotEl);
        setPromptsSlot(slotEl);
      }

      const userMessages = mountEl.querySelectorAll('.chat-message-from-user');
      if (userMessages.length > 0) {
        setHasConversation(true);
      }

      const allMessages = mountEl.querySelectorAll('.chat-message');
      allMessages.forEach((msgEl, index) => {
        if (msgEl.classList.contains('chat-message-typing')) return;
        if (index === 0 && msgEl.classList.contains('chat-message-from-bot')) {
          msgEl.setAttribute('data-tga-welcome', 'true');
          return;
        }
        if (!msgEl.hasAttribute('data-tga-stamped')) {
          msgEl.setAttribute('data-tga-stamped', 'true');
          if (initialHydrationDone) {
            msgEl.setAttribute('data-timestamp', formatTimeStamp());
          }
        }
      });
    };

    syncDomState();
    const observer = new MutationObserver(() => {
      syncDomState();
    });
    observer.observe(mountEl, { childList: true, subtree: true });

    return () => {
      window.clearTimeout(hydrateTimer);
      observer.disconnect();
      slotEl.remove();
      setPromptsSlot(null);
      chatApp?.unmount?.();
      chatAppRef.current = null;
      chatApiRef.current = null;
    };
  }, []);

  useEffect(() => {
    if (!isOpen || isMinimized) return undefined;
    const mountEl = mountRef.current;
    if (!mountEl) return undefined;

    const frameId = window.requestAnimationFrame(() => {
      const bodyEl = mountEl.querySelector('.chat-body');
      if (bodyEl) {
        bodyEl.scrollTop = bodyEl.scrollHeight;
      }
      const textarea = mountEl.querySelector('.chat-inputs textarea');
      textarea?.focus?.({ preventScroll: true });
    });

    const handleKeyDown = (event) => {
      if (event.key === 'Escape') {
        setIsOpen(false);
        setIsMinimized(false);
      }
    };
    window.addEventListener('keydown', handleKeyDown);

    return () => {
      window.cancelAnimationFrame(frameId);
      window.removeEventListener('keydown', handleKeyDown);
    };
  }, [isOpen, isMinimized]);

  const handleOpenChat = () => {
    setIsOpen(true);
    setIsMinimized(false);
  };

  const handleCloseChat = () => {
    setIsOpen(false);
    setIsMinimized(false);
  };

  const handleToggleMinimize = () => {
    setIsMinimized((prev) => !prev);
  };

  const handlePromptSelect = async (promptText) => {
    if (isSendingPrompt) return;
    const chatApi = chatApiRef.current;
    setIsSendingPrompt(true);
    setHasConversation(true);

    try {
      if (chatApi && typeof chatApi.sendMessage === 'function') {
        await chatApi.sendMessage(promptText);
      } else {
        const mountEl = mountRef.current;
        const textarea = mountEl?.querySelector('.chat-inputs textarea');
        const sendBtn = mountEl?.querySelector('.chat-input-send-button');
        if (textarea && sendBtn) {
          textarea.value = promptText;
          textarea.dispatchEvent(new Event('input', { bubbles: true }));
          sendBtn.click();
        }
      }
    } catch (error) {
      console.error('Unable to send suggested concierge prompt.', error);
    } finally {
      setIsSendingPrompt(false);
    }
  };

  return (
    <div className="tga-chatbot-root">
      {/* Luxury Concierge Chat Window */}
      <section
        className={`tga-chat-window ${isOpen ? 'is-open' : ''} ${
          isMinimized ? 'is-minimized' : ''
        }`}
        role="dialog"
        aria-modal="false"
        aria-label="THE GRAND AFFAIR Celebration Concierge"
        aria-hidden={!isOpen}
      >
        {/* Deep Espresso Header */}
        <header
          className="tga-chat-header"
          onClick={isMinimized ? () => setIsMinimized(false) : undefined}
        >
          <div className="tga-chat-header__brand">
            <span className="tga-chat-header__wordmark">THE GRAND AFFAIR</span>
            <span className="tga-chat-header__divider" aria-hidden="true" />
            <p className="tga-chat-header__subtitle">Your Celebration Concierge</p>
          </div>

          <div className="tga-chat-header__controls">
            <button
              type="button"
              className="tga-chat-ctrl-btn"
              onClick={(event) => {
                event.stopPropagation();
                handleToggleMinimize();
              }}
              aria-label={isMinimized ? 'Restore concierge window' : 'Minimize concierge window'}
              title={isMinimized ? 'Restore' : 'Minimize'}
            >
              {isMinimized ? (
                <Maximize2 size={15} strokeWidth={1.6} />
              ) : (
                <Minus size={15} strokeWidth={1.6} />
              )}
            </button>

            <button
              type="button"
              className="tga-chat-ctrl-btn"
              onClick={(event) => {
                event.stopPropagation();
                handleCloseChat();
              }}
              aria-label="Close concierge window"
              title="Close"
            >
              <X size={16} strokeWidth={1.6} />
            </button>
          </div>
        </header>

        {/* Chat Body + Suggested Prompts + n8n Engine */}
        <div className="tga-chat-viewport">
          <div id="n8n-chat" ref={mountRef} className="tga-n8n-host" />

          {!hasConversation &&
            promptsSlot &&
            createPortal(
              <div className="tga-chat-prompts" role="group" aria-label="Suggested concierge topics">
                <span className="tga-chat-prompts__label">Suggested Inquiries</span>
                <div className="tga-chat-prompts__list">
                  {SUGGESTED_PROMPTS.map((prompt) => (
                    <button
                      key={prompt}
                      type="button"
                      className="tga-chat-prompt-chip"
                      onClick={() => handlePromptSelect(prompt)}
                      disabled={isSendingPrompt}
                    >
                      {prompt}
                    </button>
                  ))}
                </div>
              </div>,
              promptsSlot
            )}
        </div>
      </section>

      {/* Champagne-Gold Circular Floating Launcher */}
      {!isOpen && (
        <div className="tga-launcher-wrap">
          <span className="tga-launcher-tooltip" role="tooltip">
            Chat with our concierge
          </span>
          <button
            type="button"
            className="tga-launcher-btn"
            onClick={handleOpenChat}
            aria-label="Chat with our concierge"
          >
            <span className="tga-launcher-btn__ring" aria-hidden="true" />
            <MessageSquare size={22} strokeWidth={1.6} />
          </button>
        </div>
      )}
    </div>
  );
}
