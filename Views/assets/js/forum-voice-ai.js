document.addEventListener('DOMContentLoaded', () => {
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

    document.querySelectorAll('.js-voice-widget').forEach((widget) => {
        const btnVoice = widget.querySelector('.js-btn-voice');
        const btnAi = widget.querySelector('.js-btn-ai');
        // Si l'élément de statut manque dans le HTML, on évite l'erreur JS
        const statusEl = widget.querySelector('.js-voice-status') || document.createElement('span');
        const textarea = document.querySelector(widget.dataset.targetTextarea);
        const selectType = widget.dataset.targetType
            ? document.querySelector(widget.dataset.targetType)
            : null;
        const healthNotice = widget.querySelector('.js-ai-notice');
        const contexte = widget.dataset.contexte || 'post';
        // Chemin du contrôleur : modifiable depuis le HTML avec data-ai-url="..."
        const aiUrl = widget.dataset.aiUrl || '../../Controllers/front/ForumAiController.php';

        if (!btnVoice || !btnAi || !textarea) return;

        let recognition = null;
        let isListening = false;
        let finalTranscript = '';

        const syncAiButton = () => {
            btnAi.disabled = isListening || textarea.value.trim().length === 0;
        };

        if (!SpeechRecognition) {
            btnVoice.disabled = true;
            statusEl.textContent = "Reconnaissance vocale non supportée (utilisez Chrome ou Edge).";
        } else {
            recognition = new SpeechRecognition();
            recognition.lang = 'fr-FR';
            recognition.interimResults = true;
            recognition.continuous = true;

            recognition.onstart = () => {
                isListening = true;
                finalTranscript = textarea.value.trim() ? textarea.value.trim() + ' ' : '';
                btnVoice.textContent = "⏹ Arrêter l'écoute";
                btnVoice.classList.remove('btn-outline-primary');
                btnVoice.classList.add('btn-danger');
                statusEl.textContent = "Écoute en cours... parlez clairement.";
                syncAiButton();
            };

            recognition.onresult = (event) => {
                let interim = '';
                for (let i = event.resultIndex; i < event.results.length; i++) {
                    const chunk = event.results[i][0].transcript;
                    if (event.results[i].isFinal) {
                        finalTranscript += chunk.trim() + ' ';
                    } else {
                        interim += chunk;
                    }
                }
                textarea.value = (finalTranscript + interim).trim();
                syncAiButton();
            };

            recognition.onerror = (event) => {
                if (event.error === 'not-allowed') {
                    statusEl.textContent = "Micro bloqué : autorisez-le dans le navigateur.";
                } else if (event.error === 'no-speech') {
                    statusEl.textContent = "Aucune voix détectée.";
                } else if (event.error !== 'aborted') {
                    statusEl.textContent = "Erreur micro : " + event.error;
                }
            };

            recognition.onend = () => {
                isListening = false;
                btnVoice.textContent = "🎤 Analyse vocale";
                btnVoice.classList.remove('btn-danger');
                btnVoice.classList.add('btn-outline-primary');
                syncAiButton();

                if (textarea.value.trim()) {
                    statusEl.textContent = "Dictée terminée. Analyse IA en cours...";
                    btnAi.click();
                } else if (!statusEl.textContent.startsWith('Micro bloqué') &&
                           !statusEl.textContent.startsWith('Aucune voix')) {
                    statusEl.textContent = "Écoute arrêtée.";
                }
            };

            btnVoice.addEventListener('click', () => {
                if (!isListening) {
                    recognition.start();
                } else {
                    recognition.stop();
                }
            });
        }

        textarea.addEventListener('input', syncAiButton);

        btnAi.addEventListener('click', async () => {
            const texteBrut = textarea.value.trim();
            if (!texteBrut) return;

            btnAi.disabled = true;
            btnVoice.disabled = Boolean(SpeechRecognition);
            statusEl.textContent = "Analyse et rédaction par l'IA...";
            if (healthNotice) healthNotice.classList.add('d-none');

            try {
                const res = await fetch(aiUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        texte: texteBrut,
                        contexte: contexte
                    })
                });

                const data = await res.json();
                if (res.ok && data.success && data.texte_formate) {
                    textarea.value = data.texte_formate;
                    if (selectType && contexte === 'post' &&
                        (data.type_suggere === 'question' || data.type_suggere === 'information')) {
                        selectType.value = data.type_suggere;
                    }
                    if (data.alerte_prudence && healthNotice) {
                        healthNotice.textContent = data.alerte_prudence;
                        healthNotice.classList.remove('d-none');
                    }
                    statusEl.textContent = data.source === 'ia'
                        ? "Texte rédigé par l'IA (vérifiez avant publication)."
                        : "Texte nettoyé automatiquement (IA indisponible) — vérifiez avant publication.";
                } else {
                    statusEl.textContent = data.message || "Impossible d'analyser le texte.";
                }
            } catch (err) {
                statusEl.textContent = "Erreur de communication avec le service IA.";
            } finally {
                btnVoice.disabled = !SpeechRecognition;
                syncAiButton();
            }
        });
    });
});