import { useCallback, useEffect, useRef, useState } from 'react';
import Vapi from '@vapi-ai/web';
import { Mic, MicOff, PhoneOff, RotateCcw, Volume2, AlertCircle, X } from 'lucide-react';
import '../styles/voice-concierge.css';

const CALL_STATES = {
  idle: {
    badge: 'Ready',
    title: 'Private Voice Consultation',
    note: 'Speak directly with our AI Concierge regarding themes, dates, and bespoke event design.',
  },
  connecting: {
    badge: 'Connecting',
    title: 'Connecting to Your Concierge…',
    note: 'Requesting microphone access and establishing a private voice line.',
  },
  listening: {
    badge: 'Listening',
    title: 'Listening to You',
    note: 'Please share your celebration vision, dates, or questions anytime.',
  },
  speaking: {
    badge: 'Assistant Speaking',
    title: 'Concierge Speaking',
    note: 'Our celebration concierge is sharing tailored recommendations.',
  },
  ended: {
    badge: 'Call Ended',
    title: 'Call Ended',
    note: 'Thank you for speaking with THE GRAND AFFAIR Concierge.',
  },
  error: {
    badge: 'Unavailable',
    title: 'Unable to Complete Voice Call',
    note: 'Please review the notice below or continue via our written concierge chat.',
  },
};

function formatDuration(totalSeconds) {
  const mins = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
  const secs = String(totalSeconds % 60).padStart(2, '0');
  return `${mins}:${secs}`;
}

function extractReadableError(err) {
  const rawType = String(err?.type || '');
  const innerName = String(err?.error?.name || err?.name || '');
  const rawMsg = String(
    err?.error?.message || err?.errorMsg || err?.message || err?.error || ''
  );
  const combined = `${rawType} ${innerName} ${rawMsg}`.toLowerCase();

  if (
    combined.includes('notallowed') ||
    combined.includes('permission') ||
    combined.includes('denied')
  ) {
    return 'Microphone permission was declined. Please allow microphone access in your browser and try again.';
  }

  if (combined.includes('notfound') || combined.includes('no microphone') || combined.includes('device')) {
    return 'No microphone was detected on this device. Please connect a microphone before calling.';
  }

  if (combined.includes('notreadable') || combined.includes('in use')) {
    return 'Your microphone appears to be busy in another application. Please release it and try again.';
  }

  if (rawType === 'audio-start-failed') {
    return 'Browser audio playback was paused by autoplay rules. Tap "Enable Audio" to hear the concierge.';
  }

  return 'We encountered an issue connecting your voice session. Please verify your connection and try again.';
}

export default function VoiceConcierge() {
  const publicKey = import.meta.env.VITE_VAPI_PUBLIC_KEY;
  const assistantId = import.meta.env.VITE_VAPI_ASSISTANT_ID;

  const vapiRef = useRef(null);
  const statusRef = useRef('idle');
  const isOpenRef = useRef(false);
  const userEndedRef = useRef(false);
  const transcriptBoxRef = useRef(null);
  const mountedRef = useRef(true);

  const [isOpen, setIsOpen] = useState(false);
  const [callStatus, setCallStatus] = useState('idle');
  const [isMuted, setIsMuted] = useState(false);
  const [volumeLevel, setVolumeLevel] = useState(0);
  const [elapsedSeconds, setElapsedSeconds] = useState(0);
  const [errorMessage, setErrorMessage] = useState('');
  const [needsAudioUnlock, setNeedsAudioUnlock] = useState(false);
  const [transcripts, setTranscripts] = useState([]);

  const setPanelOpen = useCallback((nextOpen) => {
    isOpenRef.current = nextOpen;
    if (mountedRef.current) {
      setIsOpen(nextOpen);
    }
  }, []);

  const updateStatus = useCallback((next) => {
    statusRef.current = next;
    if (mountedRef.current) {
      setCallStatus(next);
    }
  }, []);

  // Scroll transcript container smoothly when new voice lines arrive.
  useEffect(() => {
    if (transcriptBoxRef.current) {
      transcriptBoxRef.current.scrollTop = transcriptBoxRef.current.scrollHeight;
    }
  }, [transcripts]);

  // Maintain live elapsed call duration while active.
  useEffect(() => {
    if (callStatus !== 'listening' && callStatus !== 'speaking') {
      return undefined;
    }

    const timer = window.setInterval(() => {
      setElapsedSeconds((prev) => prev + 1);
    }, 1000);

    return () => {
      window.clearInterval(timer);
    };
  }, [callStatus]);

  // Ensure listeners and any active call are cleaned up on component unmount.
  useEffect(() => {
    mountedRef.current = true;
    return () => {
      mountedRef.current = false;
      const client = vapiRef.current;
      if (client) {
        client.removeAllListeners();
        try {
          Promise.resolve(client.stop()).catch(() => {});
        } catch {
          // Ignore teardown noise on unmount.
        }
        vapiRef.current = null;
      }
    };
  }, []);

  const ensureClient = useCallback(() => {
    if (!publicKey || !assistantId) {
      return null;
    }

    if (vapiRef.current) {
      return vapiRef.current;
    }

    const vapi = new Vapi(publicKey);

    const onCallStart = () => {
      if (!mountedRef.current) return;
      userEndedRef.current = false;
      setErrorMessage('');
      setNeedsAudioUnlock(false);
      setIsMuted(false);
      setElapsedSeconds(0);
      updateStatus('listening');
    };

    const onCallEnd = () => {
      if (!mountedRef.current) return;
      setVolumeLevel(0);
      setIsMuted(false);
      setNeedsAudioUnlock(false);
      if (isOpenRef.current && statusRef.current !== 'error') {
        updateStatus('ended');
      }
    };

    const onSpeechStart = () => {
      if (!mountedRef.current) return;
      if (statusRef.current === 'listening' || statusRef.current === 'speaking') {
        updateStatus('speaking');
      }
    };

    const onSpeechEnd = () => {
      if (!mountedRef.current) return;
      setVolumeLevel(0);
      if (statusRef.current === 'speaking') {
        updateStatus('listening');
      }
    };

    const onVolumeLevel = (level) => {
      if (!mountedRef.current) return;
      const bounded = Math.max(0, Math.min(1, Number(level) || 0));
      setVolumeLevel(bounded);
    };

    const onMessage = (message) => {
      if (!mountedRef.current || !message) return;

      if (message.type === 'transcript' && message.transcriptType === 'final') {
        const cleanText = String(message.transcript || '').trim();
        if (!cleanText) return;
        const speakerRole = message.role === 'user' ? 'user' : 'assistant';

        setTranscripts((prev) => [
          ...prev.slice(-19),
          {
            id: `${Date.now()}-${Math.random().toString(36).slice(2, 7)}`,
            role: speakerRole,
            text: cleanText,
          },
        ]);
      } else if (message.type === 'status-update' && message.status === 'ended') {
        setVolumeLevel(0);
        if (isOpenRef.current && statusRef.current !== 'error') {
          updateStatus('ended');
        }
      }
    };

    const onCallStartFailed = (event) => {
      if (!mountedRef.current || userEndedRef.current) return;
      setVolumeLevel(0);
      setErrorMessage(extractReadableError(event));
      updateStatus('error');
    };

    const onError = (err) => {
      if (!mountedRef.current || userEndedRef.current) return;

      const errType = String(err?.type || '');
      // Non-critical Krisp/audio processing notices leave the call active cleanly.
      if (
        errType.includes('audio-processing') ||
        errType.includes('processor') ||
        err?.stage === 'audio-processing'
      ) {
        return;
      }

      if (errType === 'audio-start-failed') {
        setNeedsAudioUnlock(true);
        setErrorMessage(extractReadableError(err));
        return;
      }

      setVolumeLevel(0);
      setErrorMessage(extractReadableError(err));
      updateStatus('error');
    };

    vapi.on('call-start', onCallStart);
    vapi.on('call-end', onCallEnd);
    vapi.on('speech-start', onSpeechStart);
    vapi.on('speech-end', onSpeechEnd);
    vapi.on('volume-level', onVolumeLevel);
    vapi.on('message', onMessage);
    vapi.on('call-start-failed', onCallStartFailed);
    vapi.on('error', onError);

    vapiRef.current = vapi;
    return vapi;
  }, [assistantId, publicKey, updateStatus]);

  const startCall = useCallback(async () => {
    if (statusRef.current === 'connecting' || statusRef.current === 'listening' || statusRef.current === 'speaking') {
      return;
    }

    setPanelOpen(true);
    setErrorMessage('');
    setNeedsAudioUnlock(false);
    setTranscripts([]);
    setElapsedSeconds(0);

    if (!publicKey || !assistantId) {
      setErrorMessage(
        'Voice concierge credentials are not configured in this environment. Please contact our salon team.'
      );
      updateStatus('error');
      return;
    }

    if (typeof navigator === 'undefined' || !navigator.mediaDevices?.getUserMedia) {
      setErrorMessage(
        'Voice calls require a modern browser with microphone support over a secure connection.'
      );
      updateStatus('error');
      return;
    }

    const client = ensureClient();
    if (!client) {
      updateStatus('error');
      return;
    }

    userEndedRef.current = false;
    updateStatus('connecting');

    try {
      const startedCall = await client.start(assistantId);
      if (!startedCall && mountedRef.current && statusRef.current === 'connecting' && !userEndedRef.current) {
        setErrorMessage((prev) => prev || 'We could not connect to our voice concierge. Please try again.');
        updateStatus('error');
      }
    } catch (err) {
      if (mountedRef.current && !userEndedRef.current) {
        setErrorMessage(extractReadableError(err));
        updateStatus('error');
      }
    }
  }, [assistantId, ensureClient, publicKey, updateStatus]);

  const stopCall = useCallback(
    async ({ closeAfter = false } = {}) => {
      userEndedRef.current = true;
      setVolumeLevel(0);
      setIsMuted(false);
      setNeedsAudioUnlock(false);

      if (closeAfter) {
        setPanelOpen(false);
        setErrorMessage('');
        updateStatus('idle');
      } else {
        updateStatus('ended');
      }

      const client = vapiRef.current;
      if (client) {
        try {
          await client.stop();
        } catch {
          try {
            client.end();
          } catch {
            // Safe fallback if call already closed.
          }
        }
      }
    },
    [setPanelOpen, updateStatus]
  );

  const handleToggleMute = useCallback(() => {
    const client = vapiRef.current;
    if (!client) return;
    if (statusRef.current !== 'listening' && statusRef.current !== 'speaking') return;

    const nextMuted = !isMuted;
    try {
      client.setMuted(nextMuted);
      setIsMuted(nextMuted);
    } catch {
      // Ignore if call transitioned away simultaneously.
    }
  }, [isMuted]);

  const handleUnlockAudio = useCallback(async () => {
    const player = vapiRef.current?.getAudioPlayer?.();
    if (!player) return;
    try {
      await player.play();
      setNeedsAudioUnlock(false);
      setErrorMessage('');
    } catch {
      setErrorMessage('Audio playback could not be started automatically. Please check device volume.');
    }
  }, []);

  // Close panel cleanly on Escape.
  useEffect(() => {
    if (!isOpen) return undefined;
    const onKeyDown = (event) => {
      if (event.key === 'Escape') {
        stopCall({ closeAfter: true });
      }
    };
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, [isOpen, stopCall]);

  const isCallActive =
    callStatus === 'connecting' || callStatus === 'listening' || callStatus === 'speaking';
  const copy = CALL_STATES[callStatus] || CALL_STATES.idle;

  return (
    <div className={`tga-voice-root ${isOpen ? 'is-open' : ''}`}>
      {isOpen ? (
        <section
          className="tga-voice-panel"
          role="dialog"
          aria-modal="false"
          aria-label="THE GRAND AFFAIR Voice Concierge"
        >
          <header className="tga-voice-header">
            <div className="tga-voice-header__brand">
              <span className="tga-voice-header__wordmark">THE GRAND AFFAIR</span>
              <span className="tga-voice-header__divider" aria-hidden="true" />
              <p className="tga-voice-header__subtitle">AI Voice Concierge</p>
            </div>

            <div className="tga-voice-header__actions">
              {(callStatus === 'listening' || callStatus === 'speaking' || callStatus === 'ended') &&
                elapsedSeconds > 0 && (
                  <span className="tga-voice-timer" aria-label="Call duration">
                    {formatDuration(elapsedSeconds)}
                  </span>
                )}
              <button
                type="button"
                className="tga-voice-close-btn"
                onClick={() => stopCall({ closeAfter: true })}
                aria-label="Close voice concierge"
                title="Close"
              >
                <X size={16} strokeWidth={1.6} />
              </button>
            </div>
          </header>

          <div className="tga-voice-body">
            <div className="tga-voice-stage">
              <div
                className="tga-voice-orb-wrap"
                style={{ '--tga-voice-level': volumeLevel.toFixed(3) }}
              >
                <span
                  className={`tga-voice-orb-halo ${
                    callStatus === 'connecting'
                      ? 'is-connecting'
                      : callStatus === 'speaking'
                        ? 'is-speaking'
                        : callStatus === 'listening'
                          ? 'is-listening'
                          : ''
                  }`}
                  aria-hidden="true"
                />
                <span
                  className={`tga-voice-orb ${
                    isMuted ? 'is-muted' : callStatus === 'ended' ? 'is-ended' : ''
                  }`}
                  aria-hidden="true"
                >
                  {isMuted ? (
                    <MicOff size={22} strokeWidth={1.6} />
                  ) : callStatus === 'speaking' ? (
                    <Volume2 size={22} strokeWidth={1.6} />
                  ) : (
                    <Mic size={22} strokeWidth={1.6} />
                  )}
                </span>
              </div>

              <span className={`tga-voice-status-badge is-${callStatus}`}>
                <span className="tga-voice-status-dot" aria-hidden="true" />
                <span>{copy.badge}</span>
              </span>

              <h3 className="tga-voice-stage__title">{copy.title}</h3>
              <p className="tga-voice-stage__note">{copy.note}</p>

              {(callStatus === 'listening' || callStatus === 'speaking') && (
                <div
                  className={`tga-voice-eq ${callStatus === 'speaking' ? 'is-speaking' : ''}`}
                  aria-hidden="true"
                >
                  <span className="tga-voice-eq__bar" />
                  <span className="tga-voice-eq__bar" />
                  <span className="tga-voice-eq__bar" />
                  <span className="tga-voice-eq__bar" />
                  <span className="tga-voice-eq__bar" />
                </div>
              )}
            </div>

            {errorMessage && (
              <div className="tga-voice-error-box" role="alert">
                <AlertCircle size={16} strokeWidth={1.8} />
                <div>
                  <p>{errorMessage}</p>
                  {needsAudioUnlock && (
                    <button
                      type="button"
                      className="tga-voice-btn tga-voice-btn--secondary tga-voice-btn--compact"
                      onClick={handleUnlockAudio}
                    >
                      Enable Audio
                    </button>
                  )}
                </div>
              </div>
            )}

            {transcripts.length > 0 && (
              <div
                className="tga-voice-transcript"
                ref={transcriptBoxRef}
                aria-label="Live voice conversation transcript"
              >
                {transcripts.map((entry) => (
                  <div key={entry.id} className={`tga-voice-line tga-voice-line--${entry.role}`}>
                    <span className="tga-voice-line__speaker">
                      {entry.role === 'user' ? 'You' : 'Concierge'}
                    </span>
                    <span>{entry.text}</span>
                  </div>
                ))}
              </div>
            )}
          </div>

          <footer className="tga-voice-footer">
            {isCallActive ? (
              <>
                <button
                  type="button"
                  className="tga-voice-btn tga-voice-btn--secondary"
                  onClick={handleToggleMute}
                  disabled={callStatus === 'connecting'}
                  aria-label={isMuted ? 'Unmute microphone' : 'Mute microphone'}
                >
                  {isMuted ? <MicOff size={15} /> : <Mic size={15} />}
                  <span>{isMuted ? 'Unmute' : 'Mute'}</span>
                </button>
                <button
                  type="button"
                  className="tga-voice-btn tga-voice-btn--end"
                  onClick={() => stopCall({ closeAfter: false })}
                >
                  <PhoneOff size={15} />
                  <span>End Call</span>
                </button>
              </>
            ) : (
              <>
                <button
                  type="button"
                  className="tga-voice-btn tga-voice-btn--primary"
                  onClick={startCall}
                >
                  <RotateCcw size={15} />
                  <span>Start New Call</span>
                </button>
                <button
                  type="button"
                  className="tga-voice-btn tga-voice-btn--secondary"
                  onClick={() => {
                    setPanelOpen(false);
                    setErrorMessage('');
                    updateStatus('idle');
                  }}
                >
                  Close
                </button>
              </>
            )}
          </footer>
        </section>
      ) : (
        <button
          type="button"
          className="tga-voice-launcher"
          onClick={startCall}
          aria-label="Talk to Our AI Concierge"
        >
          <span className="tga-voice-launcher__mic" aria-hidden="true">
            <span className="tga-voice-launcher__ring" />
            <Mic size={20} strokeWidth={1.7} />
          </span>
          <span className="tga-voice-launcher__text">
            <span className="tga-voice-launcher__label">Talk to Our AI Concierge</span>
            <span className="tga-voice-launcher__sub">Private Voice Salon</span>
          </span>
        </button>
      )}
    </div>
  );
}
