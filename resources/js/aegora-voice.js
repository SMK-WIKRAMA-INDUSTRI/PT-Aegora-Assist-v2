const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

function getActiveLocale() {
    const lang = localStorage.getItem('aegora_lang') || 'id';
    return lang === 'en' ? 'en-US' : 'id-ID';
}

function stripMarkdown(text) {
    if (!text) return '';
    return text
        .replace(/```[\s\S]*?```/g, '')
        .replace(/`([^`]+)`/g, '$1')
        .replace(/\*\*([^*]+)\*\*/g, '$1')
        .replace(/\*([^*]+)\*/g, '$1')
        .replace(/__([^_]+)__/g, '$1')
        .replace(/_([^_]+)_/g, '$1')
        .replace(/#{1,6}\s+/g, '')
        .replace(/\[([^\]]+)\]\([^)]+\)/g, '$1')
        .replace(/^[•\-\*]\s+/gm, '')
        .replace(/<[^>]*>/g, '')
        .replace(/\s+/g, ' ')
        .trim();
}

function downsampleBuffer(buffer, inputRate, outputRate) {
    if (inputRate === outputRate) {
        return buffer;
    }
    const ratio = inputRate / outputRate;
    const newLength = Math.round(buffer.length / ratio);
    const result = new Float32Array(newLength);
    let offsetResult = 0;
    let offsetBuffer = 0;

    while (offsetResult < result.length) {
        const nextOffsetBuffer = Math.round((offsetResult + 1) * ratio);
        let accum = 0;
        let count = 0;
        for (let i = offsetBuffer; i < nextOffsetBuffer && i < buffer.length; i++) {
            accum += buffer[i];
            count++;
        }
        result[offsetResult] = count > 0 ? accum / count : 0;
        offsetResult++;
        offsetBuffer = nextOffsetBuffer;
    }
    return result;
}

function float32ToInt16(float32Array) {
    const int16 = new Int16Array(float32Array.length);
    for (let i = 0; i < float32Array.length; i++) {
        const s = Math.max(-1, Math.min(1, float32Array[i]));
        int16[i] = s < 0 ? s * 0x8000 : s * 0x7fff;
    }
    return int16;
}

document.addEventListener('DOMContentLoaded', () => {
    const micBtn = document.getElementById('voice-btn');
    const chatInput = document.getElementById('chat-input');
    const voiceCallBtn = document.getElementById('voice-call-btn');

    let micRecognition = null;
    let isMicRecording = false;

    if (micBtn && chatInput) {
        if (!SpeechRecognition) {
            micBtn.style.display = 'none';
        } else {
            micBtn.addEventListener('click', () => {
                if (isMicRecording) {
                    stopMicRecognition();
                } else {
                    startMicRecognition();
                }
            });
        }
    }

    function startMicRecognition() {
        try {
            micRecognition = new SpeechRecognition();
            micRecognition.continuous = true;
            micRecognition.interimResults = true;
            micRecognition.lang = getActiveLocale();

            let baseText = chatInput.value ? chatInput.value + ' ' : '';

            micRecognition.onstart = () => {
                isMicRecording = true;
                micBtn.classList.add('aegora-mic-recording');
            };

            micRecognition.onresult = (event) => {
                let interim = '';
                let final = '';

                for (let i = event.resultIndex; i < event.results.length; i++) {
                    const transcript = event.results[i][0].transcript;
                    if (event.results[i].isFinal) {
                        final += transcript;
                    } else {
                        interim += transcript;
                    }
                }

                chatInput.value = (baseText + final + interim).trim();
                chatInput.dispatchEvent(new Event('input', { bubbles: true }));
            };

            micRecognition.onerror = () => {
                stopMicRecognition();
            };

            micRecognition.onend = () => {
                stopMicRecognition();
            };

            micRecognition.start();
        } catch {
            stopMicRecognition();
        }
    }

    function stopMicRecognition() {
        isMicRecording = false;
        if (micBtn) {
            micBtn.classList.remove('aegora-mic-recording');
        }
        if (micRecognition) {
            try {
                micRecognition.stop();
            } catch {}
            micRecognition = null;
        }
    }

    if (voiceCallBtn) {
        voiceCallBtn.addEventListener('click', () => {
            initiateVoiceCall();
        });
    }

    async function initiateVoiceCall() {
        stopMicRecognition();
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }

        let isCallActive = true;
        let isMuted = false;
        let callRecognition = null;
        let callTimerInterval = null;
        let secondsElapsed = 0;

        let ws = null;
        let mediaStream = null;
        let captureContext = null;
        let captureProcessor = null;
        let captureSource = null;
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        let playbackContext = AudioCtx ? new AudioCtx({ sampleRate: 24000 }) : null;
        if (playbackContext && playbackContext.state === 'suspended') {
            playbackContext.resume().catch(() => {});
        }
        let nextPlayTime = 0;
        let activeAudioSources = [];
        let usingDeepgram = false;

        const isEn = (localStorage.getItem('aegora_lang') || 'id') === 'en';
        const labels = {
            connecting: isEn ? 'Connecting to Aegora Voice...' : 'Menghubungkan suara...',
            listening: isEn ? 'Listening...' : 'Mendengarkan...',
            thinking: isEn ? 'Aegora Assist is thinking...' : 'Aegora Assist sedang berpikir...',
            speaking: isEn ? 'Speaking...' : 'Berbicara...',
            endCall: isEn ? 'End Call' : 'Akhiri Panggilan',
            mute: isEn ? 'Mute' : 'Bisukan',
            unmute: isEn ? 'Unmute' : 'Aktifkan Suara',
            muted: isEn ? 'Microphone muted' : 'Mikrofon dibisukan',
            micDenied: isEn ? 'Microphone access denied.' : 'Izin mikrofon ditolak.'
        };

        const overlay = document.createElement('div');
        overlay.className = 'aegora-voice-overlay';
        overlay.innerHTML = `
            <div class="w-full max-w-lg flex items-center justify-between border-b border-[#DFCFA8] pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl overflow-hidden bg-[#571724]">
                        <img src="/images/aegora-logo.jpg" alt="Aegora" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h3 class="font-serif font-bold text-sm text-[#3B121C]">Aegora Assist Voice Call</h3>
                        <p class="text-[11px] text-stone-500" id="aegora-call-timer">00:00</p>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-[#EFE5D3] text-[#571724] border border-[#DFCFA8]">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span id="aegora-voice-badge">HD Voice</span>
                </div>
            </div>

            <div class="flex flex-col items-center justify-center space-y-6 my-auto text-center max-w-md w-full px-4">
                <div class="aegora-voice-orb listening" id="aegora-call-orb">
                    <div class="flex items-center justify-center h-8" id="aegora-call-waves">
                        <div class="aegora-voice-wave-bar"></div>
                        <div class="aegora-voice-wave-bar"></div>
                        <div class="aegora-voice-wave-bar"></div>
                        <div class="aegora-voice-wave-bar"></div>
                        <div class="aegora-voice-wave-bar"></div>
                    </div>
                </div>

                <div class="space-y-2">
                    <p class="text-sm font-bold text-[#571724] tracking-wide" id="aegora-call-status">${labels.connecting}</p>
                    <p class="text-xs text-stone-600 italic min-h-[3rem] px-3" id="aegora-call-transcript"></p>
                </div>
            </div>

            <div class="w-full max-w-sm flex items-center justify-center gap-6 pt-4 border-t border-[#DFCFA8]">
                <button type="button" id="aegora-mute-btn" class="flex flex-col items-center gap-1.5 p-3 rounded-2xl bg-[#EFE5D3] hover:bg-[#E5D7BF] text-stone-700 transition active:scale-95 text-xs font-semibold">
                    <svg class="w-5 h-5 text-[#571724]" fill="none" viewBox="0 0 24 24" stroke="currentColor" id="aegora-mute-icon">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                    </svg>
                    <span id="aegora-mute-label">${labels.mute}</span>
                </button>

                <button type="button" id="aegora-end-call-btn" class="flex flex-col items-center gap-1.5 p-3 px-6 rounded-2xl bg-[#571724] hover:bg-[#46111C] text-white transition active:scale-95 text-xs font-semibold shadow-md">
                    <svg class="w-5 h-5 transform rotate-[135deg]" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.01 15.38c-1.23 0-2.42-.2-3.53-.56a.977.977 0 00-1.01.24l-1.57 1.97c-2.83-1.35-5.48-3.9-6.89-6.83l1.95-1.66c.27-.28.35-.67.24-1.02-.37-1.11-.56-2.3-.56-3.53 0-.54-.45-.99-.99-.99H4.19C3.65 3 3 3.24 3 3.99 3 13.28 10.73 21 20.01 21c.71 0 .99-.63.99-1.18v-3.45c0-.54-.45-.99-.99-.99z"/>
                    </svg>
                    <span>${labels.endCall}</span>
                </button>
            </div>
        `;

        document.body.appendChild(overlay);

        const statusEl = document.getElementById('aegora-call-status');
        const transcriptEl = document.getElementById('aegora-call-transcript');
        const orbEl = document.getElementById('aegora-call-orb');
        const muteBtn = document.getElementById('aegora-mute-btn');
        const muteLabel = document.getElementById('aegora-mute-label');
        const endCallBtn = document.getElementById('aegora-end-call-btn');
        const timerEl = document.getElementById('aegora-call-timer');
        const badgeEl = document.getElementById('aegora-voice-badge');

        callTimerInterval = setInterval(() => {
            secondsElapsed++;
            const m = String(Math.floor(secondsElapsed / 60)).padStart(2, '0');
            const s = String(secondsElapsed % 60).padStart(2, '0');
            if (timerEl) timerEl.textContent = `${m}:${s}`;
        }, 1000);

        function setStatus(state, customText) {
            if (!isCallActive) return;
            orbEl.className = 'aegora-voice-orb ' + state;
            if (state === 'speaking') {
                statusEl.textContent = customText || labels.speaking;
            } else if (state === 'thinking') {
                statusEl.textContent = customText || labels.thinking;
            } else {
                statusEl.textContent = customText || labels.listening;
            }
        }

        function stopPlaybackQueue() {
            activeAudioSources.forEach((src) => {
                try {
                    src.stop();
                } catch {}
            });
            activeAudioSources = [];
            if (playbackContext) {
                nextPlayTime = playbackContext.currentTime;
            }
        }

        function playPcmChunk(arrayBuffer, outputSampleRate) {
            if (!isCallActive || !playbackContext) return;
            if (playbackContext.state === 'suspended') {
                playbackContext.resume();
            }

            const int16 = new Int16Array(arrayBuffer);
            if (int16.length === 0) return;

            const float32 = new Float32Array(int16.length);
            for (let i = 0; i < int16.length; i++) {
                float32[i] = int16[i] / 32768;
            }

            const audioBuffer = playbackContext.createBuffer(1, float32.length, outputSampleRate);
            audioBuffer.getChannelData(0).set(float32);

            const source = playbackContext.createBufferSource();
            source.buffer = audioBuffer;
            source.connect(playbackContext.destination);

            const now = playbackContext.currentTime;
            if (nextPlayTime < now) {
                nextPlayTime = now;
            }

            source.start(nextPlayTime);
            nextPlayTime += audioBuffer.duration;
            activeAudioSources.push(source);

            source.onended = () => {
                activeAudioSources = activeAudioSources.filter((s) => s !== source);
                if (activeAudioSources.length === 0 && isCallActive && usingDeepgram && !isMuted) {
                    setStatus('listening');
                }
            };
        }

        function cleanupAudio() {
            stopPlaybackQueue();

            if (captureProcessor) {
                try { captureProcessor.disconnect(); } catch {}
                captureProcessor = null;
            }
            if (captureSource) {
                try { captureSource.disconnect(); } catch {}
                captureSource = null;
            }
            if (captureContext) {
                try { captureContext.close(); } catch {}
                captureContext = null;
            }
            if (playbackContext) {
                try { playbackContext.close(); } catch {}
                playbackContext = null;
            }
            if (mediaStream) {
                mediaStream.getTracks().forEach((t) => t.stop());
                mediaStream = null;
            }
            if (ws) {
                try { ws.close(); } catch {}
                ws = null;
            }
        }

        function endCall() {
            if (!isCallActive) return;
            isCallActive = false;

            clearInterval(callTimerInterval);
            document.removeEventListener('keydown', handleEscKey);
            window.removeEventListener('aegora:assistant-reply', handleAssistantReply);

            cleanupAudio();

            if (callRecognition) {
                try {
                    callRecognition.abort();
                } catch {}
                callRecognition = null;
            }

            if ('speechSynthesis' in window) {
                window.speechSynthesis.cancel();
            }

            if (overlay && overlay.parentNode) {
                overlay.parentNode.removeChild(overlay);
            }
        }

        function handleEscKey(e) {
            if (e.key === 'Escape') {
                endCall();
            }
        }
        document.addEventListener('keydown', handleEscKey);
        endCallBtn.addEventListener('click', endCall);

        muteBtn.addEventListener('click', () => {
            isMuted = !isMuted;
            muteLabel.textContent = isMuted ? labels.unmute : labels.mute;
            if (isMuted) {
                muteBtn.classList.add('bg-stone-300');
                if (!usingDeepgram && callRecognition) {
                    try { callRecognition.abort(); } catch {}
                }
                setStatus('listening', labels.muted);
            } else {
                muteBtn.classList.remove('bg-stone-300');
                if (usingDeepgram) {
                    setStatus('listening');
                } else {
                    startCallListening();
                }
            }
        });

        async function startDeepgramVoiceAgent(configData) {
            const settings = configData.settings;
            const inputRate = settings?.audio?.input?.sample_rate || 48000;
            const outputRate = settings?.audio?.output?.sample_rate || 24000;

            try {
                mediaStream = await navigator.mediaDevices.getUserMedia({
                    audio: {
                        channelCount: 1,
                        echoCancellation: true,
                        noiseSuppression: true,
                        autoGainControl: true,
                    },
                });
            } catch {
                alert(labels.micDenied);
                endCall();
                return;
            }

            if (!isCallActive) return;

            if (!playbackContext && AudioCtx) {
                playbackContext = new AudioCtx({ sampleRate: outputRate });
            }
            if (playbackContext && playbackContext.state === 'suspended') {
                await playbackContext.resume().catch(() => {});
            }
            captureContext = new AudioCtx();

            ws = new WebSocket(configData.ws_url, [configData.auth_type || 'token', configData.token]);
            ws.binaryType = 'arraybuffer';

            let settingsApplied = false;

            ws.onopen = () => {
                if (!isCallActive) return;
                ws.send(JSON.stringify(settings));
            };

            ws.onmessage = async (event) => {
                if (!isCallActive) return;

                if (event.data instanceof ArrayBuffer) {
                    setStatus('speaking');
                    playPcmChunk(event.data, outputRate);
                    return;
                }

                let msg;
                try {
                    msg = JSON.parse(event.data);
                } catch {
                    return;
                }

                switch (msg.type) {
                    case 'SettingsApplied':
                        settingsApplied = true;
                        usingDeepgram = true;
                        if (badgeEl) badgeEl.textContent = 'Deepgram Flux';
                        setStatus('listening');
                        startMicrophoneStream(inputRate);
                        break;

                    case 'UserStartedSpeaking':
                        stopPlaybackQueue();
                        setStatus('listening');
                        break;

                    case 'AgentThinking':
                        setStatus('thinking');
                        break;

                    case 'AgentStartedSpeaking':
                        setStatus('speaking');
                        break;

                    case 'AgentAudioDone':
                        if (activeAudioSources.length === 0 && !isMuted) {
                            setStatus('listening');
                        }
                        break;

                    case 'ConversationText':
                        if (msg.content) {
                            transcriptEl.textContent = msg.role === 'user' ? `"${msg.content}"` : msg.content;
                            const isUserBooking = msg.role === 'user' && /(booking|pesan|reservasi|book)\s*(kamar|hotel|room|suite)/i.test(msg.content);
                            const isAssistantBooking = msg.role === 'assistant' && /(formulir reservasi|formulir booking|sudah saya buka|sudah dibuka)/i.test(msg.content);
                            if ((isUserBooking || isAssistantBooking) && typeof window.aegoraOpenBookingModal === 'function') {
                                window.aegoraOpenBookingModal();
                            }
                        }
                        break;

                    case 'FunctionCallRequest':
                        await handleDeepgramFunctionCalls(msg);
                        break;

                    case 'Error':
                        console.error('Deepgram Voice Agent error:', msg);
                        if (!settingsApplied) {
                            fallbackToWebSpeech();
                        }
                        break;
                }
            };

            ws.onerror = (err) => {
                console.error('Deepgram WebSocket error:', err);
                if (!settingsApplied && isCallActive) {
                    fallbackToWebSpeech();
                }
            };

            ws.onclose = (ev) => {
                if (!settingsApplied && isCallActive) {
                    console.warn('Deepgram WebSocket closed before SettingsApplied:', ev.code, ev.reason);
                    fallbackToWebSpeech();
                } else if (isCallActive && usingDeepgram) {
                    endCall();
                }
            };
        }

        function startMicrophoneStream(targetSampleRate) {
            if (!captureContext || !mediaStream || !isCallActive) return;

            if (captureContext.state === 'suspended') {
                captureContext.resume();
            }

            captureSource = captureContext.createMediaStreamSource(mediaStream);
            captureProcessor = captureContext.createScriptProcessor(4096, 1, 1);

            captureProcessor.onaudioprocess = (e) => {
                if (!isCallActive || isMuted || !ws || ws.readyState !== WebSocket.OPEN) return;
                const inputData = e.inputBuffer.getChannelData(0);
                const downsampled = downsampleBuffer(inputData, captureContext.sampleRate, targetSampleRate);
                const pcm16 = float32ToInt16(downsampled);
                ws.send(pcm16.buffer);
            };

            captureSource.connect(captureProcessor);
            captureProcessor.connect(captureContext.destination);
        }

        async function handleDeepgramFunctionCalls(msg) {
            const functions = msg.functions || (msg.function_call_id ? [msg] : []);
            const sessionId = localStorage.getItem('aegora_session_id') || '';

            for (const fn of functions) {
                const fnId = fn.id || fn.function_call_id;
                const fnName = fn.name || fn.function_name;
                let parsedArgs = {};
                try {
                    parsedArgs = typeof fn.arguments === 'string' ? JSON.parse(fn.arguments) : (fn.arguments || {});
                } catch {}

                if (fnName === 'open_booking_form' && typeof window.aegoraOpenBookingModal === 'function') {
                    window.aegoraOpenBookingModal();
                }

                let resultPayload = { error: 'Execution failed' };
                try {
                    const res = await window.axios.post('/api/voice/function-call', {
                        name: fnName,
                        arguments: parsedArgs,
                        session_id: sessionId,
                    });
                    resultPayload = res.data?.result || res.data;

                    if ((fnName === 'open_booking_form' || resultPayload?.ui_action === 'open_booking_modal') && typeof window.aegoraOpenBookingModal === 'function') {
                        window.aegoraOpenBookingModal();
                    }
                } catch (err) {
                    resultPayload = { error: err?.message || 'Function call error' };
                }

                if (ws && ws.readyState === WebSocket.OPEN) {
                    ws.send(JSON.stringify({
                        type: 'FunctionCallResponse',
                        id: fnId,
                        name: fnName,
                        content: JSON.stringify(resultPayload),
                    }));
                }
            }
        }

        function fallbackToWebSpeech() {
            cleanupAudio();
            usingDeepgram = false;
            if (!SpeechRecognition) {
                alert(isEn ? 'Speech recognition is not supported in this browser.' : 'Browser Anda tidak mendukung fitur pengenalan suara.');
                endCall();
                return;
            }
            if (badgeEl) badgeEl.textContent = 'HD Voice';
            startCallListening();
        }

        function handleAssistantReply(event) {
            if (!isCallActive || usingDeepgram) return;

            const assistantData = event.detail;
            const rawContent = assistantData?.content || '';
            const cleanContent = stripMarkdown(rawContent);

            if (assistantData?.special_action?.type === 'booking_form' && typeof window.aegoraOpenBookingModal === 'function') {
                window.aegoraOpenBookingModal();
            }

            transcriptEl.textContent = cleanContent;
            speakReply(cleanContent);
        }
        window.addEventListener('aegora:assistant-reply', handleAssistantReply);

        function startCallListening() {
            if (!isCallActive || isMuted || usingDeepgram) return;

            setStatus('listening');

            try {
                callRecognition = new SpeechRecognition();
                callRecognition.continuous = false;
                callRecognition.interimResults = true;
                callRecognition.lang = getActiveLocale();

                let finalTranscript = '';

                callRecognition.onresult = (event) => {
                    for (let i = event.resultIndex; i < event.results.length; i++) {
                        const transcript = event.results[i][0].transcript;
                        if (event.results[i].isFinal) {
                            finalTranscript = transcript;
                        } else {
                            transcriptEl.textContent = `"${transcript}"`;
                        }
                    }
                };

                callRecognition.onerror = (e) => {
                    if (e.error === 'not-allowed') {
                        alert(labels.micDenied);
                        endCall();
                    }
                };

                callRecognition.onend = () => {
                    if (!isCallActive || usingDeepgram) return;

                    const trimmed = finalTranscript.trim();
                    if (trimmed) {
                        transcriptEl.textContent = `"${trimmed}"`;
                        setStatus('thinking');

                        if (typeof window.aegoraSendMessage === 'function') {
                            window.aegoraSendMessage(trimmed);
                        }
                    } else if (!isMuted) {
                        setTimeout(() => {
                            if (isCallActive && !isMuted && !usingDeepgram) startCallListening();
                        }, 400);
                    }
                };

                callRecognition.start();
            } catch {
                endCall();
            }
        }

        function speakReply(text) {
            if (!isCallActive || usingDeepgram || !('speechSynthesis' in window)) {
                setTimeout(() => {
                    if (isCallActive && !usingDeepgram) startCallListening();
                }, 1000);
                return;
            }

            setStatus('speaking');
            window.speechSynthesis.cancel();

            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = getActiveLocale();
            utterance.rate = 1.0;
            utterance.pitch = 1.0;

            const voices = window.speechSynthesis.getVoices();
            const targetPrefix = utterance.lang.slice(0, 2);
            const matchedVoice = voices.find(v => v.lang && v.lang.startsWith(targetPrefix));
            if (matchedVoice) {
                utterance.voice = matchedVoice;
            }

            utterance.onend = () => {
                if (isCallActive && !usingDeepgram) {
                    setTimeout(() => {
                        if (isCallActive && !isMuted && !usingDeepgram) {
                            startCallListening();
                        }
                    }, 500);
                }
            };

            utterance.onerror = () => {
                if (isCallActive && !usingDeepgram) {
                    setTimeout(() => {
                        if (isCallActive && !isMuted && !usingDeepgram) {
                            startCallListening();
                        }
                    }, 500);
                }
            };

            window.speechSynthesis.speak(utterance);
        }

        try {
            const res = await window.axios.get('/api/voice/settings');
            const configData = res.data?.data;
            if (isCallActive && configData?.enabled && configData?.token) {
                await startDeepgramVoiceAgent(configData);
            } else {
                fallbackToWebSpeech();
            }
        } catch {
            fallbackToWebSpeech();
        }
    }
});
