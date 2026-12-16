<style>
    .shadcn-select-wrap {
        position: relative;
        width: 100%;
    }
    .shadcn-select-native {
        position: absolute !important;
        inset: 0 !important;
        width: 100% !important;
        height: 100% !important;
        opacity: 0 !important;
        pointer-events: none !important;
        z-index: -1 !important;
    }
    .shadcn-select-trigger {
        width: 100%;
        min-height: 40px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.5rem 0.85rem;
        font-size: 0.9rem;
        line-height: 1.4;
        color: #1F1626;
        background-color: #ffffff;
        border: 1px solid #D8D2E3;
        border-radius: 0.6rem;
        box-shadow: 0 1px 2px rgba(15, 6, 23, 0.04);
        cursor: pointer;
        text-align: left;
        transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
    }
    .shadcn-select-trigger:hover {
        border-color: #B794F4;
        background-color: #FCFAFE;
    }
    .shadcn-select-trigger:focus,
    .shadcn-select-wrap.is-open .shadcn-select-trigger {
        outline: none;
        border-color: #6B2D8C;
        box-shadow: 0 0 0 3px rgba(107, 45, 140, 0.15);
    }
    .shadcn-select-value {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        flex: 1 1 auto;
    }
    .shadcn-select-value.is-placeholder {
        color: #6B7280;
    }
    .shadcn-select-chevron {
        flex-shrink: 0;
        color: #6B7280;
        font-size: 0.85rem;
        transition: transform 0.18s ease;
    }
    .shadcn-select-wrap.is-open .shadcn-select-chevron {
        transform: rotate(180deg);
        color: #6B2D8C;
    }
    .shadcn-select-content {
        position: absolute;
        left: 0;
        right: 0;
        top: calc(100% + 5px);
        z-index: 1055;
        background: #ffffff;
        border: 1px solid #E5DFF0;
        border-radius: 0.65rem;
        padding: 0.3rem;
        box-shadow: 0 10px 28px rgba(36, 8, 53, 0.14), 0 2px 6px rgba(0, 0, 0, 0.05);
        max-height: 260px;
        overflow-y: auto;
        opacity: 0;
        transform: translateY(-4px) scale(0.985);
        pointer-events: none;
        transition: opacity 0.14s ease, transform 0.14s ease;
    }
    .shadcn-select-wrap.is-open .shadcn-select-content {
        opacity: 1;
        transform: translateY(0) scale(1);
        pointer-events: auto;
    }
    .shadcn-select-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        width: 100%;
        padding: 0.48rem 0.65rem;
        font-size: 0.875rem;
        color: #1F1626;
        border: 0;
        background: transparent;
        border-radius: 0.42rem;
        text-align: left;
        cursor: pointer;
        transition: background-color 0.12s ease, color 0.12s ease;
    }
    .shadcn-select-item:hover:not(:disabled),
    .shadcn-select-item:focus-visible:not(:disabled) {
        outline: none;
        background-color: #F3E8FF;
        color: #4C1D95;
    }
    .shadcn-select-item.is-selected {
        background-color: #FAF5FF;
        color: #6B2D8C;
        font-weight: 600;
    }
    .shadcn-select-item:disabled {
        opacity: 0.48;
        cursor: not-allowed;
    }
    .shadcn-select-check {
        font-size: 0.85rem;
        color: #6B2D8C;
        opacity: 0;
        flex-shrink: 0;
    }
    .shadcn-select-item.is-selected .shadcn-select-check {
        opacity: 1;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selects = document.querySelectorAll('select.js-shadcn-select');
    if (!selects.length) return;

    function closeAll(exceptWrap = null) {
        document.querySelectorAll('.shadcn-select-wrap.is-open').forEach(w => {
            if (w !== exceptWrap) {
                w.classList.remove('is-open');
                const trig = w.querySelector('.shadcn-select-trigger');
                if (trig) trig.setAttribute('aria-expanded', 'false');
            }
        });
    }

    selects.forEach(select => {
        if (select.dataset.shadcnInit === '1') return;
        select.dataset.shadcnInit = '1';

        const wrap = document.createElement('div');
        wrap.className = 'shadcn-select-wrap';
        select.parentNode.insertBefore(wrap, select);
        wrap.appendChild(select);
        select.classList.add('shadcn-select-native');
        select.tabIndex = -1;

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'shadcn-select-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const valueSpan = document.createElement('span');
        valueSpan.className = 'shadcn-select-value';

        const chevron = document.createElement('i');
        chevron.className = 'bi bi-chevron-down shadcn-select-chevron';

        trigger.appendChild(valueSpan);
        trigger.appendChild(chevron);

        const content = document.createElement('div');
        content.className = 'shadcn-select-content';
        content.setAttribute('role', 'listbox');

        wrap.appendChild(trigger);
        wrap.appendChild(content);

        function renderOptions() {
            content.innerHTML = '';
            const selectedOpt = select.options[select.selectedIndex];
            valueSpan.textContent = selectedOpt ? selectedOpt.textContent : (select.getAttribute('placeholder') || 'Pilih...');
            valueSpan.classList.toggle('is-placeholder', !selectedOpt || selectedOpt.value === '');

            Array.from(select.options).forEach(opt => {
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'shadcn-select-item' + (opt.selected ? ' is-selected' : '');
                item.setAttribute('role', 'option');
                item.setAttribute('aria-selected', opt.selected ? 'true' : 'false');
                if (opt.disabled) item.disabled = true;

                const lbl = document.createElement('span');
                lbl.textContent = opt.textContent;

                const chk = document.createElement('i');
                chk.className = 'bi bi-check2 shadcn-select-check';

                item.appendChild(lbl);
                item.appendChild(chk);

                item.addEventListener('click', () => {
                    if (opt.disabled) return;
                    select.value = opt.value;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    renderOptions();
                    closeAll();
                    trigger.focus();
                });

                content.appendChild(item);
            });
        }

        renderOptions();

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const willOpen = !wrap.classList.contains('is-open');
            closeAll(wrap);
            wrap.classList.toggle('is-open', willOpen);
            trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        });

        trigger.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeAll();
            } else if (e.key === 'ArrowDown' || e.key === 'Enter' || e.key === ' ') {
                if (!wrap.classList.contains('is-open')) {
                    e.preventDefault();
                    closeAll(wrap);
                    wrap.classList.add('is-open');
                    trigger.setAttribute('aria-expanded', 'true');
                }
            }
        });

        // Sync if changed programmatically (e.g., selectRecommendedYear)
        select.addEventListener('change', renderOptions);
    });

    document.addEventListener('click', () => closeAll());
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAll();
    });
});
</script>
