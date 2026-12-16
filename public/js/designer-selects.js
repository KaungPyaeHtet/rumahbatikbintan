// Keep native selects as the source of values and no-JavaScript fallback.
export function enhanceDesignerSelects(selects, { doc = document, win = window, idPrefix = 'designerSelect', classPrefix = 'designer-select' } = {}) {
    if (!selects.length) return { sync() {}, close() {} };
    const menu = doc.createElement('div');
    menu.id = `${idPrefix}Options`;
    menu.className = `${classPrefix}-menu`;
    menu.hidden = true;
    menu.tabIndex = -1;
    menu.setAttribute('role', 'listbox');
    doc.body.append(menu);
    const controls = [];
    let current = null, options = [], active = -1, search = '', searchAt = 0;

    function close(focus = false) {
        if (!current) return;
        const { trigger } = current;
        trigger.setAttribute('aria-expanded', 'false');
        menu.hidden = true;
        menu.removeAttribute('aria-activedescendant');
        current = null;
        if (focus) trigger.focus({ preventScroll: true });
    }

    function position() {
        if (!current) return;
        const rect = current.trigger.getBoundingClientRect();
        const viewport = win.visualViewport;
        const top = viewport?.offsetTop || 0, left = viewport?.offsetLeft || 0;
        const bottom = top + (viewport?.height || win.innerHeight);
        const right = left + (viewport?.width || win.innerWidth);
        if (rect.bottom <= top || rect.top >= bottom) { close(); return; }
        const width = Math.min(rect.width, right - left - 16);
        menu.style.left = `${Math.max(left + 8, Math.min(rect.left, right - width - 8))}px`;
        menu.style.top = `${rect.bottom + 4}px`;
        menu.style.width = `${width}px`;
        menu.style.maxHeight = `${Math.max(40, Math.min(240, bottom - rect.bottom - 12))}px`;
        highlight(active);
    }

    function highlight(index) {
        if (index < 0 || !options[index] || options[index].disabled) return;
        active = index;
        [...menu.children].forEach((item, i) => item.classList.toggle('is-active', i === active));
        menu.setAttribute('aria-activedescendant', menu.children[active].id);
        const item = menu.children[active];
        if (item.offsetTop < menu.scrollTop) menu.scrollTop = item.offsetTop;
        else if (item.offsetTop + item.offsetHeight > menu.scrollTop + menu.clientHeight) menu.scrollTop = item.offsetTop + item.offsetHeight - menu.clientHeight;
    }

    function move(direction) {
        for (let i = active + direction; i >= 0 && i < options.length; i += direction) {
            if (!options[i].disabled) { highlight(i); return; }
        }
    }

    function choose(index) {
        if (!current || !options[index] || options[index].disabled) return;
        const select = current.select;
        const value = options[index].value;
        close(true);
        select.value = value;
        select.dispatchEvent(new win.Event('change', { bubbles: true }));
        sync();
    }

    function render() {
        options = [...current.select.options];
        menu.replaceChildren(...options.map((option, index) => {
            const item = doc.createElement('div');
            item.id = `${idPrefix}Option-${index}`;
            item.className = `${classPrefix}-option`;
            item.textContent = option.textContent;
            item.setAttribute('role', 'option');
            item.setAttribute('aria-selected', String(option.value === current.select.value));
            item.setAttribute('aria-disabled', String(option.disabled));
            item.addEventListener('pointerdown', (event) => event.preventDefault());
            item.addEventListener('click', () => choose(index));
            return item;
        }));
        active = -1;
        const selected = options.findIndex((option) => option.value === current.select.value && !option.disabled);
        highlight(selected >= 0 ? selected : options.findIndex((option) => !option.disabled));
    }

    function open(control, edge = '') {
        if (control.select.disabled) return;
        close();
        const count = control.select.options.length;
        const viewport = win.visualViewport;
        const bottom = (viewport?.offsetTop || 0) + (viewport?.height || win.innerHeight);
        if (bottom - control.trigger.getBoundingClientRect().bottom < Math.min(count * 40 + 16, 160)) {
            control.trigger.scrollIntoView({ block: 'center', behavior: 'instant' });
        }
        current = control;
        search = '';
        menu.setAttribute('aria-labelledby', control.labelId);
        menu.hidden = false;
        control.trigger.setAttribute('aria-expanded', 'true');
        render();
        position();
        if (!current) return;
        menu.focus({ preventScroll: true });
        if (edge === 'first') { active = -1; move(1); }
        if (edge === 'last') { active = options.length; move(-1); }
    }

    function sync() {
        for (const control of controls) {
            const { select, trigger, value } = control;
            value.textContent = [...select.options].find((option) => option.value === select.value)?.textContent || 'Pilih';
            trigger.disabled = select.disabled;
        }
        if (current) {
            if (current.select.disabled || current.select.parentElement.closest('[hidden]')) close();
            else { render(); position(); }
        }
    }

    for (const select of selects) {
        const label = select.labels[0];
        const labelId = label?.id || `${select.id}Label`;
        const trigger = doc.createElement('button');
        const value = doc.createElement('span');
        trigger.type = 'button';
        trigger.id = `${select.id}Trigger`;
        trigger.className = `${classPrefix} ${classPrefix}-trigger`;
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.setAttribute('aria-controls', menu.id);
        value.id = `${select.id}Value`;
        trigger.append(value);
        if (label) {
            label.id = labelId;
            label.htmlFor = trigger.id;
            trigger.setAttribute('aria-labelledby', `${labelId} ${value.id}`);
        } else trigger.setAttribute('aria-label', select.getAttribute('aria-label') || select.id);
        if (select.getAttribute('aria-describedby')) trigger.setAttribute('aria-describedby', select.getAttribute('aria-describedby'));
        const control = { select, trigger, value, labelId };
        controls.push(control);
        select.after(trigger);
        select.hidden = true;
        trigger.addEventListener('click', () => current === control ? close() : open(control));
        trigger.addEventListener('keydown', (event) => {
            if (!['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();
            open(control, event.key === 'Home' ? 'first' : event.key === 'End' ? 'last' : '');
        });
        select.addEventListener('change', sync);
    }

    menu.addEventListener('keydown', (event) => {
        if (!current) return;
        if (event.key === 'Tab') { close(true); return; }
        if (event.key === 'Escape') { event.preventDefault(); close(true); return; }
        if (['ArrowDown', 'ArrowUp', 'Home', 'End', 'Enter', ' '].includes(event.key)) {
            event.preventDefault();
            if (event.key === 'Enter' || event.key === ' ') choose(active);
            else if (event.key === 'Home') { active = -1; move(1); }
            else if (event.key === 'End') { active = options.length; move(-1); }
            else move(event.key === 'ArrowDown' ? 1 : -1);
        } else if (event.key.length === 1 && !event.ctrlKey && !event.metaKey && !event.altKey) {
            const now = Date.now();
            search = (now - searchAt < 700 ? search : '') + event.key.toLocaleLowerCase();
            searchAt = now;
            const index = options.findIndex((option) => !option.disabled && option.textContent.trim().toLocaleLowerCase().startsWith(search));
            highlight(index);
        }
    });
    const outside = (event) => {
        if (current && !menu.contains(event.target) && !current.trigger.contains(event.target)) close();
    };
    // Programmatic focus can inherit the menu's focus ring after a mouse/touch action.
    // Reset on any key so tabbing back into a previously clicked field stays visible.
    const pointerFocus = (pointer) => {
        menu.classList.toggle('is-pointer-focus', pointer);
        controls.forEach(({ trigger }) => trigger.classList.toggle('is-pointer-focus', pointer));
    };
    doc.addEventListener('pointerdown', (event) => { pointerFocus(true); outside(event); });
    doc.addEventListener('keydown', () => pointerFocus(false));
    doc.addEventListener('focusin', outside);
    doc.addEventListener('scroll', (event) => { if (!menu.contains(event.target)) position(); }, { capture: true, passive: true });
    win.addEventListener('resize', position);
    win.visualViewport?.addEventListener('resize', position);
    win.visualViewport?.addEventListener('scroll', position);
    sync();
    return { sync, close };
}
