/**
 * Support chat widget.
 * 1. Visitor types a question → instant matches from published FAQs.
 * 2. If that doesn't help, they send it to the Sports Directorate (name + who they are).
 * 3. The conversation token is kept in localStorage; replies are polled and shown here.
 */
const STORE_KEY = 'fbise.supportChat';

const store = {
    get() { try { return JSON.parse(localStorage.getItem(STORE_KEY)) || null; } catch { return null; } },
    set(v) { try { localStorage.setItem(STORE_KEY, JSON.stringify(v)); } catch { /* private mode: keep in memory only */ } },
};

const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

export function initSupportChat() {
    const panel = document.querySelector('[data-chat]');
    const launch = document.querySelector('[data-chat-launch]');
    if (!panel || !launch) return;

    const body = panel.querySelector('[data-chat-body]');
    const form = panel.querySelector('[data-chat-form]');
    const input = panel.querySelector('[data-chat-input]');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    let state = store.get() || { token: null, last: 0 };
    let pending = null;      // question waiting for the details form
    let pollTimer = null;
    let loaded = false;

    const scroll = () => { body.scrollTop = body.scrollHeight; };
    const add = (html) => { body.insertAdjacentHTML('beforeend', html); scroll(); };
    const bubble = (from, text, meta = '', who = '') => add(
        `<div class="fb-msg ${from}">${who ? `<span class="m-who">${esc(who)}</span>` : ''}${esc(text)}${meta ? `<span class="m-meta">${esc(meta)}</span>` : ''}</div>`
    );
    const typing = () => { add('<div class="fb-typing" data-typing><i></i><i></i><i></i></div>'); return () => body.querySelector('[data-typing]')?.remove(); };

    const api = async (url, opts = {}) => {
        const res = await fetch(url, {
            ...opts,
            headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, ...(opts.headers || {}) },
        });
        if (!res.ok) {
            const data = await res.json().catch(() => ({}));
            const first = data.errors ? Object.values(data.errors)[0][0] : null;
            throw new Error(first || (res.status === 429 ? 'Too many messages — please wait a minute and try again.' : 'Something went wrong. Please try again.'));
        }
        return res.json();
    };

    const open = () => {
        panel.classList.add('open');
        panel.setAttribute('aria-hidden', 'false');
        launch.setAttribute('aria-expanded', 'true');
        launch.classList.remove('has-reply');
        if (state.token && !loaded) loadThread();
        schedulePoll();
        setTimeout(() => input.focus(), 150);
    };
    const close = () => {
        panel.classList.remove('open');
        panel.setAttribute('aria-hidden', 'true');
        launch.setAttribute('aria-expanded', 'false');
        schedulePoll();
        launch.focus();
    };
    launch.addEventListener('click', () => (panel.classList.contains('open') ? close() : open()));
    panel.querySelector('[data-chat-close]').addEventListener('click', close);
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && panel.classList.contains('open')) close(); });

    // ---- conversation with staff ---------------------------------------
    const renderMessages = (messages) => {
        messages.forEach((m) => {
            if (m.id <= state.last) return;
            bubble(m.from === 'staff' ? 'staff' : 'visitor', m.body, m.time, m.from === 'staff' ? m.name : '');
            state.last = m.id;
        });
        store.set(state);
    };

    async function loadThread() {
        loaded = true;
        state.last = 0;
        try {
            const d = await api(`${panel.dataset.thread}/${state.token}?after=0`);
            add('<div class="fb-msg bot">Welcome back — here is your conversation with the Sports Directorate.</div>');
            renderMessages(d.messages);
        } catch {
            state = { token: null, last: 0 };
            store.set(state);
        }
    }

    async function poll() {
        if (!state.token) return;
        try {
            const before = state.last;
            const d = await api(`${panel.dataset.thread}/${state.token}?after=${state.last}`);
            if (panel.classList.contains('open')) {
                renderMessages(d.messages);
            } else if (d.messages.some((m) => m.from === 'staff' && m.id > before)) {
                launch.classList.add('has-reply'); // gold dot: a reply is waiting
                loaded = false;
            }
        } catch { /* try again next time */ }
    }

    function schedulePoll() {
        clearInterval(pollTimer);
        if (!state.token) return;
        pollTimer = setInterval(poll, panel.classList.contains('open') ? 6000 : 30000);
    }

    // ---- FAQ answers ----------------------------------------------------
    async function answer(question) {
        const done = typing();
        let results = [];
        try { results = (await api(`${panel.dataset.faq}?q=${encodeURIComponent(question)}`)).results; } catch { /* fall through */ }
        await new Promise((r) => setTimeout(r, 450)); // a short, natural pause
        done();
        pending = question;
        if (results.length) {
            add(`<div class="fb-msg bot">Here's what our FAQs say:</div><div class="fb-answers">${results.map((r) =>
                `<div class="fb-answer"><div class="q">${esc(r.question)}</div><div class="a">${esc(r.answer)}</div></div>`).join('')}</div>
                <div class="fb-chat-actions"><button type="button" class="btn btn-sm btn-outline-primary" data-act="helped">That answers it, thanks</button>
                <button type="button" class="btn btn-sm btn-primary" data-act="human">Ask the Sports Directorate</button></div>`);
        } else {
            add('<div class="fb-msg bot">I couldn\'t find that in our FAQs, but the Sports Directorate team can help. Just tell us who you are.</div>');
            detailsForm();
        }
    }

    function detailsForm() {
        const d = panel.dataset;
        add(`<form class="fb-chat-form fb-answer" data-details>
            <div class="mb-2"><label class="form-label small mb-1" for="cName">Your name</label><input id="cName" class="form-control form-control-sm" name="name" required maxlength="120" value="${esc(d.name)}"></div>
            <div class="mb-2"><label class="form-label small mb-1" for="cType">I am a</label><select id="cType" class="form-select form-select-sm" name="visitor_type">
                <option value="student">Student</option><option value="institute" ${d.type === 'institute' ? 'selected' : ''}>School / College staff</option>
                <option value="parent">Parent / Guardian</option><option value="other">Other</option></select></div>
            <div class="mb-2"><label class="form-label small mb-1" for="cEmail">Email <span class="text-muted">(optional, for a copy of the reply)</span></label><input id="cEmail" type="email" class="form-control form-control-sm" name="email" maxlength="255" value="${esc(d.email)}"></div>
            <button class="btn btn-sm btn-primary" data-no-loading="1">Send to Sports Directorate</button></form>`);
        body.querySelector('[data-details] input')?.focus();
    }

    body.addEventListener('click', (e) => {
        const act = e.target.closest('[data-act]')?.dataset.act;
        if (!act) return;
        e.target.closest('.fb-chat-actions').remove();
        if (act === 'helped') { add('<div class="fb-msg bot">Glad that helped! Best of luck at the trials. 🏅</div>'); pending = null; }
        if (act === 'human') detailsForm();
    });

    body.addEventListener('submit', async (e) => {
        if (!e.target.matches('[data-details]')) return;
        e.preventDefault();
        const f = e.target;
        const btn = f.querySelector('button');
        btn.disabled = true;
        try {
            const payload = Object.fromEntries(new FormData(f));
            payload.message = pending;
            const d = await api(panel.dataset.start, { method: 'POST', body: JSON.stringify(payload) });
            f.remove();
            state = { token: d.token, last: d.messages.at(-1)?.id || 0 };
            store.set(state);
            loaded = true;
            pending = null;
            add('<div class="fb-msg bot">Thank you — your question is with the Sports Directorate. A member of the team will reply right here during office hours. You can close this window; the conversation is saved on this device.</div>');
            schedulePoll();
        } catch (err) {
            btn.disabled = false;
            add(`<div class="fb-msg bot">${esc(err.message)}</div>`);
        }
    });

    // ---- composer -------------------------------------------------------
    input.addEventListener('input', () => { input.style.height = 'auto'; input.style.height = Math.min(input.scrollHeight, 110) + 'px'; });
    input.addEventListener('keydown', (e) => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); form.requestSubmit(); } });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;
        input.value = '';
        input.style.height = 'auto';

        if (state.token) {
            try {
                const d = await api(`${panel.dataset.thread}/${state.token}`, { method: 'POST', body: JSON.stringify({ message: text }) });
                renderMessages([d.message]);
            } catch (err) {
                add(`<div class="fb-msg bot">${esc(err.message)}</div>`);
                input.value = text;
            }
            return;
        }
        bubble('visitor', text);
        body.querySelector('[data-details]')?.remove();
        answer(text);
    });

    if (state.token) schedulePoll(); // shows the gold dot if a reply arrives while browsing
}
