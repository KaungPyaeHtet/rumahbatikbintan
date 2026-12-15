(() => {
    'use strict';
    const t = (source, parameters = {}) => globalThis.siteTranslate ? globalThis.siteTranslate(source, parameters) : source.replace(/:([A-Za-z0-9_]+)/g, (match, key) => parameters[key] ?? match);
    const byId = (id) => document.getElementById(id);
    const form = byId('workshopFormSubmit');
    if (!form) return;
    const select = byId('ws_package');
    const participants = byId('ws_participants');
    const fabric = byId('ws_fabric');
    const date = byId('ws_date');
    const error = byId('ws_error'), status = byId('ws_status'), whatsapp = byId('ws_whatsapp_link');
    const submit = form.querySelector('button[type="submit"]');
    const submitText = submit.textContent;
    let pending = false;

    const bookingModal = byId('workshopBookingModal');
    const page = document.documentElement;
    let scrollPosition = null, opening = 0;
    bookingModal?.addEventListener('show.bs.modal', (event) => {
        const attempt = ++opening;
        const position = { left: window.scrollX, top: window.scrollY };
        // Let Bootstrap measure and compensate for the scrollbar before fixing the body.
        queueMicrotask(() => {
            if (event.defaultPrevented || attempt !== opening || scrollPosition) return;
            scrollPosition = position;
            page.style.setProperty('--workshop-scroll-y', `${-position.top}px`);
            page.classList.add('workshop-booking-open');
        });
    });
    bookingModal?.addEventListener('hidden.bs.modal', () => {
        opening++;
        if (!scrollPosition) return;
        const position = scrollPosition;
        scrollPosition = null;
        page.classList.remove('workshop-booking-open');
        page.style.removeProperty('--workshop-scroll-y');
        window.scrollTo({ ...position, behavior: 'instant' });
    });

    const today = () => {
        const parts = new Intl.DateTimeFormat('en', { timeZone: 'Asia/Jakarta', year: 'numeric', month: '2-digit', day: '2-digit' }).formatToParts(new Date());
        const values = Object.fromEntries(parts.map((part) => [part.type, part.value]));
        return `${values.year}-${values.month}-${values.day}`;
    };
    const clearFeedback = () => { error.hidden = true; status.hidden = true; whatsapp.hidden = true; };
    const selectedOption = () => [...select.options].find((option) => option.value === select.value);
    const syncSelection = () => {
        const limit = selectedOption()?.dataset.maxParticipants;
        participants.max = limit || '1000';
        byId('ws_participant_help').textContent = limit ? t("Paket privat menerima maksimal :count peserta.", { count: limit }) : t('Jumlah peserta dan ketersediaan dikonfirmasi bersama tim.');
        const group = select.value === 'group';
        byId('ws_fabric_group').hidden = !group;
        fabric.disabled = !group;
        fabric.required = group;
        if (!group) fabric.value = '';
        date.min = today();
    };
    const whatsappUrl = (values, code = '') => {
        const fabricLabel = values.fabric_option ? [...fabric.options].find((option) => option.value === values.fabric_option)?.textContent : '';
        const text = t("Halo Rumah Batik Bintan, saya ingin mengonfirmasi reservasi:code.\n\nPaket: :package\nFormat kain: :fabric\nNama: :name\nWhatsApp: :phone\nTanggal: :date\nPeserta: :participants orang.\n\nMohon konfirmasi harga, jadwal, dan pengaturan workshop.", { code: code ? ` (${code})` : '', package: values.packageName, fabric: fabricLabel || '—', name: values.name, phone: values.phone, date: values.date, participants: values.participants });
        return `https://wa.me/${form.dataset.whatsapp}?text=${encodeURIComponent(text)}`;
    };

    window.bookWorkshop = (id = 'experience') => {
        const option = [...select.options].find((item) => item.value === id || item.textContent.trim() === id) || select.options[0];
        select.value = option.value;
        clearFeedback(); syncSelection();
        const modal = byId('workshopBookingModal');
        if (window.bootstrap?.Modal && modal) window.bootstrap.Modal.getOrCreateInstance(modal).show();
        else window.open(`https://wa.me/${form.dataset.whatsapp}?text=${encodeURIComponent(t("Halo Rumah Batik Bintan, saya tertarik dengan :package. Mohon informasi harga dan jadwal.", { package: option.textContent.trim() }))}`, '_blank', 'noopener,noreferrer');
    };

    document.querySelectorAll('[data-book-workshop]').forEach((button) => button.addEventListener('click', (event) => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        window.bookWorkshop(button.dataset.bookWorkshop);
    }));
    const detailsLink = byId('ws_workshop_details');
    detailsLink?.addEventListener('click', (event) => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        const modal = byId('workshopBookingModal');
        // On the homepage, release the modal's scroll lock before jumping to the section.
        // Other pages follow the ordinary link back to the homepage.
        if (!byId('workshop') || !window.bootstrap?.Modal || !modal) return;
        event.preventDefault();
        modal.addEventListener('hidden.bs.modal', () => window.location.assign(detailsLink.href), { once: true });
        window.bootstrap.Modal.getOrCreateInstance(modal).hide();
    });
    select.addEventListener('change', () => { clearFeedback(); syncSelection(); });
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (pending) return;
        syncSelection();
        if (!form.reportValidity()) return;
        const values = {
            name: byId('ws_name').value.trim(), phone: byId('ws_phone').value.trim(), date: date.value,
            participants: Number(participants.value), package: select.value,
            fabric_option: select.value === 'group' ? fabric.value : null,
            packageName: selectedOption().textContent.trim(),
        };
        const { packageName, ...payload } = values;
        pending = true; submit.disabled = true; submit.textContent = t('Menyimpan permintaan…'); clearFeedback();
        try {
            const response = await fetch(form.dataset.reservationUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-Site-Locale': document.documentElement.lang || 'id', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify(payload),
            });
            const result = await response.json();
            if (!response.ok || result.status !== 'success') {
                error.textContent = result.message || t('Permintaan belum dapat diproses. Periksa data Anda dan coba lagi.');
                error.hidden = false;
                return;
            }
            whatsapp.href = whatsappUrl(values, result.reservation?.code);
            whatsapp.hidden = false;
            status.textContent = t('Permintaan tersimpan. Lanjutkan ke WhatsApp untuk mengonfirmasi harga dan ketersediaan. Jika tab baru tidak terbuka, gunakan tombol di bawah.');
            status.hidden = false;
            window.open(whatsapp.href, '_blank', 'noopener,noreferrer');
            form.reset(); syncSelection();
        } catch {
            error.textContent = t('Penyimpanan permintaan belum dapat dikonfirmasi. Anda dapat menghubungi tim melalui WhatsApp dengan rincian yang sudah diisi.');
            error.hidden = false;
            whatsapp.href = whatsappUrl(values); whatsapp.hidden = false;
        } finally {
            pending = false; submit.disabled = false; submit.textContent = submitText;
        }
    });
    syncSelection();
})();
