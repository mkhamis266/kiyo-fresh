(() => {
    const guide = document.querySelector('[data-kiyo-guide]');
    if (!guide) return;

    const materials = [...guide.querySelectorAll('[data-material]')];
    const panels = [...guide.querySelectorAll('[data-material-panel]')];
    const tools = [...guide.querySelectorAll('[data-material-tools]')];
    materials.forEach((button) => {
        button.addEventListener('click', () => {
            materials.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
            panels.forEach((panel) => {
                panel.hidden = panel.dataset.materialPanel !== button.dataset.material;
            });
            tools.forEach((item) => {
                item.hidden = item.dataset.materialTools !== button.dataset.material;
            });
        });
    });

    const formatter = new Intl.NumberFormat(document.documentElement.lang || undefined);
    panels.forEach((panel) => {
        const steps = [...panel.querySelectorAll('[data-step]')];
        if (!steps.length) return;

        const key = `kiyo-guide:v1:${panel.dataset.materialPanel}`;
        const progress = panel.querySelector('progress');
        const label = panel.querySelector('[data-progress-text]');
        const complete = panel.querySelector('[data-complete]');
        const reset = panel.querySelector('[data-reset]');

        const render = () => {
            const checked = steps.filter((step) => step.checked);
            progress.value = checked.length;
            label.textContent = label.dataset.label
                .replace('%1$s', formatter.format(checked.length))
                .replace('%2$s', formatter.format(steps.length));
            complete.hidden = checked.length !== steps.length;
            return checked.map((step) => step.dataset.step);
        };

        const save = () => {
            const checked = render();
            try {
                if (checked.length) localStorage.setItem(key, JSON.stringify(checked));
                else localStorage.removeItem(key);
            } catch {
                // The checklist remains usable when storage is unavailable.
            }
        };

        try {
            const saved = JSON.parse(localStorage.getItem(key) || '[]');
            if (Array.isArray(saved)) {
                steps.forEach((step) => { step.checked = saved.includes(step.dataset.step); });
            }
        } catch {
            // Ignore malformed progress or unavailable storage.
        }
        render();
        steps.forEach((step) => step.addEventListener('change', save));
        reset.addEventListener('click', () => {
            steps.forEach((step) => { step.checked = false; });
            save();
            steps[0].focus();
        });
    });

    const header = document.querySelector('.site-header');
    if (header && window.ResizeObserver) {
        const observer = new ResizeObserver(() => {
            const height = header.getBoundingClientRect().height;
            const top = Number.parseFloat(getComputedStyle(header).top) || 0;
            guide.style.setProperty('--kiyo-guide-sticky-top', `${Math.ceil(height + top)}px`);
        });
        observer.observe(header);
    }
})();
