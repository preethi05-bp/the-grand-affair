(function () {
  'use strict';

  var SESSION_STORAGE_KEY = 'n8n-chat/sessionId';

  function createSessionUuid() {
    if (window.crypto && typeof window.crypto.randomUUID === 'function') {
      return window.crypto.randomUUID();
    }
    return 'tga-' + Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 10);
  }

  function getOrCreateSessionId() {
    try {
      var existing = window.localStorage.getItem(SESSION_STORAGE_KEY);
      if (existing && /^[a-zA-Z0-9_-]{6,64}$/.test(existing)) {
        return existing;
      }
      var fresh = createSessionUuid();
      window.localStorage.setItem(SESSION_STORAGE_KEY, fresh);
      return fresh;
    } catch (err) {
      return createSessionUuid();
    }
  }

  function formatTimestamp() {
    try {
      return new Intl.DateTimeFormat(undefined, {
        hour: 'numeric',
        minute: '2-digit',
      }).format(new Date());
    } catch (err) {
      return '';
    }
  }

  function appendInlineMarkdown(parent, text) {
    var pattern = /(\[[^\]]+\]\((?:https?:\/\/|mailto:)[^)\s]+\)|\*\*[^*]+\*\*|\*[^*]+\*|`[^`]+`|https?:\/\/[^\s)]+|mailto:[^\s)]+)/g;
    var lastIndex = 0;
    var match;

    while ((match = pattern.exec(text)) !== null) {
      if (match.index > lastIndex) {
        parent.appendChild(document.createTextNode(text.slice(lastIndex, match.index)));
      }

      var token = match[0];
      var mdLink = token.match(/^\[([^\]]+)\]\(((?:https?:\/\/|mailto:)[^)\s]+)\)$/);
      if (mdLink) {
        var mdAnchor = document.createElement('a');
        mdAnchor.href = mdLink[2];
        mdAnchor.textContent = mdLink[1];
        if (mdLink[2].indexOf('http') === 0) {
          mdAnchor.target = '_blank';
          mdAnchor.rel = 'noopener noreferrer';
        }
        parent.appendChild(mdAnchor);
      } else if (token.indexOf('**') === 0 && token.slice(-2) === '**' && token.length > 4) {
        var strong = document.createElement('strong');
        strong.textContent = token.slice(2, -2);
        parent.appendChild(strong);
      } else if (token.indexOf('*') === 0 && token.slice(-1) === '*' && token.length > 2) {
        var em = document.createElement('em');
        em.textContent = token.slice(1, -1);
        parent.appendChild(em);
      } else if (token.indexOf('`') === 0 && token.slice(-1) === '`' && token.length > 2) {
        var code = document.createElement('code');
        code.textContent = token.slice(1, -1);
        parent.appendChild(code);
      } else {
        var cleanUrl = token.replace(/[.,;:!?]+$/, '');
        var trailing = token.slice(cleanUrl.length);
        var anchor = document.createElement('a');
        anchor.href = cleanUrl;
        anchor.textContent = cleanUrl;
        if (cleanUrl.indexOf('http') === 0) {
          anchor.target = '_blank';
          anchor.rel = 'noopener noreferrer';
        }
        parent.appendChild(anchor);
        if (trailing) {
          parent.appendChild(document.createTextNode(trailing));
        }
      }

      lastIndex = pattern.lastIndex;
    }

    if (lastIndex < text.length) {
      parent.appendChild(document.createTextNode(text.slice(lastIndex)));
    }
  }

  function buildFormattedContent(rawText) {
    var wrapper = document.createElement('div');
    wrapper.className = 'tga-chat-markdown';

    var lines = String(rawText || '').replace(/\r\n/g, '\n').split('\n');
    var listEl = null;
    var paragraphLines = [];

    function flushParagraph() {
      if (!paragraphLines.length) return;
      var p = document.createElement('p');
      paragraphLines.forEach(function (line, idx) {
        if (idx > 0) p.appendChild(document.createElement('br'));
        appendInlineMarkdown(p, line);
      });
      wrapper.appendChild(p);
      paragraphLines = [];
    }

    function flushList() {
      if (listEl) {
        wrapper.appendChild(listEl);
        listEl = null;
      }
    }

    lines.forEach(function (line) {
      var trimmed = line.trim();
      var bulletMatch = trimmed.match(/^[-*]\s+(.+)$/);

      if (bulletMatch) {
        flushParagraph();
        if (!listEl) {
          listEl = document.createElement('ul');
        }
        var li = document.createElement('li');
        appendInlineMarkdown(li, bulletMatch[1]);
        listEl.appendChild(li);
      } else if (trimmed === '') {
        flushParagraph();
        flushList();
      } else {
        flushList();
        paragraphLines.push(trimmed);
      }
    });

    flushParagraph();
    flushList();

    return wrapper;
  }

  function initConciergeChatbot() {
    var root = document.querySelector('[data-tga-chatbot]');
    if (!root) return;

    var cfg = window.tgaChatbotConfig || {};
    var i18n = cfg.i18n || {};

    var chatWindow = root.querySelector('[data-tga-chat-window]');
    var headerEl = root.querySelector('[data-tga-chat-header]');
    var minimizeBtn = root.querySelector('[data-tga-chat-minimize]');
    var minIcon = minimizeBtn ? minimizeBtn.querySelector('.tga-chat-icon-min') : null;
    var maxIcon = minimizeBtn ? minimizeBtn.querySelector('.tga-chat-icon-max') : null;
    var closeBtn = root.querySelector('[data-tga-chat-close]');
    var launcherWrap = root.querySelector('[data-tga-launcher-wrap]');
    var openBtn = root.querySelector('[data-tga-chat-open]');
    var bodyEl = root.querySelector('[data-tga-chat-body]');
    var messagesEl = root.querySelector('[data-tga-chat-messages]');
    var promptsEl = root.querySelector('[data-tga-chat-prompts]');
    var promptBtns = root.querySelectorAll('[data-tga-chat-prompt]');
    var formEl = root.querySelector('[data-tga-chat-form]');
    var inputEl = root.querySelector('[data-tga-chat-input]');
    var sendBtn = root.querySelector('[data-tga-chat-send]');

    if (!chatWindow || !messagesEl || !formEl || !inputEl || !sendBtn) return;

    var sessionId = getOrCreateSessionId();
    var transcriptKey = 'tga-chat/transcript:' + sessionId;
    var isOpen = false;
    var isMinimized = false;
    var isSending = false;
    var typingEl = null;

    function readLocalTranscript() {
      try {
        var raw = window.sessionStorage.getItem(transcriptKey);
        var parsed = raw ? JSON.parse(raw) : [];
        return Array.isArray(parsed) ? parsed : [];
      } catch (err) {
        return [];
      }
    }

    function saveMessageToTranscript(sender, text, timestamp) {
      try {
        var items = readLocalTranscript();
        items.push({ sender: sender, text: text, timestamp: timestamp || '' });
        if (items.length > 40) {
          items = items.slice(items.length - 40);
        }
        window.sessionStorage.setItem(transcriptKey, JSON.stringify(items));
      } catch (err) {}
    }

    function scrollToBottom() {
      if (!bodyEl) return;
      bodyEl.scrollTop = bodyEl.scrollHeight;
    }

    function autoSizeTextarea() {
      inputEl.style.height = 'auto';
      var nextHeight = Math.min(108, Math.max(32, inputEl.scrollHeight));
      inputEl.style.height = nextHeight + 'px';
    }

    function syncControlsState() {
      var hasText = inputEl.value.trim().length > 0;
      sendBtn.disabled = isSending || !hasText;
      promptBtns.forEach(function (btn) {
        btn.disabled = isSending;
      });
    }

    function hidePromptShelf() {
      if (promptsEl) {
        promptsEl.classList.add('is-hidden');
      }
    }

    function setOpenState(open) {
      isOpen = Boolean(open);
      if (!isOpen) {
        isMinimized = false;
      }

      chatWindow.classList.toggle('is-open', isOpen);
      chatWindow.classList.toggle('is-minimized', isMinimized);
      chatWindow.setAttribute('aria-hidden', isOpen ? 'false' : 'true');

      if (launcherWrap) {
        launcherWrap.classList.toggle('is-hidden', isOpen);
      }

      syncMinimizeButton();

      if (isOpen && !isMinimized) {
        window.requestAnimationFrame(function () {
          scrollToBottom();
          if (typeof inputEl.focus === 'function') {
            inputEl.focus({ preventScroll: true });
          }
        });
      }
    }

    function syncMinimizeButton() {
      if (!minimizeBtn) return;
      var label = isMinimized
        ? i18n.restoreLabel || 'Restore concierge window'
        : i18n.minimizeLabel || 'Minimize concierge window';
      var title = isMinimized ? i18n.restoreTitle || 'Restore' : i18n.minimizeTitle || 'Minimize';

      minimizeBtn.setAttribute('aria-label', label);
      minimizeBtn.setAttribute('title', title);
      if (minIcon) minIcon.style.display = isMinimized ? 'none' : '';
      if (maxIcon) maxIcon.style.display = isMinimized ? '' : 'none';
    }

    function setMinimizedState(minimized) {
      if (!isOpen) return;
      isMinimized = Boolean(minimized);
      chatWindow.classList.toggle('is-minimized', isMinimized);
      syncMinimizeButton();

      if (!isMinimized) {
        window.requestAnimationFrame(function () {
          scrollToBottom();
          if (typeof inputEl.focus === 'function') {
            inputEl.focus({ preventScroll: true });
          }
        });
      }
    }

    function appendMessage(sender, text, stampOption, persist) {
      var article = document.createElement('article');
      article.className =
        'tga-chat-message ' +
        (sender === 'user' ? 'tga-chat-message--user' : 'tga-chat-message--bot');

      var resolvedStamp = '';
      if (stampOption === true) {
        resolvedStamp = formatTimestamp();
      } else if (typeof stampOption === 'string' && stampOption) {
        resolvedStamp = stampOption;
      }

      if (resolvedStamp) {
        article.setAttribute('data-timestamp', resolvedStamp);
      }

      article.appendChild(buildFormattedContent(text));
      messagesEl.appendChild(article);
      scrollToBottom();

      if (persist !== false) {
        saveMessageToTranscript(sender, text, resolvedStamp);
      }
      return article;
    }

    function showTypingIndicator() {
      if (typingEl) return;
      typingEl = document.createElement('div');
      typingEl.className = 'tga-chat-message tga-chat-message--bot tga-chat-message--typing';
      typingEl.setAttribute('aria-label', 'Concierge is typing');

      var dots = document.createElement('div');
      dots.className = 'tga-chat-typing-dots';
      for (var i = 0; i < 3; i++) {
        var dot = document.createElement('span');
        dot.className = 'tga-chat-typing-dot';
        dots.appendChild(dot);
      }

      typingEl.appendChild(dots);
      messagesEl.appendChild(typingEl);
      scrollToBottom();
    }

    function removeTypingIndicator() {
      if (typingEl && typingEl.parentNode) {
        typingEl.parentNode.removeChild(typingEl);
      }
      typingEl = null;
    }

    function postChatbotAjax(chatAction, chatInput) {
      var formData = new FormData();
      formData.append('action', 'tga_chatbot');
      formData.append('nonce', cfg.nonce || '');
      formData.append('chatAction', chatAction);
      formData.append('sessionId', sessionId);
      if (chatInput !== undefined) {
        formData.append('chatInput', chatInput);
      }

      return window.fetch(cfg.ajaxUrl || '', {
        method: 'POST',
        credentials: 'same-origin',
        body: formData,
      }).then(function (response) {
        return response
          .json()
          .catch(function () {
            return { success: false, data: { message: i18n.connectionError } };
          })
          .then(function (payload) {
            return { ok: response.ok, payload: payload };
          });
      });
    }

    function renderHydratedList(items) {
      if (!Array.isArray(items) || !items.length) return;
      items.forEach(function (item) {
        if (!item || !item.text) return;
        var role = item.sender === 'user' ? 'user' : 'bot';
        if (role === 'user') {
          hidePromptShelf();
        }
        appendMessage(role, item.text, item.timestamp || false, false);
      });
    }

    function hydratePreviousSession() {
      var localHistory = readLocalTranscript();
      if (!cfg.ajaxUrl || !cfg.isConfigured) {
        renderHydratedList(localHistory);
        return;
      }

      postChatbotAjax('loadPreviousSession')
        .then(function (res) {
          var payload = res && res.payload;
          var serverList =
            payload && payload.success && payload.data && Array.isArray(payload.data.messages)
              ? payload.data.messages
              : [];

          if (serverList.length > 0) {
            renderHydratedList(serverList);
          } else {
            renderHydratedList(localHistory);
          }
        })
        .catch(function () {
          renderHydratedList(localHistory);
        });
    }

    function sendMessage(rawText) {
      var text = String(rawText || '').trim();
      if (!text || isSending) return;

      isSending = true;
      hidePromptShelf();
      appendMessage('user', text, true);
      inputEl.value = '';
      autoSizeTextarea();
      syncControlsState();

      if (!cfg.ajaxUrl || !cfg.isConfigured) {
        var note = i18n.unconfiguredText || 'Our live digital concierge is currently unavailable.';
        if (cfg.contactUrl) {
          note += '\n\n' + cfg.contactUrl;
        }
        appendMessage('bot', note, true);
        isSending = false;
        syncControlsState();
        return;
      }

      showTypingIndicator();

      postChatbotAjax('sendMessage', text)
        .then(function (res) {
          removeTypingIndicator();
          var payload = res && res.payload;
          if (res && res.ok && payload && payload.success && payload.data && payload.data.reply) {
            appendMessage('bot', payload.data.reply, true);
            return;
          }

          var errMsg =
            (payload && payload.data && payload.data.message) ||
            i18n.connectionError ||
            'We could not reach our concierge desk right now. Please try again in a moment.';
          appendMessage('bot', errMsg, true);
        })
        .catch(function () {
          removeTypingIndicator();
          appendMessage(
            'bot',
            i18n.connectionError ||
              'We could not reach our concierge desk right now. Please try again in a moment.',
            true
          );
        })
        .finally(function () {
          isSending = false;
          syncControlsState();
          if (isOpen && !isMinimized && typeof inputEl.focus === 'function') {
            inputEl.focus({ preventScroll: true });
          }
        });
    }

    if (openBtn) {
      openBtn.addEventListener('click', function () {
        setOpenState(true);
      });
    }

    if (closeBtn) {
      closeBtn.addEventListener('click', function (event) {
        event.stopPropagation();
        setOpenState(false);
        if (openBtn && typeof openBtn.focus === 'function') {
          openBtn.focus({ preventScroll: true });
        }
      });
    }

    if (minimizeBtn) {
      minimizeBtn.addEventListener('click', function (event) {
        event.stopPropagation();
        setMinimizedState(!isMinimized);
      });
    }

    if (headerEl) {
      headerEl.addEventListener('click', function () {
        if (isMinimized) {
          setMinimizedState(false);
        }
      });
    }

    promptBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var promptText = btn.getAttribute('data-tga-chat-prompt') || btn.textContent;
        sendMessage(promptText);
      });
    });

    inputEl.addEventListener('input', function () {
      autoSizeTextarea();
      syncControlsState();
    });

    inputEl.addEventListener('keydown', function (event) {
      if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        if (!sendBtn.disabled) {
          sendMessage(inputEl.value);
        }
      }
    });

    formEl.addEventListener('submit', function (event) {
      event.preventDefault();
      sendMessage(inputEl.value);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && isOpen) {
        setOpenState(false);
        if (openBtn && typeof openBtn.focus === 'function') {
          openBtn.focus({ preventScroll: true });
        }
      }
    });

    syncControlsState();
    hydratePreviousSession();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initConciergeChatbot);
  } else {
    initConciergeChatbot();
  }
})();
