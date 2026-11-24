/**
 * EnriKlassroom Interactive Activities
 * Provides client-side active learning simulations: Component Match, Shortcut Trainer, and Diagnostic Challenge
 */

document.addEventListener('DOMContentLoaded', () => {

    // -------------------------------------------------------------
    // 1. Component Match Challenge
    // -------------------------------------------------------------
    const matchData = [
        { id: 'cpu', name: 'CPU (Processor)', target: 'The primary brain that executes arithmetic and logic instructions' },
        { id: 'ram', name: 'RAM (Memory)', target: 'Fast, volatile primary storage for currently running programs' },
        { id: 'mobo', name: 'Motherboard', target: 'Central circuit board connecting all expansion cards and ports' },
        { id: 'gpu', name: 'GPU (Graphics Card)', target: 'Specialized processor computing parallel visual and 3D frames' },
        { id: 'ssd', name: 'M.2 NVMe SSD', target: 'High-speed solid-state flash drive connected via PCIe lanes' },
        { id: 'psu', name: 'Power Supply (PSU)', target: 'Converts wall AC voltage into clean, regulated DC voltage rails' }
    ];

    const partList = document.getElementById('partList');
    const targetList = document.getElementById('targetList');
    const matchScore = document.getElementById('matchScore');
    const matchFeedback = document.getElementById('matchFeedback');

    if (partList && targetList) {
        let selectedPart = null;
        let matchedCount = 0;
        let activeErrorTimer = null;
        let activeErrorCard = null;

        const clearErrorHighlight = () => {
            if (activeErrorTimer) {
                clearTimeout(activeErrorTimer);
                activeErrorTimer = null;
            }
            if (activeErrorCard && !activeErrorCard.disabled) {
                activeErrorCard.style.backgroundColor = '';
                activeErrorCard.style.borderColor = '';
            }
            activeErrorCard = null;
        };

        // Shuffle targets
        const shuffledTargets = [...matchData].sort(() => 0.5 - Math.random());

        // Render parts
        matchData.forEach(item => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-secondary btn-choice';
            btn.textContent = item.name;
            btn.dataset.id = item.id;

            btn.addEventListener('click', () => {
                clearErrorHighlight();
                document.querySelectorAll('#partList .btn').forEach(b => b.classList.remove('btn-primary'));
                btn.classList.add('btn-primary');
                selectedPart = item.id;
                matchFeedback.className = 'alert alert-info mb-6';
                matchFeedback.innerHTML = `<div class="alert-body">Selected: <strong>${item.name}</strong>. Now select its matching function description on the right.</div>`;
            });

            partList.appendChild(btn);
        });

        // Render target definition slots
        shuffledTargets.forEach(item => {
            const card = document.createElement('button');
            card.type = 'button';
            card.className = 'btn btn-secondary btn-choice';
            card.style.fontWeight = '400';
            card.dataset.targetId = item.id;
            card.textContent = item.target;

            card.addEventListener('click', () => {
                if (card.disabled) return;
                clearErrorHighlight();

                if (!selectedPart) {
                    matchFeedback.className = 'alert alert-warning mb-6';
                    matchFeedback.innerHTML = '<div class="alert-body">Please select a hardware component from the left list first.</div>';
                    return;
                }

                if (selectedPart === item.id) {
                    // Match succeeded
                    card.style.backgroundColor = 'var(--success-bg)';
                    card.style.borderColor = 'var(--success)';
                    card.style.color = 'var(--success-text)';
                    card.innerHTML = `<span><strong style="display:block;">Matched Correctly</strong>${item.target}</span>`;
                    card.disabled = true;

                    const matchedBtn = document.querySelector(`#partList .btn[data-id="${selectedPart}"]`);
                    if (matchedBtn) {
                        matchedBtn.disabled = true;
                        matchedBtn.classList.remove('btn-primary');
                    }

                    selectedPart = null;
                    matchedCount++;
                    if (matchScore) matchScore.textContent = `${matchedCount} / ${matchData.length}`;

                    if (matchedCount === matchData.length) {
                        matchFeedback.className = 'alert alert-success mb-6';
                        matchFeedback.innerHTML = '<div class="alert-body"><strong>Complete:</strong> You successfully matched all 6 PC hardware components.</div>';
                    } else {
                        matchFeedback.className = 'alert alert-success mb-6';
                        matchFeedback.innerHTML = '<div class="alert-body">Correct match. Select the next component to continue.</div>';
                    }
                } else {
                    // Match failed
                    card.style.backgroundColor = 'var(--error-bg)';
                    card.style.borderColor = 'var(--error)';
                    activeErrorCard = card;
                    matchFeedback.className = 'alert alert-error mb-6';
                    matchFeedback.innerHTML = '<div class="alert-body">Incorrect match. Review that component\'s function and try again.</div>';
                    activeErrorTimer = setTimeout(() => {
                        if (!card.disabled) {
                            card.style.backgroundColor = '';
                            card.style.borderColor = '';
                        }
                        if (activeErrorCard === card) {
                            activeErrorCard = null;
                            activeErrorTimer = null;
                        }
                    }, 1000);
                }
            });

            targetList.appendChild(card);
        });
    }

    // -------------------------------------------------------------
    // 2. Keyboard Shortcut Trainer
    // -------------------------------------------------------------
    const shortcutChallenges = [
        { prompt: 'Undo the last action', key: 'z', display: 'Ctrl + Z' },
        { prompt: 'Copy selected text or file', key: 'c', display: 'Ctrl + C' },
        { prompt: 'Paste from clipboard', key: 'v', display: 'Ctrl + V' },
        { prompt: 'Save the current document', key: 's', display: 'Ctrl + S' },
        { prompt: 'Find text within a page or file', key: 'f', display: 'Ctrl + F' }
    ];

    let currentShortcutIdx = 0;
    let shortcutLocked = false;
    let shortcutAdvanceTimer = null;
    const shortcutPrompt = document.getElementById('shortcutPrompt');
    const shortcutStatus = document.getElementById('shortcutStatus');
    const nextShortcutBtn = document.getElementById('nextShortcut');

    if (shortcutPrompt && shortcutStatus) {
        function showShortcutPrompt() {
            const current = shortcutChallenges[currentShortcutIdx];
            shortcutPrompt.textContent = current.prompt;
            shortcutStatus.innerHTML = '<span style="color: var(--text-light-muted);">Press the key combination on your keyboard...</span>';
        }

        window.addEventListener('keydown', (e) => {
            if (!shortcutPrompt || e.repeat || shortcutLocked) return;
            const current = shortcutChallenges[currentShortcutIdx];

            if (e.ctrlKey && e.key.toLowerCase() === current.key) {
                e.preventDefault();
                shortcutLocked = true;
                shortcutStatus.innerHTML = `<span style="color: #34d399; font-weight: 700;">Correct (${current.display})</span>`;
                shortcutAdvanceTimer = setTimeout(() => {
                    shortcutAdvanceTimer = null;
                    shortcutLocked = false;
                    currentShortcutIdx = (currentShortcutIdx + 1) % shortcutChallenges.length;
                    showShortcutPrompt();
                }, 1000);
            }
        });

        if (nextShortcutBtn) {
            nextShortcutBtn.addEventListener('click', () => {
                if (shortcutAdvanceTimer) {
                    clearTimeout(shortcutAdvanceTimer);
                    shortcutAdvanceTimer = null;
                }
                shortcutLocked = false;
                currentShortcutIdx = (currentShortcutIdx + 1) % shortcutChallenges.length;
                showShortcutPrompt();
            });
        }

        showShortcutPrompt();
    }

    // -------------------------------------------------------------
    // 3. Hardware Diagnostic Scenario Simulator
    // -------------------------------------------------------------
    const diagChoiceA = document.getElementById('diagChoiceA');
    const diagChoiceB = document.getElementById('diagChoiceB');
    const diagResult = document.getElementById('diagResult');

    if (diagChoiceA && diagChoiceB && diagResult) {
        diagChoiceA.addEventListener('click', () => {
            diagResult.className = 'alert alert-error mt-4';
            diagResult.style.display = 'flex';
            diagResult.innerHTML = '<div class="alert-body"><strong>Incorrect Step:</strong> Immediately replacing the power supply without testing connections or checking motherboard debug LEDs violates systematic troubleshooting rules.</div>';
        });

        diagChoiceB.addEventListener('click', () => {
            diagResult.className = 'alert alert-success mt-4';
            diagResult.style.display = 'flex';
            diagResult.innerHTML = '<div class="alert-body"><strong>Correct Diagnosis:</strong> Checking motherboard debug LEDs and reseating memory sticks in dual-channel slots A2 and B2 is the proper non-destructive initial step for a DRAM boot failure.</div>';
        });
    }
});
