import 'bootstrap/dist/css/bootstrap.min.css';
import * as bootstrap from 'bootstrap';
import '../css/app.css';
import { initSupportChat } from './support-chat';

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    initSupportChat();
    initTicker();
    initEventFilters();
    initReveal();

    // Show / hide password fields.
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.togglePassword);
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Hide' : 'Show';
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        });
    });

    // Confirmation before irreversible actions: <form data-confirm="Publish invitation?">
    document.addEventListener('submit', (e) => {
        const form = e.target;
        const submitter = e.submitter;
        const message = submitter?.dataset.confirm || form.dataset.confirm;
        if (message && !window.confirm(message)) {
            e.preventDefault();
            return;
        }
        // Prevent double submission and show a loading state.
        if (submitter && !submitter.dataset.noLoading) {
            setTimeout(() => {
                submitter.disabled = true;
                submitter.dataset.originalText = submitter.innerHTML;
                submitter.innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span> Please wait…';
            }, 0);
        }
    });

    // Live deadline countdowns: <span data-countdown="2026-12-31T17:00:00+05:00"></span>
    const countdowns = document.querySelectorAll('[data-countdown]');
    const tick = () => {
        countdowns.forEach((el) => {
            const diff = new Date(el.dataset.countdown) - new Date();
            el.classList.remove('deadline-soon', 'deadline-over');
            if (diff <= 0) {
                el.textContent = 'Deadline passed';
                el.classList.add('deadline-over');
                return;
            }
            const d = Math.floor(diff / 86400000);
            const h = Math.floor((diff % 86400000) / 3600000);
            const m = Math.floor((diff % 3600000) / 60000);
            el.textContent = d > 0 ? `${d} day${d === 1 ? '' : 's'} ${h} hr left` : `${h} hr ${m} min left`;
            if (diff < 2 * 86400000) el.classList.add('deadline-soon');
        });
    };
    if (countdowns.length) {
        tick();
        setInterval(tick, 30000);
    }

    // Mobile sidebar toggle in dashboards.
    document.querySelectorAll('[data-sidebar-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => document.querySelector('.dash-sidebar')?.classList.toggle('open'));
    });

    // Invitation form: switch recipient panels and preview the recipient count.
    const recipientForm = document.querySelector('[data-recipient-form]');
    if (recipientForm) {
        const output = document.getElementById('recipient-count');
        const panels = recipientForm.querySelectorAll('[data-recipient-panel]');
        let timer;
        const refresh = () => {
            const mode = recipientForm.querySelector('input[name="recipient_mode"]:checked')?.value || 'all';
            panels.forEach((p) => p.classList.toggle('d-none', p.dataset.recipientPanel !== mode));
            clearTimeout(timer);
            timer = setTimeout(async () => {
                const params = new URLSearchParams();
                params.append('recipient_mode', mode);
                recipientForm.querySelectorAll('[name="regions[]"]:checked, [name="types[]"]:checked, [name="categories[]"]:checked, [name="institute_ids[]"]:checked')
                    .forEach((i) => params.append(i.name, i.value));
                try {
                    const res = await fetch(`${recipientForm.dataset.countUrl}?${params}`, { headers: { Accept: 'application/json' } });
                    const json = await res.json();
                    output.textContent = json.count;
                } catch {
                    output.textContent = '?';
                }
            }, 250);
        };
        recipientForm.addEventListener('change', refresh);
        refresh();

        const search = document.getElementById('institute-search');
        search?.addEventListener('input', () => {
            const q = search.value.toLowerCase();
            recipientForm.querySelectorAll('[data-institute-row]').forEach((row) => {
                row.classList.toggle('d-none', !row.dataset.instituteRow.includes(q));
            });
        });
    }

    // Nomination form: live count + team size feedback + "use saved team".
    const nomination = document.querySelector('[data-nomination]');
    if (nomination) {
        const min = Number(nomination.dataset.min);
        const max = Number(nomination.dataset.max);
        const counter = document.getElementById('selected-count');
        const update = () => {
            const n = nomination.querySelectorAll('input[name="player_ids[]"]:checked').length;
            counter.textContent = `${n} selected (allowed: ${min === max ? min : `${min}–${max}`})`;
            counter.className = 'fw-semibold ' + (n >= min && n <= max ? 'text-success' : 'text-danger');
        };
        nomination.addEventListener('change', update);
        update();

        document.querySelectorAll('[data-apply-team]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const ids = JSON.parse(btn.dataset.applyTeam);
                nomination.querySelectorAll('input[name="player_ids[]"]').forEach((cb) => { cb.checked = ids.includes(Number(cb.value)); });
                ['coach_name', 'coach_phone', 'manager_name', 'manager_phone'].forEach((f) => {
                    const input = document.querySelector(`[name="${f}"]`);
                    if (input && btn.dataset[f]) input.value = btn.dataset[f];
                });
                update();
            });
        });
    }

    // Keep a local backup of reply forms so typing is not lost if the connection drops.
    document.querySelectorAll('form[data-autosave]').forEach((form) => {
        const key = `fbise-draft-${form.dataset.autosave}`;
        try {
            const saved = JSON.parse(localStorage.getItem(key) || 'null');
            if (saved && form.dataset.restore === '1') {
                Object.entries(saved).forEach(([name, value]) => {
                    const fields = form.querySelectorAll(`[name="${name}"]`);
                    fields.forEach((f) => {
                        if (f.type === 'checkbox' || f.type === 'radio') f.checked = [].concat(value).includes(f.value);
                        else if (f.type !== 'file') f.value = value;
                    });
                });
                document.getElementById('restored-note')?.classList.remove('d-none');
            }
        } catch { /* storage unavailable */ }

        form.addEventListener('input', () => {
            const data = {};
            new FormData(form).forEach((value, name) => {
                if (value instanceof File || name === '_token') return;
                data[name] = data[name] !== undefined ? [].concat(data[name], value) : value;
            });
            try { localStorage.setItem(key, JSON.stringify(data)); } catch { /* ignore */ }
        });
        form.addEventListener('submit', () => { try { localStorage.removeItem(key); } catch { /* ignore */ } });
    });

    // Gallery lightbox with previous / next.
    const lightbox = document.getElementById('lightbox');
    if (lightbox) {
        const items = [...document.querySelectorAll('[data-lightbox]')];
        const img = lightbox.querySelector('img');
        const caption = lightbox.querySelector('[data-caption]');
        const modal = new bootstrap.Modal(lightbox);
        let index = 0;
        const show = (i) => {
            index = (i + items.length) % items.length;
            img.src = items[index].dataset.lightbox;
            img.alt = items[index].dataset.caption || '';
            caption.textContent = items[index].dataset.caption || '';
        };
        items.forEach((el, i) => el.addEventListener('click', () => { show(i); modal.show(); }));
        lightbox.querySelector('[data-prev]').addEventListener('click', () => show(index - 1));
        lightbox.querySelector('[data-next]').addEventListener('click', () => show(index + 1));
        lightbox.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') show(index - 1);
            if (e.key === 'ArrowRight') show(index + 1);
        });
    }
});

/**
 * News ticker: duplicates the items so the marquee loops seamlessly, sets a speed that
 * stays readable whatever the number of items, pauses on hover/focus (CSS) or via the
 * Pause button, and refreshes its items every two minutes.
 */
function initTicker() {
    const ticker = document.querySelector('[data-ticker]');
    if (!ticker) return;
    const track = ticker.querySelector('[data-ticker-track]');
    const toggle = ticker.querySelector('[data-ticker-toggle]');
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    const layout = () => {
        track.querySelectorAll('[data-clone]').forEach((n) => n.remove());
        const items = [...track.children];
        items.forEach((n) => {
            const c = n.cloneNode(true);
            c.dataset.clone = '1';
            c.setAttribute('aria-hidden', 'true');
            c.tabIndex = -1;
            track.appendChild(c);
        });
        // ~70px per second
        track.style.setProperty('--ticker-duration', Math.max(25, (track.scrollWidth / 2) / 70) + 's');
    };
    layout();

    toggle?.addEventListener('click', () => {
        const paused = ticker.classList.toggle('paused');
        toggle.textContent = paused ? 'Play' : 'Pause';
        toggle.setAttribute('aria-pressed', paused ? 'true' : 'false');
    });

    setInterval(async () => {
        if (ticker.matches(':hover, :focus-within')) return;
        try {
            const res = await fetch(ticker.dataset.src, { headers: { Accept: 'application/json' } });
            const { items } = await res.json();
            if (!items?.length) return;
            track.innerHTML = items.map((t) => `<a class="fb-ticker-item" href="${esc(t.url)}"><span class="t-kind ${t.label === 'Today' ? 'today' : ''}">${esc(t.label)}</span><span class="t-text">${esc(t.text)}</span></a>`).join('');
            layout();
        } catch { /* keep current items */ }
    }, 120000);
}

/** Instant filtering on the Events & Trials timeline (the form still works without JS). */
function initEventFilters() {
    const root = document.querySelector('[data-event-filters]');
    if (!root) return;
    const events = [...document.querySelectorAll('[data-event]')];
    const months = [...document.querySelectorAll('[data-month]')];
    const empty = document.querySelector('[data-events-empty]');
    const count = document.querySelector('[data-events-count]');
    const current = { game: root.dataset.game || '', region: root.dataset.region || '', type: root.dataset.type || '' };

    const apply = () => {
        let shown = 0;
        events.forEach((el) => {
            const ok = Object.entries(current).every(([k, v]) => !v || el.dataset[k] === v);
            el.hidden = !ok;
            if (ok) shown++;
        });
        months.forEach((m) => { m.hidden = !m.nextElementSibling.querySelector('[data-event]:not([hidden])'); });
        if (empty) empty.hidden = shown > 0;
        if (count) count.textContent = shown === 1 ? '1 event' : `${shown} events`;
        const url = new URL(window.location);
        Object.entries(current).forEach(([k, v]) => (v ? url.searchParams.set(k, v) : url.searchParams.delete(k)));
        history.replaceState(null, '', url);
    };

    root.querySelectorAll('[data-filter]').forEach((ctrl) => {
        const key = ctrl.dataset.filter;
        if (ctrl.tagName === 'SELECT') {
            ctrl.addEventListener('change', () => { current[key] = ctrl.value; apply(); });
        } else {
            ctrl.addEventListener('click', (e) => {
                e.preventDefault();
                current[key] = ctrl.dataset.value;
                root.querySelectorAll(`[data-filter="${key}"]`).forEach((b) => b.setAttribute('aria-pressed', b === ctrl ? 'true' : 'false'));
                apply();
            });
        }
    });
    root.querySelector('[data-filter-submit]')?.classList.add('d-none');
}

/** Gentle fade-up for sections as they enter the viewport. */
function initReveal() {
    const els = document.querySelectorAll('.fb-reveal');
    if (!('IntersectionObserver' in window)) { els.forEach((el) => el.classList.add('in')); return; }
    const io = new IntersectionObserver((entries) => entries.forEach((en) => {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
    }), { rootMargin: '0px 0px -8% 0px' });
    els.forEach((el) => io.observe(el));
}
