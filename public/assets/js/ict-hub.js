/**
 * EnriQclassroom — ICT Literacy Learning Hub Interactive Labs & UI
 */

document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // 1. Toggleable Objectives Accordion Buttons
    // -------------------------------------------------------------
    document.querySelectorAll('[data-toggle-target]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-target');
            const panel = targetId ? document.getElementById(targetId) : null;
            if (!panel) return;
            const isHidden = panel.hasAttribute('hidden');
            if (isHidden) {
                panel.removeAttribute('hidden');
                btn.setAttribute('aria-expanded', 'true');
            } else {
                panel.setAttribute('hidden', '');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    });

    // -------------------------------------------------------------
    // 2. Lesson Section 6: Inline Knowledge Check Feedback
    // -------------------------------------------------------------
    document.querySelectorAll('.ict-kc-card').forEach((card) => {
        const checkBtn = card.querySelector('.ict-kc-check-btn');
        const feedbackEl = card.querySelector('.ict-kc-feedback');
        const correctIdx = parseInt(card.getAttribute('data-correct-index') || '-1', 10);
        const explanation = card.getAttribute('data-feedback') || '';

        if (!checkBtn || !feedbackEl) return;

        checkBtn.addEventListener('click', () => {
            const selected = card.querySelector('input[type="radio"]:checked');
            if (!selected) {
                feedbackEl.className = 'alert alert-warning mt-3 ict-kc-feedback';
                feedbackEl.innerHTML = '<div class="alert-body">Please select an option first to check your understanding.</div>';
                feedbackEl.removeAttribute('hidden');
                return;
            }

            const chosenIdx = parseInt(selected.value, 10);
            if (chosenIdx === correctIdx) {
                feedbackEl.className = 'alert alert-success mt-3 ict-kc-feedback';
                feedbackEl.innerHTML = `<div class="alert-body"><strong>Correct!</strong> ${escapeHtml(explanation)}</div>`;
            } else {
                feedbackEl.className = 'alert alert-error mt-3 ict-kc-feedback';
                feedbackEl.innerHTML = `<div class="alert-body"><strong>Not quite.</strong> ${escapeHtml(explanation)}</div>`;
            }
            feedbackEl.removeAttribute('hidden');
        });
    });

    // -------------------------------------------------------------
    // 3. Word Processing Hands-On Formatting Workbench
    // -------------------------------------------------------------
    const wpWorkbench = document.getElementById('wpWorkbench');
    if (wpWorkbench) {
        const previewTitle = document.getElementById('wpPreviewTitle');
        const previewHeading = document.getElementById('wpPreviewHeading');
        const previewList = document.getElementById('wpPreviewList');
        const statusEl = document.getElementById('wpWorkbenchStatus');

        const updateWordWorkbench = () => {
            let applied = 0;
            wpWorkbench.querySelectorAll('[data-wp-format]').forEach((btn) => {
                const key = btn.getAttribute('data-wp-format');
                const hiddenInput = document.getElementById('input_' + key);
                const isActive = btn.getAttribute('aria-pressed') === 'true';
                btn.classList.toggle('is-active', isActive);
                if (hiddenInput) {
                    hiddenInput.value = isActive ? '1' : '';
                }
                if (isActive) applied++;

                if (key === 'fmt_bold' && previewTitle) {
                    previewTitle.style.fontWeight = isActive ? '800' : '400';
                }
                if (key === 'fmt_center' && previewTitle) {
                    previewTitle.style.textAlign = isActive ? 'center' : 'left';
                }
                if (key === 'fmt_heading' && previewHeading) {
                    previewHeading.classList.toggle('styled-heading', isActive);
                }
                if (key === 'fmt_bullets' && previewList) {
                    previewList.classList.toggle('styled-bullets', isActive);
                }
            });

            if (statusEl) {
                statusEl.textContent = `${applied} / 4 Formatting Rules Applied`;
                statusEl.className = applied === 4 ? 'badge badge-success' : 'badge badge-gray';
            }
        };

        wpWorkbench.querySelectorAll('[data-wp-format]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const pressed = btn.getAttribute('aria-pressed') === 'true';
                btn.setAttribute('aria-pressed', pressed ? 'false' : 'true');
                updateWordWorkbench();
            });
        });

        updateWordWorkbench();
    }

    // -------------------------------------------------------------
    // 4. Database Applications Live Query Filter Builder
    // -------------------------------------------------------------
    const dbQueryBuilder = document.getElementById('dbQueryBuilder');
    if (dbQueryBuilder) {
        const gradeSel = document.getElementById('dbQueryGrade');
        const strandSel = document.getElementById('dbQueryStrand');
        const runBtn = document.getElementById('dbRunQueryBtn');
        const resetBtn = document.getElementById('dbResetQueryBtn');
        const rows = dbQueryBuilder.querySelectorAll('tbody tr[data-grade]');
        const sqlReadout = document.getElementById('dbQuerySqlReadout');
        const matchStatus = document.getElementById('dbQueryResultCount');

        const executeQuery = () => {
            const targetGrade = gradeSel ? gradeSel.value : '';
            const targetStrand = strandSel ? strandSel.value : '';
            let visibleCount = 0;

            rows.forEach((tr) => {
                const rowGrade = tr.getAttribute('data-grade') || '';
                const rowStrand = tr.getAttribute('data-strand') || '';
                const gradeOk = !targetGrade || targetGrade === 'ALL' || rowGrade === targetGrade;
                const strandOk = !targetStrand || targetStrand === 'ALL' || rowStrand === targetStrand;
                const match = gradeOk && strandOk;

                tr.style.display = match ? '' : 'none';
                tr.classList.toggle('is-query-match', match && (targetGrade || targetStrand));
                if (match) visibleCount++;
            });

            if (matchStatus) {
                matchStatus.textContent = `Query Output: ${visibleCount} matching record${visibleCount === 1 ? '' : 's'} found`;
            }
            if (sqlReadout) {
                const conds = [];
                if (targetGrade && targetGrade !== 'ALL') conds.push(`Grade_Level = '${targetGrade}'`);
                if (targetStrand && targetStrand !== 'ALL') conds.push(`Strand = '${targetStrand}'`);
                sqlReadout.textContent = conds.length > 0
                    ? `SELECT Student_ID, Full_Name, Grade_Level, Strand FROM SHS_Students WHERE ${conds.join(' AND ')};`
                    : `SELECT Student_ID, Full_Name, Grade_Level, Strand FROM SHS_Students;`;
            }
        };

        if (runBtn) {
            runBtn.addEventListener('click', executeQuery);
        }
        if (gradeSel) {
            gradeSel.addEventListener('change', executeQuery);
        }
        if (strandSel) {
            strandSel.addEventListener('change', executeQuery);
        }
        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                if (gradeSel) gradeSel.value = '';
                if (strandSel) strandSel.value = '';
                executeQuery();
            });
        }

        executeQuery();
    }

    // -------------------------------------------------------------
    // 5. Web Designing Mini VS Code & Live Preview Lab
    // -------------------------------------------------------------
    const webStudio = document.getElementById('webStudioLab');
    if (webStudio) {
        const htmlToggle = document.getElementById('toggleLayerHtml');
        const cssToggle = document.getElementById('toggleLayerCss');
        const jsToggle = document.getElementById('toggleLayerJs');
        const viewportBtns = webStudio.querySelectorAll('[data-viewport-mode]');
        const previewFrame = document.getElementById('webLivePreviewFrame');
        const previewActionBtn = document.getElementById('webPreviewCta');
        const previewNotice = document.getElementById('webPreviewJsStatus');
        const viewportInput = document.getElementById('input_viewport_tested');
        const viewportBadge = document.getElementById('webViewportBadge');

        const syncStudio = () => {
            const hasHtml = htmlToggle ? htmlToggle.checked : true;
            const hasCss = cssToggle ? cssToggle.checked : false;
            const hasJs = jsToggle ? jsToggle.checked : false;

            if (previewFrame) {
                previewFrame.classList.toggle('has-html', hasHtml);
                previewFrame.classList.toggle('has-css', hasCss);
                previewFrame.classList.toggle('has-js', hasJs);
            }

            const emptyState = document.getElementById('webPreviewEmpty');
            const renderedContent = document.getElementById('webPreviewContent');
            if (emptyState && renderedContent) {
                emptyState.style.display = hasHtml ? 'none' : 'block';
                renderedContent.style.display = hasHtml ? 'block' : 'none';
            }
            if (previewNotice && !hasJs) {
                previewNotice.textContent = 'JavaScript layer disabled — button clicks are inactive.';
            } else if (previewNotice && hasJs) {
                previewNotice.textContent = 'JavaScript layer active — click "Join ICT Club" above to test!';
            }
        };

        [htmlToggle, cssToggle, jsToggle].forEach((chk) => {
            if (chk) chk.addEventListener('change', syncStudio);
        });

        viewportBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.getAttribute('data-viewport-mode') || 'desktop';
                viewportBtns.forEach((b) => b.classList.toggle('is-active', b === btn));
                if (previewFrame) {
                    previewFrame.classList.toggle('is-mobile-viewport', mode === 'mobile');
                }
                if (viewportInput && mode === 'mobile') {
                    viewportInput.value = '1';
                    if (viewportBadge) {
                        viewportBadge.textContent = '✓ Mobile Tested';
                        viewportBadge.className = 'badge badge-success';
                    }
                }
            });
        });

        if (previewActionBtn && previewNotice) {
            previewActionBtn.addEventListener('click', () => {
                if (jsToggle && jsToggle.checked) {
                    previewNotice.textContent = 'JS Event Triggered: Registration preview opened cleanly!';
                    previewNotice.style.color = 'var(--success-text)';
                } else {
                    previewNotice.textContent = 'Enable the JavaScript layer checkbox to make this button interactive.';
                    previewNotice.style.color = 'var(--warning-text)';
                }
            });
        }

        // Code tab switcher inside simulated VS Code editor
        webStudio.querySelectorAll('[data-vscode-tab]').forEach((tabBtn) => {
            tabBtn.addEventListener('click', () => {
                const target = tabBtn.getAttribute('data-vscode-tab');
                webStudio.querySelectorAll('[data-vscode-tab]').forEach((t) => t.classList.toggle('is-active', t === tabBtn));
                webStudio.querySelectorAll('[data-vscode-pane]').forEach((pane) => {
                    const match = pane.getAttribute('data-vscode-pane') === target;
                    pane.style.display = match ? 'block' : 'none';
                });
            });
        });

        syncStudio();
    }

    // -------------------------------------------------------------
    // 6. Module Assessment Live Completion Progress Bar
    // -------------------------------------------------------------
    const assessForm = document.getElementById('ictAssessmentForm');
    const assessFill = document.getElementById('ictAssessProgressFill');
    const assessLabel = document.getElementById('ictAssessProgressLabel');
    if (assessForm && assessFill && assessLabel) {
        const totalQuestions = parseInt(assessForm.getAttribute('data-total-questions') || '0', 10);
        const updateAssessmentBar = () => {
            const answered = new Set();
            assessForm.querySelectorAll('input[type="radio"]:checked').forEach((el) => answered.add(el.name));
            assessForm.querySelectorAll('input[type="text"]').forEach((el) => {
                if (el.value.trim() !== '') answered.add(el.name);
            });
            const count = answered.size;
            const pct = totalQuestions > 0 ? Math.round((count / totalQuestions) * 100) : 0;
            assessFill.style.width = `${pct}%`;
            assessLabel.textContent = `${count} / ${totalQuestions} Answered`;
        };
        assessForm.addEventListener('change', updateAssessmentBar);
        assessForm.addEventListener('input', updateAssessmentBar);
        updateAssessmentBar();
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }
});
