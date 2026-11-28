export function mountPortalForms() {
    const dialog = document.querySelector('#portal-form-dialog');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    const slot = dialog.querySelector('[data-portal-dialog-slot]');
    const title = dialog.querySelector('#portal-form-dialog-title');
    const closeButton = dialog.querySelector('[data-portal-dialog-close]');
    const errors = dialog.querySelector('[data-portal-dialog-errors]');
    const status = dialog.querySelector('[data-portal-dialog-status]');
    let opener;
    let loadedUrl;
    let loading;
    let submitting = false;

    document.querySelectorAll('[data-portal-inline-participation]').forEach(form => {
        const link = document.createElement('a');
        link.href = form.dataset.portalInlineParticipation;
        link.className = 'btn btn-primary';
        link.dataset.portalForm = '';
        link.textContent = 'Participar nesta atividade';
        form.replaceWith(link);
    });

    function clearErrors() {
        errors.hidden = true;
        errors.replaceChildren();
        slot.querySelectorAll('[aria-invalid]').forEach(field => field.removeAttribute('aria-invalid'));
    }

    function showErrors(messages, form) {
        clearErrors();
        const heading = document.createElement('p');
        heading.textContent = 'Confira antes de continuar:';
        const list = document.createElement('ul');
        Object.entries(messages).forEach(([key, values], index) => {
            const name = key.replace(/\.([^.]+)/g, '[$1]');
            const field = form && [...form.elements].find(element => [key, name, name + '[]'].includes(element.name));
            if (field) {
                field.setAttribute('aria-invalid', 'true');
                if (!field.id) field.id = 'portal-dialog-error-' + index;
            }
            for (const message of Array.isArray(values) ? values : [values]) {
                const item = document.createElement('li');
                if (field) {
                    const link = document.createElement('a');
                    link.href = '#' + field.id;
                    link.textContent = message;
                    link.addEventListener('click', event => { event.preventDefault(); field.focus(); });
                    item.append(link);
                } else item.textContent = message;
                list.append(item);
            }
        });
        errors.append(heading, list);
        errors.hidden = false;
        errors.focus();
    }

    function close() {
        if (submitting) return;
        loading?.abort();
        dialog.close();
    }

    async function open(link) {
        const url = new URL(link.href, location.href);
        if (url.origin !== location.origin) return;
        opener = link;
        if (dialog.open) return;
        clearErrors();
        status.hidden = true;
        dialog.showModal();
        document.body.classList.add('portal-form-open');
        closeButton.focus({ preventScroll: true });
        if (loadedUrl === url.href) return;
        loadedUrl = undefined;
        title.textContent = 'Carregando formulário';
        slot.textContent = 'Um instante…';
        slot.setAttribute('aria-busy', 'true');
        loading = new AbortController();
        const request = loading;
        try {
            const response = await fetch(url.href, {
                credentials: 'same-origin', cache: 'no-store', signal: request.signal,
                headers: { 'X-Portal-Dialog': '1', 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
            });
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const content = page.querySelector('[data-portal-dialog-content]');
            if (!response.ok || !content) throw new Error('unavailable');
            if (request.signal.aborted) return;
            title.textContent = content.dataset.dialogTitle;
            slot.replaceChildren(document.importNode(content, true));
            loadedUrl = url.href;
        } catch (error) {
            if (request.signal.aborted) return;
            title.textContent = 'Não foi possível abrir o formulário';
            const message = document.createElement('p');
            message.className = 'muted';
            message.textContent = 'Confira sua conexão e seu acesso. Você também pode abrir o formulário em uma página.';
            const fallback = document.createElement('a');
            fallback.href = url.href;
            fallback.className = 'btn';
            fallback.textContent = 'Abrir formulário';
            slot.replaceChildren(message, fallback);
        } finally {
            if (loading === request) slot.removeAttribute('aria-busy');
        }
    }

    document.addEventListener('click', event => {
        const link = event.target.closest('a[data-portal-form]');
        if (!link || event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        if (new URL(link.href, location.href).origin !== location.origin) return;
        event.preventDefault();
        open(link);
    });
    closeButton.addEventListener('click', close);
    dialog.addEventListener('cancel', event => { event.preventDefault(); close(); });
    dialog.addEventListener('keydown', event => {
        if (event.key !== 'Tab') return;
        const controls = [...dialog.querySelectorAll('a[href],button:not([disabled]),input:not([type=hidden]):not([disabled]),select:not([disabled]),textarea:not([disabled]),[tabindex="0"]')]
            .filter(element => element.getClientRects().length > 0);
        const first = controls[0];
        const last = controls[controls.length - 1];
        if (!first) { event.preventDefault(); return; }
        if (event.shiftKey && (document.activeElement === first || !dialog.contains(document.activeElement))) {
            event.preventDefault(); last.focus();
        } else if (!event.shiftKey && (document.activeElement === last || !dialog.contains(document.activeElement))) {
            event.preventDefault(); first.focus();
        }
    });
    dialog.addEventListener('close', () => {
        document.body.classList.remove('portal-form-open');
        opener?.focus({ preventScroll: true });
    });
    dialog.addEventListener('click', event => {
        const cancel = event.target.closest('[data-portal-dialog-dismiss]');
        if (cancel) { event.preventDefault(); close(); return; }
        if (event.target !== dialog) return;
        const bounds = dialog.getBoundingClientRect();
        if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) close();
    });
    dialog.addEventListener('submit', async event => {
        const form = event.target.closest('form[data-portal-dialog-form]');
        if (!form) return;
        event.preventDefault();
        if (submitting || !form.reportValidity()) return;
        const destination = new URL(form.action, location.href);
        if (destination.origin !== location.origin) return;
        const payload = new FormData(form);
        const buttons = [...form.querySelectorAll('button[type=submit],button:not([type])')];
        clearErrors();
        submitting = true;
        buttons.forEach(button => { button.disabled = true; });
        closeButton.disabled = true;
        form.setAttribute('aria-busy', 'true');
        status.textContent = 'Enviando com segurança…';
        status.hidden = false;
        try {
            const response = await fetch(destination.href, {
                method: 'POST', credentials: 'same-origin', cache: 'no-store', body: payload,
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-Portal-Dialog': '1' },
            });
            const result = await response.json();
            if (response.status === 422) {
                showErrors(result.errors || { form: 'Revise os campos indicados.' }, form);
            } else if (!response.ok) {
                showErrors({ form: [401, 419].includes(response.status) ? 'Sua sessão expirou. Entre novamente antes de enviar.' : 'Este formulário não está disponível para o seu acesso.' });
            } else if (typeof result.redirect === 'string') {
                const redirect = new URL(result.redirect, location.href);
                if (redirect.origin !== location.origin) throw new Error('invalid redirect');
                loadedUrl = undefined;
                slot.replaceChildren();
                location.assign(redirect.href);
                return;
            } else throw new Error('missing confirmation');
        } catch (error) {
            showErrors({ form: 'Não foi possível confirmar o envio. Confira seus pedidos ou sua inscrição antes de tentar novamente. O que você escreveu continua aqui.' });
        } finally {
            submitting = false;
            buttons.forEach(button => { button.disabled = false; });
            closeButton.disabled = false;
            form.removeAttribute('aria-busy');
            status.hidden = true;
        }
    });
}
